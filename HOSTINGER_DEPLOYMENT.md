# Hostinger deployment — vihano-php

Target: `https://yellow-cod-219708.hostingersite.com`, CloudLinux 8, PHP 8.3.36, Composer 2.9.8, Git 2.43.7. Node/npm are **not required on the server**. The repository's deployment branch is currently **`new`**, not `main`. Change `DEPLOY_BRANCH` explicitly if your release branch changes.

## 1. Configure the document root before enabling the site

The supplied checkout is `~/domains/yellow-cod-219708.hostingersite.com/public_html/vihano-php`. Its intended document root is **`public/` inside that checkout**. Laravel must never be served from its project root.

### A. If Hostinger support confirms a custom document root is available

Configure the domain's document root to the absolute path returned by:

```bash
cd ~/domains/yellow-cod-219708.hostingersite.com/public_html/vihano-php/public
pwd -P
```

Retain the Git versions of `public/index.php` and `public/.htaccess`. APP_URL must be the HTTPS domain without `/vihano-php` or `/public`. Set the web PHP version and CLI PHP version to compatible versions. Activate SSL and HTTPS redirection in hPanel.

Do not assume hPanel provides this setting: [Hostinger documents that Web/Cloud hosting home directories cannot generally be changed](https://www.hostinger.com/support/1583494-what-is-the-path-to-your-website-s-root-home-directory-and-how-to-change-it-in-hostinger/). For the stated shared-hosting plan, use option B unless support confirms otherwise.

### B. Fixed public_html: keep the application outside the web root

Use this layout instead:

```text
~/domains/yellow-cod-219708.hostingersite.com/
├── vihano-php/                 # Git checkout, .env, vendor, storage, public
└── public_html/                # Public files ONLY; actual fixed document root
```

Back up the existing domain files/database and put an existing live site in maintenance mode before changing its layout. Move the checkout **once**, after verifying the paths and confirming the destination does not exist:

```bash
cd ~/domains/yellow-cod-219708.hostingersite.com
test -d public_html/vihano-php && test ! -e vihano-php
# Only if those checks succeeded and your backup is verified:
mv public_html/vihano-php vihano-php
cd vihano-php
```

Use a dedicated public_html containing no private application code, `.env`, `.git`, old installation, backups, or SQL dumps. Back up and remove Hostinger placeholder `index.html` / `default.php` files if present. The script does not delete unrelated files for you.

Authorize this specific public_html by creating a marker containing the checkout's absolute path:

```bash
printf '%s\n' "$(pwd -P)" > ../public_html/.vihaan-public-root
```

Set `DEPLOY_PUBLIC_DIR` on **every** deployment (commands below). The script copies only the application's public files, generates a front controller referencing the private application and calling `usePublicPath(__DIR__)`, and verifies the external storage link. It preserves unrelated files and older hashed assets. The marker is denied by the generated `.htaccess`. Existing symlink/file conflicts require manual resolution.

This mode needs no public_html replacement symlink, rsync, root access, Node, or PHP subprocess functions. Hostinger must still allow directory access and serving `public_html/storage` through a symlink. If LiteSpeed/account isolation blocks it, request support or review an alternative media-storage configuration; no copy fallback silently leaves new uploads invisible.

After either layout, check that `/.env`, `/.git/config`, `/composer.json`, and `/storage/logs/laravel.log` do not expose application files. Test the homepage, admin login, media, forms, and `/up`. `/up` checks bootstrap, not the entire database/application.

## 2. Build and commit frontend assets locally

Use Node **20.19+ or 22.12+** (Node 22/24 recommended), npm, and the committed lock file. Install PHP dependencies locally because Tailwind scans Laravel pagination templates in vendor.

```bash
composer install
npm ci
npm run build
php deployment/check.php assets
git add public/build package.json package-lock.json resources vite.config.js
git diff --cached --stat
git commit -m "Build production frontend assets"
git push origin new
```

On Windows use `npm.cmd` if PowerShell blocks `npm.ps1`. Stop the local Vite dev server before running the production asset check, or run that check in the clean checkout below; public/hot is intentionally rejected. Vite's existing entry points are `resources/css/app.css` and `resources/js/app.js`; Blade layouts already reference them with `@vite`. Commit `public/build/manifest.json` and **all referenced hashed files**. `.gitignore` excludes public/hot, not public/build. Never commit .env, vendor, node_modules, storage uploads, or Laravel bootstrap caches.

Rebuild after changing Blade/CSS/JavaScript or build dependencies. This deployment checks build completeness; it does not establish whether someone remembered to rebuild after every source edit. Compiled Blade caches are excluded from Tailwind inputs so a clean build does not depend on stale local views.

Verify a release from a clean checkout without copying ignored files:

```bash
git clone --branch new YOUR_REPOSITORY_URL /tmp/vihaan-release-check
cd /tmp/vihaan-release-check
git ls-files public/build
php deployment/check.php assets
# Optional reproducible-build check on a PHP/Node build machine:
composer install
npm ci
npm run build
git diff --exit-code -- public/build
```

No Node command runs on Hostinger. Missing/empty build files, malformed manifest entries/imports, or a public/hot development marker stop deployment.

## 3. Configure production .env once

Never deploy the local .env with its local URL, root DB account, and debug enabled. Preserve an existing valid production .env and its key. For a **new installation with no .env**:

```bash
test ! -e .env && cp deployment/hostinger.env.example .env
chmod 600 .env
```

Edit the file through SSH/hPanel. Required configuration includes:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yellow-cod-219708.hostingersite.com
APP_KEY=base64:YOUR_EXISTING_PRODUCTION_KEY
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=YOUR_HPANEL_DATABASE_NAME
DB_USERNAME=YOUR_HPANEL_DATABASE_USER
DB_PASSWORD="YOUR_REAL_DATABASE_PASSWORD"
SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=file
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=public
```

Use the actual host and full database/account names shown in hPanel; do not assume 127.0.0.1 if another host is listed. Quote passwords following dotenv syntax. The script never sources .env as shell code, prints credentials, changes credentials, or generates a key.

For a **brand-new installation only**, generate a key without vendor installed:

```bash
php -r 'echo "base64:".base64_encode(random_bytes(32)).PHP_EOL;'
```

Save it as APP_KEY once. Preserve the original key when restoring an existing installation/encrypted data. Never run key:generate on each deployment.

The template's mailer is `log`; it does not send email. Configure and test your actual SMTP account if needed. This project's SMTP configuration uses `MAIL_SCHEME` (`smtps` for implicit TLS, or the account's appropriate SMTP configuration), not the old MAIL_ENCRYPTION setting. Sync queues avoid assuming a persistent worker is available. Other cache/session/queue drivers need their own services/tables and operational setup.

Deployment rejects local/debug settings, placeholder/empty credentials, invalid keys, the local root DB user, insecure cookies, and custom DB_URL/bootstrap-cache overrides that invalidate its checks. Effective process-level environment overrides are validated too.

## 4. Composer and proc_open

The locked framework is Laravel **12.70.0**. Its PHP `ComposerScripts::postAutoloadDump` callback clears configuration/services/packages caches; that implementation itself does not spawn a subprocess. The next root hook, `@php artisan package:discover --ansi`, asks **Composer to start another PHP process**. That dispatch needs process support. A failure printed beside the callback name does not establish that the PHP callback itself requires proc_open; inspect the full stack when diagnosing the server error.

Deployment deliberately uses Composer's supported switches:

```bash
composer install --no-dev --prefer-dist --optimize-autoloader \
  --no-scripts --no-plugins --no-interaction --no-progress --no-ansi
composer --no-plugins check-platform-reqs --no-dev --no-interaction --no-ansi
```

It then **explicitly completes** the currently required Laravel operations:

1. Validate dotenv configuration and the existing key.
2. Remove the same three obsolete bootstrap files cleared by the locked Laravel callback, checking for removal errors.
3. Run package:discover directly using PHP from Bash, so PHP need not spawn another PHP process.
4. Boot Laravel, connect to the database, validate schema/CMS data, and check each cache command's exit code independently.

The root install hook contract and production package list are checked first. A new install hook, production Composer plugin, or package lacking a ZIP distribution requires review and cannot be silently skipped. Local composer.json scripts remain intact.

This does not make arbitrary Composer operations work without proc_open. Dist extraction needs **PHP zip/ZipArchive** when external unzip is unavailable. Source/VCS downloads, new plugins/hooks, or Composer internals may still need processes. A Composer/platform/bootstrap failure aborts deployment even if some package directories were extracted. Do not use --ignore-platform-reqs, composer update, or a populated vendor folder as a substitute for completing the checks.

Preferred hosting fix, when supported: [Hostinger's disabled-functions guide](https://www.hostinger.com/support/3212034-how-to-enable-disabled-php-functions-in-hostinger/) describes removing proc_open from disableFunctions. Confirm the **SSH CLI** configuration as well as web PHP:

```bash
php -v
php --ini
php -r 'echo "proc_open=".(function_exists("proc_open") ? "available" : "disabled").PHP_EOL;'
php -m
composer --version
```

If the restriction cannot be changed and Composer still fails in restricted mode, stop and contact support. The supported alternative is a separately built/tested production vendor artifact from a matching PHP 8.3 Linux environment, followed by platform checks on Hostinger. This script does not manufacture/upload that artifact, edit vendor, or treat a failed install as success.

Set PHP_BIN to a verified absolute CLI PHP path if `php` resolves incorrectly. COMPOSER_PHAR can name a Composer PHAR to run under that same PHP; otherwise COMPOSER_BIN defaults to composer and must already use the intended PHP. Actual Hostinger binary paths are not guessed.

## 5. Database, storage, and permissions

Create the hPanel database/user and grant appropriate privileges. When moving this site, import the **approved CMS database backup** through phpMyAdmin and transfer existing uploaded media to storage/app/public. Git contains neither CMS database records nor uploaded media.

Deployment never seeds/resets databases. In particular, CmsSeeder is not a routine production upgrade: it can replace existing accounts/content. For a genuinely empty installation, review and explicitly run initial migrations/seeding as a separate setup decision, then replace initial account passwords before public access. A migration-only first run may create tables and then stop because homepage/administrator data is missing; initialize/import that data and rerun. Do not use migrate:fresh, db:wipe, or --seed as deployment shortcuts.

If you deliberately choose the repository's initial content for a **new, verified empty database** instead of importing the existing site, after Composer installation/environment validation/package discovery have completed:

```bash
# First installation ONLY, after reviewing the migrations/seeders and backup:
php artisan migrate --force --no-interaction
php artisan db:seed --class=DatabaseSeeder --force --no-interaction
# Keep the site private, replace the seeded account passwords, then rerun deploy.sh.
```

Do not run this initialization against an existing CMS database. An existing site's database import is the preferred migration path because it preserves edited content, settings, accounts, and revisions.

The script creates required Laravel directories and tests CLI PHP's write access. CLI and web PHP both need appropriate access to storage and bootstrap/cache. On same-user shared hosting, owner write access normally suffices. If different users share a group, configure group ownership/write access. Review these examples against account ownership:

```bash
chmod -R u+rwX storage bootstrap/cache
# Only for an appropriate shared group when web PHP needs group write access:
chmod -R g+rwX storage bootstrap/cache
```

Do not use chmod 777 or make the entire application writable. Ask support about incorrect log/cache ownership, quota, or disk space. A CLI write test cannot prove that a differently configured web PHP user has access.

Storage links are checked against their resolved target. Missing links are created using SSH's ln command, independent of PHP proc_open/exec/symlink functions. Existing directories, broken links, or different targets are reported without deletion.

## 6. Run deployment

Push the committed release first. For layout A:

```bash
cd ~/domains/yellow-cod-219708.hostingersite.com/public_html/vihano-php
bash deploy.sh
```

For fixed-document-root layout B:

```bash
cd ~/domains/yellow-cod-219708.hostingersite.com/vihano-php
DEPLOY_PUBLIC_DIR="$HOME/domains/yellow-cod-219708.hostingersite.com/public_html" bash deploy.sh
```

If deploy.sh is not on the server yet, first run `git pull --ff-only origin new`. Later releases are pulled by the script. The checkout must already be on new, with configured origin and no local/untracked changes or unpublished local commits. After pulling, HEAD must match the fetched release. DEPLOY_BRANCH and DEPLOY_REMOTE override defaults. Configure non-interactive Git authentication/deploy keys before deploying.

Migrations are **off by default**. Pending migrations stop validation instead of declaring the old schema current. Review changes and verify a restorable database backup before explicitly opting in for one deployment:

```bash
DEPLOY_RUN_MIGRATIONS=1 DEPLOY_BACKUP_CONFIRMED=1 bash deploy.sh
# For layout B also include DEPLOY_PUBLIC_DIR in the same command.
```

Only pending migrations run, with migrate --force. This flag cannot prove a backup exists; verify its restore procedure yourself. No automatic rollback is safe after arbitrary schema changes. A later deployment failure does not undo already-applied migrations.

This is an **in-place** Git deployment, not an atomic release switch. For a live site, use maintenance mode across it and leave the site down on failure. Once vendor/configuration are functional:

```bash
php artisan down && bash deploy.sh && php artisan up
# Include DEPLOY_PUBLIC_DIR before bash for layout B.
```

The script preserves maintenance state and never brings a failed deployment online. It individually clears/rebuilds config, event, route, and view caches without flushing all application cache keys or destroying sessions. Success means all CLI checks passed; verify live HTTP/file isolation after bringing the site up.

## 7. Troubleshooting

| Symptom | Action |
| --- | --- |
| Composer proc_open error | Verify CLI PHP/disabled functions and ZipArchive. Use restricted install and require every later stage to pass. If Composer still needs processes, request hosting support; do not ignore its status. |
| Missing Vite manifest / styling | Build locally, commit all public/build files, push/pull the branch. git ls-files public/build must list the manifest and assets. Stop/remove any production public/hot marker. Layout B needs public publishing on every release. |
| HTTP 500 | Inspect the newest storage/logs file and hPanel error log privately. Check web PHP/extensions, dotenv syntax/key, document root, vendor/autoload.php, permissions, and migrations. Keep APP_DEBUG=false publicly. Never expose phpinfo/Artisan/setup endpoints. |
| DB failure / missing table | Check full hPanel names, host/port/password, grants, imports, and pending migrations. Database sessions/cache/queues require their tables. |
| Remote MySQL error 1045: access denied | The server responded but rejected the login. Confirm the MySQL hostname shown above hPanel's Remote MySQL form, the database-associated username/password, and the saved client-host entry. A correct `.env` value does not establish that the server accepts that credential. |
| CREATE DATABASE returns 1044 | The MySQL user may have privileges only within its existing database. Create the separate project database and its assigned user through hPanel Databases Management, then configure Remote MySQL for that database. Do not run this project's migrations against another application's populated database. |
| Stale configuration | Rerun deployment to rebuild caches. For recovery, use php artisan config:clear after resolving provider/dependency problems. Do not copy bootstrap caches between machines. |
| Wrong branch / local edits / divergence | Review git status and branch/upstream. Preserve intentional changes manually. No automatic reset/clean/stash/merge is performed. |
| Stale deployment lock | Confirm no deployment is running, then remove the empty .git/vihaan-deploy.lock directory with rmdir. Never remove an active lock. |
| Storage conflict / permissions | Preserve uploads. Resolve the reported link/path/owner, check free space, and ask support about web-user/symlink restrictions. |

For a connection from a local workstation, Remote MySQL must allow the workstation's public client IP for the selected database. Hostinger's **Any Host** checkbox inserts `%`; `0.0.0.0` is not the documented wildcard entry. The allowed client address and the database server hostname are separate fields. The hostname belongs in `DB_HOST`; the client address belongs in the Remote MySQL access list. If a saved `%` entry still produces 1045, verify/reset the specific MySQL user's password in Databases Management and confirm the server hostname. Hostinger support may need to inspect the remote user grants if these match. See [Hostinger Remote MySQL](https://www.hostinger.com/support/1583546-how-to-set-up-remote-mysql-access-in-hostinger/) and [MySQL connection troubleshooting](https://dev.mysql.com/doc/refman/8.4/en/problems-connecting.html).

## 8. Tests and account-specific limits

```bash
php artisan test
node tests/deployment/deploy.test.mjs
bash -n deploy.sh
php deployment/check.php assets
```

An optional integration test clones the committed release, installs the real locked production dependencies, reproduces the Composer script failure, and tests direct Laravel discovery/cache operations with proc_open disabled:

```bash
COMPOSER_PHAR=/verified/path/to/composer.phar node tests/deployment/bootstrap.test.mjs
```

It needs a local PHP build with the required extensions and dependency downloads or a populated Composer cache. PHP_BIN selects the PHP executable. DEPLOY_TEST_COMPOSER_CACHE can select a writable cached ZIP directory; COMPOSER_DISABLE_NETWORK=1 permits an offline test when every locked archive is already cached. All configuration is generated inside a temporary clone, with an unreachable test database; it does not use the project's .env or connect to its database.

The shell harness uses temporary Git repositories and command doubles to test deployment control flow; it is not a Hostinger emulator. PHP tests exercise actual environment/build/publishing guards. See deployment/VALIDATION.md for the clean-checkout Composer/bootstrap experiments and their platform limits.

Live Hostinger SSH, hPanel document-root/function changes, LiteSpeed rewrites, remote credentials, backup restore, web-user permissions, symlink serving, and outbound email require verification on the hosting account. No remote server access is assumed.

References: [Laravel deployment](https://laravel.com/docs/12.x/deployment), [Laravel Vite](https://laravel.com/docs/12.x/vite), [Composer scripts](https://getcomposer.org/doc/articles/scripts.md), [Composer install/platform commands](https://getcomposer.org/doc/03-cli.md), [locked Laravel Composer callback](https://github.com/laravel/framework/blob/4a4554f4d81f4095c8ff1911ec8a58144b0ed71b/src/Illuminate/Foundation/ComposerScripts.php).
