<?php
declare(strict_types=1);

namespace App\Core;

class Bootstrap
{
    public static function init(bool $isAdmin = false): void
    {
        spl_autoload_register(static function (string $class): void {
            $prefix = 'App\\';
            if (!str_starts_with($class, $prefix)) {
                return;
            }
            $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
            $file = dirname(__DIR__) . '/' . $relative . '.php';
            if (is_file($file)) {
                require_once $file;
            }
        });

        require_once dirname(__DIR__) . '/Helpers/functions.php';

        $config = app_config();
        date_default_timezone_set($config['timezone'] ?? 'Asia/Colombo');

        if (($config['debug'] ?? false) === true) {
            error_reporting(E_ALL);
            ini_set('display_errors', '1');
        } else {
            error_reporting(E_ALL);
            ini_set('display_errors', '0');
            ini_set('log_errors', '1');
        }

        set_exception_handler(static function (\Throwable $e) use ($isAdmin): void {
            Logger::error($e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            if (!headers_sent()) {
                http_response_code(500);
            }
            if ((app_config()['debug'] ?? false) === true) {
                echo '<pre>' . Security::escape($e->getMessage() . "\n" . $e->getTraceAsString()) . '</pre>';
                exit;
            }
            if ($isAdmin) {
                echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Server Error</title></head><body style="font-family:Inter,sans-serif;padding:40px;background:#F8FAFC;color:#0F172A;"><h2>Something went wrong</h2><p>An unexpected error occurred while processing your request. Please check logs or try again.</p></body></html>';
            } else {
                echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Service Temporarily Unavailable</title></head><body style="font-family:Inter,sans-serif;padding:40px;background:#F8FAFC;color:#0F172A;"><h2>We are experiencing a temporary issue</h2><p>Please try refreshing the page in a moment.</p></body></html>';
            }
            exit;
        });

        Security::sendHeaders($isAdmin);
        Security::startSession($config);
    }
}
