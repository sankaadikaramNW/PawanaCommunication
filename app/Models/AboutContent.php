<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class AboutContent
{
    public static function getActive(): array
    {
        $row = Database::getConnection()->query('SELECT * FROM about_content WHERE is_active = 1 ORDER BY id ASC LIMIT 1')->fetch();
        if (!$row) {
            return [
                'id' => 1,
                'eyebrow' => 'About Pawana Communication',
                'heading' => 'Your Trusted Everyday Partner',
                'description' => 'Pawana Communication brings mobile technology, accessories, books, stationery and communication services together in one convenient location.',
                'mission_text' => '',
                'image_path' => 'assets/images/seed/about_store.svg',
                'highlights_json' => '[]',
                'cta_text' => 'Get to Know Us',
                'cta_url' => 'contact.php',
            ];
        }
        return $row;
    }

    public static function save(array $data): void
    {
        $pdo = Database::getConnection();
        $existing = $pdo->query('SELECT id FROM about_content ORDER BY id ASC LIMIT 1')->fetchColumn();
        if ($existing) {
            $stmt = $pdo->prepare(
                'UPDATE about_content SET
                    eyebrow = :eyebrow, heading = :heading, description = :description,
                    mission_text = :mission_text, image_path = :image_path,
                    highlights_json = :highlights_json, cta_text = :cta_text, cta_url = :cta_url
                 WHERE id = :id'
            );
            $stmt->execute([
                'id' => (int) $existing,
                'eyebrow' => $data['eyebrow'],
                'heading' => $data['heading'],
                'description' => $data['description'],
                'mission_text' => $data['mission_text'],
                'image_path' => $data['image_path'],
                'highlights_json' => $data['highlights_json'],
                'cta_text' => $data['cta_text'],
                'cta_url' => $data['cta_url'],
            ]);
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO about_content (eyebrow, heading, description, mission_text, image_path, highlights_json, cta_text, cta_url, is_active)
                 VALUES (:eyebrow, :heading, :description, :mission_text, :image_path, :highlights_json, :cta_text, :cta_url, 1)'
            );
            $stmt->execute($data);
        }
    }
}
