<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Security;

class ActivityLog
{
    public static function record(
        ?int $adminId,
        string $adminName,
        string $actionType,
        ?string $entityType,
        ?int $entityId,
        string $description
    ): void {
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare(
                'INSERT INTO activity_logs (admin_id, admin_name, action_type, entity_type, entity_id, description, ip_address, user_agent)
                 VALUES (:admin_id, :admin_name, :action_type, :entity_type, :entity_id, :description, :ip_address, :user_agent)'
            );
            $stmt->execute([
                'admin_id' => $adminId,
                'admin_name' => mb_substr($adminName, 0, 120),
                'action_type' => mb_substr($actionType, 0, 60),
                'entity_type' => $entityType !== null ? mb_substr($entityType, 0, 60) : null,
                'entity_id' => $entityId,
                'description' => mb_substr($description, 0, 500),
                'ip_address' => Security::clientIp(),
                'user_agent' => mb_substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
            ]);
        } catch (\Throwable $e) {
            \App\Core\Logger::error('Failed to record activity log: ' . $e->getMessage());
        }
    }

    public static function recent(int $limit = 10): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT * FROM activity_logs ORDER BY id DESC LIMIT :lim'
        );
        $stmt->bindValue(':lim', max(1, $limit), \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function paginate(int $limit, int $offset, string $actionFilter = '', string $search = ''): array
    {
        $pdo = Database::getConnection();
        $where = [];
        $params = [];

        if ($actionFilter !== '') {
            $where[] = 'action_type = :action';
            $params['action'] = $actionFilter;
        }
        if ($search !== '') {
            $where[] = '(admin_name LIKE :q1 OR description LIKE :q2)';
            $params['q1'] = '%' . $search . '%';
            $params['q2'] = '%' . $search . '%';
        }

        $whereSql = $where !== [] ? 'WHERE ' . implode(' AND ', $where) : '';

        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM activity_logs {$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $stmt = $pdo->prepare("SELECT * FROM activity_logs {$whereSql} ORDER BY id DESC LIMIT :lim OFFSET :off");
        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        $stmt->bindValue(':lim', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':off', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        return ['items' => $stmt->fetchAll(), 'total' => $total];
    }

    public static function distinctActions(): array
    {
        return Database::getConnection()
            ->query('SELECT DISTINCT action_type FROM activity_logs ORDER BY action_type ASC')
            ->fetchAll(\PDO::FETCH_COLUMN);
    }
}
