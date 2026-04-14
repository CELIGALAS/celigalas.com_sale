<?php
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$username = $data['username'] ?? '';

$usersFile = __DIR__ . '/../data/users.json';
$users = json_decode(file_get_contents($usersFile), true);

foreach ($users as &$u) {
    if ($u['username'] === $username && ($u['role'] ?? '') !== 'Admin') {
        if (!isset($u['ai_trial_count'])) {
            $u['ai_trial_count'] = 0;
        }
        $u['ai_trial_count']++;
        break;
    }
}

file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo json_encode(['success' => true]);