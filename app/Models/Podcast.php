<?php
/**
 * PENDULUM360 - Podcast Model
 * Manages podcast episodes and series
 */

namespace App\Models;

require_once __DIR__ . '/BaseModel.php';

class Podcast extends BaseModel
{
    protected string $table = 'podcasts';

    public function createPodcast(array $data): int
    {
        return $this->create([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'description' => $data['description'] ?? null,
            'cover_image' => $data['cover_image'] ?? null,
            'audio_url' => $data['audio_url'],
            'duration' => $data['duration'] ?? null, // in seconds
            'file_size' => $data['file_size'] ?? null,
            'category' => $data['category'] ?? 'general',
            'tags' => $data['tags'] ?? null,
            'host' => $data['host'] ?? null,
            'guests' => $data['guests'] ?? null,
            'transcript' => $data['transcript'] ?? null,
            'is_featured' => $data['is_featured'] ?? 0,
            'is_premium' => $data['is_premium'] ?? 0,
            'status' => $data['status'] ?? 'published',
            'published_at' => $data['status'] === 'published' ? date('Y-m-d H:i:s') : null,
            'plays_count' => 0,
            'downloads_count' => 0,
            'likes_count' => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->conn->prepare("
            SELECT p.*, 
                   (SELECT COUNT(*) FROM podcast_reactions WHERE podcast_id = p.id AND type = 'like') as likes
            FROM {$this->table} p
            WHERE p.slug = ? AND p.status = 'published'
            LIMIT 1
        ");
        $stmt->execute([$slug]);
        return $stmt->fetch() ?: null;
    }

    public function getPublished(int $page = 1, int $perPage = 10, ?string $category = null): array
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

    public function incrementPlays(int $id): bool
    {
        $stmt = $this->conn->prepare("
            UPDATE {$this->table} SET plays_count = plays_count + 1 WHERE id = ?
        ");
        return $stmt->execute([$id]);
    }

    public function incrementDownloads(int $id): bool
    {
        $stmt = $this->conn->prepare("
            UPDATE {$this->table} SET downloads_count = downloads_count + 1 WHERE id = ?
        ");
        return $stmt->execute([$id]);
    }

    public function getTrending(int $limit = 10): array
    {
        $stmt = $this->conn->prepare("
            SELECT * FROM {$this->table}
            WHERE status = 'published'
            ORDER BY plays_count DESC, likes_count DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
}