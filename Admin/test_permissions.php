<?php
session_start();

$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
$role = $_SESSION['role'] ?? '';
$username = $_SESSION['username'] ?? '';

if (!$isAdmin || ($role !== 'Admin' && $role !== '站长')) {
    header('Location: ../Users/main.php?action=login');
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>权限测试</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Microsoft YaHei", Arial, sans-serif; }
        body { background: #f5f7fa; min-height: 100vh; padding: 30px; }
        .container { max-width: 800px; margin: 0 auto; background: white; border-radius: 16px; padding: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); }
        h1 { color: #1a1a2e; margin-bottom: 20px; }
        .info { background: #f7fafc; padding: 20px; border-radius: 12px; margin-bottom: 30px; }
        .info h3 { color: #4a5568; margin-bottom: 10px; }
        .permissions { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 15px; }
        .permission-item { background: #f7fafc; padding: 15px; border-radius: 10px; border-left: 4px solid #667eea; }
        .permission-item.allowed { border-left-color: #38a169; }
        .permission-item.denied { border-left-color: #e53e3e; }
        .permission-title { font-weight: 600; color: #1a1a2e; margin-bottom: 5px; }
        .permission-desc { color: #718096; font-size: 13px; }
        .role-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; margin-left: 10px; }
        .role-站长 { background: #feb2b2; color: #c53030; }
        .role-Admin { background: #90cdf4; color: #2c5282; }
    </style>
</head>
<body>
    <div class="container">
        <h1>权限测试页面</h1>
        
        <div class="info">
            <h3>当前用户信息</h3>
            <p>用户名: <?php echo htmlspecialchars($username); ?></p>
            <p>角色: <span class="role-badge role-<?php echo $role; ?>"><?php echo $role; ?></span></p>
        </div>
        
        <h2>权限列表</h2>
        <div class="permissions">
            <div class="permission-item <?php echo $role === '站长' ? 'allowed' : 'denied'; ?>">
                <div class="permission-title">清空日志</div>
                <div class="permission-desc">只有站长可以清空系统日志</div>
            </div>
            
            <div class="permission-item <?php echo $role === '站长' ? 'allowed' : ($role === 'Admin' ? 'denied' : 'denied'); ?>">
                <div class="permission-title">删除自己</div>
                <div class="permission-desc">Admin不能删除自己的账号</div>
            </div>
            
            <div class="permission-item <?php echo $role === '站长' ? 'allowed' : 'denied'; ?>">
                <div class="permission-title">删除其他管理员</div>
                <div class="permission-desc">Admin不能删除其他管理员</div>
            </div>
            
            <div class="permission-item <?php echo $role === '站长' ? 'allowed' : 'denied'; ?>">
                <div class="permission-title">修改其他管理员密码</div>
                <div class="permission-desc">Admin不能修改其他管理员的密码</div>
            </div>
            
            <div class="permission-item <?php echo $role === '站长' ? 'allowed' : 'denied'; ?>">
                <div class="permission-title">创建管理员账号</div>
                <div class="permission-desc">Admin不能创建新的管理员账号</div>
            </div>
            
            <div class="permission-item <?php echo $role === '站长' ? 'allowed' : ($role === 'Admin' ? 'allowed' : 'denied'); ?>">
                <div class="permission-title">管理普通用户</div>
                <div class="permission-desc">Admin可以管理普通用户（编辑、删除）</div>
            </div>
            
            <div class="permission-item <?php echo $role === '站长' ? 'allowed' : ($role === 'Admin' ? 'allowed' : 'denied'); ?>">
                <div class="permission-title">导出日志</div>
                <div class="permission-desc">站长和Admin都可以导出日志</div>
            </div>
            
            <div class="permission-item <?php echo $role === '站长' ? 'allowed' : ($role === 'Admin' ? 'allowed' : 'denied'); ?>">
                <div class="permission-title">数据备份</div>
                <div class="permission-desc">站长和Admin都可以备份和恢复数据</div>
            </div>
        </div>
        
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e2e8f0;">
            <a href="main.php" style="color: #667eea; text-decoration: none;">返回管理后台</a>
        </div>
    </div>
</body>
</html>