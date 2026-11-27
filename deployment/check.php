<?php

declare(strict_types=1);

// This is an SSH/CLI tool, never a web-accessible setup endpoint.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

require __DIR__.'/DeploymentChecks.php';

use Deployment\{DeploymentChecks, DeploymentFailure};

$root = dirname(__DIR__);
$mode = $argv[1] ?? '';
$checks = new DeploymentChecks($root);

try {
    if (in_array($mode, ['environment', 'prepare', 'connection', 'database', 'verify', 'needs-seeding'], true)) {
        if (!is_readable($root.'/vendor/autoload.php') && !is_file($root.'/vendor/autoload.php')) throw new DeploymentFailure('vendor/autoload.php is missing. Composer installation must complete successfully first.');
        require $root.'/vendor/autoload.php';
    }
    match ($mode) {
        'runtime' => $checks->runtime(),
        'hooks' => $checks->hooks(),
        'assets' => $checks->assets(),
        'permissions' => $checks->permissions(),
        'environment' => $checks->environment(),
        'prepare' => $checks->prepare(),
        'connection' => $checks->database(false),
        'database' => $checks->database(),
        'needs-seeding' => $checks->needsSeeding(),
        'storage' => $checks->storage($argv[2] ?? $root.'/public'),
        'verify' => $checks->verify(),
        'publish' => $checks->publish($argv[2] ?? ''),
        default => throw new DeploymentFailure('Unknown deployment check.'),
    };
} catch (DeploymentFailure $error) {
    fwrite(STDERR, '[CHECK] '.$error->getMessage().PHP_EOL);
    exit($error->getCode() ?: 1);
} catch (Throwable $error) {
    // Dotenv / connection exceptions may contain configuration values. Do not
    // dump those values or a production exception trace into a deployment log.
    fwrite(STDERR, '[CHECK] '.$mode.' failed ('.$error::class.'). Check PHP configuration, .env syntax, dependencies, permissions, and storage/logs. See HOSTINGER_DEPLOYMENT.md.'.PHP_EOL);
    exit(1);
}
