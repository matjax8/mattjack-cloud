<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/db.php';

$type = $_GET['type'] ?? 'all';

if ($type === 'daily') {
    $stmt = $pdo->prepare("SELECT player_name, score, play_date FROM daily_best WHERE play_date = CURDATE() ORDER BY score DESC LIMIT 20");
    $stmt->execute();
} else {
    $stmt = $pdo->prepare("SELECT player_name, score, level_reached, rank_title, portfolio_value, questions_correct, questions_total, max_streak, time_played, created_at FROM scores ORDER BY score DESC LIMIT 20");
    $stmt->execute();
}

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
