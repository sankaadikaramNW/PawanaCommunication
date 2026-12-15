<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class WebsiteSetting
{
    private static ?array $cache = null;

    public static function allAssoc(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }
        $rows = Database::getConnection()->query('SELECT setting_key, setting_value FROM website_settings')->fetchAll();
        $out = [];
        foreach ($rows as $row) {
            $out[$row['setting_key']] = $row['setting_value'];
        }
        self::$cache = $out;
        return self::$cache;
    }

    public static function get(string $key, string $default = ''): string
    {
        $all = self::allAssoc();
        return (string) ($all[$key] ?? $default);
    }

    public static function saveMany(array $pairs, string $group = 'general'): void
    {
        Database::transaction(static function (\PDO $pdo) use ($pairs, $group): void {
            $stmt = $pdo->prepare(
                'INSERT INTO website_settings (setting_key, setting_value, setting_group)
                 VALUES (:k, :v, :g)
                 ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
            );
            foreach ($pairs as $key => $value) {
                $stmt->execute([
                    'k' => $key,
                    'v' => (string) $value,
                    'g' => $group,
                ]);
            }
        });
        self::$cache = null;
    }
}
