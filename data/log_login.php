<?php
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$username = $data['username'] ?? '';
$role = $data['role'] ?? '';

$logFile = __DIR__ . '/../data/logs.json';
$logs = json_decode(file_get_contents($logFile), true) ?: [];

$logs[] = [
    'time' => date('Y-m-d H:i:s'),
    'username' => $username,
    'action' => '登录',
    'detail' => $role === 'Admin' ? '管理员登录' : '用户登录',
    'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
];

file_put_contents($logFile, json_encode($logs, JSON_PRETTY_PRINT));

echo json_encode(['success' => true]);