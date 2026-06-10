<?php
/**
 * PENDULUM360 - Base Model
 * All models extend this class
 */

namespace App\Models;

require_once __DIR__ . '/../../config/Database.php';

class BaseModel
{
    protected \PDO $conn;
    protected string $table = '';
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $database = new \Database();
        $this->conn = $database->connect();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function findBy(string $column, mixed $value): ?array
    {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE {$column} = ? LIMIT 1");
        $stmt->execute([$value]);
        return $stmt->fetch() ?: null;
    }

    public function all(array $orderBy = ['id' => 'DESC']): array
    {
        $column = array_key_first($orderBy);
        $direction = $orderBy[$column];
        $stmt = $this->conn->query("SELECT * FROM {$this->table} ORDER BY {$column} {$direction}");
        return $stmt->fetchAll();
    }

    public function paginate(int $page = 1, int $perPage = 10, array $orderBy = ['id' => 'DESC']): array
    {
        $offset = ($page - 1) * $perPage;
        $column = array_key_first($orderBy);
        $direction = $orderBy[$column];

        $stmt = $this->conn->prepare("
            SELECT * FROM {$this->table} 
            ORDER BY {$column} {$direction} 
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$perPage, $offset]);
        $items = $stmt->fetchAll();

        $countStmt = $this->conn->query("SELECT COUNT(*) FROM {$this->table}");
        $total = (int) $countStmt->fetchColumn();

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => (int) ceil($total / $perPage)
        ];
    }

    public function create(array $data): int
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));

        $stmt = $this->conn->prepare("INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})");
        $stmt->execute(array_values($data));

        return (int) $this->conn->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $set = implode(' = ?, ', array_keys($data)) . ' = ?';
        $values = array_values($data);
        $values[] = $id;

        $stmt = $this->conn->prepare("UPDATE {$this->table} SET {$set} WHERE {$this->primaryKey} = ?");
        return $stmt->execute($values);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?");
        return $stmt->execute([$id]);
    }

    public function exists(string $column, mixed $value): bool
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM {$this->table} WHERE {$column} = ?");
        $stmt->execute([$value]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function count(array $where = []): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table}";
        $values = [];

        if (!empty($where)) {
            $conditions = [];
            foreach ($where as $column => $value) {
                $conditions[] = "{$column} = ?";
                $values[] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($values);
        return (int) $stmt->fetchColumn();
    }
}