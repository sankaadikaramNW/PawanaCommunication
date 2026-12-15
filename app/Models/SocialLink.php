<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class SocialLink
{
    public static function active(): array
    {
        return Database::getConnection()
            ->query('SELECT * FROM social_links WHERE is_active = 1 ORDER BY display_order ASC, id ASC')
            ->fetchAll();
    }

    public static function all(): array
    {
        return Database::getConnection()
            ->query('SELECT * FROM social_links ORDER BY display_order ASC, id ASC')
            ->fetchAll();
    }

    public static function create(array $data): int
    {
        $stmt = Database::getConnection()->prepare(
            'INSERT INTO social_links (platform, label, url, icon_name, display_order, is_active)
             VALUES (:platform, :label, :url, :icon_name, :display_order, :is_active)'
        );
        $stmt->execute([
            'platform' => $data['platform'],
            'label' => $data['label'],
            'url' => $data['url'],
            'icon_name' => $data['icon_name'],
            'display_order' => (int) $data['display_order'],
            'is_active' => (int) $data['is_active'],
        ]);
        return (int) Database::getConnection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::getConnection()->prepare(
            'UPDATE social_links SET platform = :platform, label = :label, url = :url, icon_name = :icon_name, display_order = :display_order, is_active = :is_active WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'platform' => $data['platform'],
            'label' => $data['label'],
            'url' => $data['url'],
            'icon_name' => $data['icon_name'],
            'display_order' => (int) $data['display_order'],
            'is_active' => (int) $data['is_active'],
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::getConnection()->prepare('DELETE FROM social_links WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
