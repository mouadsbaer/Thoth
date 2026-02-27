<?php

return [
    'name' => $_ENV['APP_NAME'] ?? 'Thoth LMS',
    'env' => $_ENV['APP_ENV'] ?? 'local',
    'debug' => ($_ENV['APP_DEBUG'] ?? 'true') === 'true',
    'base_url' => $_ENV['APP_URL'] ?? '',
    'timezone' => $_ENV['APP_TIMEZONE'] ?? 'UTC',
    'session' => [
        'lifetime' => (int) ($_ENV['SESSION_LIFETIME'] ?? 1200),
        'secure' => ($_ENV['SESSION_SECURE'] ?? 'false') === 'true',
        'httponly' => true,
        'samesite' => 'Lax',
    ],
];
