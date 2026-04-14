<?php
session_start();
$username = $_SESSION['username'] ?? '';
$role = $_SESSION['role'] ?? '';
$isLoggedIn = isset($_SESSION['username']);

if (!$isLoggedIn) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => '未登录']);
    exit;
}

// 获取POST数据
$input = json_decode(file_get_contents('php://input'), true);
$articleTitle = $input['article'] ?? '';
$articleUser = $input['user'] ?? '';

if (!$articleTitle || !$articleUser) {
    echo json_encode(['success' => false, 'message' => '参数错误']);
    exit;
}

// 验证用户权限
if ($articleUser !== $username && $role !== '站长') {
    echo json_encode(['success' => false, 'message' => '无权删除此文章']);
    exit;
}

// 删除文章
$articleDir = __DIR__ . '/../blogs/' . $articleUser . '/' . $articleTitle;

if (!file_exists($articleDir)) {
    echo json_encode(['success' => false, 'message' => '文章不存在']);
    exit;
}

// 递归删除文件夹
function deleteDirectory($dir) {
    if (!file_exists($dir)) return true;
    
    $files = array_diff(scandir($dir), array('.', '..'));
    foreach ($files as $file) {
        $path = $dir . '/' . $file;
        if (is_dir($path)) {
            deleteDirectory($path);
        } else {
            unlink($path);
        }
    }
    return rmdir($dir);
}

if (deleteDirectory($articleDir)) {
    echo json_encode(['success' => true, 'message' => '文章已删除']);
} else {
    echo json_encode(['success' => false, 'message' => '删除失败']);
}
?>