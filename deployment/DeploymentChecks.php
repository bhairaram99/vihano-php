<?php

declare(strict_types=1);

namespace Deployment;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;

final class DeploymentFailure extends \RuntimeException {}

final class DeploymentChecks
{
    public function __construct(private readonly string $root) {}

    private function require(bool $condition, string $message, int $code = 1): void
    {
        if (!$condition) throw new DeploymentFailure($message, $code);
    }

    private function json(string $path): array
    {
        $this->require(is_readable($path) || (file_exists($path) && is_file($path) && @file_get_contents($path) !== false), "Missing readable file: $path");
        $value = json_decode(file_get_contents($path), true);
        $this->require(is_array($value) && json_last_error() === JSON_ERROR_NONE, "Invalid JSON: $path");
        return $value;
    }

    public function runtime(): void
    {
        $this->require(PHP_VERSION_ID >= 80200 && PHP_VERSION_ID < 90000, 'PHP 8.2+ (below 9.0) is required. Select the correct CLI PHP binary.');
        foreach (['ctype', 'curl', 'dom', 'fileinfo', 'filter', 'hash', 'mbstring', 'openssl', 'pcre', 'PDO', 'pdo_mysql', 'session', 'tokenizer', 'xml'] as $extension) {
            $this->require(extension_loaded($extension), "Enable the $extension extension in the CLI PHP configuration.");
        }
        $composer = $this->json($this->root.'/composer.json');
        $this->require(isset($composer['require']['laravel/framework']), 'This is not the expected Laravel project.');
        echo 'PHP '.PHP_VERSION.'; CLI configuration: '.(php_ini_loaded_file() ?: '(none)').PHP_EOL;
        if (!function_exists('proc_open')) {
            $this->require(class_exists(\ZipArchive::class), 'proc_open is disabled: enable PHP zip/ZipArchive so Composer can extract dist archives without external unzip.');
            echo 'proc_open unavailable: using Composer --no-scripts --no-plugins and direct PHP/Artisan bootstrap steps.'.PHP_EOL;
        }
    }

    public function hooks(): void
    {
        $composer = $this->json($this->root.'/composer.json');
        $scripts = $composer['scripts'] ?? [];
        $expected = ['Illuminate\\Foundation\\ComposerScripts::postAutoloadDump', '@php artisan package:discover --ansi'];
        $this->require(($scripts['post-autoload-dump'] ?? []) === $expected, 'Composer post-autoload-dump changed. Review and implement every required hook in deploy.sh before using --no-scripts.');
        foreach (['pre-install-cmd', 'post-install-cmd', 'pre-autoload-dump', 'pre-package-install', 'post-package-install', 'pre-package-update', 'post-package-update', 'post-package-uninstall'] as $event) {
            $this->require(empty($scripts[$event]), "Unsupported Composer $event hook. Review the deployment procedure; it must not silently skip this hook.");
        }
        $this->require(($scripts['pre-package-uninstall'] ?? []) === ['Illuminate\\Foundation\\ComposerScripts::prePackageUninstall'], 'Review the changed pre-package-uninstall hook. The locked Laravel hook is a no-op in no-dev mode.');
        $this->require(($composer['config']['vendor-dir'] ?? 'vendor') === 'vendor', 'Custom Composer vendor-dir requires deployment review.');
        $lock = $this->json($this->root.'/composer.lock');
        foreach ($lock['packages'] ?? [] as $package) {
            if ($package['name'] === 'laravel/framework') $this->require(($package['source']['reference'] ?? '') === '4a4554f4d81f4095c8ff1911ec8a58144b0ed71b', 'Laravel was upgraded. Review its Composer callbacks before relying on the current manual bootstrap equivalent.');
            $this->require(($package['type'] ?? '') !== 'composer-plugin', 'A production Composer plugin was added. Review its installation requirements before disabling plugins.');
            $this->require(($package['dist']['type'] ?? '') === 'zip', 'A production package no longer provides a ZIP dist archive. Review installation on the restricted host.');
        }
    }

    public function assets(?string $public = null): void
    {
        $public ??= $this->root.'/public';
        $this->require(!file_exists($public.'/hot') && !is_link($public.'/hot'), 'public/hot exists. Stop the Vite development server and remove that development marker on production.');
        $build = realpath($public.'/build');
        $this->require($build !== false, 'public/build is missing. Run npm ci and npm run build locally, commit public/build, and pull the release. Node is not needed on this server.');
        $manifest = $this->json($build.'/manifest.json');
        foreach (['resources/css/app.css', 'resources/js/app.js'] as $entry) {
            $this->require(!empty($manifest[$entry]['isEntry']) && !empty($manifest[$entry]['file']), "Vite manifest has no entry for $entry. Rebuild and commit the complete build.");
        }
        foreach ($manifest as $entry) {
            $this->require(is_array($entry) && is_string($entry['file'] ?? null), 'Malformed Vite manifest entry.');
            foreach (array_merge([$entry['file']], $entry['css'] ?? [], $entry['assets'] ?? []) as $relative) {
                $this->require(is_string($relative) && !str_contains($relative, '\\') && !str_starts_with($relative, '/') && !in_array('..', explode('/', $relative), true), 'Vite asset path must stay inside public/build.');
                $file = realpath($build.'/'.$relative);
                $this->require($file !== false && str_starts_with($file, $build.DIRECTORY_SEPARATOR) && is_file($file) && (is_readable($file) || @filesize($file) > 0) && filesize($file) > 0, "Missing or empty Vite asset: $relative. Commit all files generated by npm run build.");
            }
            foreach (array_merge($entry['imports'] ?? [], $entry['dynamicImports'] ?? []) as $import) {
                $this->require(isset($manifest[$import]), "Missing imported Vite manifest entry: $import");
            }
        }
    }

    public function permissions(): void
    {
        foreach (['storage/app/public', 'storage/app/private', 'storage/framework', 'storage/framework/cache/data', 'storage/framework/sessions', 'storage/framework/views', 'storage/logs', 'bootstrap/cache'] as $relative) {
            $path = $this->root.'/'.$relative;
            $this->require(is_dir($path) && is_writable($path), "PHP cannot write $relative. Fix ownership and owner/group write permissions for the SSH and web PHP users; do not use chmod 777.");
            $probe = $path.'/.deploy-check-'.bin2hex(random_bytes(6));
            $this->require(@file_put_contents($probe, 'ok') !== false, "Cannot create files in $relative. Check permissions, quotas, and free disk space.");
            $this->require(unlink($probe), "Cannot remove the permission probe in $relative.");
        }
        $log = $this->root.'/storage/logs/laravel.log';
        $this->require(!file_exists($log) || is_writable($log), 'The existing Laravel log is not writable. Fix its owner/group permissions.');
    }

    public static function validateEnvironment(array $env): void
    {
        $check = new self('');
        foreach (['APP_ENV', 'APP_KEY', 'APP_URL', 'DB_CONNECTION', 'DB_HOST', 'DB_PORT', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD', 'SESSION_DRIVER', 'CACHE_STORE', 'QUEUE_CONNECTION', 'FILESYSTEM_DISK'] as $key) {
            $value = $env[$key] ?? null;
            $check->require(is_string($value) && trim($value) !== '' && !preg_match('/^(CHANGE_ME|your_.*)$/i', $value), "Set a real production $key value. Configuration values are never printed or overwritten.");
        }
        $check->require($env['APP_ENV'] === 'production', 'APP_ENV must be production.');
        $check->require(isset($env['APP_DEBUG']) && filter_var($env['APP_DEBUG'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) === false, 'APP_DEBUG must explicitly be false.');
        $check->require(filter_var($env['SESSION_SECURE_COOKIE'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) === true, 'Set SESSION_SECURE_COOKIE=true for this HTTPS site.');
        $url = parse_url($env['APP_URL']);
        $check->require(filter_var($env['APP_URL'], FILTER_VALIDATE_URL) !== false && is_array($url) && ($url['scheme'] ?? '') === 'https' && !empty($url['host']) && !in_array($url['host'], ['localhost', '127.0.0.1', '::1'], true) && empty($url['user']) && empty($url['pass']) && empty($url['query']) && empty($url['fragment']) && in_array($url['path'] ?? '', ['', '/'], true), 'APP_URL must be the HTTPS domain origin, without /public or a project subdirectory.');
        $key = str_starts_with($env['APP_KEY'], 'base64:') ? base64_decode(substr($env['APP_KEY'], 7), true) : $env['APP_KEY'];
        $check->require(is_string($key) && strlen($key) === 32, 'APP_KEY must be a valid existing AES-256 key. For a NEW installation only, generate and save one as documented; deploy.sh never regenerates keys.');
        $check->require(in_array($env['DB_CONNECTION'], ['mysql', 'mariadb'], true) && $env['DB_USERNAME'] !== 'root', 'Configure the Hostinger MySQL/MariaDB database and account, not the local root account.');
        $check->require(ctype_digit($env['DB_PORT']) && (int) $env['DB_PORT'] > 0 && (int) $env['DB_PORT'] <= 65535, 'DB_PORT must be a valid TCP port.');
        foreach (['APP_CONFIG_CACHE', 'APP_PACKAGES_CACHE', 'APP_SERVICES_CACHE', 'APP_ROUTES_CACHE', 'APP_EVENTS_CACHE', 'DB_URL'] as $override) {
            $check->require(empty($env[$override]), "Remove the $override override or adapt deployment checks to that custom configuration.");
        }
    }

    public function environment(): void
    {
        $this->require(is_readable($this->root.'/.env'), 'Missing readable production .env.');
        // Use Laravel's dotenv repository so process-level overrides are validated too.
        \Dotenv\Dotenv::create(\Illuminate\Support\Env::getRepository(), $this->root)->load();
        $names = ['APP_ENV', 'APP_DEBUG', 'APP_KEY', 'APP_URL', 'DB_CONNECTION', 'DB_HOST', 'DB_PORT', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD', 'SESSION_DRIVER', 'SESSION_SECURE_COOKIE', 'CACHE_STORE', 'QUEUE_CONNECTION', 'FILESYSTEM_DISK', 'APP_CONFIG_CACHE', 'APP_PACKAGES_CACHE', 'APP_SERVICES_CACHE', 'APP_ROUTES_CACHE', 'APP_EVENTS_CACHE', 'DB_URL'];
        $env = [];
        foreach ($names as $name) $env[$name] = \Illuminate\Support\Env::get($name);
        self::validateEnvironment($env);
    }

    public function prepare(): void
    {
        $this->environment();
        // Equivalent to ComposerScripts::clearCompiled in locked Laravel 12.70:
        // delete config/services/packages caches before trying to bootstrap old providers.
        $app = new Application($this->root);
        foreach ([$app->getCachedConfigPath(), $app->getCachedServicesPath(), $app->getCachedPackagesPath()] as $path) {
            $this->require(!is_link($path), 'A bootstrap cache is a symlink; review it manually.');
            if (file_exists($path)) $this->require(unlink($path), 'Cannot clear an obsolete bootstrap cache. Fix bootstrap/cache ownership and permissions.');
        }
    }

    private function application(): Application
    {
        $this->environment();
        $app = require $this->root.'/bootstrap/app.php';
        $app->make(Kernel::class)->bootstrap();
        $this->require($app->environment('production') && $app['config']->get('app.debug') === false, 'Effective Laravel configuration is not production/debug=false. Check cached configuration and process overrides.');
        $app->make('encrypter');
        return $app;
    }

    public function database(bool $schema = true): void
    {
        $app = $this->application();
        try { $connection = $app['db']->connection(); $connection->select('SELECT 1'); }
        catch (\Throwable) { throw new DeploymentFailure('Database connection failed. Check DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD and account privileges in hPanel.'); }
        if (!$schema) return;
        $migrator = $app['migrator'];
        $repository = $migrator->getRepository();
        $this->require($repository->repositoryExists(), 'The migrations table is missing. Import the approved database or explicitly enable reviewed migrations with a confirmed backup.');
        $pending = array_diff(array_keys($migrator->getMigrationFiles([$this->root.'/database/migrations'])), $repository->getRan());
        $this->require($pending === [], 'Pending migrations remain. Review them, back up the database, then opt in using DEPLOY_RUN_MIGRATIONS=1 DEPLOY_BACKUP_CONFIRMED=1.');
        $tables = ['users', 'pages', 'page_sections', 'page_revisions', 'seo_metas', 'media_files', 'navigation_menus', 'navigation_menu_items', 'site_settings', 'redirect_rules', 'inquiries', 'audit_logs'];
        if ($app['config']->get('session.driver') === 'database') $tables[] = 'sessions';
        if ($app['config']->get('cache.default') === 'database') array_push($tables, 'cache', 'cache_locks');
        if ($app['config']->get('queue.default') === 'database') array_push($tables, 'jobs', 'failed_jobs');
        foreach ($tables as $table) $this->require($connection->getSchemaBuilder()->hasTable($table), "Missing required table: $table. Repair/import the schema before deployment can succeed.");
        $this->require($connection->table('pages')->where('slug', 'home')->where('status', 'published')->exists(), 'CMS homepage data is missing. Import the approved CMS database or perform reviewed first-install initialization; deployment never runs seeders.');
        $this->require($connection->table('users')->where('is_active', true)->whereIn('role', ['super_admin', 'admin'])->exists(), 'No active CMS administrator exists. Import the approved accounts or initialize a new installation manually.');
    }

    public function needsSeeding(): void
    {
        $app = $this->application();
        try {
            $connection = $app['db']->connection();
            $hasHome = $connection->table('pages')->where('slug', 'home')->where('status', 'published')->exists();
            $hasAdmin = $connection->table('users')->where('is_active', true)->whereIn('role', ['super_admin', 'admin'])->exists();
            if (!$hasHome || !$hasAdmin) {
                echo '1';
                return;
            }
            echo '0';
        } catch (\Throwable) {
            echo '0';
        }
    }

    public function storage(string $public): void
    {
        $link = $public.'/storage';
        if (!is_link($link)) {
            $this->require(!file_exists($link), 'public/storage is a real file or directory. Preserve its uploads and resolve this conflict manually; it will not be deleted.');
            throw new DeploymentFailure('Storage link is absent; creating it with the SSH ln command.', 10);
        }
        $target = realpath($this->root.'/storage/app/public');
        $this->require($target !== false && realpath($link) === $target, 'public/storage is broken or points to a different target. Resolve the existing link manually.');
    }

    public function verify(): void
    {
        $app = $this->application();
        foreach ([$app->getCachedConfigPath(), $app->getCachedEventsPath(), $app->getCachedPackagesPath(), $app->getCachedServicesPath()] as $path) {
            $this->require(is_file($path) && is_readable($path) && is_array(require $path), 'Laravel bootstrap cache was not generated correctly: '.basename($path));
        }
        // A route cache calls setCompiledRoutes; unlike other bootstrap caches,
        // it does not return an array. The fresh application above loads it.
        $this->require($app->routesAreCached() && is_readable($app->getCachedRoutesPath()) && $app['router']->getRoutes()->count() > 0, 'The cached routes were not generated or could not be loaded.');
        $this->require(count(glob($app['config']->get('view.compiled').'/*.php')) > 0, 'Compiled Blade views are missing.');
        $this->assets();
    }

    public function publish(string $destination): void
    {
        $target = realpath($destination);
        $root = realpath($this->root);
        $this->require($target !== false && $root !== false && $target !== $root && !str_starts_with($root.DIRECTORY_SEPARATOR, $target.DIRECTORY_SEPARATOR) && !str_starts_with($target.DIRECTORY_SEPARATOR, $root.DIRECTORY_SEPARATOR), 'External document root must exist outside the project, and must not contain the project. Move the checkout outside public_html first.');
        $this->require(!is_link($destination) && is_writable($target), 'External document root must be a writable real directory.');
        $marker = $target.'/.vihaan-public-root';
        $this->require(is_file($marker) && trim(file_get_contents($marker)) === $root, 'External publishing requires .vihaan-public-root containing the absolute project path. See the guide before authorizing this directory.');
        foreach (['.env', '.git', 'artisan', 'composer.json', 'vendor', 'app', 'bootstrap', 'config', 'database', 'resources', 'routes'] as $private) {
            $this->require(!file_exists($target.'/'.$private), 'External document root contains private application files. Back up and relocate them before publishing public files.');
        }
        $this->assets();
        $source = $root.'/public';
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($source, \FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            $relative = substr($file->getPathname(), strlen($source) + 1);
            if (in_array(explode(DIRECTORY_SEPARATOR, $relative)[0], ['storage', 'hot'], true) || $relative === 'index.php') continue;
            $this->require(!$file->isLink(), 'A public source file is a symlink; review it before external publishing.');
            $this->writePublicFile($target, $relative, file_get_contents($file->getPathname()));
        }
        $appPath = var_export($root, true);
        $index = "<?php\nuse Illuminate\\Http\\Request;\ndefine('LARAVEL_START', microtime(true));\n\$root = $appPath;\nif (file_exists(\$maintenance = \$root.'/storage/framework/maintenance.php')) require \$maintenance;\nrequire \$root.'/vendor/autoload.php';\n\$app = require \$root.'/bootstrap/app.php';\n\$app->usePublicPath(__DIR__);\n\$app->handleRequest(Request::capture());\n";
        $this->writePublicFile($target, 'index.php', $index);
        $htaccess = file_get_contents($source.'/.htaccess')."\n<Files \".vihaan-public-root\">\n    Require all denied\n</Files>\n";
        $this->writePublicFile($target, '.htaccess', $htaccess);
        $this->assets($target);
    }

    private function writePublicFile(string $root, string $relative, string $content): void
    {
        $path = $root.'/'.$relative;
        $parent = dirname($path);
        // Check every existing ancestor before mkdir/copy to avoid following a
        // pre-existing destination symlink out of the approved document root.
        for ($directory = $parent; $directory !== $root; $directory = dirname($directory)) {
            $this->require(!is_link($directory), 'External public directory contains a symlink conflict. Resolve it manually.');
        }
        $this->require(!is_link($path), 'External public file is a symlink conflict. Resolve it manually.');
        if (!is_dir($parent)) $this->require(mkdir($parent, 0755, true), 'Cannot create an external public directory. Check ownership and quota.');
        if (is_file($path) && hash_file('sha256', $path) === hash('sha256', $content)) return;
        $temporary = $parent.'/.deploy-'.bin2hex(random_bytes(6));
        $this->require(file_put_contents($temporary, $content) !== false, 'Cannot write an external public file. Check permissions and free space.');
        if (!rename($temporary, $path)) { unlink($temporary); throw new DeploymentFailure('Cannot replace an external public file. Check permissions.'); }
    }
}
