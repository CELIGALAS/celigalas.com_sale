<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: ../index.php');
    exit;
}

$days = $_GET['days'] ?? 0;
$price = $_GET['price'] ?? 0;

$names = [
    1 => '1天',
    7 => '一周',
    30 => '1月',
    90 => '3月',
    365 => '1年',
    1095 => '3年',
    99999 => '永久'
];
$name = $names[$days] ?? '';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>选择支付方式 - CELI-Plus</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Microsoft YaHei", Arial, sans-serif; }
        body { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-height: 100vh; padding: 40px 20px; }
        .container { max-width: 600px; margin: 0 auto; }
        .back-btn { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 30px; padding: 10px 20px; background: rgba(255,255,255,0.2); color: white; text-decoration: none; border-radius: 10px; font-size: 14px; }
        .back-btn:hover { background: rgba(255,255,255,0.3); }
        .back-btn svg { width: 18px; height: 18px; fill: white; }
        .card { background: rgba(255,255,255,0.95); border-radius: 16px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .card h1 { color: #1a1a2e; font-size: 24px; text-align: center; margin-bottom: 20px; }
        .order-info { background: #f7fafc; padding: 15px; border-radius: 10px; margin-bottom: 25px; text-align: center; }
        .order-info .name { font-size: 18px; font-weight: 600; color: #1a1a2e; }
        .order-info .price { font-size: 32px; font-weight: 700; color: #e53e3e; margin-top: 10px; }
        .pay-options { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .pay-option { background: #f7fafc; border: 2px solid #e2e8f0; border-radius: 12px; padding: 25px; text-align: center; cursor: pointer; transition: all 0.3s; }
        .pay-option:hover { border-color: #667eea; transform: translateY(-3px); box-shadow: 0 10px 25px rgba(102,126,234,0.2); }
        .pay-icon { width: 60px; height: 60px; margin: 0 auto 15px; border-radius: 12px; display: flex; align-items: center; justify-content: center; }
        .pay-icon.wechat { background: #07c160; }
        .pay-icon.cash { background: #f093fb; }
        .pay-icon svg { width: 30px; height: 30px; fill: white; }
        .pay-title { font-size: 16px; font-weight: 600; color: #1a1a2e; }
        .pay-desc { font-size: 13px; color: #718096; margin-top: 5px; }
    </style>
</head>
<body>

        <div class="card">
            <h1>选择支付方式</h1>
            
            <div class="order-info">
                <div class="name">CELI-Plus <?php echo htmlspecialchars($name); ?></div>
                <div class="price">¥ <?php echo $price; ?></div>
            </div>

            <div class="pay-options">
                <div class="pay-option" onclick="window.location.href='Wechat.php?days=<?php echo $days; ?>&price=<?php echo $price; ?>&name=<?php echo urlencode($name); ?>'">
                    <div class="pay-icon wechat">
                        <svg viewBox="0 0 24 24"><path d="M9.5 4C5.36 4 2 6.69 2 10c0 1.63.77 3.08 1.97 4.07L3 17l2.5-1.5c.77.38 1.62.59 2.5.59 3.58 0 6.5-2.16 6.5-4.83S13.08 4 9.5 4zm0 7c-1.39 0-2.5-1.12-2.5-2.5S8.11 6 9.5 6 12 7.12 12 8.5 10.89 11 9.5 11zm5.5-4c0-2.07-1.6-3.75-3.58-3.75-1.24 0-2.33.68-2.92 1.68.02.09.04.18.04.27 0 1.93 1.6 3.5 3.58 3.5.19 0 .38-.02.56-.04-.59-1-1.03-1.66-1.68-1.66z"/></svg>
                    </div>
                    <div class="pay-title">微信支付</div>
                    <div class="pay-desc">线上快捷支付</div>
                </div>

                <div class="pay-option" onclick="window.location.href='xianjin.php?days=<?php echo $days; ?>&price=<?php echo $price; ?>&name=<?php echo urlencode($name); ?>'">
                    <div class="pay-icon cash">
                        <svg viewBox="0 0 24 24"><path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.35 3.98 3.93V23h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/></svg>
                    </div>
                    <div class="pay-title">现金支付</div>
                    <div class="pay-desc">线下面对面交易</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>