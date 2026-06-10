<?php
/**
 * PENDULUM360 - Notification Model
 * Manages user notifications
 */

namespace App\Models;

require_once __DIR__ . '/BaseModel.php';

class Notification extends BaseModel
{
    protected string $table = 'notifications';

    public function createNotification(array $data): int
    {
        return $this->create([
            'user_id' => $data['user_id'],
            'type' => $data['type'] ?? 'system',
            'title' => $data['title'],
            'message' => $data['message'],
            'link_url' => $data['link_url'] ?? null,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function getByUser(int $userId, bool $unreadOnly = false): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = ?";
        $values = [$userId];

        if ($unreadOnly) {
            $sql .= " AND is_read = 0";
        }

        $sql .= " ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($values);
        return $stmt->fetchAll();
    }

    public function markAsRead(int $id): bool
    {
        return $this->update($id, [
            'is_read' => 1
        ]);
    }

    public function markAllAsRead(int $userId): bool
    {
        $stmt = $this->conn->prepare("
            UPDATE {$this->table} SET is_read = 1 WHERE user_id = ? AND is_read = 0
        ");
        return $stmt->execute([$userId]);
    }

    public function getUnreadCount(int $userId): int
    {
        $stmt = $this->conn->prepare("
            SELECT COUNT(*) FROM {$this->table} WHERE user_id = ? AND is_read = 0
        ");
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    }

    public function deleteOld(int $days = 30): bool
    {
        $stmt = $this->conn->prepare("
            DELETE FROM {$this->table} WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)
        ");
        return $stmt->execute([$days]);
    }
}