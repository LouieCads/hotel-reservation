<?php
class Reservation {
    private PDO $pdo;

    public function __construct() {
        $db = new Database();
        $this->pdo = $db->connect();
    }

    public function getAll(): array {
        return $this->pdo->query(
            "SELECT r.*, rm.name AS room_name, rm.type AS room_type
             FROM reservations r
             LEFT JOIN rooms rm ON r.room_id = rm.id
             ORDER BY r.created_at DESC"
        )->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->pdo->prepare(
            "SELECT r.*, rm.name AS room_name, rm.type AS room_type, rm.price AS room_price
             FROM reservations r
             LEFT JOIN rooms rm ON r.room_id = rm.id
             WHERE r.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): int|false {
        $stmt = $this->pdo->prepare(
            "INSERT INTO reservations (room_id, guest_name, email, phone, check_in, check_out, guests, special_requests, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')"
        );
        $ok = $stmt->execute([
            $data['room_id'], $data['guest_name'], $data['email'], $data['phone'],
            $data['check_in'], $data['check_out'], $data['guests'], $data['special_requests'],
        ]);
        return $ok ? (int) $this->pdo->lastInsertId() : false;
    }

    public function updateStatus(int $id, string $status): bool {
        $stmt = $this->pdo->prepare("UPDATE reservations SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM reservations WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function count(): int {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM reservations")->fetchColumn();
    }

    public function countByStatus(string $status): int {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM reservations WHERE status = ?");
        $stmt->execute([$status]);
        return (int) $stmt->fetchColumn();
    }
}
