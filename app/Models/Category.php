<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Category
{
    public static function all(bool $onlyActive = false): array
    {
        $sql = 'SELECT c.*, COUNT(p.id) AS product_count
                FROM categories c
                LEFT JOIN products p ON p.category_id = c.id AND p.is_active = 1 ';
        if ($onlyActive) {
            $sql .= 'WHERE c.is_active = 1 ';
        }
        $sql .= 'GROUP BY c.id ORDER BY c.display_order ASC, c.id ASC';
        return Database::getConnection()->query($sql)->fetchAll();
    }

    public static function allForAdmin(): array
    {
        $sql = 'SELECT c.*, COUNT(p.id) AS product_count
                FROM categories c
                LEFT JOIN products p ON p.category_id = c.id
                GROUP BY c.id
                ORDER BY c.display_order ASC, c.id ASC';
        return Database::getConnection()->query($sql)->fetchAll();
    }

    public static function homeCategories(): array
    {
        $sql = 'SELECT * FROM categories
                WHERE is_active = 1 AND show_in_home = 1
                ORDER BY display_order ASC, id ASC';
        return Database::getConnection()->query($sql)->fetchAll();
    }

    public static function sidebarCategories(): array
    {
        $sql = 'SELECT * FROM categories
                WHERE is_active = 1 AND show_in_sidebar = 1
                ORDER BY display_order ASC, id ASC';
        return Database::getConnection()->query($sql)->fetchAll();
    }

    public static function groups(): array
    {
        $sql = 'SELECT DISTINCT group_name FROM categories WHERE is_active = 1 ORDER BY MIN(display_order) ASC';
        // MySQL ONLY_FULL_GROUP_BY safe query:
        $sql = 'SELECT group_name, MIN(display_order) AS ord
                FROM categories WHERE is_active = 1
                GROUP BY group_name
                ORDER BY ord ASC';
        return array_column(Database::getConnection()->query($sql)->fetchAll(), 'group_name');
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare('SELECT * FROM categories WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findBySlug(string $slug): ?array
    {
        $stmt = Database::getConnection()->prepare('SELECT * FROM categories WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function uniqueSlug(string $baseSlug, ?int $excludeId = null): string
    {
        $slug = $baseSlug;
        $counter = 1;
        $pdo = Database::getConnection();
        while (true) {
            $sql = 'SELECT COUNT(*) FROM categories WHERE slug = :slug';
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
            'INSERT INTO categories (name, slug, group_name, icon_name, image_path, description, display_order, is_active, show_in_sidebar, show_in_home)
             VALUES (:name, :slug, :group_name, :icon_name, :image_path, :description, :display_order, :is_active, :show_in_sidebar, :show_in_home)'
        );
        $stmt->execute([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'group_name' => $data['group_name'],
            'icon_name' => $data['icon_name'],
            'image_path' => $data['image_path'],
            'description' => $data['description'],
            'display_order' => (int) $data['display_order'],
            'is_active' => (int) $data['is_active'],
            'show_in_sidebar' => (int) $data['show_in_sidebar'],
            'show_in_home' => (int) $data['show_in_home'],
        ]);
        return (int) Database::getConnection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::getConnection()->prepare(
            'UPDATE categories
             SET name = :name, slug = :slug, group_name = :group_name, icon_name = :icon_name,
                 image_path = :image_path, description = :description, display_order = :display_order,
                 is_active = :is_active, show_in_sidebar = :show_in_sidebar, show_in_home = :show_in_home
             WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'slug' => $data['slug'],
            'group_name' => $data['group_name'],
            'icon_name' => $data['icon_name'],
            'image_path' => $data['image_path'],
            'description' => $data['description'],
            'display_order' => (int) $data['display_order'],
            'is_active' => (int) $data['is_active'],
            'show_in_sidebar' => (int) $data['show_in_sidebar'],
            'show_in_home' => (int) $data['show_in_home'],
        ]);
    }

    public static function productCount(int $categoryId): int
    {
        $stmt = Database::getConnection()->prepare('SELECT COUNT(*) FROM products WHERE category_id = :id');
        $stmt->execute(['id' => $categoryId]);
        return (int) $stmt->fetchColumn();
    }

    public static function delete(int $id): void
    {
        $stmt = Database::getConnection()->prepare('DELETE FROM categories WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function countTotal(): int
    {
        return (int) Database::getConnection()->query('SELECT COUNT(*) FROM categories')->fetchColumn();
    }

    public static function countActive(): int
    {
        return (int) Database::getConnection()->query('SELECT COUNT(*) FROM categories WHERE is_active = 1')->fetchColumn();
    }
}
