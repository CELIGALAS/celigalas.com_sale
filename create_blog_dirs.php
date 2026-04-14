<?php
// 为所有现有用户创建博客目录
$usersFile = __DIR__ . '/data/users.json';
$blogsDir = __DIR__ . '/blogs';

if (!file_exists($usersFile)) {
    die('用户文件不存在');
}

$users = json_decode(file_get_contents($usersFile), true) ?: [];

echo "<h1>创建用户博客目录</h1>";
echo "<p>总用户数: " . count($users) . "</p>";

foreach ($users as $user) {
    $username = $user['username'] ?? '';
    if ($username) {
        $userBlogDir = $blogsDir . '/' . $username;
        if (!file_exists($userBlogDir)) {
            mkdir($userBlogDir, 0777, true);
            echo "<p style='color:green;'>已创建目录: $username</p>";
        } else {
            echo "<p style='color:blue;'>目录已存在: $username</p>";
        }
    }
}

echo "<p><strong>完成！</strong></p>";
echo "<p><a href='Users/main.php'>返回用户中心</a></p>";
?>