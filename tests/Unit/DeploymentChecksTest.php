<?php

namespace Tests\Unit;

use Deployment\{DeploymentChecks, DeploymentFailure};
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once __DIR__.'/../../deployment/DeploymentChecks.php';

class DeploymentChecksTest extends TestCase
{
    private string $directory;
    private string $root;

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir().'/vihaan-deployment-test-'.bin2hex(random_bytes(8));
        $this->root = $this->directory.'/project';
        mkdir($this->root.'/public/build/assets', 0755, true);
        file_put_contents($this->root.'/public/build/assets/app.css', 'body{color:black}');
        file_put_contents($this->root.'/public/build/assets/app.js', 'console.log("built");');
        file_put_contents($this->root.'/public/build/manifest.json', json_encode([
            'resources/css/app.css' => ['isEntry' => true, 'file' => 'assets/app.css'],
            'resources/js/app.js' => ['isEntry' => true, 'file' => 'assets/app.js'],
        ]));
    }

    protected function tearDown(): void
    {
        $this->assertStringStartsWith(sys_get_temp_dir().'/vihaan-deployment-test-', $this->directory);
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($this->directory, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($files as $file) {
            if ($file->isDir() && !$file->isLink()) rmdir($file->getPathname());
            else unlink($file->getPathname());
        }
        rmdir($this->directory);
    }

    public function test_complete_build_is_accepted_without_node_or_vendor(): void
    {
        (new DeploymentChecks($this->root))->assets();
        $this->assertDirectoryDoesNotExist($this->root.'/vendor');
    }

    #[DataProvider('brokenBuilds')]
    public function test_incomplete_or_development_builds_are_rejected(string $problem): void
    {
        if ($problem === 'missing-asset') unlink($this->root.'/public/build/assets/app.js');
        if ($problem === 'hot') file_put_contents($this->root.'/public/hot', 'http://localhost:5173');
        if ($problem === 'bad-json') file_put_contents($this->root.'/public/build/manifest.json', '{broken');
        if ($problem === 'traversal') {
            $manifest = json_decode(file_get_contents($this->root.'/public/build/manifest.json'), true);
            $manifest['resources/js/app.js']['file'] = '../secret.js';
            file_put_contents($this->root.'/public/build/manifest.json', json_encode($manifest));
        }
        $this->expectException(DeploymentFailure::class);
        (new DeploymentChecks($this->root))->assets();
    }

    public static function brokenBuilds(): array
    {
        return array_map(fn ($problem) => [$problem], ['missing-asset', 'hot', 'bad-json', 'traversal']);
    }

    private static function environmentValues(): array
    {
        return ['APP_ENV' => 'production', 'APP_DEBUG' => false, 'APP_URL' => 'https://yellow-cod-219708.hostingersite.com', 'APP_KEY' => 'base64:'.base64_encode(str_repeat('x', 32)), 'DB_CONNECTION' => 'mysql', 'DB_HOST' => '127.0.0.1', 'DB_PORT' => '3306', 'DB_DATABASE' => 'u123_vihaan', 'DB_USERNAME' => 'u123_vihaan', 'DB_PASSWORD' => 'test-only password', 'SESSION_DRIVER' => 'database', 'SESSION_SECURE_COOKIE' => true, 'CACHE_STORE' => 'file', 'QUEUE_CONNECTION' => 'sync', 'FILESYSTEM_DISK' => 'public'];
    }

    public function test_existing_production_key_is_validated_without_writing_configuration(): void
    {
        $env = self::environmentValues();
        $before = $env;
        DeploymentChecks::validateEnvironment($env);
        $this->assertSame($before, $env);
    }

    #[DataProvider('invalidEnvironmentValues')]
    public function test_unsafe_or_missing_production_configuration_is_rejected(string $name, mixed $value): void
    {
        $env = self::environmentValues();
        $env[$name] = $value;
        $this->expectException(DeploymentFailure::class);
        DeploymentChecks::validateEnvironment($env);
    }

    public static function invalidEnvironmentValues(): array
    {
        return [['APP_DEBUG', true], ['APP_DEBUG', null], ['APP_ENV', 'local'], ['APP_KEY', ''], ['APP_KEY', 'base64:not-a-key'], ['DB_PASSWORD', 'CHANGE_ME'], ['DB_USERNAME', 'root'], ['SESSION_SECURE_COOKIE', false], ['APP_URL', 'http://localhost:8001'], ['APP_URL', 'https://example.com/public'], ['DB_URL', 'mysql://override']];
    }

    public function test_new_composer_hooks_cannot_be_silently_skipped(): void
    {
        $composer = json_decode(file_get_contents(__DIR__.'/../../composer.json'), true);
        file_put_contents($this->root.'/composer.json', json_encode($composer));
        copy(__DIR__.'/../../composer.lock', $this->root.'/composer.lock');
        $checks = new DeploymentChecks($this->root);
        $checks->hooks();
        $composer['scripts']['post-install-cmd'] = ['@php required-setup.php'];
        file_put_contents($this->root.'/composer.json', json_encode($composer));
        $this->expectException(DeploymentFailure::class);
        $checks->hooks();
    }

    public function test_external_publishing_requires_authorization_and_keeps_unrelated_files(): void
    {
        mkdir($this->directory.'/public_html');
        $destination = realpath($this->directory.'/public_html');
        $root = realpath($this->root);
        $checks = new DeploymentChecks($root);
        try { $checks->publish($destination); $this->fail('Publishing must require an explicit marker.'); }
        catch (DeploymentFailure $error) { $this->assertStringContainsString('.vihaan-public-root', $error->getMessage()); }
        file_put_contents($destination.'/.vihaan-public-root', $root);
        file_put_contents($destination.'/keep.txt', 'unrelated existing file');
        file_put_contents($this->root.'/public/.htaccess', 'RewriteEngine On');
        file_put_contents($this->root.'/public/index.php', 'original front controller');
        $checks->publish($destination);
        $checks->publish($destination);
        $checks->assets($destination);
        $this->assertSame('unrelated existing file', file_get_contents($destination.'/keep.txt'));
        $this->assertStringContainsString('usePublicPath(__DIR__)', file_get_contents($destination.'/index.php'));
        $this->assertStringContainsString('Require all denied', file_get_contents($destination.'/.htaccess'));
    }

    public function test_project_inside_document_root_is_rejected(): void
    {
        $this->expectException(DeploymentFailure::class);
        (new DeploymentChecks($this->root))->publish($this->directory);
    }
}
