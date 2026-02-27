<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('CONFIG_PATH', BASE_PATH . '/config');
define('STORAGE_PATH', BASE_PATH . '/storage');

require APP_PATH . '/helpers/functions.php';

load_env(BASE_PATH . '/.env');

$GLOBALS['config'] = [
    'app' => require CONFIG_PATH . '/app.php',
    'database' => require CONFIG_PATH . '/database.php',
    'routes' => require CONFIG_PATH . '/routes.php',
];

date_default_timezone_set(config('app.timezone', 'UTC'));

if (config('app.debug', false)) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
}

register_error_handlers();

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = APP_PATH . '/';
    $len = strlen($prefix);

    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
        return;
    }

    $fileClass = $baseDir . str_replace('\\', '/', $relativeClass) . '.class.php';
    if (file_exists($fileClass)) {
        require $fileClass;
    }
});

use App\Core\Auth;
use App\Core\Router;
use App\Core\Session;

header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; script-src 'self'; img-src 'self' data:;");
Session::start();
Auth::bootstrap();

$router = new Router();
$router->dispatch();