<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class HeroSlide
{
    public static function active(): array
    {
        return Database::getConnection()
            ->query('SELECT * FROM hero_slides WHERE is_active = 1 ORDER BY display_order ASC, id ASC')
            ->fetchAll();
    }

    public static function all(): array
    {
        return Database::getConnection()
            ->query('SELECT * FROM hero_slides ORDER BY display_order ASC, id ASC')
            ->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare('SELECT * FROM hero_slides WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::getConnection()->prepare(
            'INSERT INTO hero_slides (eyebrow, heading, highlighted_text, subtitle, description, image_path, image_alt, primary_btn_label, primary_btn_url, secondary_btn_label, secondary_btn_url, display_order, is_active)
             VALUES (:eyebrow, :heading, :highlighted_text, :subtitle, :description, :image_path, :image_alt, :primary_btn_label, :primary_btn_url, :secondary_btn_label, :secondary_btn_url, :display_order, :is_active)'
        );
        $stmt->execute([
            'eyebrow' => $data['eyebrow'],
            'heading' => $data['heading'],
            'highlighted_text' => $data['highlighted_text'] ?? null,
            'subtitle' => $data['subtitle'],
            'description' => $data['description'],
            'image_path' => $data['image_path'],
            'image_alt' => $data['image_alt'],
            'primary_btn_label' => $data['primary_btn_label'],
            'primary_btn_url' => $data['primary_btn_url'],
            'secondary_btn_label' => $data['secondary_btn_label'],
            'secondary_btn_url' => $data['secondary_btn_url'],
            'display_order' => (int) $data['display_order'],
            'is_active' => (int) $data['is_active'],
        ]);
        return (int) Database::getConnection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::getConnection()->prepare(
            'UPDATE hero_slides SET
                eyebrow = :eyebrow, heading = :heading, highlighted_text = :highlighted_text, subtitle = :subtitle, description = :description,
                image_path = :image_path, image_alt = :image_alt,
                primary_btn_label = :primary_btn_label, primary_btn_url = :primary_btn_url,
                secondary_btn_label = :secondary_btn_label, secondary_btn_url = :secondary_btn_url,
                display_order = :display_order, is_active = :is_active
             WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'eyebrow' => $data['eyebrow'],
            'heading' => $data['heading'],
            'highlighted_text' => $data['highlighted_text'] ?? null,
            'subtitle' => $data['subtitle'],
            'description' => $data['description'],
            'image_path' => $data['image_path'],
            'image_alt' => $data['image_alt'],
            'primary_btn_label' => $data['primary_btn_label'],
            'primary_btn_url' => $data['primary_btn_url'],
            'secondary_btn_label' => $data['secondary_btn_label'],
            'secondary_btn_url' => $data['secondary_btn_url'],
            'display_order' => (int) $data['display_order'],
            'is_active' => (int) $data['is_active'],
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::getConnection()->prepare('DELETE FROM hero_slides WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
