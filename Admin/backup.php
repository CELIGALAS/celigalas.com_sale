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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'export') {
        $usersFile = __DIR__ . '/../data/users.json';
        $users = json_decode(file_get_contents($usersFile), true);
        
        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename=users_backup_' . date('Y-m-d') . '.json');
        echo json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    if ($action === 'import') {
        if (!isset($_FILES['backupFile']) || $_FILES['backupFile']['error'] !== UPLOAD_ERR_OK) {
            $message = '请选择要导入的文件';
        } else {
            $content = file_get_contents($_FILES['backupFile']['tmp_name']);
            $data = json_decode($content, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                $message = '文件格式错误';
            } else {
$usersFile = __DIR__ . '/../data/users.json';
                file_put_contents($usersFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                $message = '导入成功！共 ' . count($data) . ' 条记录';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>数据备份 - 管理后台</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Microsoft YaHei", Arial, sans-serif; }
        body { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-height: 100vh; padding: 30px 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 30px; padding: 25px; background: rgba(255,255,255,0.95); border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.15); }
        .header::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #667eea); background-size: 300% 100%; animation: gradientMove 4s linear infinite; border-radius: 16px 16px 0 0; }
        @keyframes gradientMove { 0% { background-position: 0% 50%; } 100% { background-position: 300% 50%; } }
        .header h1 { color: #1a1a2e; font-size: 24px; margin-bottom: 10px; }
        .back-link { display: inline-block; margin-bottom: 20px; color: #667eea; text-decoration: none; font-size: 14px; }
        .back-link:hover { color: #764ba2; }
        .card { background: rgba(255,255,255,0.95); border-radius: 16px; padding: 30px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .card h2 { color: #1a1a2e; font-size: 18px; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #e2e8f0; }
        .btn { padding: 12px 25px; border: none; border-radius: 10px; font-size: 15px; font-weight: 600; cursor: pointer; transition: all 0.3s; margin-right: 10px; }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(102,126,234,0.3); }
        .btn-secondary { background: white; color: #4a5568; border: 2px solid #e2e8f0; }
        .btn-secondary:hover { border-color: #667eea; color: #667eea; }
        .message { padding: 15px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; }
        .message-success { background: #f0fff4; color: #276749; border: 1px solid #9ae6b4; }
        .message-error { background: #fff5f5; color: #c53030; border: 1px solid #feb2b2; }
        .file-input { display: none; }
        .file-label { display: inline-block; padding: 12px 25px; background: #f7fafc; border: 2px dashed #e2e8f0; border-radius: 10px; cursor: pointer; color: #4a5568; font-size: 14px; transition: all 0.3s; }
        .file-label:hover { border-color: #667eea; color: #667eea; }
        .info { color: #718096; font-size: 13px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>数据备份与恢复</h1>
            <p>导出用户数据或从备份文件恢复</p>
        </div>

        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, '成功') !== false ? 'message-success' : 'message-error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <h2>导出数据</h2>
            <p class="info">将所有用户数据导出为 JSON 文件，可用于备份或迁移</p>
            <br>
            <form method="POST">
                <input type="hidden" name="action" value="export">
                <button type="submit" class="btn btn-primary">导出用户数据</button>
            </form>
        </div>

        <div class="card">
            <h2>导入数据</h2>
            <p class="info">从备份文件恢复用户数据（将覆盖现有数据）</p>
            <br>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="import">
                <input type="file" name="backupFile" id="backupFile" class="file-input" accept=".json" onchange="document.getElementById('fileName').textContent = this.files[0]?.name || '未选择文件'">
                <label for="backupFile" class="file-label" id="fileName">选择 JSON 备份文件</label>
                <span id="fileNameDisplay" style="margin-left: 10px; color: #4a5568;"></span>
                <br><br>
                <button type="submit" class="btn btn-secondary">导入数据</button>
            </form>
        </div>
    </div>
</body>
</html>