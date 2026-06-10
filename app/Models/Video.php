<?php
/**
 * PENDULUM360 - Video Model
 * Manages video content and embeds
 */

namespace App\Models;

require_once __DIR__ . '/BaseModel.php';

class Video extends BaseModel
{
    protected string $table = 'videos';

    public function createVideo(array $data): int
    {
        return $this->create([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'description' => $data['description'] ?? null,
            'thumbnail_url' => $data['thumbnail_url'] ?? null,
            'video_url' => $data['video_url'], // YouTube embed, Vimeo, or direct URL
            'video_type' => $data['video_type'] ?? 'youtube', // youtube, vimeo, direct
            'duration' => $data['duration'] ?? null, // in seconds
            'category' => $data['category'] ?? 'general',
            'tags' => $data['tags'] ?? null,
            'is_featured' => $data['is_featured'] ?? 0,
            'is_live' => $data['is_live'] ?? 0,
            'status' => $data['status'] ?? 'published',
            'published_at' => $data['status'] === 'published' ? date('Y-m-d H:i:s') : null,
            'views_count' => 0,
            'likes_count' => 0,
            'comments_count' => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->conn->prepare("
            SELECT v.*, 
                   (SELECT COUNT(*) FROM video_reactions WHERE video_id = v.id AND type = 'like') as likes
            FROM {$this->table} v
            WHERE v.slug = ? AND v.status = 'published'
            LIMIT 1
        ");
        $stmt->execute([$slug]);
        return $stmt->fetch() ?: null;
    }

    public function getPublished(int $page = 1, int $perPage = 12, ?string $category = null): array
    {
        $where = "status = 'published'";
        $values = [];

        if ($category) {
            $where .= " AND category = ?";
            $values[] = $category;
        }

        $offset = ($page - 1) * $perPage;

        $stmt = $this->conn->prepare("
            SELECT * FROM {$this->table}
            WHERE {$where}
            ORDER BY is_featured DESC, published_at DESC
            LIMIT ? OFFSET ?
        ");
        
        $values[] = $perPage;
        $values[] = $offset;
        $stmt->execute($values);
        $items = $stmt->fetchAll();

        $countStmt = $this->conn->prepare("SELECT COUNT(*) FROM {$this->table} WHERE {$where}");
        $countStmt->execute(array_slice($values, 0, -2));
        $total = (int) $countStmt->fetchColumn();

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage
        ];
    }

    public function getLiveStreams(): array
    {
        $stmt = $this->conn->query("
            SELECT * FROM {$this->table}
            WHERE is_live = 1 AND status = 'published'
            ORDER BY created_at DESC
        ");
        return $stmt->fetchAll();
    }

    public function getFeatured(int $limit = 5): array
    {
        $stmt = $this->conn->prepare("
            SELECT * FROM {$this->table}
            WHERE is_featured = 1 AND status = 'published'
            ORDER BY published_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function incrementViews(int $id): bool
    {
        $stmt = $this->conn->prepare("
            UPDATE {$this->table} SET views_count = views_count + 1 WHERE id = ?
        ");
        return $stmt->execute([$id]);
    }

    public function getCategories(): array
    {
        $stmt = $this->conn->query("
            SELECT category, COUNT(*) as count 
            FROM {$this->table} 
            WHERE status = 'published'
            GROUP BY category
            ORDER BY count DESC
        ");
        return $stmt->fetchAll();
    }
}