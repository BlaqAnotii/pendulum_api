<?php
/**
 * PENDULUM360 - Reaction Model
 * Handles likes, bookmarks, and reactions on articles
 */

namespace App\Models;

require_once __DIR__ . '/BaseModel.php';

class Reaction extends BaseModel
{
    protected string $table = 'reactions';

    public function toggleReaction(int $articleId, int $userId, string $type): array
    {
        // Check if reaction exists
        $stmt = $this->conn->prepare("
            SELECT id FROM {$this->table} 
            WHERE article_id = ? AND user_id = ? AND type = ?
        ");
        $stmt->execute([$articleId, $userId, $type]);
        $existing = $stmt->fetch();

        if ($existing) {
            // Remove reaction
            $this->delete($existing['id']);
            $this->decrementCount($articleId, $type);
            return ['action' => 'removed', 'type' => $type];
        } else {
            // Add reaction
            $this->create([
                'article_id' => $articleId,
                'user_id' => $userId,
                'type' => $type,
                'created_at' => date('Y-m-d H:i:s')
            ]);
            $this->incrementCount($articleId, $type);
            return ['action' => 'added', 'type' => $type];
        }
    }

    public function getUserReactions(int $userId, int $articleId): array
    {
        $stmt = $this->conn->prepare("
            SELECT type FROM {$this->table} 
            WHERE user_id = ? AND article_id = ?
        ");
        $stmt->execute([$userId, $articleId]);
        return array_column($stmt->fetchAll(), 'type');
    }

    public function getReactionCounts(int $articleId): array
    {
        $stmt = $this->conn->prepare("
            SELECT type, COUNT(*) as count 
            FROM {$this->table} 
            WHERE article_id = ?
            GROUP BY type
        ");
        $stmt->execute([$articleId]);
        $results = $stmt->fetchAll();

        $counts = ['like' => 0, 'love' => 0, 'wow' => 0, 'sad' => 0, 'angry' => 0];
        foreach ($results as $row) {
            $counts[$row['type']] = (int) $row['count'];
        }

        return $counts;
    }

    public function getUserBookmarks(int $userId, int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;

        $stmt = $this->conn->prepare("
            SELECT a.*, c.name as category_name, c.slug as category_slug
            FROM {$this->table} r
            JOIN articles a ON r.article_id = a.id
            LEFT JOIN categories c ON a.category_id = c.id
            WHERE r.user_id = ? AND r.type = 'bookmark' AND a.status = 'published'
            ORDER BY r.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$userId, $perPage, $offset]);
        $items = $stmt->fetchAll();

        $countStmt = $this->conn->prepare("
            SELECT COUNT(*) FROM {$this->table} 
            WHERE user_id = ? AND type = 'bookmark'
        ");
        $countStmt->execute([$userId]);
        $total = (int) $countStmt->fetchColumn();

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage
        ];
    }

    private function incrementCount(int $articleId, string $type): void
    {
        if ($type === 'like') {
            $stmt = $this->conn->prepare("UPDATE articles SET likes_count = likes_count + 1 WHERE id = ?");
            $stmt->execute([$articleId]);
        }
    }

    private function decrementCount(int $articleId, string $type): void
    {
        if ($type === 'like') {
            $stmt = $this->conn->prepare("UPDATE articles SET likes_count = GREATEST(likes_count - 1, 0) WHERE id = ?");
            $stmt->execute([$articleId]);
        }
    }
}