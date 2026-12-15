<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Product
{
    public static function featuredForHome(int $limit = 10): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.group_name AS category_group
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE p.is_active = 1 AND c.is_active = 1 AND p.is_featured = 1
             ORDER BY p.display_order ASC, p.id DESC
             LIMIT :lim'
        );
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function activeForHomeFilter(int $limit = 40): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.group_name AS category_group
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE p.is_active = 1 AND c.is_active = 1
             ORDER BY p.is_featured DESC, p.display_order ASC, p.id DESC
             LIMIT :lim'
        );
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function searchPublic(array $filters, int $limit, int $offset): array
    {
        $pdo = Database::getConnection();
        $where = ['p.is_active = 1', 'c.is_active = 1'];
        $params = [];

        if (!empty($filters['category'])) {
            $where[] = 'c.slug = :cat_slug';
            $params['cat_slug'] = $filters['category'];
        }
        if (!empty($filters['group'])) {
            $where[] = 'c.group_name = :group_name';
            $params['group_name'] = $filters['group'];
        }
        if (!empty($filters['q'])) {
            $where[] = '(p.name LIKE :q1 OR p.brand LIKE :q2 OR p.short_description LIKE :q3 OR p.description LIKE :q4 OR c.name LIKE :q5)';
            $like = '%' . $filters['q'] . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
            $params['q4'] = $like;
            $params['q5'] = $like;
        }
        if (!empty($filters['featured'])) {
            $where[] = 'p.is_featured = 1';
        }
        if (!empty($filters['new_arrival'])) {
            $where[] = 'p.is_new_arrival = 1';
        }

        $orderSql = match ($filters['sort'] ?? 'order') {
            'price_asc' => 'p.price ASC, p.id DESC',
            'price_desc' => 'p.price DESC, p.id DESC',
            'newest' => 'p.is_new_arrival DESC, p.created_at DESC, p.id DESC',
            default => 'p.display_order ASC, p.is_featured DESC, p.id DESC',
        };

        $whereSql = implode(' AND ', $where);

        $countStmt = $pdo->prepare(
            "SELECT COUNT(*) FROM products p INNER JOIN categories c ON c.id = p.category_id WHERE {$whereSql}"
        );
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.group_name AS category_group
                FROM products p
                INNER JOIN categories c ON c.id = p.category_id
                WHERE {$whereSql}
                ORDER BY {$orderSql}
                LIMIT :lim OFFSET :off";
        $stmt = $pdo->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':off', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return ['items' => $stmt->fetchAll(), 'total' => $total];
    }

    public static function searchAdmin(array $filters, int $limit, int $offset): array
    {
        $pdo = Database::getConnection();
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['category_id'])) {
            $where[] = 'p.category_id = :category_id';
            $params['category_id'] = (int) $filters['category_id'];
        }
        if (isset($filters['status']) && $filters['status'] !== '') {
            $where[] = 'p.is_active = :is_active';
            $params['is_active'] = (int) $filters['status'];
        }
        if (!empty($filters['flag'])) {
            if ($filters['flag'] === 'featured') {
                $where[] = 'p.is_featured = 1';
            } elseif ($filters['flag'] === 'new') {
                $where[] = 'p.is_new_arrival = 1';
            }
        }
        if (!empty($filters['q'])) {
            $where[] = '(p.name LIKE :q1 OR p.brand LIKE :q2 OR c.name LIKE :q3)';
            $like = '%' . $filters['q'] . '%';
            $params['q1'] = $like;
            $params['q2'] = $like;
            $params['q3'] = $like;
        }

        $whereSql = implode(' AND ', $where);

        $countStmt = $pdo->prepare(
            "SELECT COUNT(*) FROM products p INNER JOIN categories c ON c.id = p.category_id WHERE {$whereSql}"
        );
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $stmt = $pdo->prepare(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE {$whereSql}
             ORDER BY p.display_order ASC, p.id DESC
             LIMIT :lim OFFSET :off"
        );
        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':off', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return ['items' => $stmt->fetchAll(), 'total' => $total];
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.group_name AS category_group
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE p.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findBySlugPublic(string $slug): ?array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.group_name AS category_group
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE p.slug = :slug AND p.is_active = 1 AND c.is_active = 1 LIMIT 1'
        );
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function related(int $categoryId, int $excludeProductId, int $limit = 4): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE p.category_id = :cat_id AND p.id != :exclude_id AND p.is_active = 1 AND c.is_active = 1
             ORDER BY p.is_featured DESC, p.display_order ASC, p.id DESC
             LIMIT :lim'
        );
        $stmt->bindValue(':cat_id', $categoryId, \PDO::PARAM_INT);
        $stmt->bindValue(':exclude_id', $excludeProductId, \PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function uniqueSlug(string $baseSlug, ?int $excludeId = null): string
    {
        $slug = $baseSlug;
        $counter = 1;
        $pdo = Database::getConnection();
        while (true) {
            $sql = 'SELECT COUNT(*) FROM products WHERE slug = :slug';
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
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO products (
                category_id, name, slug, brand, short_description, description, specifications,
                main_image, price, old_price, stock_status, is_active, is_featured, is_new_arrival,
                display_order, seo_title, seo_description
             ) VALUES (
                :category_id, :name, :slug, :brand, :short_description, :description, :specifications,
                :main_image, :price, :old_price, :stock_status, :is_active, :is_featured, :is_new_arrival,
                :display_order, :seo_title, :seo_description
             )'
        );
        $stmt->execute([
            'category_id' => (int) $data['category_id'],
            'name' => $data['name'],
            'slug' => $data['slug'],
            'brand' => $data['brand'],
            'short_description' => $data['short_description'],
            'description' => $data['description'],
            'specifications' => $data['specifications'],
            'main_image' => $data['main_image'],
            'price' => (float) $data['price'],
            'old_price' => $data['old_price'] !== null && $data['old_price'] !== '' ? (float) $data['old_price'] : null,
            'stock_status' => $data['stock_status'],
            'is_active' => (int) $data['is_active'],
            'is_featured' => (int) $data['is_featured'],
            'is_new_arrival' => (int) $data['is_new_arrival'],
            'display_order' => (int) $data['display_order'],
            'seo_title' => $data['seo_title'],
            'seo_description' => $data['seo_description'],
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::getConnection()->prepare(
            'UPDATE products SET
                category_id = :category_id, name = :name, slug = :slug, brand = :brand,
                short_description = :short_description, description = :description, specifications = :specifications,
                main_image = :main_image, price = :price, old_price = :old_price, stock_status = :stock_status,
                is_active = :is_active, is_featured = :is_featured, is_new_arrival = :is_new_arrival,
                display_order = :display_order, seo_title = :seo_title, seo_description = :seo_description
             WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'category_id' => (int) $data['category_id'],
            'name' => $data['name'],
            'slug' => $data['slug'],
            'brand' => $data['brand'],
            'short_description' => $data['short_description'],
            'description' => $data['description'],
            'specifications' => $data['specifications'],
            'main_image' => $data['main_image'],
            'price' => (float) $data['price'],
            'old_price' => $data['old_price'] !== null && $data['old_price'] !== '' ? (float) $data['old_price'] : null,
            'stock_status' => $data['stock_status'],
            'is_active' => (int) $data['is_active'],
            'is_featured' => (int) $data['is_featured'],
            'is_new_arrival' => (int) $data['is_new_arrival'],
            'display_order' => (int) $data['display_order'],
            'seo_title' => $data['seo_title'],
            'seo_description' => $data['seo_description'],
        ]);
    }

    public static function toggleField(int $id, string $field, int $value): void
    {
        $allowed = ['is_active', 'is_featured', 'is_new_arrival'];
        if (!in_array($field, $allowed, true)) {
            return;
        }
        $stmt = Database::getConnection()->prepare("UPDATE products SET {$field} = :val WHERE id = :id");
        $stmt->execute(['val' => $value ? 1 : 0, 'id' => $id]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::getConnection()->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function allSlugsForSitemap(): array
    {
        return Database::getConnection()->query(
            'SELECT p.slug, p.updated_at
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE p.is_active = 1 AND c.is_active = 1
             ORDER BY p.updated_at DESC'
        )->fetchAll();
    }

    public static function counts(): array
    {
        $row = Database::getConnection()->query(
            'SELECT
                COUNT(*) AS total_products,
                SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) AS active_products,
                SUM(CASE WHEN is_featured = 1 AND is_active = 1 THEN 1 ELSE 0 END) AS featured_products,
                SUM(CASE WHEN is_new_arrival = 1 AND is_active = 1 THEN 1 ELSE 0 END) AS new_arrivals
             FROM products'
        )->fetch();
        return [
            'total' => (int) ($row['total_products'] ?? 0),
            'active' => (int) ($row['active_products'] ?? 0),
            'featured' => (int) ($row['featured_products'] ?? 0),
            'new_arrivals' => (int) ($row['new_arrivals'] ?? 0),
        ];
    }

    public static function countByCategoryChart(): array
    {
        return Database::getConnection()->query(
            'SELECT c.name, COUNT(p.id) AS total
             FROM categories c
             LEFT JOIN products p ON p.category_id = c.id
             GROUP BY c.id, c.name
             ORDER BY c.display_order ASC, c.id ASC'
        )->fetchAll();
    }
}
