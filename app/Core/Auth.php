<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\Student;

class Auth
{
    private const MAX_ATTEMPTS = 5;
    private const ATTEMPT_WINDOW = 600;

    private static ?array $user = null;

    public static function bootstrap(): void
    {
        if (self::check()) {
            return;
        }

        $token = $_COOKIE['remember_token'] ?? null;
        if ($token) {
            $student = (new Student())->validateRememberToken($token);
            if ($student) {
                self::login($student, false);
            }
        }
    }

    public static function attempt(string $email, string $password, bool $remember = false): bool
    {
        if (self::isRateLimited()) {
            return false;
        }

        $student = (new Student())->authenticate($email, $password);
        if (!$student) {
            self::recordFailedAttempt();
            return false;
        }

        self::login($student, $remember);
        self::clearAttempts();

        return true;
    }

    public static function login(array $student, bool $remember): void
    {
        Session::regenerate();
        $_SESSION['student_id'] = $student['id'];
        $_SESSION['student_email'] = $student['email'];
        self::$user = $student;

        (new Student())->updateLastLogin((int) $student['id']);

        if ($remember) {
            $token = (new Student())->generateRememberToken((int) $student['id']);
            setcookie(
                'remember_token',
                $token,
                [
                    'expires' => time() + 60 * 60 * 24 * 30,
                    'path' => '/',
                    'secure' => config('app.session.secure', false),
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]
            );
        } else {
            (new Student())->clearRememberToken((int) $student['id']);
            setcookie('remember_token', '', time() - 3600, '/');
        }
    }

    public static function logout(): void
    {
        if (self::check()) {
            (new Student())->clearRememberToken((int) $_SESSION['student_id']);
        }

        setcookie('remember_token', '', time() - 3600, '/');
        Session::destroy();
        self::$user = null;
    }

    public static function check(): bool
    {
        return isset($_SESSION['student_id']);
    }

    public static function user(): ?array
    {
        if (self::$user) {
            return self::$user;
        }

        if (!self::check()) {
            return null;
        }

        self::$user = (new Student())->findById((int) $_SESSION['student_id']);
        return self::$user;
    }

    public static function id(): ?int
    {
        return $_SESSION['student_id'] ?? null;
    }

    private static function isRateLimited(): bool
    {
        $attempts = $_SESSION['_login_attempts']['count'] ?? 0;
        $lastAttempt = $_SESSION['_login_attempts']['last'] ?? 0;

        if ($attempts >= self::MAX_ATTEMPTS && (time() - $lastAttempt) < self::ATTEMPT_WINDOW) {
            return true;
        }

        if ((time() - $lastAttempt) >= self::ATTEMPT_WINDOW) {
            self::clearAttempts();
        }

        return false;
    }

    private static function recordFailedAttempt(): void
    {
        $attempts = $_SESSION['_login_attempts']['count'] ?? 0;
        $_SESSION['_login_attempts'] = [
            'count' => $attempts + 1,
            'last' => time(),
        ];
    }

    private static function clearAttempts(): void
    {
        unset($_SESSION['_login_attempts']);
    }
}
