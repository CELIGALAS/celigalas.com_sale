<?php
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$username = $data['username'] ?? '';
$action = $data['action'] ?? '登录';
$detail = $data['detail'] ?? '';
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

$logFile = __DIR__ . '/../data/logs.json';
$logs = json_decode(file_get_contents($logFile), true) ?: [];

$logs[] = [
    'time' => date('Y-m-d H:i:s'),
    'username' => $username,
    'action' => $action,
    'detail' => $detail,
    'ip' => $ip
];

file_put_contents($logFile, json_encode($logs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo json_encode(['success' => true]);