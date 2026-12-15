<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Admin
{
    public static function findWithRole(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT a.*, r.name AS role_name, r.slug AS role_slug
             FROM admins a
             INNER JOIN roles r ON r.id = a.role_id
             WHERE a.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findByUsernameOrEmail(string $identifier): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT a.*, r.name AS role_name, r.slug AS role_slug
             FROM admins a
             INNER JOIN roles r ON r.id = a.role_id
             WHERE a.username = :u OR a.email = :e LIMIT 1'
        );
        $clean = trim($identifier);
        $stmt->execute(['u' => $clean, 'e' => $clean]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function permissionsForRole(int $roleId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT permission_key FROM admin_role_permissions WHERE role_id = :role_id');
        $stmt->execute(['role_id' => $roleId]);
        return array_column($stmt->fetchAll(), 'permission_key');
    }

    public static function markLoggedIn(int $id): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'UPDATE admins SET failed_login_attempts = 0, locked_until = NULL, last_login_at = NOW() WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
    }

    public static function allWithRoles(): array
    {
        $pdo = Database::getConnection();
        return $pdo->query(
            'SELECT a.id, a.role_id, a.full_name, a.username, a.email, a.status, a.last_login_at, a.created_at,
                    r.name AS role_name, r.slug AS role_slug
             FROM admins a
             INNER JOIN roles r ON r.id = a.role_id
             ORDER BY a.id ASC'
        )->fetchAll();
    }

    public static function existsUsernameOrEmail(string $username, string $email, ?int $excludeId = null): bool
    {
        $pdo = Database::getConnection();
        $sql = 'SELECT COUNT(*) FROM admins WHERE (username = :u OR email = :e)';
        $params = ['u' => $username, 'e' => $email];
        if ($excludeId !== null) {
            $sql .= ' AND id != :id';
            $params['id'] = $excludeId;
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public static function create(array $data): int
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO admins (role_id, full_name, username, email, password_hash, status)
             VALUES (:role_id, :full_name, :username, :email, :password_hash, :status)'
        );
        $stmt->execute([
            'role_id' => (int) $data['role_id'],
            'full_name' => $data['full_name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'password_hash' => $data['password_hash'],
            'status' => $data['status'] ?? 'active',
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'UPDATE admins
             SET role_id = :role_id, full_name = :full_name, username = :username, email = :email, status = :status
             WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'role_id' => (int) $data['role_id'],
            'full_name' => $data['full_name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'status' => $data['status'],
        ]);
    }

    public static function updatePassword(int $id, string $hash): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE admins SET password_hash = :hash WHERE id = :id');
        $stmt->execute(['hash' => $hash, 'id' => $id]);
    }

    public static function countActiveSuperAdmins(?int $excludeId = null): int
    {
        $pdo = Database::getConnection();
        $sql = "SELECT COUNT(*) FROM admins a INNER JOIN roles r ON r.id = a.role_id
                WHERE r.slug = 'super_admin' AND a.status = 'active'";
        $params = [];
        if ($excludeId !== null) {
            $sql .= ' AND a.id != :id';
            $params['id'] = $excludeId;
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }
}
