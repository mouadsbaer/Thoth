<?php

declare(strict_types=1);

namespace App\Core;

class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $options = config('app.session', []);
        $secure = (bool) ($options['secure'] ?? false);

        session_set_cookie_params([
            'lifetime' => $options['lifetime'] ?? 1200,
            'path' => '/',
            'domain' => '',
            'secure' => $secure,
            'httponly' => (bool) ($options['httponly'] ?? true),
            'samesite' => $options['samesite'] ?? 'Lax',
        ]);

        session_start();

        self::enforceTimeout($options['lifetime'] ?? 1200);
        self::bindFingerprint();
    }

    public static function regenerate(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    public static function destroy(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return;
        }

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public static function flash(string $key, $value): void
    {
        $_SESSION['_flash'][$key] = $value;
    }

    public static function getFlash(string $key, $default = null)
    {
        if (!isset($_SESSION['_flash'][$key])) {
            return $default;
        }
        $value = $_SESSION['_flash'][$key];
        unset($_SESSION['_flash'][$key]);
        return $value;
    }

    private static function enforceTimeout(int $lifetime): void
    {
        $now = time();
        $lastActivity = $_SESSION['_last_activity'] ?? $now;
        if ($now - $lastActivity > $lifetime) {
            self::destroy();
            session_start();
        }
        $_SESSION['_last_activity'] = $now;
    }

    private static function bindFingerprint(): void
    {
        $fingerprint = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . ($_SERVER['HTTP_USER_AGENT'] ?? ''));
        if (!isset($_SESSION['_fingerprint'])) {
            $_SESSION['_fingerprint'] = $fingerprint;
            return;
        }
        if (!hash_equals($_SESSION['_fingerprint'], $fingerprint)) {
            self::destroy();
            session_start();
            $_SESSION['_fingerprint'] = $fingerprint;
        }
    }
}
