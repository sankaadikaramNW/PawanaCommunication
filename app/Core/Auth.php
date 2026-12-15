<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\ActivityLog;
use App\Models\Admin;

class Auth
{
    public static function check(): bool
    {
        if (empty($_SESSION['admin_id'])) {
            return false;
        }
        $lifetime = (int) (app_config()['session']['lifetime'] ?? 1800);
        $lastActive = (int) ($_SESSION['admin_last_activity'] ?? 0);
        if ($lastActive > 0 && (time() - $lastActive) > $lifetime) {
            self::logout(false);
            return false;
        }
        $_SESSION['admin_last_activity'] = time();
        return true;
    }

    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }
        static $cached = null;
        if ($cached !== null && (int) $cached['id'] === (int) $_SESSION['admin_id']) {
            return $cached;
        }
        $admin = Admin::findWithRole((int) $_SESSION['admin_id']);
        if (!$admin || $admin['status'] !== 'active') {
            self::logout(false);
            return null;
        }
        $cached = $admin;
        return $cached;
    }

    public static function hasPermission(string $permission): bool
    {
        $user = self::user();
        if (!$user) {
            return false;
        }
        if ($user['role_slug'] === 'super_admin') {
            return true;
        }
        $perms = $_SESSION['admin_permissions'] ?? null;
        if (!is_array($perms)) {
            $perms = Admin::permissionsForRole((int) $user['role_id']);
            $_SESSION['admin_permissions'] = $perms;
        }
        return in_array($permission, $perms, true);
    }

    public static function requireAuth(string $loginUrl): array
    {
        if (!self::check() || !($user = self::user())) {
            flash('error', 'Please sign in to access the administration panel.');
            redirect($loginUrl);
        }
        return $user;
    }

    public static function requirePermission(string $permission, string $fallbackUrl): void
    {
        if (!self::hasPermission($permission)) {
            flash('error', 'Access denied. Your role does not have permission for this module.');
            redirect($fallbackUrl);
        }
    }

    public static function isThrottled(string $identifier, string $ip): array
    {
        $cfg = app_config()['security'] ?? [];
        $maxAttempts = (int) ($cfg['login_max_attempts'] ?? 5);
        $windowSec = (int) ($cfg['login_lockout_seconds'] ?? 900);

        $pdo = Database::getConnection();
        $cutoff = date('Y-m-d H:i:s', time() - $windowSec);

        // Clean old attempts opportunistically
        $cleanup = $pdo->prepare('DELETE FROM login_attempts WHERE attempted_at < :cutoff');
        $cleanup->execute(['cutoff' => $cutoff]);

        $stmt = $pdo->prepare(
            'SELECT COUNT(*) AS cnt, MAX(attempted_at) AS last_at
             FROM login_attempts
             WHERE (identifier = :identifier OR ip_address = :ip) AND attempted_at >= :cutoff'
        );
        $stmt->execute([
            'identifier' => strtolower(trim($identifier)),
            'ip' => $ip,
            'cutoff' => $cutoff,
        ]);
        $row = $stmt->fetch();
        $count = (int) ($row['cnt'] ?? 0);

        if ($count >= $maxAttempts) {
            $lastTs = strtotime((string) ($row['last_at'] ?? 'now'));
            $remaining = max(1, ($lastTs + $windowSec) - time());
            return ['throttled' => true, 'remaining_seconds' => $remaining];
        }

        return ['throttled' => false, 'remaining_seconds' => 0];
    }

    public static function recordFailedAttempt(string $identifier, string $ip): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO login_attempts (identifier, ip_address, attempted_at) VALUES (:identifier, :ip, NOW())'
        );
        $stmt->execute([
            'identifier' => strtolower(trim($identifier)),
            'ip' => $ip,
        ]);
    }

    public static function clearAttempts(string $identifier, string $ip): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'DELETE FROM login_attempts WHERE identifier = :identifier OR ip_address = :ip'
        );
        $stmt->execute([
            'identifier' => strtolower(trim($identifier)),
            'ip' => $ip,
        ]);
    }

    public static function attempt(string $identifier, string $password): array
    {
        $ip = Security::clientIp();
        $throttle = self::isThrottled($identifier, $ip);
        if ($throttle['throttled']) {
            $mins = (int) ceil($throttle['remaining_seconds'] / 60);
            return [
                'ok' => false,
                'message' => "Too many failed login attempts. Please wait {$mins} minute(s) before trying again.",
            ];
        }

        $admin = Admin::findByUsernameOrEmail($identifier);
        if (!$admin || !password_verify($password, $admin['password_hash'])) {
            self::recordFailedAttempt($identifier, $ip);
            return [
                'ok' => false,
                'message' => 'Invalid username/email or password.',
            ];
        }

        if ($admin['status'] !== 'active') {
            return [
                'ok' => false,
                'message' => 'This administrator account is currently inactive. Contact a Super Admin.',
            ];
        }

        // Rehash if algorithm cost upgraded
        if (password_needs_rehash($admin['password_hash'], PASSWORD_DEFAULT)) {
            Admin::updatePassword((int) $admin['id'], password_hash($password, PASSWORD_DEFAULT));
        }

        self::clearAttempts($identifier, $ip);
        Admin::markLoggedIn((int) $admin['id']);

        session_regenerate_id(true);
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['admin_role_id'] = (int) $admin['role_id'];
        $_SESSION['admin_permissions'] = Admin::permissionsForRole((int) $admin['role_id']);
        $_SESSION['admin_last_activity'] = time();

        ActivityLog::record(
            (int) $admin['id'],
            $admin['full_name'],
            'login',
            'admin',
            (int) $admin['id'],
            'Administrator signed in successfully.'
        );

        return ['ok' => true, 'admin' => $admin];
    }

    public static function logout(bool $logActivity = true): void
    {
        if ($logActivity && !empty($_SESSION['admin_id'])) {
            $admin = Admin::findWithRole((int) $_SESSION['admin_id']);
            if ($admin) {
                ActivityLog::record(
                    (int) $admin['id'],
                    $admin['full_name'],
                    'logout',
                    'admin',
                    (int) $admin['id'],
                    'Administrator signed out.'
                );
            }
        }

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }
}
