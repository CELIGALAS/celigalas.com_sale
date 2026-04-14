<?php
session_start();

$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
$role = $_SESSION['role'] ?? '';
$isValidAdmin = $isAdmin && ($role === 'Admin' || $role === '站长');

if (!$isValidAdmin) {
    header('Location: ../Users/main.php?action=login');
    exit;
}

$message = '';
$logFile = __DIR__ . '/../data/logs.json';

if (!file_exists($logFile)) {
    file_put_contents($logFile, json_encode([], JSON_PRETTY_PRINT));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $logs = json_decode(file_get_contents($logFile), true) ?: [];
    $currentUserRole = $_SESSION['role'] ?? '';
    
    if ($_POST['action'] === 'clear') {
        // 只有站长可以清空日志
        if ($currentUserRole === '站长') {
            file_put_contents($logFile, json_encode([], JSON_PRETTY_PRINT));
            $message = '日志已清空';
        } else {
            $message = '只有站长可以清空日志';
        }
    } elseif ($_POST['action'] === 'export') {
        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename=logs_' . date('Y-m-d') . '.json');
        echo json_encode($logs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
}

$logs = array_reverse(json_decode(file_get_contents($logFile), true) ?: []);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>日志查看 - 管理后台</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Microsoft YaHei", Arial, sans-serif; }
        body { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-height: 100vh; padding: 30px 20px; }
        .container { max-width: 1000px; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 30px; padding: 25px; background: rgba(255,255,255,0.95); border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.15); }
        .header h1 { color: #1a1a2e; font-size: 24px; margin-bottom: 10px; }
        .back-link { display: inline-block; margin-bottom: 20px; color: #667eea; text-decoration: none; font-size: 14px; }
        .card { background: rgba(255,255,255,0.95); border-radius: 16px; padding: 20px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .toolbar { display: flex; gap: 10px; margin-bottom: 20px; }
        .btn { padding: 10px 20px; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
        .btn-danger { background: #feb2b2; color: #c53030; }
        .btn-secondary { background: #e2e8f0; color: #4a5568; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        th { background: #f7fafc; color: #4a5568; font-weight: 600; }
        .log-time { color: #718096; font-size: 13px; }
        .log-action { padding: 4px 10px; border-radius: 4px; font-size: 12px; }
        .log-login { background: #c6f6d5; color: #276749; }
        .log-logout { background: #feebc8; color: #c05621; }
        .empty { text-align: center; color: #718096; padding: 40px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
        <div class="header">
            <h1>操作日志</h1>
            <p>查看用户登录及操作记录</p>
        </div>

        <div class="card">
            <div class="toolbar">
                <form method="POST"><input type="hidden" name="action" value="export"><button type="submit" class="btn btn-secondary">导出日志</button></form>
                <?php if ($_SESSION['role'] ?? '' === '站长'): ?>
                <form method="POST" onsubmit="return confirm('确定要清空所有日志吗？')"><input type="hidden" name="action" value="clear"><button type="submit" class="btn btn-danger">清空日志</button></form>
                <?php endif; ?>
            </div>

            <?php if (count($logs) > 0): ?>
                <table>
                    <thead><tr><th>时间</th><th>用户名</th><th>操作类型</th><th>详情</th><th>IP</th></tr></thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                        <tr>
                            <td class="log-time"><?php echo $log['time'] ?? '-'; ?></td>
                            <td><?php echo htmlspecialchars($log['username'] ?? '-'); ?></td>
                            <td><span class="log-action <?php echo ($log['action'] ?? '') === '登录' ? 'log-login' : (($log['action'] ?? '') === '退出' ? 'log-logout' : ''); ?>"><?php echo $log['action'] ?? '-'; ?></span></td>
                            <td><?php echo htmlspecialchars($log['detail'] ?? ''); ?></td>
                            <td><?php echo $log['ip'] ?? '-'; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty">暂无日志记录</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>