<?php
class Contact {
    private PDO $pdo;

    public function __construct() {
        $db = new Database();
        $this->pdo = $db->connect();
    }

    public function getAll(): array {
        return $this->pdo->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->pdo->prepare("SELECT * FROM contacts WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)"
        );
        return $stmt->execute([$data['name'], $data['email'], $data['subject'], $data['message']]);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM contacts WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function count(): int {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
    }
}
