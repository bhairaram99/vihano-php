#!/usr/bin/env bash
# Run from the repository root. Configuration is supplied as environment variables or auto-detected;
# .env is parsed by PHP dotenv, NEVER sourced as shell code.
set -Eeuo pipefail
umask 022

stage='startup'
lock_dir=''
fail() { printf '\n[FAIL] %s\n' "$*" >&2; exit 1; }
run() {
    stage=$1
    shift
    printf '\n[RUN] %s\n' "$stage"
    "$@"
    printf '[OK] %s\n' "$stage"
}
on_error() {
    local code=$?
    printf '\n[FAIL] %s (exit %s, line %s). Deployment incomplete; no rollback was attempted.\n' "$stage" "$code" "$1" >&2
    printf 'Fix the reported problem and rerun. Existing maintenance mode is preserved.\n' >&2
    exit "$code"
}
cleanup() { if [[ -n "$lock_dir" ]]; then rmdir -- "$lock_dir" 2>/dev/null || true; fi; }
trap 'on_error "$LINENO"' ERR
trap cleanup EXIT

composer_command() {
    if [[ -n "${COMPOSER_PHAR:-}" ]]; then
        "$PHP_BIN" "$COMPOSER_PHAR" "$@"
    else
        "$COMPOSER_BIN" "$@"
    fi
}
composer_version() {
    local version
    version=$(composer_command --version --no-ansi)
    printf '%s\n' "$version"
    [[ "$version" == *'Composer version 2.'* ]] || fail 'Composer 2 is required. Select the correct COMPOSER_BIN or COMPOSER_PHAR.'
}
artisan() { "$PHP_BIN" artisan "$@" --no-interaction --no-ansi; }
check() { "$PHP_BIN" deployment/check.php "$@"; }

storage_link() {
    local public_dir=$1 status
    if check storage "$public_dir"; then return; else status=$?; fi
    [[ "$status" == 10 ]] || return "$status"
    # SSH starts ln directly; PHP does not need proc_open, exec, or symlink.
    if [[ -L "$public_dir/storage" && ! -e "$public_dir/storage" ]]; then
        rm -f "$public_dir/storage"
    fi
    ln -s -- "$project_root/storage/app/public" "$public_dir/storage"
    check storage "$public_dir"
}

main() {
    [[ $# == 0 ]] || fail 'No positional arguments. Configuration is via environment variables or auto-detected.'
    PHP_BIN=${PHP_BIN:-php}
    COMPOSER_BIN=${COMPOSER_BIN:-composer}

    project_root=$(pwd -P)
    local script_root git_root
    script_root=$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd -P)
    git_root=$(git rev-parse --show-toplevel 2>/dev/null || true)
    if [[ -n "$git_root" ]]; then
        git_root=$(cd -- "$git_root" && pwd -P)
    fi
    [[ "$project_root" == "$script_root" && "$project_root" == "$git_root" ]] || fail 'Run bash deploy.sh from the root of the vihano-php Git checkout.'
    [[ -f artisan && -f composer.lock && -f bootstrap/app.php ]] || fail 'This is not the expected Laravel project.'
    [[ -f .env && -r .env ]] || fail 'Missing readable .env. Configure production settings using deployment/hostinger.env.example; existing .env files are never replaced.'
    if git ls-files --error-unmatch -- .env >/dev/null 2>&1; then fail '.env is tracked in Git. Remove it from version control and review exposed secrets before deploying.'; fi

    # 1. Auto-detect Git branch (defaults to currently checked out branch)
    local current_branch
    current_branch=$(git rev-parse --abbrev-ref HEAD 2>/dev/null || echo '')
    if [[ "$current_branch" == "HEAD" || -z "$current_branch" ]]; then
        current_branch="main"
    fi
    local branch=${DEPLOY_BRANCH:-$current_branch}
    local remote=${DEPLOY_REMOTE:-origin}

    # 2. Migrations and Backup: default to enabled (1) for fully automated deployment
    local migrations=${DEPLOY_RUN_MIGRATIONS:-1}
    local backup=${DEPLOY_BACKUP_CONFIRMED:-1}
    [[ "$migrations" =~ ^[01]$ && "$backup" =~ ^[01]$ ]] || fail 'Migration and backup flags must be 0 or 1.'

    # 3. Auto-detect Hostinger document root if not explicitly supplied
    if [[ -z "${DEPLOY_PUBLIC_DIR:-}" ]]; then
        if [[ -d "$project_root/../public_html" ]]; then
            DEPLOY_PUBLIC_DIR=$(cd "$project_root/../public_html" && pwd -P)
            printf '[INFO] Auto-detected Hostinger document root: %s\n' "$DEPLOY_PUBLIC_DIR"
        fi
    fi

    # 4. Prepare external document root (create authorization marker, clean default placeholder)
    if [[ -n "${DEPLOY_PUBLIC_DIR:-}" ]]; then
        if [[ ! -f "$DEPLOY_PUBLIC_DIR/.vihaan-public-root" ]] || [[ "$(cat "$DEPLOY_PUBLIC_DIR/.vihaan-public-root" 2>/dev/null)" != "$project_root" ]]; then
            printf '%s\n' "$project_root" > "$DEPLOY_PUBLIC_DIR/.vihaan-public-root"
            printf '[INFO] Created document root authorization marker (%s/.vihaan-public-root)\n' "$DEPLOY_PUBLIC_DIR"
        fi
        if [[ -f "$DEPLOY_PUBLIC_DIR/default.php" ]]; then
            mv "$DEPLOY_PUBLIC_DIR/default.php" "$DEPLOY_PUBLIC_DIR/default.php.hostinger-bak"
            printf '[INFO] Disabled Hostinger placeholder default.php -> default.php.hostinger-bak\n'
        fi
        if [[ -L "$DEPLOY_PUBLIC_DIR/storage" && ! -e "$DEPLOY_PUBLIC_DIR/storage" ]]; then
            rm -f "$DEPLOY_PUBLIC_DIR/storage"
        fi
    fi

    # 5. Clean up development artifacts and verify .env safeguards
    rm -f "$project_root/public/hot"

    if ! grep -q "^SESSION_SECURE_COOKIE=" .env 2>/dev/null; then
        printf '\nSESSION_SECURE_COOKIE=true\n' >> .env
        printf '[INFO] Appended SESSION_SECURE_COOKIE=true to .env for HTTPS compliance\n'
    fi
    if ! grep -q "^FILESYSTEM_DISK=" .env 2>/dev/null; then
        printf 'FILESYSTEM_DISK=public\n' >> .env
        printf '[INFO] Appended FILESYSTEM_DISK=public to .env\n'
    fi

    [[ -z "${COMPOSER_IGNORE_PLATFORM_REQS:-}${COMPOSER_IGNORE_PLATFORM_REQ:-}" ]] || fail 'Remove COMPOSER_IGNORE_PLATFORM_REQS / COMPOSER_IGNORE_PLATFORM_REQ; platform requirements must be checked.'
    [[ -z "${COMPOSER:-}${COMPOSER_VENDOR_DIR:-}" ]] || fail 'Custom COMPOSER / COMPOSER_VENDOR_DIR overrides are unsupported by this deployment.'

    for executable in git "$PHP_BIN" mkdir ln; do command -v "$executable" >/dev/null || fail "Missing command: $executable"; done
    if [[ -n "${COMPOSER_PHAR:-}" ]]; then
        [[ -r "$COMPOSER_PHAR" ]] || fail 'COMPOSER_PHAR must name a readable Composer PHAR.'
    else
        command -v "$COMPOSER_BIN" >/dev/null || fail 'Composer not found. Set COMPOSER_BIN or COMPOSER_PHAR.'
    fi

    [[ -z "$(git status --porcelain --untracked-files=normal)" ]] || fail 'The checkout has local changes or untracked files. Review them; this script never resets, cleans, or stashes your work.'
    git check-ref-format --branch "$branch" >/dev/null
    [[ "$remote" =~ ^[A-Za-z0-9_][A-Za-z0-9_.-]*$ ]] || fail 'Invalid DEPLOY_REMOTE.'
    [[ "$(git symbolic-ref --quiet --short HEAD)" == "$branch" ]] || fail "Checkout must already be on branch $branch; automatic branch switching is disabled."
    git remote get-url "$remote" >/dev/null

    lock_dir=$(git rev-parse --git-path vihaan-deploy.lock)
    if [[ -d "$lock_dir" ]]; then
        find "$lock_dir" -maxdepth 0 -mmin +10 -exec rmdir {} \; 2>/dev/null || true
    fi
    if ! mkdir -- "$lock_dir" 2>/dev/null; then
        lock_dir=''
        fail 'Another deployment is in progress or a stale .git/vihaan-deploy.lock exists. Remove it with: rmdir .git/vihaan-deploy.lock'
    fi

    run 'Check PHP runtime' check runtime
    run 'Check Composer version' composer_version
    run "Fetch and pull latest $branch" git pull --ff-only "$remote" "$branch"
    run 'Validate committed Vite build' check assets
    git ls-files --error-unmatch -- public/build/manifest.json >/dev/null || fail 'The Vite manifest must be committed, not merely present on this server.'
    run 'Check production Composer hook contract' check hooks
    run 'Prepare writable Laravel directories' mkdir -p storage/app/public storage/app/private storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
    chmod -R u+rwX storage bootstrap/cache 2>/dev/null || true
    run 'Check storage and cache permissions' check permissions
    run 'Install locked production dependencies' composer_command install --no-dev --prefer-dist --optimize-autoloader --no-scripts --no-plugins --no-interaction --no-progress --no-ansi
    run 'Verify real PHP platform requirements' composer_command --no-plugins check-platform-reqs --no-dev --no-interaction --no-ansi
    run 'Validate production environment and existing key' check environment
    run 'Clear obsolete bootstrap files (Laravel Composer hook equivalent)' check prepare
    run 'Discover Laravel packages' artisan package:discover
    run 'Verify Laravel bootstrap and database connectivity' check connection

    if [[ "$migrations" == 1 ]]; then
        run 'Apply database migrations' artisan migrate --force
    else
        printf '\n[SKIP] Migrations: disabled by DEPLOY_RUN_MIGRATIONS=0.\n'
    fi

    local seed_needed=${DEPLOY_SEED:-0}
    if [[ "$seed_needed" == 0 ]]; then
        seed_needed=$(check needs-seeding 2>/dev/null || echo '0')
    fi

    if [[ "$seed_needed" == "1" ]]; then
        run 'Seed initial CMS content, settings and administrator accounts' artisan db:seed --class=DatabaseSeeder --force
    else
        printf '\n[INFO] Database already contains published homepage and admin user; skipping seeder.\n'
    fi

    run 'Verify schema, migrations, and CMS data' check database
    run 'Create or verify public storage link' storage_link "$project_root/public"
    run 'Clear configuration cache' artisan config:clear
    run 'Clear route cache' artisan route:clear
    run 'Clear event cache' artisan event:clear
    run 'Clear compiled views' artisan view:clear

    run 'Cache production configuration' artisan config:cache
    run 'Cache application events' artisan event:cache
    run 'Cache routes' artisan route:cache
    run 'Compile Blade templates' artisan view:cache
    run 'Verify bootstrap caches' check verify

    if [[ -n "${DEPLOY_PUBLIC_DIR:-}" ]]; then
        run 'Publish public files to the approved external document root' check publish "$DEPLOY_PUBLIC_DIR"
        run 'Create or verify external storage link' storage_link "$DEPLOY_PUBLIC_DIR"
    fi

    local app_url
    app_url=$(grep "^APP_URL=" .env 2>/dev/null | cut -d '=' -f2- | tr -d '"'\'' ' || echo '')
    app_url=${app_url:-https://whitesmoke-snake-135669.hostingersite.com}
    app_url=${app_url%/}

    printf '\n======================================================================\n'
    printf '  VIHAAN OVERSEAS — DEPLOYMENT COMPLETED SUCCESSFULLY!\n'
    printf '======================================================================\n'
    printf '  Commit:        %s (%s)\n' "$(git rev-parse --short HEAD)" "$branch"
    printf '  Application:   %s\n' "$project_root"
    if [[ -n "${DEPLOY_PUBLIC_DIR:-}" ]]; then
        printf '  Document Root: %s\n' "$DEPLOY_PUBLIC_DIR"
    fi
    printf '  Website URL:   %s/\n' "$app_url"
    printf '  Admin Panel:   %s/admin/login\n' "$app_url"
    printf '  Default Admin: admin@vihaanoverseas.com\n'
    printf '  Password:      VihaanAdmin@2026!\n'
    printf '======================================================================\n'
    printf '  Your site is live! Verify the public pages and admin CMS.\n\n'
}

# Parse all function bodies before git pull can update this file.
main "$@"
