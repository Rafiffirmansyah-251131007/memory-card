<?php
require_once __DIR__ . '/../config/Database.php';

class User {
    private PDO $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    public function register(string $username, string $email, string $password): bool {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare(
            "INSERT INTO users (username, email, password) VALUES (?, ?, ?)"
        );
        return $stmt->execute([$username, $email, $hash]);
    }

    public function login(string $identity, string $password): ?array {
        $stmt = $this->db->prepare(
            "SELECT id, username, email, password FROM users WHERE username = ? OR email = ? LIMIT 1"
        );
        $stmt->execute([$identity, $identity]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            return $user;
        }
        return null;
    }
}
