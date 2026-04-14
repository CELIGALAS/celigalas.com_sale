<?php
session_start();
$username = $_SESSION['username'] ?? '';
$isLoggedIn = isset($_SESSION['username']);

// 获取所有用户的文章
$blogsDir = __DIR__ . '/../blogs';
$allArticles = [];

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

// 按时间倒序排序
usort($allArticles, function($a, $b) {
    return strtotime($b['created_at']) - strtotime($a['created_at']);
});
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>公共博客</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Microsoft YaHei", Arial, sans-serif; }
        body { background: #f5f7fa; min-height: 100vh; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { color: #1a1a2e; }
        .btn { padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; }
        .btn:hover { background: #764ba2; }
        .articles-grid { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        .articles-grid h2 { color: #1a1a2e; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #e2e8f0; }
        .articles-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        .article-card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; cursor: pointer; transition: all 0.3s; }
        .article-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .article-title { font-size: 18px; font-weight: 600; color: #1a1a2e; margin-bottom: 10px; }
        .article-content { color: #718096; margin-bottom: 10px; font-size: 14px; line-height: 1.5; }
        .article-meta { font-size: 12px; color: #a0aec0; }
        .back-btn { display: inline-block; margin-bottom: 20px; color: #667eea; text-decoration: none; }
        .empty-state { text-align: center; padding: 40px; color: #718096; }
        .type-badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 11px; margin-left: 5px; }
        .type-text { background: #c6f6d5; color: #276749; }
        .type-image { background: #fed7d7; color: #c53030; }
        .type-video { background: #bee3f8; color: #2c5282; }
    </style>
</head>
<body>
    <div class="container">
        <a href="main.php" class="back-btn">← 返回用户中心</a>
        
        <div class="header">
            <h1>公共博客</h1>
            <?php if ($isLoggedIn): ?>
            <button class="btn" onclick="window.location.href='blog.php'">我的博客</button>
            <?php else: ?>
            <button class="btn" onclick="window.location.href='main.php?action=login'">登录后发布文章</button>
            <?php endif; ?>
        </div>
        
        <div class="articles-grid">
            <h2>所有文章 (<?php echo count($allArticles); ?>篇)</h2>
            
            <?php if (empty($allArticles)): ?>
                <div class="empty-state">
                    <p>还没有文章发布</p>
                    <?php if (!$isLoggedIn): ?>
                    <p style="margin-top: 10px;"><a href="main.php?action=login" style="color: #667eea;">登录后发布第一篇文章</a></p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="articles-list">
                    <?php foreach ($allArticles as $article): ?>
                    <div class="article-card" onclick="window.location.href='blog_view.php?user=<?php echo urlencode($article['user']); ?>&article=<?php echo urlencode($article['folder']); ?>'">
                        <div class="article-title">
                            <?php echo htmlspecialchars($article['title']); ?>
                            <span class="type-badge type-<?php echo $article['type']; ?>"><?php echo $article['type']; ?></span>
                        </div>
                        <div class="article-content">
                            <?php echo nl2br(htmlspecialchars(substr($article['content'], 0, 100) . '...')); ?>
                        </div>
                        <div class="article-meta">
                            作者: <?php echo htmlspecialchars($article['author']); ?> | 
                            时间: <?php echo $article['created_at']; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        // 添加类型样式
        document.addEventListener('DOMContentLoaded', function() {
            var badges = document.querySelectorAll('.type-badge');
            badges.forEach(function(badge) {
                var type = badge.textContent;
                if (type === 'image') badge.classList.add('type-image');
                else if (type === 'video') badge.classList.add('type-video');
                else badge.classList.add('type-text');
            });
        });
    </script>
</body>
</html>