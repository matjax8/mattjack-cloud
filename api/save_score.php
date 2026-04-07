<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit(0); }

require_once __DIR__ . '/db.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || empty($data['player_name'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid data']);
    exit;
}

$name = substr(htmlspecialchars($data['player_name']), 0, 50);
$score = intval($data['score'] ?? 0);
$level = intval($data['level_reached'] ?? 1);
$rank = substr(htmlspecialchars($data['rank_title'] ?? 'Intern'), 0, 30);
$portfolio = intval($data['portfolio_value'] ?? 1000000);
$correct = intval($data['questions_correct'] ?? 0);
$total = intval($data['questions_total'] ?? 0);
$streak = intval($data['max_streak'] ?? 0);
$time = intval($data['time_played'] ?? 0);

$stmt = $pdo->prepare("INSERT INTO scores (player_name, score, level_reached, rank_title, portfolio_value, questions_correct, questions_total, max_streak, time_played) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->execute([$name, $score, $level, $rank, $portfolio, $correct, $total, $streak, $time]);

// Also save daily best
$today = date('Y-m-d');
$stmt2 = $pdo->prepare("SELECT id, score FROM daily_best WHERE player_name = ? AND play_date = ?");
$stmt2->execute([$name, $today]);
$existing = $stmt2->fetch(PDO::FETCH_ASSOC);

if ($existing) {
    if ($score > $existing['score']) {
        $pdo->prepare("UPDATE daily_best SET score = ? WHERE id = ?")->execute([$score, $existing['id']]);
    }
} else {
    $pdo->prepare("INSERT INTO daily_best (player_name, score, play_date) VALUES (?, ?, ?)")->execute([$name, $score, $today]);
}

echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
