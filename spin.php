<?php
session_start();
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'reason' => 'invalid_method']);
    exit;
}

if (empty($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'reason' => 'not_logged_in']);
    exit;
}

$stmt = $pdo->prepare('SELECT id, status, last_spin_at FROM users WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    echo json_encode(['success' => false, 'reason' => 'user_not_found']);
    exit;
}

if ($user['status'] !== 'approved') {
    echo json_encode(['success' => false, 'reason' => 'not_approved']);
    exit;
}

$now = new DateTime('now');
$today = $now->format('Y-m-d');

if (!empty($user['last_spin_at'])) {
    $lastSpin = new DateTime($user['last_spin_at']);
    if ($lastSpin->format('Y-m-d') === $today) {
        echo json_encode(['success' => false, 'reason' => 'already_spun']);
        exit;
    }
}

$prizes = [
    ['type' => 'freeplay_3', 'label' => '$3 Freeplay',   'weight' => 20],
    ['type' => 'freeplay_5', 'label' => '$5 Freeplay',   'weight' => 15],
    ['type' => 'bonus_15%',   'label' => '15% Bonus',     'weight' => 15],
    ['type' => 'none',       'label' => 'Better luck next time', 'weight' => 15],
    ['type' => 'bonus_30%',   'label' => '30% Bonus',     'weight' => 10],
    ['type' => 'cash_$5',     'label' => '$5 Cash Prize', 'weight' => 8],
    ['type' => 'cash_$10',    'label' => '$10 Cash Prize','weight' => 2],
    ['type' => 'none',       'label' => 'Better luck next time', 'weight' => 15],
   
];

$totalWeight = array_sum(array_column($prizes, 'weight'));
$rand = random_int(1, $totalWeight);

$running = 0;
$selected = $prizes[0];
foreach ($prizes as $prize) {
    $running += $prize['weight'];
    if ($rand <= $running) {
        $selected = $prize;
        break;
    }
}

$stmt = $pdo->prepare('INSERT INTO spin_results (user_id, prize_type, created_at) VALUES (:user_id, :prize_type, NOW())');
$stmt->execute([
    'user_id'    => $user['id'],
    'prize_type' => $selected['type'],
]);

$update = $pdo->prepare('UPDATE users SET last_spin_at = NOW() WHERE id = :id');
$update->execute(['id' => $user['id']]);

echo json_encode([
    'success' => true,
    'prize_type' => $selected['type'],
    'prize_label' => $selected['label'],
]);
