<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Role
{
    public static function all(): array
    {
        return Database::getConnection()->query('SELECT * FROM roles ORDER BY id ASC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare('SELECT * FROM roles WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
