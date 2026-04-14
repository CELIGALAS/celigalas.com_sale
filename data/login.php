<?php
session_start();
header('Content-Type: application/json');

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$usersFile = __DIR__ . '/../data/users.json';
$users = json_decode(file_get_contents($usersFile), true);

$user = null;
foreach ($users as $u) {
    if ($u['username'] === $username && $u['password'] === $password) {
        $user = $u;
        break;
    }
}

if (!$user) {
    echo json_encode(['success' => false, 'message' => '账户或密码错误']);
    exit;
}

$_SESSION['username'] = $username;
$_SESSION['is_admin'] = ($user['role'] ?? '') === '站长' || ($user['role'] ?? '') === 'Admin';
$_SESSION['role'] = $user['role'] ?? 'users';
$_SESSION['login_time'] = time();

echo json_encode([
    'success' => true,
    'role' => $user['role'] ?? 'users'
]);