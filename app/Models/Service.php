<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Service
{
    public static function active(): array
    {
        return Database::getConnection()
            ->query('SELECT * FROM services WHERE is_active = 1 ORDER BY display_order ASC, id ASC')
            ->fetchAll();
    }

    public static function sidebarServices(): array
    {
        return Database::getConnection()
            ->query('SELECT * FROM services WHERE is_active = 1 AND show_in_sidebar = 1 ORDER BY display_order ASC, id ASC')
            ->fetchAll();
    }

    public static function all(): array
    {
        return Database::getConnection()
            ->query('SELECT * FROM services ORDER BY display_order ASC, id ASC')
            ->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare('SELECT * FROM services WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function uniqueSlug(string $baseSlug, ?int $excludeId = null): string
    {
        $slug = $baseSlug;
        $counter = 1;
        $pdo = Database::getConnection();
        while (true) {
            $sql = 'SELECT COUNT(*) FROM services WHERE slug = :slug';
            $params = ['slug' => $slug];
            if ($excludeId !== null) {
                $sql .= ' AND id != :id';
                $params['id'] = $excludeId;
            }
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            if ((int) $stmt->fetchColumn() === 0) {
                return $slug;
            }
            $slug = $baseSlug . '-' . (++$counter);
        }
    }

    public static function create(array $data): int
    {
        $stmt = Database::getConnection()->prepare(
            'INSERT INTO services (title, slug, description, icon_name, image_path, badge_theme, whatsapp_message, display_order, is_active, show_in_sidebar)
             VALUES (:title, :slug, :description, :icon_name, :image_path, :badge_theme, :whatsapp_message, :display_order, :is_active, :show_in_sidebar)'
        );
        $stmt->execute([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'description' => $data['description'],
            'icon_name' => $data['icon_name'],
            'image_path' => $data['image_path'],
            'badge_theme' => $data['badge_theme'],
            'whatsapp_message' => $data['whatsapp_message'],
            'display_order' => (int) $data['display_order'],
            'is_active' => (int) $data['is_active'],
            'show_in_sidebar' => (int) $data['show_in_sidebar'],
        ]);
        return (int) Database::getConnection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::getConnection()->prepare(
            'UPDATE services SET
                title = :title, slug = :slug, description = :description, icon_name = :icon_name,
                image_path = :image_path, badge_theme = :badge_theme, whatsapp_message = :whatsapp_message,
                display_order = :display_order, is_active = :is_active, show_in_sidebar = :show_in_sidebar
             WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'title' => $data['title'],
            'slug' => $data['slug'],
            'description' => $data['description'],
            'icon_name' => $data['icon_name'],
            'image_path' => $data['image_path'],
            'badge_theme' => $data['badge_theme'],
            'whatsapp_message' => $data['whatsapp_message'],
            'display_order' => (int) $data['display_order'],
            'is_active' => (int) $data['is_active'],
            'show_in_sidebar' => (int) $data['show_in_sidebar'],
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::getConnection()->prepare('DELETE FROM services WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function countTotal(): int
    {
        return (int) Database::getConnection()->query('SELECT COUNT(*) FROM services')->fetchColumn();
    }
}
