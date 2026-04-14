<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: ../index.php');
    exit;
}

$days = $_GET['days'] ?? 0;
$price = $_GET['price'] ?? 0;
$name = $_GET['name'] ?? '';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>现金支付 - CELI-Plus</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Microsoft YaHei", Arial, sans-serif; }
        body { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-height: 100vh; padding: 40px 20px; }
        .container { max-width: 500px; margin: 0 auto; }
        .back-btn { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 30px; padding: 10px 20px; background: rgba(255,255,255,0.2); color: white; text-decoration: none; border-radius: 10px; font-size: 14px; }
        .back-btn:hover { background: rgba(255,255,255,0.3); }
        .back-btn svg { width: 18px; height: 18px; fill: white; }
        .card { background: rgba(255,255,255,0.95); border-radius: 16px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .card h1 { color: #1a1a2e; font-size: 24px; text-align: center; margin-bottom: 20px; }
        .price { font-size: 32px; font-weight: 700; color: #f093fb; text-align: center; margin: 20px 0; }
        .info { background: #f7fafc; padding: 20px; border-radius: 12px; margin: 20px 0; }
        .info p { color: #4a5568; font-size: 15px; margin-bottom: 12px; }
        .info p:last-child { margin-bottom: 0; }
        .info strong { color: #1a1a2e; }
        .contact-card { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 12px; padding: 20px; text-align: center; color: white; margin-top: 20px; }
        .contact-card p { margin-bottom: 8px; }
        .contact-card .name { font-size: 18px; font-weight: 600; }
    </style>
</head>
<body>

        <div class="card">
            <h1>现金支付</h1>
            
            <div class="price">¥ <?php echo $price; ?></div>

            <div class="info">
                <p><strong>套餐：</strong>CELI-Plus <?php echo htmlspecialchars($name); ?></p>
                <p><strong>有效期：</strong><?php echo $days == 99999 ? '永久' : $days . '天'; ?></p>
                <p><strong>支付金额：</strong>¥<?php echo $price; ?></p>
            </div>
        </div>
    </div>
</body>
</html>