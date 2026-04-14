<?php
session_start();
$username = $_SESSION['username'] ?? '';
$isLoggedIn = isset($_SESSION['username']);

if (!$isLoggedIn) {
    header('Location: main.php?action=login');
    exit;
}

$articleUser = $_GET['user'] ?? '';
$articleTitle = $_GET['article'] ?? '';

if (!$articleUser || !$articleTitle) {
    header('Location: blog.php');
    exit;
}

// 验证用户权限
if ($articleUser !== $username) {
    die('无权编辑此文章');
}

// 获取文章数据
$articleDir = __DIR__ . '/../blogs/' . $articleUser . '/' . $articleTitle;
$articleFile = $articleDir . '/article.json';

if (!file_exists($articleFile)) {
    die('文章不存在');
}

$articleData = json_decode(file_get_contents($articleFile), true);

// 处理更新
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    
    if ($title && $content) {
        // 如果标题改变，需要重命名文件夹
        $newTitle = preg_replace('/[^\w\s-]/', '', $title);
        $newTitle = str_replace(' ', '_', $newTitle);
        
        if ($newTitle !== $articleTitle) {
            $newDir = __DIR__ . '/../blogs/' . $articleUser . '/' . $newTitle;
            if (!file_exists($newDir)) {
                rename($articleDir, $newDir);
                $articleDir = $newDir;
                $articleTitle = $newTitle;
            } else {
                $error = '新标题已存在';
            }
        }
        
        if (!isset($error)) {
            // 更新文章数据
            $articleData['title'] = $title;
            $articleData['content'] = $content;
            $articleData['updated_at'] = date('Y-m-d H:i:s');
            
            // 处理文件上传
            if (isset($_FILES['media']) && $_FILES['media']['error'] === UPLOAD_ERR_OK) {
                // 删除旧文件
                if (isset($articleData['media_file'])) {
                    $oldFile = $articleDir . '/' . $articleData['media_file'];
                    if (file_exists($oldFile)) {
                        unlink($oldFile);
                    }
                }
                
                $fileName = basename($_FILES['media']['name']);
                $targetFile = $articleDir . '/' . $fileName;
                move_uploaded_file($_FILES['media']['tmp_name'], $targetFile);
                
                $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $articleData['type'] = in_array($ext, ['jpg', 'jpeg', 'png', 'gif']) ? 'image' : 
                                      (in_array($ext, ['mp4', 'avi', 'mov']) ? 'video' : 'text');
                $articleData['media_file'] = $fileName;
            }
            
            file_put_contents($articleDir . '/article.json', json_encode($articleData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $message = '文章已更新';
        }
    } else {
        $error = '请填写标题和内容';
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>编辑文章</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Microsoft YaHei", Arial, sans-serif; }
        body { background: #f5f7fa; min-height: 100vh; }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .header { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        .header h1 { color: #1a1a2e; }
        .btn { padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; }
        .btn:hover { background: #764ba2; }
        .message { padding: 15px; background: #c6f6d5; color: #276749; border-radius: 8px; margin-bottom: 20px; }
        .error { padding: 15px; background: #feb2b2; color: #c53030; border-radius: 8px; margin-bottom: 20px; }
        .form-container { background: white; padding: 30px; border-radius: 10px; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #4a5568; font-weight: 600; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; }
        .form-group textarea { height: 300px; resize: vertical; }
        .back-btn { display: inline-block; margin-bottom: 20px; color: #667eea; text-decoration: none; }
        .current-media { margin-top: 15px; padding: 15px; background: #f7fafc; border-radius: 8px; }
        .current-media img, .current-media video { max-width: 200px; max-height: 150px; border-radius: 6px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <a href="blog_view.php?article=<?php echo urlencode($articleTitle); ?>&user=<?php echo urlencode($articleUser); ?>" class="back-btn">← 返回文章</a>
        
        <div class="header">
            <h1>编辑文章</h1>
        </div>
        
        <?php if (isset($message)): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="form-container">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="update">
                
                <div class="form-group">
                    <label>文章标题</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($articleData['title']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>文章内容</label>
                    <textarea name="content" required><?php echo htmlspecialchars($articleData['content']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>上传图片/视频（可选，将替换现有文件）</label>
                    <input type="file" name="media" accept="image/*,video/*">
                    
                    <?php if (isset($articleData['media_file'])): ?>
                    <div class="current-media">
                        <strong>当前文件:</strong> <?php echo $articleData['media_file']; ?>
                        <?php 
                        $mediaFile = $articleDir . '/' . $articleData['media_file'];
                        $ext = strtolower(pathinfo($articleData['media_file'], PATHINFO_EXTENSION));
                        
                        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])): ?>
                            <br><img src="../blogs/<?php echo $articleUser . '/' . $articleTitle . '/' . $articleData['media_file']; ?>" alt="当前图片">
                        <?php elseif (in_array($ext, ['mp4', 'avi', 'mov'])): ?>
                            <br><video controls style="max-width: 200px; max-height: 150px;">
                                <source src="../blogs/<?php echo $articleUser . '/' . $articleTitle . '/' . $articleData['media_file']; ?>" type="video/<?php echo $ext; ?>">
                            </video>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn">更新文章</button>
                    <button type="button" class="btn" onclick="window.location.href='blog_view.php?article=<?php echo urlencode($articleTitle); ?>&user=<?php echo urlencode($articleUser); ?>'" style="background: #e2e8f0; color: #4a5568; margin-left: 10px;">取消</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>