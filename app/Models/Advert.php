<?php
/**
 * PENDULUM360 - Advert Model
 * Manages advertisements and banners
 */

namespace App\Models;

require_once __DIR__ . '/BaseModel.php';

class Advert extends BaseModel
{
    protected string $table = 'adverts';

    public function createAdvert(array $data): int
    {
        return $this->create([
            'title' => $data['title'],
            'type' => $data['type'], // banner, sidebar, popup, native
            'position' => $data['position'], // header, sidebar, footer, inline
            'image_url' => $data['image_url'] ?? null,
            'link_url' => $data['link_url'],
            'content' => $data['content'] ?? null, // HTML content for native ads
            'advertiser_name' => $data['advertiser_name'],
            'advertiser_email' => $data['advertiser_email'] ?? null,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'impressions' => 0,
            'clicks' => 0,
            'is_active' => $data['is_active'] ?? 1,
            'priority' => $data['priority'] ?? 0,
            'target_pages' => $data['target_pages'] ?? null, // JSON: ['home', 'article', 'category']
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function getActiveByPosition(string $position, ?string $page = null): array
    {
        $sql = "
            SELECT * FROM {$this->table} 
            WHERE position = ? 
            AND is_active = 1 
            AND start_date <= CURDATE() 
            AND end_date >= CURDATE()
        ";

        $values = [$position];

        if ($page) {
            $sql .= " AND (target_pages IS NULL OR target_pages LIKE ?)";
            $values[] = "%$page%";
        }

        $sql .= " ORDER BY priority DESC, created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($values);
        return $stmt->fetchAll();
    }

    public function incrementImpression(int $id): bool
    {
        $stmt = $this->conn->prepare("
            UPDATE {$this->table} SET impressions = impressions + 1 WHERE id = ?
        ");
        return $stmt->execute([$id]);
    }

    public function incrementClick(int $id): bool
    {
        $stmt = $this->conn->prepare("
            UPDATE {$this->table} SET clicks = clicks + 1 WHERE id = ?
        ");
        return $stmt->execute([$id]);
    }

    public function getStats(int $id): array
    {
        $advert = $this->find($id);
        if (!$advert) return [];

        $ctr = $advert['impressions'] > 0 
            ? round(($advert['clicks'] / $advert['impressions']) * 100, 2) 
            : 0;

        return [
            'impressions' => (int) $advert['impressions'],
            'clicks' => (int) $advert['clicks'],
            'ctr' => $ctr,
            'days_remaining' => max(0, (strtotime($advert['end_date']) - time()) / 86400)
        ];
    }

    public function getAllWithStats(int $page = 1, int $perPage = 20): array
    {
        $offset = ($page - 1) * $perPage;

        $stmt = $this->conn->prepare("
            SELECT * FROM {$this->table}
            ORDER BY created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$perPage, $offset]);
        $items = $stmt->fetchAll();

        foreach ($items as &$item) {
            $item['stats'] = $this->getStats($item['id']);
            $item['is_expired'] = strtotime($item['end_date']) < time();
        }

        $countStmt = $this->conn->query("SELECT COUNT(*) FROM {$this->table}");
        $total = (int) $countStmt->fetchColumn();

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage
        ];
    }
}