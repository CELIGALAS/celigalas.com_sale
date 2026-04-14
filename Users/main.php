<?php
session_start();
$username = $_SESSION['username'] ?? '';
$role = $_SESSION['role'] ?? '';
$isLoggedIn = isset($_SESSION['username']);
$isAdmin = ($role === 'Admin' || $role === '站长');
$action = $_GET['action'] ?? '';
$showLoginInModal = !$isLoggedIn || $action === 'login';

// Admin可以访问用户视图，站长可以访问用户视图（用于查看博客等）
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>用户中心 - CELI-GALAS</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Microsoft YaHei", Arial, sans-serif; }
        body { background: #f5f7fa; min-height: 100vh; display: flex; }
        .sidebar { width: 240px; background: white; box-shadow: 2px 0 10px rgba(0,0,0,0.05); display: flex; flex-direction: column; position: fixed; height: 100vh; left: 0; top: 0; z-index: 100; }
        .logo { padding: 25px 20px; border-bottom: 1px solid #eee; }
        .logo h2 { color: #667eea; font-size: 20px; font-weight: 700; }
        .logo span { font-size: 12px; color: #718096; }
        .nav-menu { flex: 1; padding: 20px 0; overflow-y: auto; }
        .nav-item { display: flex; align-items: center; padding: 14px 20px; color: #4a5568; text-decoration: none; transition: all 0.2s; cursor: pointer; border-left: 3px solid transparent; }
        .nav-item:hover, .nav-item.active { background: #f7fafc; color: #667eea; border-left-color: #667eea; }
        .nav-item svg { width: 20px; height: 20px; margin-right: 12px; fill: currentColor; }
        .user-info { padding: 20px; border-top: 1px solid #eee; background: #f7fafc; }
        .user-info .name { font-weight: 600; color: #1a1a2e; margin-bottom: 5px; }
        .user-info .role { font-size: 12px; color: #718096; }
        .main-content { flex: 1; margin-left: 240px; padding: 30px; min-height: 100vh; }
        .page-header { margin-bottom: 30px; }
        .page-header h1 { color: #1a1a2e; font-size: 24px; font-weight: 600; }
        .page-header p { color: #718096; margin-top: 5px; }
        .card-container { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px; }
        .card { background: white; border-radius: 12px; padding: 20px; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 2px 8px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 15px; }
        .card:hover { transform: translateX(5px); box-shadow: 0 8px 25px rgba(102,126,234,0.15); }
        .card-icon { width: 45px; height: 45px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .card-icon svg { width: 22px; height: 22px; fill: white; }
        .card-text { flex: 1; }
        .card-title { font-size: 15px; font-weight: 600; color: #1a1a2e; }
        .card-desc { color: #718096; font-size: 13px; margin-top: 3px; }
        .logout-btn { width: 100%; padding: 10px; background: #fee2e2; color: #dc2626; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; transition: all 0.2s; }
        .logout-btn:hover { background: #dc2626; color: white; }
        .login-btns { display: flex; gap: 10px; margin-top: 10px; }
        .login-btn, .register-btn { flex: 1; padding: 10px; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; transition: all 0.2s; }
        .login-btn { background: #667eea; color: white; }
        .login-btn:hover { background: #764ba2; }
        .register-btn { background: #f7fafc; color: #667eea; border: 1px solid #667eea; }
        .register-btn:hover { background: #667eea; color: white; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; }
        .modal.show { display: flex; }
        .modal-content { background: white; padding: 30px; border-radius: 16px; width: 400px; max-width: 90%; }
        .modal-content h3 { color: #1a1a2e; font-size: 20px; margin-bottom: 20px; text-align: center; }
        @media (max-width: 768px) {
            .sidebar { width: 60px; }
            .logo h2, .logo span, .user-info, .nav-item span, .card-desc { display: none; }
            .nav-item { justify-content: center; padding: 14px; }
            .nav-item svg { margin-right: 0; }
            .main-content { margin-left: 60px; }
            .card-container { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            <h2>CELI-GALAS</h2>
            <span>用户中心</span>
        </div>
        <div class="nav-menu">
            <a class="nav-item active" href="main.php">
                <svg viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                <span>首页</span>
            </a>
            <?php if ($isLoggedIn): ?>
            <a class="nav-item" href="dingyue.php">
                <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                <span>订阅套餐</span>
            </a>
            <a class="nav-item" href="AI.php">
                <svg viewBox="0 0 24 24"><path d="M20.5 11H19V7c0-1.1-.9-2-2-2h-4V3.5C13 2.12 11.88 1 10.5 1S8 2.12 8 3.5V5H4c-1.1 0-1.99.9-1.99 2v3.8H3.5c1.49 0 2.7 1.21 2.7 2.7s-1.21 2.7-2.7 2.7H2V20c0 1.1.9 2 2 2h3.8v-1.5c0-1.49 1.21-2.7 2.7-2.7 1.49 0 2.7 1.21 2.7 2.7V22H17c1.1 0 2-.9 2-2v-4h1.5c1.38 0 2.5-1.12 2.5-2.5S21.88 11 20.5 11z"/></svg>
                <span>AI 助手</span>
            </a>
            <a class="nav-item" href="jiyu.php">
                <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
                <span>反极域</span>
            </a>
            <a class="nav-item" href="html.php">
                <svg viewBox="0 0 24 24"><path d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg>
                <span>HTML 编译器</span>
            </a>
            <a class="nav-item" href="game.php">
                <svg viewBox="0 0 24 24"><path d="M21 6H3c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-10 7H8v3H6v-3H3v-2h3V8h2v3h3v2z"/></svg>
                <span>游戏下载</span>
            </a>
            <a class="nav-item" href="edge.php">
                <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93z"/></svg>
                <span>浏览器</span>
            </a>
            <a class="nav-item" href="blog.php">
                <svg viewBox="0 0 24 24"><path d="M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-1 9H9V9h10v2zm-4 4H9v-2h6v2zm4-8H9V5h10v2z"/></svg>
                <span>博客</span>
            </a>
            <?php endif; ?>
        </div>
        <div class="user-info">
            <?php if ($isLoggedIn): ?>
                <div class="name"><?php echo htmlspecialchars($username); ?></div>
                <div class="role"><?php echo $role === '站长' ? '站长' : ($role === 'Admin' ? '管理员' : '用户'); ?></div>
                <?php if ($role === 'Admin' || $role === '站长'): ?>
                <button class="logout-btn" onclick="window.location.href='../Admin/main.php'" style="margin-top:10px;background:#667eea;color:white;">返回管理后台</button>
                <button class="logout-btn" onclick="logout()" style="margin-top:5px;">退出登录</button>
                <?php else: ?>
                <button class="logout-btn" onclick="logout()" style="margin-top:10px;">退出登录</button>
                <?php endif; ?>
            <?php else: ?>
                <div class="name">未登录</div>
                <div class="login-btns">
                    <button class="login-btn" onclick="showLoginModal()">登录</button>
                    <button class="register-btn" onclick="window.location.href='zhuce.php'">注册</button>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="main-content">
        <div class="page-header">
            <h1>用户中心</h1>
            <p>欢迎回来，<?php echo $isLoggedIn ? htmlspecialchars($username) : '请先登录'; ?></p>
        </div>
        
        <?php if ($isLoggedIn): ?>
        <div class="card-container">
            <div class="card" onclick="window.location.href='blog.php'">
                <div class="card-icon"><svg viewBox="0 0 24 24"><path d="M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-1 9H9V9h10v2zm-4 4H9v-2h6v2zm4-8H9V5h10v2z"/></svg></div>
                <div class="card-text">
                    <div class="card-title">博客</div>
                    <div class="card-desc">查看和发布文章、图片和视频</div>
                </div>
            </div>
            <div class="card" onclick="window.location.href='dingyue.php'">
                <div class="card-icon"><svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg></div>
                <div class="card-text">
                    <div class="card-title">订阅套餐</div>
                    <div class="card-desc">查看和管理您的订阅</div>
                </div>
            </div>
            <div class="card" onclick="window.location.href='AI.php'">
                <div class="card-icon"><svg viewBox="0 0 24 24"><path d="M20.5 11H19V7c0-1.1-.9-2-2-2h-4V3.5C13 2.12 11.88 1 10.5 1S8 2.12 8 3.5V5H4c-1.1 0-1.99.9-1.99 2v3.8H3.5c1.49 0 2.7 1.21 2.7 2.7s-1.21 2.7-2.7 2.7H2V20c0 1.1.9 2 2 2h3.8v-1.5c0-1.49 1.21-2.7 2.7-2.7 1.49 0 2.7 1.21 2.7 2.7V22H17c1.1 0 2-.9 2-2v-4h1.5c1.38 0 2.5-1.12 2.5-2.5S21.88 11 20.5 11z"/></svg></div>
                <div class="card-text">
                    <div class="card-title">AI 助手</div>
                    <div class="card-desc">智能问答和助手功能</div>
                </div>
            </div>
            <div class="card" onclick="window.location.href='jiyu.php'">
                <div class="card-icon"><svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg></div>
                <div class="card-text">
                    <div class="card-title">反极域</div>
                    <div class="card-desc">相关工具和资源</div>
                </div>
            </div>
            <div class="card" onclick="window.location.href='html.php'">
                <div class="card-icon"><svg viewBox="0 0 24 24"><path d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg></div>
                <div class="card-text">
                    <div class="card-title">HTML 编译器</div>
                    <div class="card-desc">在线HTML编辑和预览</div>
                </div>
            </div>
            <div class="card" onclick="window.location.href='game.php'">
                <div class="card-icon"><svg viewBox="0 0 24 24"><path d="M21 6H3c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-10 7H8v3H6v-3H3v-2h3V8h2v3h3v2z"/></svg></div>
                <div class="card-text">
                    <div class="card-title">游戏下载</div>
                    <div class="card-desc">游戏资源和下载</div>
                </div>
            </div>
            <div class="card" onclick="window.location.href='edge.php'">
                <div class="card-icon"><svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93z"/></svg></div>
                <div class="card-text">
                    <div class="card-title">浏览器</div>
                    <div class="card-desc">在线浏览器工具</div>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div style="text-align:center;padding:50px 20px;color:#718096;">
            <svg style="width:80px;height:80px;margin-bottom:20px;fill:#e2e8f0;" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
            <h3 style="color:#4a5568;margin-bottom:10px;">请先登录</h3>
            <p>登录后即可使用所有功能</p>
            <button class="login-btn" onclick="showLoginModal()" style="margin-top:20px;padding:12px 30px;">立即登录</button>
        </div>
        <?php endif; ?>
    </div>

    <div class="modal <?php echo $showLoginInModal ? 'show' : ''; ?>" id="loginModal" onclick="closeModal(event)">
        <div class="modal-content">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <h3 style="margin:0;">用户登录</h3>
                <button onclick="closeLoginModal()" style="background:none;border:none;font-size:24px;cursor:pointer;color:#718096;padding:0;width:30px;height:30px;display:flex;align-items:center;justify-content:center;border-radius:50%;transition:all 0.2s;" onmouseover="this.style.color='#dc2626';this.style.background='#fee2e2'" onmouseout="this.style.color='#718096';this.style.background='none'">×</button>
            </div>
            <form onsubmit="event.preventDefault(); doLogin();">
                <input type="text" id="loginUsername" placeholder="用户名" required style="width:100%;padding:12px;margin-bottom:15px;border:2px solid #e2e8f0;border-radius:10px;">
                <input type="password" id="loginPassword" placeholder="密码" required style="width:100%;padding:12px;margin-bottom:15px;border:2px solid #e2e8f0;border-radius:10px;">
                <div class="error-tips" id="loginError" style="color:#e53e3e;display:none;margin-bottom:15px;padding:10px;background:#fff5f5;border-radius:8px;">错误</div>
                <div style="display:flex;gap:10px;">
                    <button type="submit" style="flex:1;padding:12px;background:linear-gradient(135deg,#667eea,#764ba2);color:white;border:none;border-radius:10px;cursor:pointer;">登录</button>
                    <button type="button" onclick="window.location.href='zhuce.php'" style="flex:1;padding:12px;background:#e2e8f0;color:#667eea;border:none;border-radius:10px;cursor:pointer;">注册</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function logout() {
            if (confirm("确定要退出登录吗？")) {
                const username = localStorage.getItem('username') || '未知用户';
                fetch('../data/log_action.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({username: username, action: '退出', detail: '用户退出登录'})
                }).then(() => {
                    localStorage.removeItem('username');
                    window.location.href = "../data/logout.php";
                });
            }
        }
        
        function showLoginModal() {
            document.getElementById('loginModal').classList.add('show');
        }
        
        function closeLoginModal() {
            document.getElementById('loginModal').classList.remove('show');
        }
        
        function closeModal(event) {
            if (event.target.id === 'loginModal') {
                closeLoginModal();
            }
        }
        
        async function doLogin() {
            const uname = document.getElementById('loginUsername').value.trim();
            const pwd = document.getElementById('loginPassword').value.trim();
            const errorDiv = document.getElementById('loginError');
            
            if (!uname || !pwd) {
                errorDiv.textContent = '请输入用户名和密码';
                errorDiv.style.display = 'block';
                return;
            }
            
            try {
                const formData = new FormData();
                formData.append('username', uname);
                formData.append('password', pwd);
                
                const response = await fetch('../data/login.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (!result.success) {
                    errorDiv.textContent = result.message;
                    errorDiv.style.display = 'block';
                    return;
                }
                
                localStorage.setItem('username', uname);
                window.location.href = 'main.php';
            } catch (e) {
                errorDiv.textContent = '错误: ' + e.message;
                errorDiv.style.display = 'block';
            }
        }
    </script>
</body>
</html>