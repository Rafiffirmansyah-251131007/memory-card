<?php
require_once __DIR__ . '/../config/Database.php';

class Score {
    private PDO $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    public function save(int $userId, string $difficulty, int $score, int $moves, int $duration): void {
        $stmt = $this->db->prepare(
            "INSERT INTO scores (user_id, difficulty, score, moves, duration_seconds)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$userId, $difficulty, $score, $moves, $duration]);
    }

    public function leaderboard(string $difficulty): array {
        // Best score per player; tie-breakers: fewer moves, then faster time.
        $sql = "SELECT u.username, s.score, s.moves, s.duration_seconds, s.played_at
                FROM scores s
                JOIN users u ON u.id = s.user_id
                JOIN (
                    SELECT user_id, MAX(score) AS best_score
                    FROM scores WHERE difficulty = ? GROUP BY user_id
                ) best ON best.user_id = s.user_id AND best.best_score = s.score
                WHERE s.difficulty = ?
                ORDER BY s.score DESC, s.moves ASC, s.duration_seconds ASC, s.played_at ASC
                LIMIT 20";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$difficulty, $difficulty]);
        return $stmt->fetchAll();
    }
}
