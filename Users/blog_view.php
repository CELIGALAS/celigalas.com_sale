<?php
session_start();
$username = $_SESSION['username'] ?? '';
$role = $_SESSION['role'] ?? '';
$isLoggedIn = isset($_SESSION['username']);
$isAdmin = ($role === 'Admin' || $role === '站长');

$articleUser = $_GET['user'] ?? '';
$articleTitle = $_GET['article'] ?? '';

if (!$articleUser || !$articleTitle) {
    header('Location: blog_public.php');
    exit;
}

// 获取文章数据
$articleDir = __DIR__ . '/../blogs/' . $articleUser . '/' . $articleTitle;
$articleFile = $articleDir . '/article.json';

if (!file_exists($articleFile)) {
    die('文章不存在');
}

$articleData = json_decode(file_get_contents($articleFile), true);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($articleData['title']); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Microsoft YaHei", Arial, sans-serif; }
        body { background: #f5f7fa; min-height: 100vh; }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .article-header { background: white; padding: 30px; border-radius: 10px; margin-bottom: 20px; }
        .article-title { font-size: 28px; color: #1a1a2e; margin-bottom: 10px; }
        .article-meta { color: #718096; font-size: 14px; margin-bottom: 20px; }
        .article-content { background: white; padding: 30px; border-radius: 10px; margin-bottom: 20px; line-height: 1.6; }
        .article-media { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; text-align: center; }
        .article-media img, .article-media video { max-width: 100%; max-height: 400px; border-radius: 8px; }
        .back-btn { display: inline-block; margin-bottom: 20px; color: #667eea; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <a href="blog_public.php" class="back-btn">← 返回公共博客</a>
        <?php if ($isLoggedIn && $articleUser === $username): ?>
        <a href="blog.php" style="margin-left: 15px; color: #667eea; text-decoration: none;">我的博客</a>
        <?php endif; ?>
        
        <div class="article-header">
            <h1 class="article-title"><?php echo htmlspecialchars($articleData['title']); ?></h1>
            <div class="article-meta">
                作者: <?php echo htmlspecialchars($articleData['author']); ?> | 
                发布时间: <?php echo $articleData['created_at']; ?> | 
                类型: <?php echo $articleData['type']; ?>
                <?php if ($isLoggedIn && ($articleUser === $username || $isAdmin)): ?>
                <div style="margin-top: 15px;">
                    <?php if ($articleUser === $username): ?>
                    <button onclick="editArticle()" style="padding: 8px 16px; background: #667eea; color: white; border: none; border-radius: 6px; cursor: pointer; margin-right: 10px;">编辑</button>
                    <?php endif; ?>
                    <button onclick="deleteArticle()" style="padding: 8px 16px; background: #e53e3e; color: white; border: none; border-radius: 6px; cursor: pointer;">删除</button>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="article-content">
            <?php echo nl2br(htmlspecialchars($articleData['content'])); ?>
        </div>
        
        <?php if (isset($articleData['media_file'])): ?>
        <div class="article-media">
            <?php 
            $mediaFile = $articleDir . '/' . $articleData['media_file'];
            $ext = strtolower(pathinfo($articleData['media_file'], PATHINFO_EXTENSION));
            
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])): ?>
                <img src="../blogs/<?php echo $articleUser . '/' . $articleTitle . '/' . $articleData['media_file']; ?>" alt="文章图片">
            <?php elseif (in_array($ext, ['mp4', 'avi', 'mov'])): ?>
                <video controls>
                    <source src="../blogs/<?php echo $articleUser . '/' . $articleTitle . '/' . $articleData['media_file']; ?>" type="video/<?php echo $ext; ?>">
                    您的浏览器不支持视频播放
                </video>
            <?php else: ?>
                <p>文件: <a href="../blogs/<?php echo $articleUser . '/' . $articleTitle . '/' . $articleData['media_file']; ?>" download><?php echo $articleData['media_file']; ?></a></p>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
    
    <script>
        function editArticle() {
            if (confirm('确定要编辑这篇文章吗？')) {
                window.location.href = 'blog_edit.php?article=<?php echo urlencode($articleTitle); ?>&user=<?php echo urlencode($articleUser); ?>';
            }
        }
        
        function deleteArticle() {
            if (confirm('确定要删除这篇文章吗？此操作不可恢复！')) {
                fetch('blog_delete.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({
                        article: '<?php echo $articleTitle; ?>',
                        user: '<?php echo $articleUser; ?>'
                    })
                }).then(response => response.json())
                  .then(data => {
                      if (data.success) {
                          alert('文章已删除');
                          window.location.href = 'blog.php';
                      } else {
                          alert('删除失败: ' + data.message);
                      }
                  });
            }
        }
    </script>
</body>
</html>