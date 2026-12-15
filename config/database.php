<?php
declare(strict_types=1);

/**
 * Database Configuration
 */
require_once dirname(__DIR__) . '/app/Core/Env.php';
\App\Core\Env::load(dirname(__DIR__) . '/.env');

return [
    'connection' => \App\Core\Env::get('DB_CONNECTION', 'mysql'),
    'host' => \App\Core\Env::get('DB_HOST', '127.0.0.1'),
    'port' => \App\Core\Env::get('DB_PORT', '3306'),
    'database' => \App\Core\Env::get('DB_DATABASE', 'pawana_communication'),
    'username' => \App\Core\Env::get('DB_USERNAME', 'root'),
    'password' => \App\Core\Env::get('DB_PASSWORD', ''),
    'charset' => \App\Core\Env::get('DB_CHARSET', 'utf8mb4'),
];
