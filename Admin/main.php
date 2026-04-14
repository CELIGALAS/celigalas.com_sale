<?php
session_start();

$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
$role = $_SESSION['role'] ?? '';
$isValidAdmin = $isAdmin && ($role === 'Admin' || $role === '站长');

if (!$isValidAdmin) {
    header('Location: ../Users/main.php?action=login');
    exit;
}

$username = $_SESSION['username'] ?? '';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>管理后台 - CELI-GALAS</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Microsoft YaHei", Arial, sans-serif; }
        body { background: #f5f7fa; min-height: 100vh; display: flex; }
        .sidebar { width: 240px; background: white; box-shadow: 2px 0 10px rgba(0,0,0,0.05); display: flex; flex-direction: column; position: fixed; height: 100vh; left: 0; top: 0; z-index: 100; }
        .logo { padding: 25px 20px; border-bottom: 1px solid #eee; }
        .logo h2 { color: #667eea; font-size: 20px; font-weight: 700; }
        .logo span { font-size: 12px; color: #718096; }
        .nav-menu { flex: 1; padding: 20px 0; overflow-y: auto; }
        .nav-item { display: flex; align-items: center; padding: 14px 20px; color: #4a5568; text-decoration: none; transition: all 0.2s; cursor: pointer; border-left: 3px solid transparent; }
        .nav-item:hover, .nav-item.active { background: #f7fafc; color: #667eea; border-left-color: #667eea; }
        .nav-item svg { width: 20px; height: 20px; margin-right: 12px; fill: currentColor; }
        .user-info { padding: 20px; border-top: 1px solid #eee; background: #f7fafc; }
        .user-info .name { font-weight: 600; color: #1a1a2e; margin-bottom: 5px; }
        .user-info .role { font-size: 12px; color: #718096; }
        .main-content { flex: 1; margin-left: 240px; padding: 30px; min-height: 100vh; }
        .page-header { margin-bottom: 30px; }
        .page-header h1 { color: #1a1a2e; font-size: 24px; font-weight: 600; }
        .page-header p { color: #718096; margin-top: 5px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; border-radius: 12px; padding: 25px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .stat-value { font-size: 32px; font-weight: 700; color: #667eea; }
        .stat-label { color: #718096; font-size: 14px; margin-top: 5px; }
        .card-container { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px; }
        .card { background: white; border-radius: 12px; padding: 25px; text-align: center; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(102,126,234,0.15); }
        .card-icon { width: 50px; height: 50px; margin: 0 auto 15px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; }
        .card-icon svg { width: 24px; height: 24px; fill: white; }
        .card-title { font-size: 15px; font-weight: 600; color: #1a1a2e; }
        .card-desc { color: #718096; font-size: 13px; margin-top: 5px; }
        .logout-btn { width: 100%; padding: 10px; background: #fee2e2; color: #dc2626; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; transition: all 0.2s; }
        .logout-btn:hover { background: #dc2626; color: white; }
        @media (max-width: 768px) {
            .sidebar { width: 60px; }
            .logo h2, .logo span, .user-info, .nav-item span { display: none; }
            .nav-item { justify-content: center; padding: 14px; }
            .nav-item svg { margin-right: 0; }
            .main-content { margin-left: 60px; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            <h2>CELI-GALAS</h2>
            <span>管理后台</span>
        </div>
        <div class="nav-menu">
            <a class="nav-item active" href="main.php">
                <svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
                <span>仪表盘</span>
            </a>
            <a class="nav-item" href="dir.php">
                <svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                <span>用户列表</span>
            </a>
            <a class="nav-item" href="logs.php">
                <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                <span>日志查看</span>
            </a>
            <a class="nav-item" href="backup.php">
                <svg viewBox="0 0 24 24"><path d="M19 12v7H5v-7H3v7c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2v-7h-2z"/></svg>
                <span>数据备份</span>
            </a>
            <a class="nav-item" href="../Users/main.php">
                <svg viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                <span>用户视图</span>
            </a>
            <a class="nav-item" href="../Users/blog.php">
                <svg viewBox="0 0 24 24"><path d="M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-1 9H9V9h10v2zm-4 4H9v-2h6v2zm4-8H9V5h10v2z"/></svg>
                <span>博客</span>
            </a>
            <a class="nav-item" href="../Users/dingyue.php">
                <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                <span>订阅套餐</span>
            </a>
            <a class="nav-item" href="../Users/AI.php">
                <svg viewBox="0 0 24 24"><path d="M20.5 11H19V7c0-1.1-.9-2-2-2h-4V3.5C13 2.12 11.88 1 10.5 1S8 2.12 8 3.5V5H4c-1.1 0-1.99.9-1.99 2v3.8H3.5c1.49 0 2.7 1.21 2.7 2.7s-1.21 2.7-2.7 2.7H2V20c0 1.1.9 2 2 2h3.8v-1.5c0-1.49 1.21-2.7 2.7-2.7 1.49 0 2.7 1.21 2.7 2.7V22H17c1.1 0 2-.9 2-2v-4h1.5c1.38 0 2.5-1.12 2.5-2.5S21.88 11 20.5 11z"/></svg>
                <span>AI 助手</span>
            </a>
            <a class="nav-item" href="../Users/jiyu.php">
                <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
                <span>反极域</span>
            </a>
            <a class="nav-item" href="../Users/html.php">
                <svg viewBox="0 0 24 24"><path d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg>
                <span>HTML 编译器</span>
            </a>
            <a class="nav-item" href="../Users/game.php">
                <svg viewBox="0 0 24 24"><path d="M21 6H3c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-10 7H8v3H6v-3H3v-2h3V8h2v3h3v2z"/></svg>
                <span>游戏下载</span>
            </a>
            <a class="nav-item" href="../Users/edge.php">
                <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93z"/></svg>
                <span>浏览器</span>
            </a>
        </div>
        <div class="user-info">
            <div class="name"><?php echo htmlspecialchars($username); ?></div>
            <div class="role"><?php echo $role === '站长' ? '站长' : ($role === 'Admin' ? '管理员' : '用户'); ?></div>
            <button class="logout-btn" onclick="logout()">退出登录</button>
        </div>
    </div>

    <div class="main-content">
        <div class="page-header">
            <h1>仪表盘</h1>
            <p>欢迎回来，<?php echo htmlspecialchars($username); ?></p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?php echo count(json_decode(file_get_contents(__DIR__ . '/../data/users.json'), true) ?: []); ?></div>
                <div class="stat-label">总用户数</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php 
                    $users = json_decode(file_get_contents(__DIR__ . '/../data/users.json'), true) ?: [];
                    $adminCount = 0;
                    foreach ($users as $u) {
                        if (($u['role'] ?? '') === 'Admin' || ($u['role'] ?? '') === '站长') {
                            $adminCount++;
                        }
                    }
                    echo $adminCount;
                ?></div>
                <div class="stat-label">管理员</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo date('H:i'); ?></div>
                <div class="stat-label">当前时间</div>
            </div>
        </div>
        
        <div class="card-container">
            <div class="card" onclick="window.location.href='dir.php'">
                <div class="card-icon"><svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg></div>
                <div class="card-title">用户管理</div>
                <div class="card-desc">管理所有用户</div>
            </div>
            <div class="card" onclick="window.location.href='logs.php'">
                <div class="card-icon"><svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg></div>
                <div class="card-title">系统日志</div>
                <div class="card-desc">查看操作记录</div>
            </div>
            <div class="card" onclick="window.location.href='backup.php'">
                <div class="card-icon"><svg viewBox="0 0 24 24"><path d="M19 12v7H5v-7H3v7c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2v-7h-2z"/></svg></div>
                <div class="card-title">数据备份</div>
                <div class="card-desc">导出/导入数据</div>
            </div>
        </div>
    </div>

    <script>
        function logout() {
            if (confirm("确定要退出登录吗？")) {
                window.location.href = "../data/logout.php";
            }
        }
    </script>
</body>
</html>