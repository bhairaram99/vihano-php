# Deployment validation — 2026-10-26

The implementation was committed on branch `new` and tested using fresh local Git clones. No Hostinger server access was available and no local application database or .env was modified.

## Completed checks

- `php artisan test`: **79 tests passed, 1109 assertions**, including the deployment environment/build/publication guards and the existing website/admin tests.
- `node tests/deployment/deploy.test.mjs`: **14 scenarios passed**. Temporary Git repositories exercised successful/idempotent deployment, pulling a newer release, rejecting an incomplete committed build, Composer/package-discovery/cache failures, missing .env, dirty/wrong/ahead branches, migration backup opt-in, pending migrations, and preservation of environment/key values. PHP/Composer command doubles isolate the shell control-flow tests from real databases.
- `bash -n deploy.sh`: passed using Git Bash; PHP lint passed for the deployment helpers.
- `npm run build`: passed with Node 24.15.0, Vite 7.3.7, and Tailwind 4.3.3. The installed direct tool versions match package-lock.json. The production manifest, CSS, and JavaScript are included in Git. Compiled local Blade caches no longer influence Tailwind inputs.
- A fresh checkout contained all three tracked public/build files and passed asset validation **before .env, vendor, or node_modules existed**. The test did not rely on ignored files being present in a developer checkout.

## Real Composer/bootstrap experiment

The optional `tests/deployment/bootstrap.test.mjs` integration test completed successfully against the committed application using **PHP 8.2.12 on Windows, Composer 2.9.8**, a private temporary clone, and `php -d disable_functions=proc_open` for every PHP command. Locked dependency ZIPs were read from a local Composer cache with network access disabled.

1. An ordinary no-dev install extracted the 76 production dependencies, ran the Laravel PHP callback, then **failed with a non-zero exit** at the `@php artisan package:discover` subprocess launch. Symfony Process reported that proc_open was unavailable. Extraction alone did not constitute successful installation.
2. Running the restricted install with `--no-scripts --no-plugins` completed successfully. `composer check-platform-reqs --no-dev` passed against the installed packages and actual PHP extensions; no platform requirements were ignored.
3. Direct PHP environment/permission checks and obsolete-bootstrap cleanup passed.
4. Direct Artisan package discovery, config/route/event/view clearing, and config/event/route/view caching all passed with proc_open disabled.
5. A fresh production Laravel application loaded and verified those caches, including the executable route-cache format. The committed Vite build remained complete.
6. An intentionally unreachable, test-only MySQL address produced the expected non-zero database-check result without printing the test password. No production/site database was contacted.
7. The private test .env/key remained byte-for-byte unchanged, and the clone's Git working tree remained clean. Temporary clones were removed by the test.

The integration test enables Git long-path handling locally for its temporary clone because an existing university-image filename exceeds Windows' default path limit at deeper test paths. It does not modify global Git settings.

## Limits

- PHP 8.3.36 / CloudLinux / LiteSpeed were not available locally. The Windows restricted-function experiment verifies the current dependency/bootstrap path; it is not a claim that Hostinger account-specific restrictions were reproduced exactly.
- Real Hostinger database access, hPanel settings, web-user ownership, symlink serving, HTTPS rewrites, Git authentication, backups/restores, and email delivery require account-side verification. The deployment script reports CLI failures and preserves maintenance state; it does not claim those external checks were completed.
- Clean-checkout **asset completeness** was verified without Node/npm. A fresh npm dependency download/rebuild was not completed in the restricted local network/cache environment; the committed production build was generated using the existing lock-matching local tools. The guide includes the clean npm-ci/rebuild comparison command for an unrestricted build machine.
- Migrations were not run against an existing website database. Shell tests verify the explicit opt-in/backup gates; PHP feature tests use their isolated test database. Data import/first-install initialization stays a reviewed manual action.
