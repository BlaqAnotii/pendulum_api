<?php
/**
 * PENDULUM360 - Article Model
 */

namespace App\Models;

require_once __DIR__ . '/BaseModel.php';

class Article extends BaseModel
{
    protected string $table = 'articles';

    public function createArticle(array $data): int
    {
        return $this->create([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'excerpt' => $data['excerpt'] ?? null,
            'content' => $data['content'],
            'featured_image' => $data['featured_image'] ?? null,
            'category_id' => $data['category_id'],
            'author_id' => $data['author_id'],
            'status' => $data['status'] ?? 'draft',
            'is_featured' => $data['is_featured'] ?? 0,
            'is_breaking' => $data['is_breaking'] ?? 0,
            'views_count' => 0,
            'likes_count' => 0,
            'comments_count' => 0,
            'reading_time' => $data['reading_time'] ?? 0,
            'published_at' => $data['status'] === 'published' ? date('Y-m-d H:i:s') : null,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->conn->prepare("
            SELECT a.*, c.name as category_name, c.slug as category_slug, 
                   u.fullname as author_name, u.avatar as author_avatar
            FROM {$this->table} a
            LEFT JOIN categories c ON a.category_id = c.id
            LEFT JOIN users u ON a.author_id = u.id
            WHERE a.slug = ? AND a.status = 'published'
            LIMIT 1
        ");
        $stmt->execute([$slug]);
        return $stmt->fetch() ?: null;
    }

    public function getPublished(array $filters = [], int $page = 1, int $perPage = 10): array
    {
        $where = ["a.status = 'published'"];
        $values = [];

        if (!empty($filters['category_id'])) {
            $where[] = "a.category_id = ?";
            $values[] = $filters['category_id'];
        }

        if (!empty($filters['search'])) {
            $where[] = "(a.title LIKE ? OR a.excerpt LIKE ? OR a.content LIKE ?)";
            $search = "%{$filters['search']}%";
            $values[] = $search;
            $values[] = $search;
            $values[] = $search;
        }

        if (!empty($filters['is_featured'])) {
            $where[] = "a.is_featured = 1";
        }

        if (!empty($filters['is_breaking'])) {
            $where[] = "a.is_breaking = 1";
        }

        $whereClause = implode(' AND ', $where);
        $offset = ($page - 1) * $perPage;

        $stmt = $this->conn->prepare("
            SELECT a.*, c.name as category_name, c.slug as category_slug, c.color as category_color,
                   u.fullname as author_name, u.avatar as author_avatar
            FROM {$this->table} a
            LEFT JOIN categories c ON a.category_id = c.id
            LEFT JOIN users u ON a.author_id = u.id
            WHERE {$whereClause}
            ORDER BY a.is_featured DESC, a.published_at DESC
            LIMIT ? OFFSET ?
        ");
        
        $values[] = $perPage;
        $values[] = $offset;
        $stmt->execute($values);
        $items = $stmt->fetchAll();

        // Get total count
        $countStmt = $this->conn->prepare("
            SELECT COUNT(*) FROM {$this->table} a
            WHERE {$whereClause}
        ");
        $countStmt->execute(array_slice($values, 0, -2));
        $total = (int) $countStmt->fetchColumn();

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage)
        ];
    }

    public function getByAuthor(int $authorId, int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;

        $stmt = $this->conn->prepare("
            SELECT a.*, c.name as category_name, c.slug as category_slug
            FROM {$this->table} a
            LEFT JOIN categories c ON a.category_id = c.id
            WHERE a.author_id = ?
            ORDER BY a.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$authorId, $perPage, $offset]);
        $items = $stmt->fetchAll();

        $countStmt = $this->conn->prepare("SELECT COUNT(*) FROM {$this->table} WHERE author_id = ?");
        $countStmt->execute([$authorId]);
        $total = (int) $countStmt->fetchColumn();

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage)
        ];
    }

    public function getTrending(int $limit = 5): array
    {
        $stmt = $this->conn->prepare("
            SELECT a.*, c.name as category_name, c.slug as category_slug,
                   u.fullname as author_name
            FROM {$this->table} a
            LEFT JOIN categories c ON a.category_id = c.id
            LEFT JOIN users u ON a.author_id = u.id
            WHERE a.status = 'published'
            ORDER BY a.views_count DESC, a.likes_count DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getBreakingNews(int $limit = 5): array
    {
        $stmt = $this->conn->prepare("
            SELECT a.*, c.name as category_name, c.slug as category_slug
            FROM {$this->table} a
            LEFT JOIN categories c ON a.category_id = c.id
            WHERE a.is_breaking = 1 AND a.status = 'published'
            ORDER BY a.published_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getRelated(int $articleId, int $categoryId, int $limit = 4): array
    {
        $stmt = $this->conn->prepare("
            SELECT a.*, c.name as category_name
            FROM {$this->table} a
            LEFT JOIN categories c ON a.category_id = c.id
            WHERE a.id != ? AND a.category_id = ? AND a.status = 'published'
            ORDER BY a.published_at DESC
            LIMIT ?
        ");
        $stmt->execute([$articleId, $categoryId, $limit]);
        return $stmt->fetchAll();
    }

    public function incrementViews(int $id): bool
    {
        $stmt = $this->conn->prepare("
            UPDATE {$this->table} SET views_count = views_count + 1 WHERE id = ?
        ");
        return $stmt->execute([$id]);
    }

    public function updateArticle(int $id, array $data): bool
    {
        $updateData = [];
        
        if (isset($data['title'])) $updateData['title'] = $data['title'];
        if (isset($data['slug'])) $updateData['slug'] = $data['slug'];
        if (isset($data['excerpt'])) $updateData['excerpt'] = $data['excerpt'];
        if (isset($data['content'])) $updateData['content'] = $data['content'];
        if (isset($data['featured_image'])) $updateData['featured_image'] = $data['featured_image'];
        if (isset($data['category_id'])) $updateData['category_id'] = $data['category_id'];
        if (isset($data['status'])) {
            $updateData['status'] = $data['status'];
            if ($data['status'] === 'published') {
                $updateData['published_at'] = date('Y-m-d H:i:s');
            }
        }
        if (isset($data['is_featured'])) $updateData['is_featured'] = $data['is_featured'];
        if (isset($data['is_breaking'])) $updateData['is_breaking'] = $data['is_breaking'];
        if (isset($data['reading_time'])) $updateData['reading_time'] = $data['reading_time'];
        
        $updateData['updated_at'] = date('Y-m-d H:i:s');

        return $this->update($id, $updateData);
    }
}