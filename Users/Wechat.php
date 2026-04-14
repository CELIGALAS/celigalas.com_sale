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
    <title>微信支付 - CELI-Plus</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Microsoft YaHei", Arial, sans-serif; }
        body { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-height: 100vh; padding: 40px 20px; }
        .container { max-width: 500px; margin: 0 auto; }
        .back-btn { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 30px; padding: 10px 20px; background: rgba(255,255,255,0.2); color: white; text-decoration: none; border-radius: 10px; font-size: 14px; }
        .back-btn:hover { background: rgba(255,255,255,0.3); }
        .back-btn svg { width: 18px; height: 18px; fill: white; }
        .card { background: rgba(255,255,255,0.95); border-radius: 16px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); text-align: center; }
        .card h1 { color: #1a1a2e; font-size: 24px; margin-bottom: 20px; }
        .qr-code { width: 250px; height: 250px; margin: 20px auto; background: #f7fafc; border-radius: 12px; display: flex; align-items: center; justify-content: center; border: 2px solid #e2e8f0; }
        .qr-placeholder { color: #718096; font-size: 14px; }
        .price { font-size: 32px; font-weight: 700; color: #07c160; margin: 20px 0; }
        .info { background: #f7fafc; padding: 15px; border-radius: 10px; margin: 20px 0; text-align: left; }
        .info p { color: #4a5568; font-size: 14px; margin-bottom: 8px; }
        .info p:last-child { margin-bottom: 0; }
        .btn { display: block; width: 100%; padding: 15px; background: linear-gradient(135deg, #07c160 0%, #06ad56 100%); color: white; border: none; border-radius: 12px; font-size: 16px; font-weight: 600; cursor: pointer; margin-top: 20px; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(7,193,96,0.3); }
    </style>
</head>
<body>

        <div class="card">
            <h1>微信支付</h1>
            
            <div class="price">¥ <?php echo $price; ?></div>
            
            <div class="qr-code">
                <img src="../data/Wechatpay.jpg" alt="微信支付二维码" style="max-width: 100%; max-height: 100%; border-radius: 8px;">
            </div>
            
            <div class="info">
                <p><strong>套餐：</strong>CELI-Plus <?php echo htmlspecialchars($name); ?></p>
                <p><strong>支付金额：</strong>¥<?php echo $price; ?></p>
                <p><strong>收款人：</strong>陈修同</p>
            </div>
        </div>
    </div>
</body>
</html>