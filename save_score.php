<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/classes/Score.php';
header('Content-Type: application/json; charset=utf-8');
if (empty($_SESSION['user'])) {
    http_response_code(401); echo json_encode(['ok' => false, 'message' => 'Silakan login.']); exit;
}
$data = json_decode(file_get_contents('php://input'), true) ?? [];
$difficulty = $data['difficulty'] ?? '';
$score = filter_var($data['score'] ?? null, FILTER_VALIDATE_INT);
$moves = filter_var($data['moves'] ?? null, FILTER_VALIDATE_INT);
$duration = filter_var($data['duration'] ?? null, FILTER_VALIDATE_INT);
if (!in_array($difficulty, ['easy','medium','hard'], true) || $score === false || $moves === false || $duration === false
    || $score < 0 || $moves < 1 || $duration < 0 || $score > 100000 || $moves > 10000 || $duration > 86400) {
    http_response_code(422); echo json_encode(['ok' => false, 'message' => 'Data skor tidak valid.']); exit;
}
try {
    (new Score())->save((int)$_SESSION['user']['id'], $difficulty, $score, $moves, $duration);
    echo json_encode(['ok' => true]);
} catch (Throwable $ex) {
    http_response_code(500); echo json_encode(['ok' => false, 'message' => 'Skor gagal disimpan.']);
}
