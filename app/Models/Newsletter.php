<?php
/**
 * PENDULUM360 - Newsletter Model
 * Manages newsletter subscribers and campaigns
 */

namespace App\Models;

require_once __DIR__ . '/BaseModel.php';

class Newsletter extends BaseModel
{
    protected string $table = 'newsletter_subscribers';

    public function subscribe(array $data): array
    {
        // Check if already subscribed
        $existing = $this->findBy('email', $data['email']);

        if ($existing) {
            if ($existing['is_active']) {
                return ['status' => 'already_subscribed', 'message' => 'Email already subscribed'];
            } else {
                // Reactivate
                $this->update($existing['id'], [
                    'is_active' => 1,
                    'name' => $data['name'] ?? $existing['name'],
                    'preferences' => $data['preferences'] ?? $existing['preferences'],
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
                return ['status' => 'reactivated', 'message' => 'Subscription reactivated'];
            }
        }

        $this->create([
            'email' => $data['email'],
            'name' => $data['name'] ?? null,
            'preferences' => $data['preferences'] ?? null, // JSON: ['daily', 'breaking', 'weekly']
            'verification_token' => bin2hex(random_bytes(32)),
            'is_verified' => 0,
            'is_active' => 1,
            'subscribed_at' => date('Y-m-d H:i:s'),
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return ['status' => 'subscribed', 'message' => 'Successfully subscribed'];
    }

    public function unsubscribe(string $email): bool
    {
        $subscriber = $this->findBy('email', $email);
        if (!$subscriber) return false;

        return $this->update($subscriber['id'], [
            'is_active' => 0,
            'unsubscribed_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function verify(string $token): bool
    {
        $subscriber = $this->findBy('verification_token', $token);
        if (!$subscriber) return false;

        return $this->update($subscriber['id'], [
            'is_verified' => 1,
            'verification_token' => null,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function getActiveSubscribers(): array
    {
        $stmt = $this->conn->query("
            SELECT * FROM {$this->table}
            WHERE is_active = 1 AND is_verified = 1
            ORDER BY subscribed_at DESC
        ");
        return $stmt->fetchAll();
    }

    public function getStats(): array
    {
        $total = $this->count();
        $active = $this->count(['is_active' => 1]);
        $verified = $this->count(['is_active' => 1, 'is_verified' => 1]);
        $today = $this->count(['is_active' => 1, 'DATE(created_at)' => date('Y-m-d')]);

        return [
            'total' => $total,
            'active' => $active,
            'verified' => $verified,
            'today_subscriptions' => $today,
            'unsubscribed' => $total - $active
        ];
    }

    public function getRecent(int $limit = 50): array
    {
        $stmt = $this->conn->prepare("
            SELECT * FROM {$this->table}
            ORDER BY created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
}