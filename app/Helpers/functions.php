<?php
declare(strict_types=1);

use App\Core\Security;

function app_config(): array
{
    static $config = null;
    if ($config === null) {
        $config = require dirname(__DIR__, 2) . '/config/app.php';
    }
    return $config;
}

function e(?string $value): string
{
    return Security::escape($value);
}

function public_base_path(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }

    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $requestUriPath = str_replace('\\', '/', (string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'));
    $publicDir = str_replace('\\', '/', realpath(dirname(__DIR__, 2) . '/public') ?: '');
    $docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');

    if ($docRoot !== '' && $publicDir !== '' && str_starts_with(strtolower($publicDir), strtolower($docRoot))) {
        $rel = substr($publicDir, strlen($docRoot));
        $relClean = rtrim('/' . ltrim($rel, '/'), '/');

        // When DocumentRoot is the project root (shared hosting) and mod_rewrite
        // transparently forwards clean URLs into /public/, omit /public from generated URLs.
        if (str_ends_with(strtolower($relClean), '/public')
            && str_contains(strtolower($scriptName), '/public/')
            && !str_contains(strtolower($requestUriPath), '/public')) {
            $base = substr($relClean, 0, -strlen('/public'));
            return $base;
        }

        $base = $relClean;
        return $base;
    }

    // Fallback when running under CLI or non-standard server
    if (preg_match('#^(.*?/public)(?:/|$)#i', $scriptName, $m)) {
        $matched = rtrim($m[1], '/');
        if (!str_contains(strtolower($requestUriPath), '/public')) {
            $base = substr($matched, 0, -strlen('/public'));
            return $base;
        }
        $base = $matched;
        return $base;
    }

    $base = '';
    return $base;
}

function url(string $path = ''): string
{
    $base = public_base_path();
    $clean = ltrim($path, '/');
    if ($clean === '') {
        return $base === '' ? '/' : $base . '/';
    }
    return ($base === '' ? '' : $base) . '/' . $clean;
}

function admin_url(string $path = ''): string
{
    $clean = ltrim($path, '/');
    return $clean === '' ? url('admin/') : url('admin/' . $clean);
}

function asset_url(string $path = ''): string
{
    $clean = ltrim($path, '/');
    if (preg_match('#^https?://#i', $clean)) {
        return $clean;
    }
    return url($clean);
}

function absolute_url(string $path = ''): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? '';
    if ($host !== '') {
        return $scheme . '://' . $host . url($path);
    }
    $cfgUrl = app_config()['url'] ?? 'http://localhost:8000';
    return rtrim($cfgUrl, '/') . '/' . ltrim($path, '/');
}

function format_lkr(float|string|null $amount): string
{
    if ($amount === null || $amount === '') {
        return '';
    }
    return 'Rs. ' . number_format((float) $amount, 2, '.', ',');
}

function wa_link(string $whatsappNumber, string $message = ''): string
{
    $digits = preg_replace('/[^0-9]/', '', $whatsappNumber);
    if ($digits === '') {
        $digits = '94771234567';
    }
    $url = 'https://wa.me/' . $digits;
    if (trim($message) !== '') {
        $url .= '?text=' . rawurlencode($message);
    }
    return $url;
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/i', '-', $text) ?? '';
    $text = trim($text, '-');
    return $text !== '' ? $text : 'item-' . bin2hex(random_bytes(3));
}

function stock_label(string $status): array
{
    return match ($status) {
        'in_stock' => ['label' => 'In Stock', 'class' => 'bg-success-tint text-on-success-tint'],
        'limited' => ['label' => 'Limited Stock', 'class' => 'bg-promo-tint text-on-promo-tint'],
        'pre_order' => ['label' => 'Pre-Order', 'class' => 'bg-info-tint text-on-info-tint'],
        'out_of_stock' => ['label' => 'Out of Stock', 'class' => 'bg-surface-subtle text-secondary-text'],
        default => ['label' => 'In Stock', 'class' => 'bg-success-tint text-on-success-tint'],
    };
}

function csrf_token(): string
{
    return Security::csrfToken();
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf_request(): bool
{
    $token = $_POST['_csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return Security::verifyCsrf(is_string($token) ? $token : null);
}

function redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}

function flash(string $key, string $message): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        $_SESSION['_flash'][$key] = $message;
    }
}

function get_flash(string $key): ?string
{
    if (session_status() !== PHP_SESSION_ACTIVE || empty($_SESSION['_flash'][$key])) {
        return null;
    }
    $msg = (string) $_SESSION['_flash'][$key];
    unset($_SESSION['_flash'][$key]);
    return $msg;
}

function set_old_input(array $data): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        unset($data['password'], $data['password_confirmation'], $data['_csrf_token']);
        $_SESSION['_old'] = $data;
    }
}

function old(string $key, string $default = ''): string
{
    if (session_status() === PHP_SESSION_ACTIVE && isset($_SESSION['_old'][$key])) {
        return (string) $_SESSION['_old'][$key];
    }
    return $default;
}

function clear_old_input(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        unset($_SESSION['_old']);
    }
}

function nav_active(string $needle): bool
{
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    return str_contains($uri, $needle);
}
