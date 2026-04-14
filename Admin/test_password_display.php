<?php
session_start();

// 模拟不同角色的用户
$testUsers = [
    ['username' => 'admin1', 'password' => 'admin123', 'role' => 'Admin'],
    ['username' => 'admin2', 'password' => 'admin456', 'role' => 'Admin'],
    ['username' => 'user1', 'password' => 'user123', 'role' => 'users'],
    ['username' => '站长', 'password' => 'superadmin', 'role' => '站长']
];

// 测试不同角色的视图
echo "<h1>密码显示测试</h1>";

// 测试站长视图
echo "<h2>1. 站长视图</h2>";
$_SESSION['role'] = '站长';
$_SESSION['username'] = '站长';

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>用户名</th><th>角色</th><th>密码显示</th><th>说明</th></tr>";
foreach ($testUsers as $user) {
    $currentUserRole = $_SESSION['role'] ?? '';
    $targetUserRole = $user['role'] ?? '';
    
    if ($currentUserRole === '站长') {
        $passwordDisplay = htmlspecialchars($user['password']);
    } elseif ($targetUserRole === 'Admin' || $targetUserRole === '站长') {
        $passwordDisplay = '******';
    } else {
        $passwordDisplay = htmlspecialchars($user['password']);
    }
    
    echo "<tr>";
    echo "<td>" . htmlspecialchars($user['username']) . "</td>";
    echo "<td>" . htmlspecialchars($user['role']) . "</td>";
    echo "<td>" . $passwordDisplay . "</td>";
    echo "<td>站长可以看到所有人的密码</td>";
    echo "</tr>";
}
echo "</table>";

// 测试Admin视图
echo "<h2>2. Admin视图</h2>";
$_SESSION['role'] = 'Admin';
$_SESSION['username'] = 'admin1';

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>用户名</th><th>角色</th><th>密码显示</th><th>说明</th></tr>";
foreach ($testUsers as $user) {
    $currentUserRole = $_SESSION['role'] ?? '';
    $targetUserRole = $user['role'] ?? '';
    
    if ($currentUserRole === '站长') {
        $passwordDisplay = htmlspecialchars($user['password']);
    } elseif ($targetUserRole === 'Admin' || $targetUserRole === '站长') {
        $passwordDisplay = '******';
    } else {
        $passwordDisplay = htmlspecialchars($user['password']);
    }
    
    echo "<tr>";
    echo "<td>" . htmlspecialchars($user['username']) . "</td>";
    echo "<td>" . htmlspecialchars($user['role']) . "</td>";
    echo "<td>" . $passwordDisplay . "</td>";
    
    if ($user['username'] === $_SESSION['username']) {
        echo "<td>可以看到自己的密码</td>";
    } elseif ($targetUserRole === 'Admin' || $targetUserRole === '站长') {
        echo "<td>不能看到其他管理员/站长的密码</td>";
    } else {
        echo "<td>可以看到普通用户的密码</td>";
    }
    
    echo "</tr>";
}
echo "</table>";

// 测试普通用户视图（不应该访问，但测试逻辑）
echo "<h2>3. 普通用户视图（不应该能访问管理页面）</h2>";
$_SESSION['role'] = 'users';
$_SESSION['username'] = 'user1';

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>用户名</th><th>角色</th><th>密码显示</th><th>说明</th></tr>";
foreach ($testUsers as $user) {
    $currentUserRole = $_SESSION['role'] ?? '';
    $targetUserRole = $user['role'] ?? '';
    
    if ($currentUserRole === '站长') {
        $passwordDisplay = htmlspecialchars($user['password']);
    } elseif ($targetUserRole === 'Admin' || $targetUserRole === '站长') {
        $passwordDisplay = '******';
    } else {
        $passwordDisplay = htmlspecialchars($user['password']);
    }
    
    echo "<tr>";
    echo "<td>" . htmlspecialchars($user['username']) . "</td>";
    echo "<td>" . htmlspecialchars($user['role']) . "</td>";
    echo "<td>" . $passwordDisplay . "</td>";
    
    if ($targetUserRole === 'Admin' || $targetUserRole === '站长') {
        echo "<td>不能看到管理员/站长的密码</td>";
    } else {
        echo "<td>可以看到普通用户的密码</td>";
    }
    
    echo "</tr>";
}
echo "</table>";

echo "<p><a href='dir.php'>返回用户管理页面</a></p>";
?>