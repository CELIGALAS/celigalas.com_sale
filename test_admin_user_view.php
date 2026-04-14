<?php
session_start();

// 模拟Admin用户登录
$_SESSION['username'] = 'testadmin';
$_SESSION['role'] = 'Admin';
$_SESSION['is_admin'] = true;

echo "<h1>Admin用户视图测试</h1>";
echo "<p>当前用户: " . $_SESSION['username'] . "</p>";
echo "<p>角色: " . $_SESSION['role'] . "</p>";

// 测试重定向逻辑
$isLoggedIn = isset($_SESSION['username']);
$role = $_SESSION['role'] ?? '';
$isAdmin = ($role === 'Admin' || $role === '站长');
$action = $_GET['action'] ?? '';

echo "<h2>重定向逻辑测试</h2>";
echo "<p>isLoggedIn: " . ($isLoggedIn ? '是' : '否') . "</p>";
echo "<p>role: " . $role . "</p>";
echo "<p>isAdmin: " . ($isAdmin ? '是' : '否') . "</p>";
echo "<p>action: " . $action . "</p>";

// 测试修改后的逻辑
if ($role === '站长' && $action !== 'login') {
    echo "<p style='color:red;'>站长会被重定向到Admin后台</p>";
} else {
    echo "<p style='color:green;'>Admin可以访问用户视图</p>";
}

echo "<h2>测试链接</h2>";
echo "<p><a href='Users/main.php'>访问用户视图 (Users/main.php)</a></p>";
echo "<p><a href='Admin/main.php'>访问管理后台 (Admin/main.php)</a></p>";
echo "<p><a href='test_admin_user_view.php?action=login'>测试带action=login的链接</a></p>";

// 清除测试会话
if (isset($_GET['clear'])) {
    session_destroy();
    echo "<p style='color:green;'>会话已清除</p>";
    echo "<p><a href='test_admin_user_view.php'>重新测试</a></p>";
} else {
    echo "<p><a href='test_admin_user_view.php?clear=1'>清除会话</a></p>";
}
?>