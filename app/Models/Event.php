<?php
/**
 * PENDULUM360 - Event Model
 * Manages events and conferences
 */

namespace App\Models;

require_once __DIR__ . '/BaseModel.php';

class Event extends BaseModel
{
    protected string $table = 'events';

    public function createEvent(array $data): int
    {
        return $this->create([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'description' => $data['description'] ?? null,
            'image_url' => $data['image_url'] ?? null,
            'event_type' => $data['event_type'] ?? 'other',
            'venue' => $data['venue'] ?? null,
            'address' => $data['address'] ?? null,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'] ?? null,
            'registration_url' => $data['registration_url'] ?? null,
            'ticket_price' => $data['ticket_price'] ?? 0.00,
            'capacity' => $data['capacity'] ?? null,
            'is_featured' => $data['is_featured'] ?? 0,
            'status' => $data['status'] ?? 'upcoming',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->findBy('slug', $slug);
    }

    public function getUpcoming(int $limit = 10): array
    {
        $stmt = $this->conn->prepare("
            SELECT * FROM {$this->table}
            WHERE start_date >= CURDATE() AND status != 'cancelled'
            ORDER BY start_date ASC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getFeatured(): array
    {
        $stmt = $this->conn->query("
            SELECT * FROM {$this->table}
            WHERE is_featured = 1 AND status != 'cancelled'
            ORDER BY start_date ASC
        ");
        return $stmt->fetchAll();
    }

    public function getByType(string $type, int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;

        $stmt = $this->conn->prepare("
            SELECT * FROM {$this->table}
            WHERE event_type = ? AND status != 'cancelled'
            ORDER BY start_date ASC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$type, $perPage, $offset]);
        $items = $stmt->fetchAll();

        $countStmt = $this->conn->prepare("SELECT COUNT(*) FROM {$this->table} WHERE event_type = ? AND status != 'cancelled'");
        $countStmt->execute([$type]);
        $total = (int) $countStmt->fetchColumn();

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage
        ];
    }

    public function registerAttendee(int $eventId, array $data): bool
    {
        $stmt = $this->conn->prepare("
            INSERT INTO event_registrations (event_id, user_id, name, email, phone, ticket_type, payment_status)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        return $stmt->execute([
            $eventId,
            $data['user_id'] ?? null,
            $data['name'],
            $data['email'],
            $data['phone'] ?? null,
            $data['ticket_type'] ?? 'general',
            $data['payment_status'] ?? 'free'
        ]);
    }

    public function getAttendees(int $eventId): array
    {
        $stmt = $this->conn->prepare("
            SELECT * FROM event_registrations WHERE event_id = ? ORDER BY registered_at DESC
        ");
        $stmt->execute([$eventId]);
        return $stmt->fetchAll();
    }

    public function incrementRegistered(int $eventId): bool
    {
        $stmt = $this->conn->prepare("
            UPDATE {$this->table} SET registered_count = registered_count + 1 WHERE id = ?
        ");
        return $stmt->execute([$eventId]);
    }
}