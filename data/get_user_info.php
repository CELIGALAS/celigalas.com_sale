<?php
header('Content-Type: application/json');

$username = $_GET['username'] ?? '';
$usersFile = __DIR__ . '/../data/users.json';
$users = json_decode(file_get_contents($usersFile), true);

foreach ($users as $u) {
    if ($u['username'] === $username) {
        echo json_encode($u);
        exit;
    }
}

echo json_encode(['ai_trial_count' => 0]);