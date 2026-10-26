// Optional real integration test: fresh Git clone, locked production packages,
// and PHP's proc_open deliberately disabled. Never uses the project's .env/DB.
import fs from 'node:fs';
import path from 'node:path';
import crypto from 'node:crypto';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';

const source = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const php = process.env.PHP_BIN || 'php';
const phar = process.env.COMPOSER_PHAR;
assert.ok(phar && fs.existsSync(phar), 'Set COMPOSER_PHAR to a verified Composer 2 PHAR path.');
const temporaryParent = path.join(source, 'tmp');
fs.mkdirSync(temporaryParent, { recursive: true });
const temporary = fs.mkdtempSync(path.join(temporaryParent, 'bootstrap-test-'));
const checkout = path.join(temporary, 'checkout');
const environment = { ...process.env,
    COMPOSER_HOME: path.join(temporary, 'composer-home'),
    COMPOSER_CACHE_DIR: process.env.DEPLOY_TEST_COMPOSER_CACHE || path.join(temporary, 'composer-cache'),
};
const git = args => {
    const result = spawnSync('git', args, { cwd: checkout, encoding: 'utf8', windowsHide: true });
    assert.equal(result.status, 0, result.stderr);
    return result.stdout;
};
const run = (label, args, expected = 0) => {
    const result = spawnSync(php, ['-d', 'disable_functions=proc_open', ...args], { cwd: checkout, env: environment, encoding: 'utf8', windowsHide: true });
    assert.equal(result.status, expected, `${label}: ${result.stdout}\n${result.stderr}`);
    console.log(`PASS ${label}`);
    return result;
};

try {
    const clone = spawnSync('git', ['-c', 'core.longpaths=true', 'clone', '--no-hardlinks', source, checkout], { encoding: 'utf8', windowsHide: true });
    assert.equal(clone.status, 0, clone.stderr);
    git(['config', 'core.longpaths', 'true']);
    for (const absent of ['.env', 'vendor', 'node_modules', 'public/hot']) assert.ok(!fs.existsSync(path.join(checkout, absent)), `${absent} must not be supplied by a local ignored file`);
    assert.ok(git(['ls-files', 'public/build']).includes('public/build/manifest.json'));
    run('Clean checkout includes the complete committed frontend build', ['deployment/check.php', 'assets']);

    const install = [phar, 'install', '--no-dev', '--prefer-dist', '--optimize-autoloader', '--no-plugins', '--no-interaction', '--no-progress', '--no-ansi'];
    const normal = spawnSync(php, ['-d', 'disable_functions=proc_open', ...install], { cwd: checkout, env: environment, encoding: 'utf8', windowsHide: true });
    assert.notEqual(normal.status, 0, 'The ordinary @php Composer script should need process support.');
    assert.match(normal.stdout + normal.stderr, /proc_open/);
    console.log('PASS reproduced ordinary Composer hook failure with proc_open disabled');
    run('Restricted install completes after the failed ordinary install', [...install, '--no-scripts']);
    run('Installed production packages satisfy real platform requirements', [phar, '--no-plugins', 'check-platform-reqs', '--no-dev', '--no-interaction', '--no-ansi']);

    for (const directory of ['storage/app/public', 'storage/app/private', 'storage/framework/cache/data', 'storage/framework/sessions', 'storage/framework/views', 'storage/logs', 'bootstrap/cache']) fs.mkdirSync(path.join(checkout, directory), { recursive: true });
    const env = `APP_NAME="Deployment integration test"
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:${crypto.randomBytes(32).toString('base64')}
APP_URL=https://yellow-cod-219708.hostingersite.com
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=1
DB_DATABASE=u123_test_only
DB_USERNAME=u123_test_only
DB_PASSWORD="test-only-not-a-real-secret"
SESSION_DRIVER=file
SESSION_SECURE_COOKIE=true
CACHE_STORE=file
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=public
MAIL_MAILER=log
`;
    fs.writeFileSync(path.join(checkout, '.env'), env);
    for (const check of ['runtime', 'hooks', 'assets', 'permissions', 'environment', 'prepare']) run(check, ['deployment/check.php', check]);
    for (const command of ['package:discover', 'config:clear', 'route:clear', 'event:clear', 'view:clear', 'config:cache', 'event:cache', 'route:cache', 'view:cache']) run(command, ['artisan', command, '--no-interaction', '--no-ansi']);
    run('Fresh Laravel bootstrap loads and verifies all production caches', ['deployment/check.php', 'verify']);
    const failedDb = run('An unreachable test database produces a real failure', ['deployment/check.php', 'connection'], 1);
    assert.match(failedDb.stderr, /Database connection failed/);
    assert.ok(!failedDb.stderr.includes('test-only-not-a-real-secret'));
    assert.equal(fs.readFileSync(path.join(checkout, '.env'), 'utf8'), env);
    assert.equal(git(['status', '--porcelain']), '');
    console.log('PASS test .env/key remain unchanged and the Git checkout remains clean');
} finally {
    const absolute = path.resolve(temporary);
    assert.ok(absolute.startsWith(path.resolve(temporaryParent) + path.sep + 'bootstrap-test-'));
    fs.rmSync(absolute, { recursive: true, force: true });
}
