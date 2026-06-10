<?php
/**
 * PENDULUM360 - Comment Model
 * Handles article comments with nested replies
 */

namespace App\Models;

require_once __DIR__ . '/BaseModel.php';

class Comment extends BaseModel
{
    protected string $table = 'comments';

    public function createComment(array $data): int
    {
        return $this->create([
            'article_id' => $data['article_id'],
            'user_id' => $data['user_id'] ?? null,
            'parent_id' => $data['parent_id'] ?? null,
            'name' => $data['name'] ?? null,
            'email' => $data['email'] ?? null,
            'content' => $data['content'],
            'is_approved' => $data['is_approved'] ?? 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function getByArticle(int $articleId, bool $approvedOnly = true): array
    {
        $where = "article_id = ?";
        $values = [$articleId];

        if ($approvedOnly) {
            $where .= " AND is_approved = 1";
        }

        $stmt = $this->conn->prepare("
            SELECT c.*, 
                   u.fullname as user_name, 
                   u.avatar as user_avatar,
                   u.role as user_role
            FROM {$this->table} c
            LEFT JOIN users u ON c.user_id = u.id
            WHERE {$where} AND parent_id IS NULL
            ORDER BY c.created_at DESC
        ");
        $stmt->execute($values);
        $comments = $stmt->fetchAll();

        // Get replies for each comment
        foreach ($comments as &$comment) {
            $comment['replies'] = $this->getReplies($comment['id'], $approvedOnly);
        }

        return $comments;
    }

    public function getReplies(int $parentId, bool $approvedOnly = true): array
    {
        $where = "parent_id = ?";
        $values = [$parentId];

        if ($approvedOnly) {
            $where .= " AND is_approved = 1";
        }

        $stmt = $this->conn->prepare("
            SELECT c.*, 
                   u.fullname as user_name, 
                   u.avatar as user_avatar
            FROM {$this->table} c
            LEFT JOIN users u ON c.user_id = u.id
            WHERE {$where}
            ORDER BY c.created_at ASC
        ");
        $stmt->execute($values);
        return $stmt->fetchAll();
    }

    public function approve(int $id): bool
    {
        return $this->update($id, [
            'is_approved' => 1,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function getPending(int $page = 1, int $perPage = 20): array
    {
        $offset = ($page - 1) * $perPage;

        $stmt = $this->conn->prepare("
            SELECT c.*, 
                   a.title as article_title,
                   a.slug as article_slug,
                   u.fullname as user_name
            FROM {$this->table} c
            LEFT JOIN articles a ON c.article_id = a.id
            LEFT JOIN users u ON c.user_id = u.id
            WHERE c.is_approved = 0
            ORDER BY c.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$perPage, $offset]);
        $items = $stmt->fetchAll();

        $countStmt = $this->conn->query("SELECT COUNT(*) FROM {$this->table} WHERE is_approved = 0");
        $total = (int) $countStmt->fetchColumn();

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage)
        ];
    }

    public function incrementArticleCommentCount(int $articleId): bool
    {
        $stmt = $this->conn->prepare("
            UPDATE articles SET comments_count = comments_count + 1 WHERE id = ?
        ");
        return $stmt->execute([$articleId]);
    }
}