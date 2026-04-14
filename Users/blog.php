<?php
session_start();
$username = $_SESSION['username'] ?? '';
$role = $_SESSION['role'] ?? '';
$isLoggedIn = isset($_SESSION['username']);

if (!$isLoggedIn) {
    header('Location: main.php?action=login');
    exit;
}

// 确保用户博客目录存在
$userBlogDir = __DIR__ . '/../blogs/' . $username;
if (!file_exists($userBlogDir)) {
    mkdir($userBlogDir, 0777, true);
}

// 默认查看所有文章
$viewAll = true;

// 处理新建文章
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    
    if ($title && $content) {
        // 创建文章文件夹
        $articleDir = $userBlogDir . '/' . preg_replace('/[^\w\s-]/', '', $title);
        $articleDir = str_replace(' ', '_', $articleDir);
        
        if (!file_exists($articleDir)) {
            mkdir($articleDir, 0777, true);
            
            // 保存文章数据
            $articleData = [
                'title' => $title,
                'content' => $content,
                'author' => $username,
                'created_at' => date('Y-m-d H:i:s'),
                'type' => 'text'
            ];
            
            file_put_contents($articleDir . '/article.json', json_encode($articleData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            
            // 处理文件上传
            if (isset($_FILES['media']) && $_FILES['media']['error'] === UPLOAD_ERR_OK) {
                $fileName = basename($_FILES['media']['name']);
                $targetFile = $articleDir . '/' . $fileName;
                move_uploaded_file($_FILES['media']['tmp_name'], $targetFile);
                
                // 更新文章类型
                $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $articleData['type'] = in_array($ext, ['jpg', 'jpeg', 'png', 'gif']) ? 'image' : 
                                      (in_array($ext, ['mp4', 'avi', 'mov']) ? 'video' : 'file');
                $articleData['media_file'] = $fileName;
                file_put_contents($articleDir . '/article.json', json_encode($articleData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            }
            
            $message = '文章创建成功！';
        } else {
            $error = '文章标题已存在';
        }
    } else {
        $error = '请填写标题和内容';
    }
}

// 获取文章
$allArticles = [];
if ($viewAll) {
    // 获取所有用户的文章
    $blogsDir = __DIR__ . '/../blogs';
    if (file_exists($blogsDir)) {
        $userDirs = glob($blogsDir . '/*', GLOB_ONLYDIR);
        foreach ($userDirs as $userDir) {
            $userName = basename($userDir);
            $articleDirs = glob($userDir . '/*', GLOB_ONLYDIR);
            foreach ($articleDirs as $articleDir) {
                $articleFile = $articleDir . '/article.json';
                if (file_exists($articleFile)) {
                    $articleData = json_decode(file_get_contents($articleFile), true);
                    if ($articleData) {
                        $articleData['folder'] = basename($articleDir);
                        $articleData['user'] = $userName;
                        $allArticles[] = $articleData;
                    }
                }
            }
        }
    }
    usort($allArticles, function($a, $b) {
        return strtotime($b['created_at']) - strtotime($a['created_at']);
    });
} else {
    // 获取当前用户的所有文章
    if (file_exists($userBlogDir)) {
        $folders = glob($userBlogDir . '/*', GLOB_ONLYDIR);
        foreach ($folders as $folder) {
            $articleFile = $folder . '/article.json';
            if (file_exists($articleFile)) {
                $articleData = json_decode(file_get_contents($articleFile), true);
                if ($articleData) {
                    $articleData['folder'] = basename($folder);
                    $allArticles[] = $articleData;
                }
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
    <title>博客系统</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Microsoft YaHei", Arial, sans-serif; }
        body { background: #f5f7fa; min-height: 100vh; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { color: #1a1a2e; }
        .btn { padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; }
        .btn:hover { background: #764ba2; }
        .message { padding: 15px; background: #c6f6d5; color: #276749; border-radius: 8px; margin-bottom: 20px; }
        .error { padding: 15px; background: #feb2b2; color: #c53030; border-radius: 8px; margin-bottom: 20px; }
        .create-form, .articles-grid { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: #4a5568; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 2px solid #e2e8f0; border-radius: 8px; }
        .form-group textarea { height: 150px; resize: vertical; }
        .articles-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        .article-card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; }
        .article-title { font-size: 18px; font-weight: 600; color: #1a1a2e; margin-bottom: 10px; }
        .article-content { color: #718096; margin-bottom: 10px; font-size: 14px; }
        .article-meta { font-size: 12px; color: #a0aec0; }
        .back-btn { display: inline-block; margin-bottom: 20px; color: #667eea; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <a href="main.php" class="back-btn">← 返回用户中心</a>
        
        <div class="header">
            <h1>博客</h1>
            <div>
                <button class="btn" onclick="showCreateModal()">新建文章</button>
            </div>
        </div>
        
        <?php if (isset($message)): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="create-form" id="createForm" style="display: none;">
            <h3>新建文章</h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="create">
                <div class="form-group">
                    <label>文章标题</label>
                    <input type="text" name="title" required>
                </div>
                <div class="form-group">
                    <label>文章内容</label>
                    <textarea name="content" required></textarea>
                </div>
                <div class="form-group">
                    <label>上传图片/视频（可选）</label>
                    <input type="file" name="media" accept="image/*,video/*">
                </div>
                <div class="form-group">
                    <button type="submit" class="btn">发布文章</button>
                    <button type="button" class="btn" onclick="document.getElementById('createForm').style.display='none'" style="background: #e2e8f0; color: #4a5568;">取消</button>
                </div>
            </form>
        </div>
        
        <div class="articles-grid">
            <?php if (empty($allArticles)): ?>
                <p style="color: #718096; text-align: center; width: 100%;">还没有任何文章</p>
            <?php else: ?>
                <?php foreach ($allArticles as $article): ?>
                <div class="article-card" onclick="window.location.href='blog_view.php?article=<?php echo urlencode($article['folder']); ?>&user=<?php echo urlencode($article['user'] ?? $username); ?>'">
                    <div class="article-title"><?php echo htmlspecialchars($article['title']); ?></div>
                    <div class="article-content"><?php echo nl2br(htmlspecialchars(substr($article['content'], 0, 100) . '...')); ?></div>
                    <div class="article-meta">
                        作者: <?php echo htmlspecialchars($article['user'] ?? $article['author']); ?> | 
                        时间: <?php echo $article['created_at']; ?> | 
                        类型: <?php echo $article['type']; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        function showCreateModal() {
            document.getElementById('createForm').style.display = 'block';
        }
    </script>
</body>
</html>