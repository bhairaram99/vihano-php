// Integration tests for the Bash control flow. PHP/Composer doubles isolate it
// from real databases; actual build/environment/publication checks have PHP tests.
import fs from 'node:fs';
import path from 'node:path';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const temporaryParent = path.join(root, 'tmp');
fs.mkdirSync(temporaryParent, { recursive: true });
const temporary = fs.mkdtempSync(path.join(temporaryParent, 'deploy-tests-'));
const bash = process.env.BASH_BIN || (process.platform === 'win32' ? 'C:/Program Files/Git/bin/bash.exe' : '/bin/bash');
const shellPath = value => value.replaceAll('\\', '/').replace(/^([A-Za-z]):/, (_, drive) => `/${drive.toLowerCase()}`);
const git = (cwd, ...args) => {
    const result = spawnSync('git', args, { cwd, encoding: 'utf8', windowsHide: true });
    assert.equal(result.status, 0, result.stderr || result.error?.message);
    return result.stdout.trim();
};
const write = (filename, value) => { fs.mkdirSync(path.dirname(filename), { recursive: true }); fs.writeFileSync(filename, value); };

try {
    const seed = path.join(temporary, 'seed');
    fs.mkdirSync(seed);
    git(seed, 'init', '-b', 'new');
    git(seed, 'config', 'user.name', 'Deployment Tests');
    git(seed, 'config', 'user.email', 'deploy-tests@example.invalid');
    for (const relative of ['deploy.sh', 'composer.json', 'composer.lock', 'deployment/check.php', 'deployment/DeploymentChecks.php']) write(path.join(seed, relative), fs.readFileSync(path.join(root, relative)));
    write(path.join(seed, '.gitignore'), '.env\n/vendor\n/public/storage\n/storage\n/bootstrap/cache\n');
    write(path.join(seed, 'artisan'), '<?php // Command double supplies Artisan responses.');
    write(path.join(seed, 'bootstrap/app.php'), '<?php // Fixture only.');
    write(path.join(seed, 'public/build/assets/app.css'), 'body{color:black}');
    write(path.join(seed, 'public/build/assets/app.js'), 'console.log("built")');
    write(path.join(seed, 'public/build/manifest.json'), JSON.stringify({
        'resources/css/app.css': { isEntry: true, file: 'assets/app.css' },
        'resources/js/app.js': { isEntry: true, file: 'assets/app.js' },
    }));
    git(seed, 'add', '.');
    git(seed, 'commit', '-m', 'Fixture release');
    const remote = path.join(temporary, 'remote.git');
    git(temporary, 'clone', '--bare', seed, remote);
    const checkout = path.join(temporary, 'checkout');
    git(temporary, 'clone', '--branch', 'new', remote, checkout);
    const environmentText = 'APP_KEY=preserve-this-sentinel\nDB_PASSWORD=preserve-this-other-sentinel\n';
    write(path.join(checkout, '.env'), environmentText);

    const php = path.join(temporary, 'php-double');
    write(php, `#!/usr/bin/env bash
set -eu
printf 'php %s\\n' "$*" >> "$DEPLOY_TEST_LOG"
if [[ "$1" == deployment/check.php ]]; then
  [[ "\${FAIL_CHECK:-}" != "$2" ]] || exit 73
  case "$2" in
    runtime|hooks|assets|permissions) exec "$REAL_PHP" "$@" ;;
    database) [[ "\${PENDING_MIGRATIONS:-0}" == 0 || -f .git/test-migrated ]] || exit 75 ;;
  esac
elif [[ "$1" == artisan ]]; then
  [[ "\${FAIL_ARTISAN:-}" != "$2" ]] || exit 74
  if [[ "$2" == migrate ]]; then touch .git/test-migrated; fi
fi
`);
    const composer = path.join(temporary, 'composer-double');
    write(composer, `#!/usr/bin/env bash
set -eu
printf 'composer %s\\n' "$*" >> "$DEPLOY_TEST_LOG"
if [[ "$1" == --version ]]; then printf 'Composer version 2.9.8\\n'; fi
if [[ "$1" == install && "\${FAIL_COMPOSER:-0}" == 1 ]]; then exit 76; fi
`);
    fs.chmodSync(php, 0o755);
    fs.chmodSync(composer, 0o755);
    const log = path.join(temporary, 'commands.log');
    const execute = (options = {}, cwd = checkout) => {
        fs.writeFileSync(log, '');
        return spawnSync(bash, ['deploy.sh'], { cwd, encoding: 'utf8', windowsHide: true, env: {
            ...process.env, PHP_BIN: shellPath(php), REAL_PHP: process.env.REAL_PHP || 'php', COMPOSER_BIN: shellPath(composer),
            DEPLOY_TEST_LOG: shellPath(log), DEPLOY_BRANCH: 'new', DEPLOY_REMOTE: 'origin',
            DEPLOY_RUN_MIGRATIONS: '0', DEPLOY_BACKUP_CONFIRMED: '0', DEPLOY_PUBLIC_DIR: '',
            COMPOSER: '', COMPOSER_PHAR: '', COMPOSER_VENDOR_DIR: '', COMPOSER_IGNORE_PLATFORM_REQS: '', COMPOSER_IGNORE_PLATFORM_REQ: '',
            ...options,
        } });
    };
    const rejects = (label, options, expected) => {
        const result = execute(options);
        assert.notEqual(result.status, 0, `${label} must fail`);
        assert.ok(!result.stdout.includes('[SUCCESS]'), `${label} must not report success`);
        if (expected) assert.match(result.stdout + result.stderr, expected);
        assert.ok(!fs.existsSync(path.join(checkout, '.git/vihaan-deploy.lock')), `${label}: lock must be released`);
        console.log(`PASS ${label}`);
    };

    for (let attempt = 0; attempt < 2; attempt++) {
        const result = execute();
        assert.equal(result.status, 0, result.stdout + result.stderr + (result.error?.message || ''));
        assert.match(result.stdout, /\[SUCCESS\]/);
        const calls = fs.readFileSync(log, 'utf8');
        assert.match(calls, /install --no-dev --prefer-dist --optimize-autoloader --no-scripts --no-plugins/);
        assert.ok(!calls.includes('php artisan migrate'));
        assert.equal(fs.readFileSync(path.join(checkout, '.env'), 'utf8'), environmentText);
    }
    console.log('PASS successful reruns preserve environment/key and skip migrations');

    write(path.join(seed, 'release-note.txt'), 'A later committed release');
    git(seed, 'add', 'release-note.txt');
    git(seed, 'commit', '-m', 'Next release');
    git(seed, 'push', remote, 'new');
    assert.equal(execute().status, 0);
    assert.equal(fs.readFileSync(path.join(checkout, 'release-note.txt'), 'utf8'), 'A later committed release');
    console.log('PASS a newer remote release is fast-forwarded');

    fs.unlinkSync(path.join(seed, 'public/build/assets/app.js'));
    git(seed, 'add', 'public/build/assets/app.js');
    git(seed, 'commit', '-m', 'Incomplete build fixture');
    git(seed, 'push', remote, 'new');
    rejects('Incomplete committed release fails asset validation', {}, /Missing or empty Vite asset/);
    write(path.join(seed, 'public/build/assets/app.js'), 'console.log("built")');
    git(seed, 'add', 'public/build/assets/app.js');
    git(seed, 'commit', '-m', 'Repair fixture build');
    git(seed, 'push', remote, 'new');

    rejects('Composer failure', { FAIL_COMPOSER: '1' }, /Install locked production dependencies/);
    assert.ok(!fs.readFileSync(log, 'utf8').includes('php artisan package:discover'));
    rejects('Package discovery failure', { FAIL_ARTISAN: 'package:discover' }, /Discover Laravel packages/);
    rejects('Cache failure', { FAIL_ARTISAN: 'route:cache' }, /Cache routes/);
    rejects('Migrations require backup acknowledgement', { DEPLOY_RUN_MIGRATIONS: '1' }, /BACKUP_CONFIRMED/);
    rejects('Pending migrations cannot silently succeed', { PENDING_MIGRATIONS: '1' }, /Verify schema/);
    rejects('Wrong branch', { DEPLOY_BRANCH: 'main' }, /branch main/);

    fs.unlinkSync(path.join(checkout, '.env'));
    rejects('Missing .env', {}, /Missing readable .env/);
    write(path.join(checkout, '.env'), environmentText);
    fs.appendFileSync(path.join(checkout, 'artisan'), '\n// local edit');
    rejects('Dirty checkout', {}, /local changes/);
    git(checkout, 'restore', 'artisan');

    // A missing ignored file must not be masked by a previous build on a server.
    fs.unlinkSync(path.join(checkout, 'public/build/assets/app.js'));
    rejects('Missing tracked asset is refused before pulling over local changes', {}, /local changes/);
    git(checkout, 'restore', 'public/build/assets/app.js');

    const result = execute({ DEPLOY_RUN_MIGRATIONS: '1', DEPLOY_BACKUP_CONFIRMED: '1', PENDING_MIGRATIONS: '1' });
    assert.equal(result.status, 0, result.stdout + result.stderr);
    const calls = fs.readFileSync(log, 'utf8');
    assert.match(calls, /php artisan migrate --force/);
    assert.ok(!/migrate:fresh|db:seed|key:generate|db:wipe/.test(calls));
    assert.equal(fs.readFileSync(path.join(checkout, '.env'), 'utf8'), environmentText);
    console.log('PASS explicit migrations run without seeding/resetting/regenerating keys');

    const ahead = path.join(temporary, 'ahead');
    git(temporary, 'clone', '--branch', 'new', remote, ahead);
    git(ahead, 'config', 'user.name', 'Deployment Tests');
    git(ahead, 'config', 'user.email', 'deploy-tests@example.invalid');
    write(path.join(ahead, '.env'), environmentText);
    write(path.join(ahead, 'unpublished.txt'), 'Local commit');
    git(ahead, 'add', 'unpublished.txt');
    git(ahead, 'commit', '-m', 'Unpublished fixture commit');
    const aheadResult = execute({}, ahead);
    assert.notEqual(aheadResult.status, 0);
    assert.match(aheadResult.stderr, /Local unpublished commits/);
    console.log('PASS unpublished local commits cannot replace the intended release');
} finally {
    const absolute = path.resolve(temporary);
    assert.ok(absolute.startsWith(path.resolve(temporaryParent) + path.sep + 'deploy-tests-'));
    fs.rmSync(absolute, { recursive: true, force: true });
}
