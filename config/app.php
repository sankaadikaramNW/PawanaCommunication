<?php
declare(strict_types=1);

/**
 * Application Configuration Loader
 */
require_once dirname(__DIR__) . '/app/Core/Env.php';
\App\Core\Env::load(dirname(__DIR__) . '/.env');

return [
    'name' => \App\Core\Env::get('APP_NAME', 'Pawana Communication'),
    'env' => \App\Core\Env::get('APP_ENV', 'production'),
    'debug' => filter_var(\App\Core\Env::get('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOLEAN),
    'url' => rtrim((string) \App\Core\Env::get('APP_URL', ''), '/'),
    'timezone' => \App\Core\Env::get('APP_TIMEZONE', 'Asia/Colombo'),
    'session' => [
        'name' => \App\Core\Env::get('SESSION_NAME', 'pawana_admin_sid'),
        'lifetime' => (int) \App\Core\Env::get('SESSION_LIFETIME', '1800'),
        'secure' => filter_var(\App\Core\Env::get('SESSION_SECURE', 'false'), FILTER_VALIDATE_BOOLEAN),
    ],
    'security' => [
        'login_max_attempts' => (int) \App\Core\Env::get('LOGIN_MAX_ATTEMPTS', '5'),
        'login_lockout_seconds' => (int) \App\Core\Env::get('LOGIN_LOCKOUT_SECONDS', '900'),
    ],
    'uploads' => [
        'max_bytes' => (int) \App\Core\Env::get('MAX_UPLOAD_BYTES', '5242880'),
        'allowed_mimes' => [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ],
    ],
];
