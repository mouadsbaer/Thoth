<?php

declare(strict_types=1);

function load_env(string $path): void
{
    if (!file_exists($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        [$key, $value] = array_map('trim', explode('=', $line, 2));
        if ($key !== '' && !array_key_exists($key, $_ENV)) {
            $_ENV[$key] = trim($value, "\"'");
        }
    }
}

function config(string $key, $default = null)
{
    $segments = explode('.', $key);
    $value = $GLOBALS['config'] ?? [];

    foreach ($segments as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }
        $value = $value[$segment];
    }

    return $value;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function asset(string $path): string
{
    $base = resolve_base_url();
    return $base . '/assets/' . ltrim($path, '/');
}

function url(string $path): string
{
    $base = resolve_base_url();
    return $base . '/' . ltrim($path, '/');
}

function resolve_base_url(): string
{
    $configured = rtrim((string) config('app.base_url', ''), '/');
    if ($configured !== '') {
        return $configured;
    }

    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $base = rtrim(str_replace('/public/index.php', '', $scriptName), '/');
    return $base;
}

function register_error_handlers(): void
{
    set_error_handler(function (int $severity, string $message, string $file, int $line): bool {
        if (!(error_reporting() & $severity)) {
            return false;
        }
        log_error("PHP Error: {$message} in {$file}:{$line}");
        return true;
    });

    set_exception_handler(function (Throwable $exception): void {
        log_error('Uncaught Exception: ' . $exception->getMessage());
        http_response_code(500);
        if (config('app.debug', false)) {
            echo '<pre>' . e((string) $exception) . '</pre>';
            return;
        }
        require APP_PATH . '/views/500.php';
    });
}

function log_error(string $message): void
{
    $logFile = STORAGE_PATH . '/logs/app.log';
    $entry = '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL;
    error_log($entry, 3, $logFile);
}
