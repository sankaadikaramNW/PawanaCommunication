<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class ProductImage
{
    public static function forProduct(int $productId): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT * FROM product_images WHERE product_id = :pid ORDER BY display_order ASC, id ASC'
        );
        $stmt->execute(['pid' => $productId]);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare('SELECT * FROM product_images WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function add(int $productId, string $imagePath, string $altText = '', int $order = 0): int
    {
        $stmt = Database::getConnection()->prepare(
            'INSERT INTO product_images (product_id, image_path, alt_text, display_order)
             VALUES (:pid, :path, :alt, :ord)'
        );
        $stmt->execute([
            'pid' => $productId,
            'path' => $imagePath,
            'alt' => $altText,
            'ord' => $order,
        ]);
        return (int) Database::getConnection()->lastInsertId();
    }

    public static function delete(int $id): void
    {
        $stmt = Database::getConnection()->prepare('DELETE FROM product_images WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
