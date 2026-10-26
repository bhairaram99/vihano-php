#!/usr/bin/env bash
# Run from the repository root. Configuration is supplied as environment variables;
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
cleanup() { if [[ -n "$lock_dir" ]]; then rmdir -- "$lock_dir" || true; fi; }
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
    ln -s -- "$project_root/storage/app/public" "$public_dir/storage"
    check storage "$public_dir"
}

main() {
    [[ $# == 0 ]] || fail 'No positional arguments. See HOSTINGER_DEPLOYMENT.md for configuration.'
    PHP_BIN=${PHP_BIN:-php}
    COMPOSER_BIN=${COMPOSER_BIN:-composer}
    local branch=${DEPLOY_BRANCH:-new} remote=${DEPLOY_REMOTE:-origin}
    local migrations=${DEPLOY_RUN_MIGRATIONS:-0} backup=${DEPLOY_BACKUP_CONFIRMED:-0}
    [[ "$migrations" =~ ^[01]$ && "$backup" =~ ^[01]$ ]] || fail 'Migration and backup flags must be 0 or 1.'
    [[ "$migrations" == 0 || "$backup" == 1 ]] || fail 'Migrations require DEPLOY_BACKUP_CONFIRMED=1 after a verified database backup and migration review.'
    [[ -z "${COMPOSER_IGNORE_PLATFORM_REQS:-}${COMPOSER_IGNORE_PLATFORM_REQ:-}" ]] || fail 'Remove COMPOSER_IGNORE_PLATFORM_REQS / COMPOSER_IGNORE_PLATFORM_REQ; platform requirements must be checked.'
    [[ -z "${COMPOSER:-}${COMPOSER_VENDOR_DIR:-}" ]] || fail 'Custom COMPOSER / COMPOSER_VENDOR_DIR overrides are unsupported by this deployment.'

    for executable in git "$PHP_BIN" mkdir ln; do command -v "$executable" >/dev/null || fail "Missing command: $executable"; done
    if [[ -n "${COMPOSER_PHAR:-}" ]]; then
        [[ -r "$COMPOSER_PHAR" ]] || fail 'COMPOSER_PHAR must name a readable Composer PHAR.'
    else
        command -v "$COMPOSER_BIN" >/dev/null || fail 'Composer not found. Set COMPOSER_BIN or COMPOSER_PHAR.'
    fi
    project_root=$(pwd -P)
    local script_root git_root
    script_root=$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd -P)
    git_root=$(git rev-parse --show-toplevel)
    git_root=$(cd -- "$git_root" && pwd -P)
    [[ "$project_root" == "$script_root" && "$project_root" == "$git_root" ]] || fail 'Run bash deploy.sh from the root of the vihano-php Git checkout.'
    [[ -f artisan && -f composer.lock && -f bootstrap/app.php ]] || fail 'This is not the expected Laravel project.'
    [[ -f .env && -r .env ]] || fail 'Missing readable .env. Configure production settings using deployment/hostinger.env.example; existing .env files are never replaced.'
    if git ls-files --error-unmatch -- .env >/dev/null 2>&1; then fail '.env is tracked in Git. Remove it from version control and review exposed secrets before deploying.'; fi
    [[ -z "$(git status --porcelain --untracked-files=normal)" ]] || fail 'The checkout has local changes or untracked files. Review them; this script never resets, cleans, or stashes your work.'
    git check-ref-format --branch "$branch" >/dev/null
    [[ "$remote" =~ ^[A-Za-z0-9_][A-Za-z0-9_.-]*$ ]] || fail 'Invalid DEPLOY_REMOTE.'
    [[ "$(git symbolic-ref --quiet --short HEAD)" == "$branch" ]] || fail "Checkout must already be on branch $branch; automatic branch switching is disabled."
    git remote get-url "$remote" >/dev/null
    lock_dir=$(git rev-parse --git-path vihaan-deploy.lock)
    if ! mkdir -- "$lock_dir"; then lock_dir=''; fail 'Another deployment or a stale .git/vihaan-deploy.lock exists. Check before removing a stale lock.'; fi

    run 'Check PHP runtime' check runtime
    run 'Check Composer version' composer_version
    run "Pull $branch with fast-forward only" git pull --ff-only "$remote" "$branch"
    [[ "$(git rev-parse HEAD)" == "$(git rev-parse FETCH_HEAD)" ]] || fail 'Local unpublished commits differ from the fetched release. Review them manually; deployment will not reset the branch.'
    run 'Validate committed Vite build' check assets
    git ls-files --error-unmatch -- public/build/manifest.json >/dev/null || fail 'The Vite manifest must be committed, not merely present on this server.'
    run 'Check production Composer hook contract' check hooks
    run 'Prepare writable Laravel directories' mkdir -p storage/app/public storage/app/private storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
    run 'Check storage and cache permissions' check permissions
    run 'Install locked production dependencies' composer_command install --no-dev --prefer-dist --optimize-autoloader --no-scripts --no-plugins --no-interaction --no-progress --no-ansi
    run 'Verify real PHP platform requirements' composer_command --no-plugins check-platform-reqs --no-dev --no-interaction --no-ansi
    run 'Validate production environment and existing key' check environment
    run 'Clear obsolete bootstrap files (Laravel Composer hook equivalent)' check prepare
    run 'Discover Laravel packages' artisan package:discover
    run 'Verify Laravel bootstrap and database connectivity' check connection

    if [[ "$migrations" == 1 ]]; then
        run 'Apply reviewed pending database migrations' artisan migrate --force
    else
        printf '\n[SKIP] Migrations: disabled. No schema changes or seeders will run.\n'
    fi
    run 'Verify schema, pending migrations, and CMS data' check database
    run 'Create or verify public storage link' storage_link "$project_root/public"
    run 'Clear configuration cache' artisan config:clear
    run 'Clear route cache' artisan route:clear
    run 'Clear event cache' artisan event:clear
    run 'Clear compiled views' artisan view:clear
    # Individual commands propagate failures; aggregate optimize tasks can report
    # a failed task without a non-zero process exit in some Laravel versions.
    run 'Cache production configuration' artisan config:cache
    run 'Cache application events' artisan event:cache
    run 'Cache routes' artisan route:cache
    run 'Compile Blade templates' artisan view:cache
    run 'Verify bootstrap caches' check verify
    if [[ -n "${DEPLOY_PUBLIC_DIR:-}" ]]; then
        run 'Publish public files to the approved external document root' check publish "$DEPLOY_PUBLIC_DIR"
        run 'Create or verify external storage link' storage_link "$DEPLOY_PUBLIC_DIR"
    fi
    printf '\n[SUCCESS] Deployment checks completed at commit %s.\n' "$(git rev-parse --short HEAD)"
    printf 'No keys, credentials, CMS records, or maintenance state were replaced.\n'
    printf 'Confirm HTTPS, document-root isolation, and the public/admin pages in your browser.\n'
}

# Parse all function bodies before git pull can update this file.
main "$@"
