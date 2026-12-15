<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Banner
{
    public static function activeForPublic(): array
    {
        $today = date('Y-m-d');
        $stmt = Database::getConnection()->prepare(
            'SELECT * FROM banners
             WHERE is_active = 1
               AND (start_date IS NULL OR start_date <= :today1)
               AND (end_date IS NULL OR end_date >= :today2)
             ORDER BY display_order ASC, id ASC'
        );
        $stmt->execute(['today1' => $today, 'today2' => $today]);
        return $stmt->fetchAll();
    }

    public static function all(): array
    {
        return Database::getConnection()->query('SELECT * FROM banners ORDER BY display_order ASC, id ASC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare('SELECT * FROM banners WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::getConnection()->prepare(
            'INSERT INTO banners (badge_text, title, subtitle, description, cta_text, cta_url, desktop_image, mobile_image, theme_variant, display_order, is_active, start_date, end_date)
             VALUES (:badge_text, :title, :subtitle, :description, :cta_text, :cta_url, :desktop_image, :mobile_image, :theme_variant, :display_order, :is_active, :start_date, :end_date)'
        );
        $stmt->execute([
            'badge_text' => $data['badge_text'],
            'title' => $data['title'],
            'subtitle' => $data['subtitle'],
            'description' => $data['description'],
            'cta_text' => $data['cta_text'],
            'cta_url' => $data['cta_url'],
            'desktop_image' => $data['desktop_image'],
            'mobile_image' => $data['mobile_image'],
            'theme_variant' => $data['theme_variant'],
            'display_order' => (int) $data['display_order'],
            'is_active' => (int) $data['is_active'],
            'start_date' => $data['start_date'] ?: null,
            'end_date' => $data['end_date'] ?: null,
        ]);
        return (int) Database::getConnection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::getConnection()->prepare(
            'UPDATE banners SET
                badge_text = :badge_text, title = :title, subtitle = :subtitle, description = :description,
                cta_text = :cta_text, cta_url = :cta_url, desktop_image = :desktop_image, mobile_image = :mobile_image,
                theme_variant = :theme_variant, display_order = :display_order, is_active = :is_active,
                start_date = :start_date, end_date = :end_date
             WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'badge_text' => $data['badge_text'],
            'title' => $data['title'],
            'subtitle' => $data['subtitle'],
            'description' => $data['description'],
            'cta_text' => $data['cta_text'],
            'cta_url' => $data['cta_url'],
            'desktop_image' => $data['desktop_image'],
            'mobile_image' => $data['mobile_image'],
            'theme_variant' => $data['theme_variant'],
            'display_order' => (int) $data['display_order'],
            'is_active' => (int) $data['is_active'],
            'start_date' => $data['start_date'] ?: null,
            'end_date' => $data['end_date'] ?: null,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::getConnection()->prepare('DELETE FROM banners WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function countActive(): int
    {
        $today = date('Y-m-d');
        $stmt = Database::getConnection()->prepare(
            'SELECT COUNT(*) FROM banners
             WHERE is_active = 1
               AND (start_date IS NULL OR start_date <= :t1)
               AND (end_date IS NULL OR end_date >= :t2)'
        );
        $stmt->execute(['t1' => $today, 't2' => $today]);
        return (int) $stmt->fetchColumn();
    }
}
