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
$usersFile = __DIR__ . '/../data/users.json';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $users = json_decode(file_get_contents($usersFile), true);
    
    if ($action === 'delete') {
        $id = $_POST['id'] ?? 0;
        if (isset($users[$id])) {
            $currentUserRole = $_SESSION['role'] ?? '';
            $targetUserRole = $users[$id]['role'] ?? '';
            $currentUsername = $_SESSION['username'] ?? '';
            $targetUsername = $users[$id]['username'] ?? '';
            
            // 权限检查
            if ($currentUserRole === '站长') {
                // 站长可以删除任何人（包括自己？需要确认）
                array_splice($users, $id, 1);
                file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                $message = '删除成功';
            } elseif ($currentUserRole === 'Admin') {
                // Admin权限控制
                if ($currentUsername === $targetUsername) {
                    // Admin不能删除自己
                    $message = '不能删除自己';
                }
                // Admin不能删除其他管理员或站长
                elseif ($targetUserRole === 'Admin' || $targetUserRole === '站长') {
                    $message = '不能删除管理员或站长';
                } else {
                    // Admin可以删除普通用户
                    array_splice($users, $id, 1);
                    file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                    $message = '删除成功';
                }
            }
        }
    } elseif ($action === 'update') {
        $id = $_POST['id'] ?? 0;
        $newUsername = trim($_POST['username'] ?? '');
        $newPassword = $_POST['password'] ?? '';
        $newRole = $_POST['role'] ?? 'users';
        
        $currentUserRole = $_SESSION['role'] ?? '';
        $currentUsername = $_SESSION['username'] ?? '';
        $targetUserRole = $users[$id]['role'] ?? '';
        $targetUsername = $users[$id]['username'] ?? '';
        
        // 检查权限
        if ($currentUserRole === '站长') {
            // 站长可以修改任何人
            if (isset($users[$id]) && $newUsername && $newPassword) {
                $exists = false;
                foreach ($users as $i => $u) {
                    if ($i != $id && $u['username'] === $newUsername) {
                        $exists = true;
                        break;
                    }
                }
                if ($exists) {
                    $message = '用户名已存在';
                } else {
                    $users[$id]['username'] = $newUsername;
                    $users[$id]['password'] = $newPassword;
                    $users[$id]['role'] = $newRole;
                    file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                    $message = '修改成功';
                }
            } else {
                $message = '信息不完整';
            }
        } elseif ($currentUserRole === 'Admin') {
            // Admin权限控制
            if ($targetUserRole === '站长') {
                // Admin不能修改站长
                $message = '不能修改站长';
            }
            // Admin不能修改其他管理员
            elseif ($targetUserRole === 'Admin' && $currentUsername !== $targetUsername) {
                $message = '不能修改其他管理员';
            }
            // Admin修改自己的密码（但不能改角色）
            elseif ($currentUsername === $targetUsername) {
                if ($newRole !== $targetUserRole) {
                    $message = '不能修改自己的角色';
                } elseif (isset($users[$id]) && $newUsername && $newPassword) {
                    $exists = false;
                    foreach ($users as $i => $u) {
                        if ($i != $id && $u['username'] === $newUsername) {
                            $exists = true;
                            break;
                        }
                    }
                    if ($exists) {
                        $message = '用户名已存在';
                    } else {
                        $users[$id]['username'] = $newUsername;
                        $users[$id]['password'] = $newPassword;
                        file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                        $message = '修改成功';
                    }
                } else {
                    $message = '信息不完整';
                }
            }
            // Admin可以修改普通用户
            else {
                if ($newRole === '站长' || $newRole === 'Admin') {
                    $message = '不能将用户设置为管理员或站长';
                } elseif (isset($users[$id]) && $newUsername && $newPassword) {
                    $exists = false;
                    foreach ($users as $i => $u) {
                        if ($i != $id && $u['username'] === $newUsername) {
                            $exists = true;
                            break;
                        }
                    }
                    if ($exists) {
                        $message = '用户名已存在';
                    } else {
                        $users[$id]['username'] = $newUsername;
                        $users[$id]['password'] = $newPassword;
                        $users[$id]['role'] = $newRole;
                        file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                        $message = '修改成功';
                    }
                } else {
                    $message = '信息不完整';
                }
            }
        }
    } elseif ($action === 'reset_trial') {
        $id = $_POST['id'] ?? 0;
        if (isset($users[$id])) {
            $users[$id]['ai_trial_count'] = 0;
            file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $message = 'AI试用次数已重置';
        }
    } elseif ($action === 'add') {
        $newUsername = trim($_POST['newUsername'] ?? '');
        $newPassword = $_POST['newPassword'] ?? '';
        $newRole = $_POST['newRole'] ?? 'users';
        
        $currentUserRole = $_SESSION['role'] ?? '';
        
        // 权限检查
        if ($currentUserRole === '站长') {
            // 站长可以创建任何角色
            if ($newUsername && $newPassword) {
                $exists = false;
                foreach ($users as $u) {
                    if ($u['username'] === $newUsername) {
                        $exists = true;
                        break;
                    }
                }
                if ($exists) {
                    $message = '用户名已存在';
                } else {
                    $users[] = [
                        'username' => $newUsername,
                        'password' => $newPassword,
                        'role' => $newRole,
                        'ai_trial_count' => 0
                    ];
                    file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                    $message = '新建成功';
                }
            } else {
                $message = '信息不完整';
            }
        } elseif ($currentUserRole === 'Admin') {
            // Admin只能创建普通用户
            if ($newRole === 'Admin' || $newRole === '站长') {
                $message = '不能创建管理员或站长账号';
            } elseif ($newUsername && $newPassword) {
                $exists = false;
                foreach ($users as $u) {
                    if ($u['username'] === $newUsername) {
                        $exists = true;
                        break;
                    }
                }
                if ($exists) {
                    $message = '用户名已存在';
                } else {
                    $users[] = [
                        'username' => $newUsername,
                        'password' => $newPassword,
                        'role' => $newRole,
                        'ai_trial_count' => 0
                    ];
                    file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                    $message = '新建成功';
                }
            } else {
                $message = '信息不完整';
            }
        }
    }
    
    $users = json_decode(file_get_contents($usersFile), true);
} else {
    $users = json_decode(file_get_contents($usersFile), true);
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>用户列表 - 管理员</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Microsoft YaHei", Arial, sans-serif; }
        body { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-height: 100vh; padding: 30px 20px; }
        .container { max-width: 1100px; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 30px; padding: 25px; background: rgba(255,255,255,0.95); border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.15); position: relative; overflow: hidden; }
        .header::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px; background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #667eea); background-size: 300% 100%; animation: gradientMove 4s linear infinite; }
        @keyframes gradientMove { 0% { background-position: 0% 50%; } 100% { background-position: 300% 50%; } }
        .header h1 { color: #1a1a2e; font-size: 24px; font-weight: 600; }
        .back-btn { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 20px; padding: 10px 20px; background: rgba(255,255,255,0.2); color: white; text-decoration: none; border-radius: 10px; font-size: 14px; width: fit-content; }
        .back-btn:hover { background: rgba(255,255,255,0.3); }
        .back-btn svg { width: 18px; height: 18px; fill: white; }
        .message { text-align: center; padding: 12px; background: rgba(255,255,255,0.95); border-radius: 10px; margin-bottom: 20px; color: #38a169; font-weight: 500; }
        .user-table { background: rgba(255,255,255,0.95); border-radius: 16px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.15); }
        table { width: 100%; border-collapse: collapse; }
        th { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px; text-align: left; font-weight: 600; }
        td { padding: 12px 15px; border-bottom: 1px solid #e2e8f0; color: #4a5568; }
        tr:hover { background: #f7fafc; }
        .role-badge { display: inline-block; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 500; }
        .role-admin { background: #feb2b2; color: #c53030; }
        .role-users { background: #c6f6d5; color: #276749; }
        .btn { padding: 8px 16px; border: none; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 500; margin-right: 5px; }
        .btn-edit { background: #667eea; color: white; }
        .btn-delete { background: #e53e3e; color: white; }
        .btn-add { display: inline-block; margin-bottom: 20px; padding: 12px 25px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; }
        .user-count { text-align: center; padding: 15px; background: #f7fafc; color: #718096; font-size: 14px; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; }
        .modal.show { display: flex; align-items: center; justify-content: center; }
        .modal-content { background: white; padding: 30px; border-radius: 16px; width: 400px; max-width: 90%; }
        .modal-content h3 { color: #1a1a2e; font-size: 20px; margin-bottom: 20px; }
        .modal-content input, .modal-content select { width: 100%; padding: 12px; margin-bottom: 15px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 14px; }
        .modal-btns { display: flex; gap: 10px; }
        .modal-btns button { flex: 1; padding: 12px; border: none; border-radius: 10px; font-size: 14px; font-weight: 600; cursor: pointer; }
        .modal-btns .save { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .modal-btns .cancel { background: #e2e8f0; color: #4a5568; }
    </style>
</head>
<body>

        <div class="header">
            <h1>用户列表</h1>
        </div>

        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if (($_SESSION['role'] ?? '') === '站长' || ($_SESSION['role'] ?? '') === 'Admin'): ?>
        <button class="btn-add" onclick="document.getElementById('addModal').classList.add('show')">+ 新建用户</button>
        <?php endif; ?>

        <div class="user-table">
            <table>
                <thead>
                    <tr>
                        <th>序号</th>
                        <th>用户名</th>
                        <th>密码</th>
                        <th>角色</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td>
                            <?php 
                            $currentUserRole = $_SESSION['role'] ?? '';
                            $targetUserRole = $user['role'] ?? '';
                            
                            if ($currentUserRole === '站长') {
                                // 站长可以看到所有人的密码
                                echo htmlspecialchars($user['password']);
                            } elseif ($targetUserRole === 'Admin' || $targetUserRole === '站长') {
                                // 非站长用户不能看到管理员或站长的密码
                                echo '******';
                            } else {
                                // 非站长用户可以看到普通用户的密码
                                echo htmlspecialchars($user['password']);
                            }
                            ?>
                        </td>
                        <td>
                            <span class="role-badge <?php echo ($user['role'] ?? '') === '站长' ? 'role-admin' : (($user['role'] ?? '') === 'Admin' ? 'role-admin' : 'role-users'); ?>">
                                <?php echo ($user['role'] ?? '') === '站长' ? '站长' : (($user['role'] ?? '') === 'Admin' ? '管理员' : '用户'); ?>
                            </span>
                        </td>
                        <td>
                            <?php 
                            $currentUserRole = $_SESSION['role'] ?? '';
                            $currentUsername = $_SESSION['username'] ?? '';
                            $targetUserRole = $user['role'] ?? '';
                            $targetUsername = $user['username'] ?? '';
                            
                            if ($currentUserRole === '站长'): ?>
                                <!-- 站长可以操作所有人 -->
                                <button class="btn btn-edit" onclick="openModal(<?php echo $i-1; ?>, '<?php echo htmlspecialchars($user['username']); ?>', '<?php echo htmlspecialchars($user['password']); ?>', '<?php echo $user['role'] ?? 'users'; ?>')">编辑</button>
                                <button class="btn btn-delete" onclick="deleteUser(<?php echo $i-1; ?>)">删除</button>
                            <?php elseif ($currentUserRole === 'Admin'): ?>
                                <!-- Admin权限控制 -->
                                <?php if ($currentUsername === $targetUsername): ?>
                                    <!-- 自己：只能编辑，不能删除 -->
                                    <button class="btn btn-edit" onclick="openModal(<?php echo $i-1; ?>, '<?php echo htmlspecialchars($user['username']); ?>', '<?php echo htmlspecialchars($user['password']); ?>', '<?php echo $user['role'] ?? 'users'; ?>')">编辑</button>
                                    <span style="color:#718096;font-size:12px;">(不能删除自己)</span>
                                <?php elseif ($targetUserRole === 'Admin' || $targetUserRole === '站长'): ?>
                                    <!-- 其他管理员或站长：不可操作 -->
                                    <span style="color:#718096;">不可操作</span>
                                <?php else: ?>
                                    <!-- 普通用户：可以编辑和删除 -->
                                    <button class="btn btn-edit" onclick="openModal(<?php echo $i-1; ?>, '<?php echo htmlspecialchars($user['username']); ?>', '<?php echo htmlspecialchars($user['password']); ?>', '<?php echo $user['role'] ?? 'users'; ?>')">编辑</button>
                                    <button class="btn btn-delete" onclick="deleteUser(<?php echo $i-1; ?>)">删除</button>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php $i++; endforeach; ?>
                </tbody>
            </table>
            <div class="user-count">共 <?php echo count($users); ?> 位用户</div>
        </div>
    </div>

    <div class="modal" id="editModal">
        <div class="modal-content">
            <h3>编辑用户</h3>
            <form method="POST">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" id="editId">
                <input type="text" name="username" id="editUsername" placeholder="用户名" required>
                <input type="text" name="password" id="editPassword" placeholder="密码" required>
                <select name="role" id="editRole">
                    <option value="users">用户</option>
                    <option value="Admin">管理员</option>
                    <option value="站长">站长</option>
                </select>
                <div class="modal-btns">
                    <button type="button" class="cancel" onclick="closeModal()">取消</button>
                    <button type="submit" class="save">保存</button>
                </div>
            </form>
            <button class="btn" style="width:100%;margin-top:10px;background:#f6931e;color:white;" onclick="resetTrialCount()">恢复AI试用次数</button>
        </div>
    </div>

    <div class="modal" id="addModal">
        <div class="modal-content">
            <h3>新建用户</h3>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <input type="text" name="newUsername" placeholder="用户名" required>
                <input type="text" name="newPassword" placeholder="密码" required>
                <select name="newRole">
                    <option value="users">用户</option>
                    <option value="Admin">管理员</option>
                    <option value="站长">站长</option>
                </select>
                <div class="modal-btns">
                    <button type="button" class="cancel" onclick="document.getElementById('addModal').classList.remove('show')">取消</button>
                    <button type="submit" class="save">创建</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // 根据当前用户角色控制站长选项显示
        var currentUserRole = '<?php echo $_SESSION['role'] ?? ''; ?>';
        
        function openModal(id, username, password, role) {
            document.getElementById('editId').value = id;
            document.getElementById('editUsername').value = username;
            document.getElementById('editPassword').value = password;
            document.getElementById('editRole').value = role;
            
            // 根据当前用户角色和目标用户角色控制选项
            var editRoleSelect = document.getElementById('editRole');
            var options = editRoleSelect.options;
            var currentUsername = '<?php echo $_SESSION['username'] ?? ''; ?>';
            var targetUsername = username;
            
            if (currentUserRole === '站长') {
                // 站长可以看到所有选项
                for (var i = 0; i < options.length; i++) {
                    options[i].disabled = false;
                    options[i].style.display = '';
                }
            } else if (currentUserRole === 'Admin') {
                // Admin权限控制
                if (currentUsername === targetUsername) {
                    // 编辑自己：不能改角色
                    for (var i = 0; i < options.length; i++) {
                        if (options[i].value !== role) {
                            options[i].disabled = true;
                        } else {
                            options[i].disabled = false;
                        }
                        options[i].style.display = '';
                    }
                } else if (role === 'Admin' || role === '站长') {
                    // 编辑其他管理员或站长：不能编辑
                    alert('不能编辑其他管理员或站长');
                    return;
                } else {
                    // 编辑普通用户：不能设置为管理员或站长
                    for (var i = 0; i < options.length; i++) {
                        if (options[i].value === 'Admin' || options[i].value === '站长') {
                            options[i].disabled = true;
                        } else {
                            options[i].disabled = false;
                        }
                        options[i].style.display = '';
                    }
                }
            }
            
            document.getElementById('editModal').classList.add('show');
        }
        
        // 新建用户时根据角色控制选项
        document.getElementById('addModal').addEventListener('click', function() {
            var addRoleSelect = document.querySelector('#addModal select[name="newRole"]');
            var options = addRoleSelect.options;
            
            if (currentUserRole === '站长') {
                // 站长可以看到所有选项
                for (var i = 0; i < options.length; i++) {
                    options[i].disabled = false;
                    options[i].style.display = '';
                }
            } else if (currentUserRole === 'Admin') {
                // Admin只能创建普通用户
                for (var i = 0; i < options.length; i++) {
                    if (options[i].value === 'Admin' || options[i].value === '站长') {
                        options[i].disabled = true;
                        options[i].style.display = 'none';
                    } else {
                        options[i].disabled = false;
                        options[i].style.display = '';
                    }
                }
            }
        });
        
        function closeModal() { document.getElementById('editModal').classList.remove('show'); }
        function resetTrialCount() { if(confirm('确定要恢复该用户的AI试用次数吗？')) { document.querySelector('#editModal form input[name="action"]').value='reset_trial'; document.querySelector('#editModal form').submit(); } }
        function deleteUser(id) { if(confirm('确定要删除该用户吗？')) { var f=document.createElement('form');f.method='POST';f.innerHTML='<input name="action" value="delete"><input name="id" value="'+id+'">';document.body.appendChild(f);f.submit(); } }
    </script>
</body>
</html>