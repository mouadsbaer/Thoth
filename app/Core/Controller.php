<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected string $layout = 'layouts/main';
    protected array $oldInput = [];
    protected bool $oldLoaded = false;

    protected function view(string $view, array $data = [], ?string $layout = null): void
    {
        $layout = $layout ?? $this->layout;
        $viewFile = APP_PATH . '/views/' . $view . '.php';
        $layoutFile = APP_PATH . '/views/' . $layout . '.php';

        if (!file_exists($viewFile)) {
            throw new \RuntimeException('View not found: ' . $view);
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout && file_exists($layoutFile)) {
            require $layoutFile;
            return;
        }

        echo $content;
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit();
    }

    protected function csrfToken(): string
    {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function verifyCsrf(?string $token): void
    {
        $sessionToken = $_SESSION['csrf_token'] ?? '';
        if (!$token || !hash_equals($sessionToken, $token)) {
            http_response_code(419);
            throw new \RuntimeException('Invalid CSRF token');
        }
    }

    protected function flash(string $type, string $message): void
    {
        Session::flash('flash', [
            'type' => $type,
            'message' => $message,
        ]);
    }

    protected function request(): array
    {
        return $_REQUEST;
    }

    protected function old(string $key, string $default = ''): string
    {
        if (!$this->oldLoaded) {
            $this->oldInput = Session::getFlash('old', []);
            $this->oldLoaded = true;
        }

        return $this->oldInput[$key] ?? $default;
    }
}