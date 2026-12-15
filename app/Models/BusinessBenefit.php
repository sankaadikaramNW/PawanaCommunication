<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class BusinessBenefit
{
    public static function active(): array
    {
        return Database::getConnection()
            ->query('SELECT * FROM business_benefits WHERE is_active = 1 ORDER BY display_order ASC, id ASC')
            ->fetchAll();
    }

    public static function all(): array
    {
        return Database::getConnection()
            ->query('SELECT * FROM business_benefits ORDER BY display_order ASC, id ASC')
            ->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare('SELECT * FROM business_benefits WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::getConnection()->prepare(
            'INSERT INTO business_benefits (title, subtitle, icon_name, display_order, is_active)
             VALUES (:title, :subtitle, :icon_name, :display_order, :is_active)'
        );
        $stmt->execute([
            'title' => $data['title'],
            'subtitle' => $data['subtitle'],
            'icon_name' => $data['icon_name'],
            'display_order' => (int) $data['display_order'],
            'is_active' => (int) $data['is_active'],
        ]);
        return (int) Database::getConnection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::getConnection()->prepare(
            'UPDATE business_benefits SET title = :title, subtitle = :subtitle, icon_name = :icon_name, display_order = :display_order, is_active = :is_active WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'title' => $data['title'],
            'subtitle' => $data['subtitle'],
            'icon_name' => $data['icon_name'],
            'display_order' => (int) $data['display_order'],
            'is_active' => (int) $data['is_active'],
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::getConnection()->prepare('DELETE FROM business_benefits WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
