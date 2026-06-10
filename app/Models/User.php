<?php
/**
 * PENDULUM360 - User Model
 */

namespace App\Models;

require_once __DIR__ . '/BaseModel.php';

class User extends BaseModel
{
    protected string $table = 'users';

    public function findByEmail(string $email): ?array
    {
        return $this->findBy('email', $email);
    }

    public function createUser(array $data): int
    {
        return $this->create([
            'fullname' => $data['fullname'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => $data['role'] ?? 'subscriber',
            'avatar' => $data['avatar'] ?? null,
            'bio' => $data['bio'] ?? null,
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function updateProfile(int $id, array $data): bool
    {
        $updateData = [];
        
        if (isset($data['fullname'])) $updateData['fullname'] = $data['fullname'];
        if (isset($data['bio'])) $updateData['bio'] = $data['bio'];
        if (isset($data['avatar'])) $updateData['avatar'] = $data['avatar'];
        
        $updateData['updated_at'] = date('Y-m-d H:i:s');

        return $this->update($id, $updateData);
    }

    public function updatePassword(int $id, string $newPassword): bool
    {
        return $this->update($id, [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
}