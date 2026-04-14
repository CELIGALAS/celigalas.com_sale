<?php
session_start();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>订阅 CELI-Plus 套餐</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Microsoft YaHei", Arial, sans-serif; }
        body { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-height: 100vh; padding: 40px 20px; }
        .container { max-width: 900px; margin: 0 auto; }
        .back-btn { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 30px; padding: 10px 20px; background: rgba(255,255,255,0.2); color: white; text-decoration: none; border-radius: 10px; font-size: 14px; }
        .back-btn:hover { background: rgba(255,255,255,0.3); }
        .back-btn svg { width: 18px; height: 18px; fill: white; }
        .header { text-align: center; margin-bottom: 30px; padding: 30px; background: rgba(255,255,255,0.95); border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.15); }
        .header h1 { color: #1a1a2e; font-size: 28px; margin-bottom: 10px; }
        .header p { color: #718096; font-size: 15px; }
        .packages { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 15px; margin-bottom: 30px; }
        .package-card { background: rgba(255,255,255,0.95); border-radius: 16px; padding: 20px; text-align: center; cursor: pointer; transition: all 0.3s; border: 3px solid transparent; }
        .package-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(102,126,234,0.3); }
        .package-card.selected { border-color: #667eea; background: linear-gradient(135deg, rgba(102,126,234,0.1) 0%, rgba(118,75,162,0.1) 100%); }
        .package-card.recommended { border-color: #f093fb; position: relative; }
        .package-card.recommended::before { content: '推荐'; position: absolute; top: -10px; left: 50%; transform: translateX(-50%); background: linear-gradient(135deg, #f093fb, #f5576c); color: white; padding: 3px 12px; border-radius: 10px; font-size: 12px; }
        .package-name { font-size: 16px; font-weight: 600; color: #1a1a2e; margin-bottom: 8px; }
        .package-price { font-size: 28px; font-weight: 700; color: #e53e3e; }
        .package-price span { font-size: 14px; font-weight: 400; color: #718096; }
        .features { background: rgba(255,255,255,0.95); border-radius: 16px; padding: 25px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .features h2 { color: #1a1a2e; font-size: 18px; margin-bottom: 15px; }
        .feature-item { display: flex; align-items: center; gap: 12px; padding: 8px 0; color: #4a5568; font-size: 14px; }
        .feature-icon { width: 20px; height: 20px; background: #c6f6d5; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .feature-icon svg { width: 12px; height: 12px; fill: #276749; }
        .subscribe-btn { display: block; width: 100%; padding: 18px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 12px; font-size: 18px; font-weight: 600; cursor: pointer; transition: all 0.3s; }
        .subscribe-btn:hover { transform: translateY(-3px); box-shadow: 0 15px 35px rgba(102,126,234,0.4); }
        .subscribe-btn:disabled { background: #cbd5e0; cursor: not-allowed; }
        .contact { text-align: center; margin-top: 20px; color: rgba(255,255,255,0.7); font-size: 14px; }
    </style>
</head>
<body>

        <div class="header">
            <h1>CELI-Plus 套餐</h1>
            <p>解锁全部 AI 功能，无限对话次数</p>
        </div>

        <div class="packages">
            <div class="package-card" onclick="selectPackage(1, 1, this)">
                <div class="package-name">1天</div>
                <div class="package-price">¥1</div>
            </div>
            <div class="package-card" onclick="selectPackage(7, 4, this)">
                <div class="package-name">一周</div>
                <div class="package-price">¥4</div>
            </div>
            <div class="package-card recommended" onclick="selectPackage(30, 8, this)">
                <div class="package-name">1月</div>
                <div class="package-price">¥8</div>
            </div>
            <div class="package-card" onclick="selectPackage(90, 18, this)">
                <div class="package-name">3月</div>
                <div class="package-price">¥18</div>
            </div>
            <div class="package-card" onclick="selectPackage(365, 50, this)">
                <div class="package-name">1年</div>
                <div class="package-price">¥50</div>
            </div>
            <div class="package-card" onclick="selectPackage(1095, 120, this)">
                <div class="package-name">3年</div>
                <div class="package-price">¥120</div>
            </div>
            <div class="package-card" onclick="selectPackage(99999, 250, this)">
                <div class="package-name">永久</div>
                <div class="package-price">¥250</div>
            </div>
        </div>

        <div class="features">
            <h2>套餐权益</h2>
            <div class="feature-item">
                <div class="feature-icon"><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg></div>
                <span>AI 无限对话次数</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg></div>
                <span>优先客服支持</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg></div>
                <span>专属功能更新</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg></div>
                <span>最新模型，比肩DeepSeek</span>
            </div>
        </div>

        <button class="subscribe-btn" id="subBtn" onclick="goToPay()" disabled>请选择套餐</button>

        <div class="contact">如有疑问，请联系管理员</div>
        
        <p style="text-align: center; margin-top: 20px; color: rgba(255,255,255,0.5); font-size: 12px;">
            登录即代表了解 <a href="paymianze.php" target="_blank" style="color: rgba(255,255,255,0.7);">免责须知</a>
        </p>
    </div>

    <script>
        let selectedPackage = null;

        function selectPackage(days, price, el) {
            document.querySelectorAll('.package-card').forEach(card => card.classList.remove('selected'));
            el.classList.add('selected');
            selectedPackage = { days, price };
            const btn = document.getElementById('subBtn');
            btn.disabled = false;
            btn.textContent = '立即支付 ¥' + price;
        }

        function goToPay() {
            if (!selectedPackage) return;
            const names = {1:'1天',7:'一周',30:'1月',90:'3月',365:'1年',1095:'3年',99999:'永久'};
            window.location.href = 'pay.php?days=' + selectedPackage.days + '&price=' + selectedPackage.price + '&name=' + encodeURIComponent(names[selectedPackage.days]);
        }
    </script>
</body>
</html>