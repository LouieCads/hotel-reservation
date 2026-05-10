<?php
class Room {
    private PDO $pdo;

    public function __construct() {
        $db = new Database();
        $this->pdo = $db->connect();
    }

    public function getAll(): array {
        return $this->pdo->query("SELECT * FROM rooms ORDER BY created_at DESC")->fetchAll();
    }

    public function getAvailable(): array {
        return $this->pdo->query("SELECT * FROM rooms WHERE status = 'available' ORDER BY price ASC")->fetchAll();
    }

    public function getFeatured(int $limit = 3): array {
        $stmt = $this->pdo->prepare("SELECT * FROM rooms WHERE status = 'available' ORDER BY price DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->pdo->prepare("SELECT * FROM rooms WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO rooms (name, type, price, capacity, description, image, status)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            $data['name'], $data['type'], $data['price'], $data['capacity'],
            $data['description'], $data['image'], $data['status'],
        ]);
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE rooms SET name=?, type=?, price=?, capacity=?, description=?, image=?, status=?
             WHERE id=?"
        );
        return $stmt->execute([
            $data['name'], $data['type'], $data['price'], $data['capacity'],
            $data['description'], $data['image'], $data['status'], $id,
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM rooms WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function count(): int {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn();
    }
}
