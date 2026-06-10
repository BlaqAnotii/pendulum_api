<?php
/**
 * PENDULUM360 - Category Model
 */

namespace App\Models;

require_once __DIR__ . '/BaseModel.php';

class Category extends BaseModel
{
    protected string $table = 'categories';

    public function createCategory(array $data): int
    {
        return $this->create([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'description' => $data['description'] ?? null,
            'color' => $data['color'] ?? '#006633',
            'icon' => $data['icon'] ?? null,
            'is_active' => $data['is_active'] ?? 1,
            'sort_order' => $data['sort_order'] ?? 0,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->findBy('slug', $slug);
    }

    public function getActive(): array
    {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY sort_order ASC, name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}