<?php
// JSON数据处理类
class JsonData {
    private $dataDir;
    
    public function __construct() {
        $this->dataDir = __DIR__ . '/../data/';
        if (!is_dir($this->dataDir)) {
            mkdir($this->dataDir, 0777, true);
        }
    }
    
    private function readJson($filename) {
        $file = $this->dataDir . $filename;
        if (!file_exists($file)) {
            return null;
        }
        $content = file_get_contents($file);
        return json_decode($content, true) ?: [];
    }
    
    private function writeJson($filename, $data) {
        $file = $this->dataDir . $filename;
        return file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
    
    // 用户相关
    public function getUsers() {
        return $this->readJson('users.json') ?: [];
    }
    
    public function saveUsers($users) {
        return $this->writeJson('users.json', $users);
    }
    
    public function getUserByUsername($username) {
        $users = $this->getUsers();
        foreach ($users as $u) {
            if ($u['username'] === $username) return $u;
        }
        return null;
    }
    
    public function getUserById($id) {
        $users = $this->getUsers();
        foreach ($users as $u) {
            if ($u['id'] == $id) return $u;
        }
        return null;
    }
    
    public function addUser($username, $password, $role = 'users') {
        $users = $this->getUsers();
        foreach ($users as $u) {
            if ($u['username'] === $username) {
                return ['success' => false, 'message' => '用户名已存在'];
            }
        }
        $newUser = [
            'id' => time(),
            'username' => $username,
            'password' => $password,
            'role' => $role,
            'ai_trial_count' => 0
        ];
        $users[] = $newUser;
        $this->saveUsers($users);
        return ['success' => true];
    }
    
    public function updateUser($id, $username, $password, $role) {
        $users = $this->getUsers();
        $found = false;
        foreach ($users as &$u) {
            if ($u['id'] == $id) {
                // 检查用户名是否重复
                foreach ($users as $check) {
                    if ($check['id'] != $id && $check['username'] === $username) {
                        return ['success' => false, 'message' => '用户名已存在'];
                    }
                }
                $u['username'] = $username;
                $u['password'] = $password;
                $u['role'] = $role;
                $found = true;
                break;
            }
        }
        if (!$found) return ['success' => false, 'message' => '用户不存在'];
        $this->saveUsers($users);
        return ['success' => true];
    }
    
    public function deleteUser($id) {
        $users = $this->getUsers();
        $newUsers = array_filter($users, function($u) use ($id) { return $u['id'] != $id; });
        $this->saveUsers(array_values($newUsers));
        return ['success' => true];
    }
    
    public function resetTrialCount($id) {
        $users = $this->getUsers();
        foreach ($users as &$u) {
            if ($u['id'] == $id) {
                $u['ai_trial_count'] = 0;
                break;
            }
        }
        $this->saveUsers($users);
        return ['success' => true];
    }
    
    public function updateUserTrialCount($username) {
        $users = $this->getUsers();
        foreach ($users as &$u) {
            if ($u['username'] === $username) {
                $u['ai_trial_count'] = ($u['ai_trial_count'] ?? 0) + 1;
                break;
            }
        }
        $this->saveUsers($users);
    }
    
    // 日志相关
    public function getLogs() {
        return array_reverse($this->readJson('logs.json') ?: []);
    }
    
    public function addLog($username, $action, $detail) {
        $logs = $this->readJson('logs.json') ?: [];
        $logs[] = [
            'time' => date('Y-m-d H:i:s'),
            'username' => $username,
            'action' => $action,
            'detail' => $detail,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
        ];
        $this->writeJson('logs.json', $logs);
    }
    
    public function clearLogs() {
        $this->writeJson('logs.json', []);
    }
    
    // 公告相关
    public function getAnnouncement() {
        $ann = $this->readJson('announcement.json');
        return $ann ?: ['enabled' => false, 'content' => ''];
    }
    
    public function saveAnnouncement($enabled, $content) {
        $this->writeJson('announcement.json', ['enabled' => $enabled, 'content' => $content]);
    }
    
    // 订阅相关
    public function getSubscription($username) {
        $subs = $this->readJson('subscriptions.json') ?: [];
        return $subs[$username] ?? null;
    }
    
    public function addSubscription($username, $days) {
        $subs = $this->readJson('subscriptions.json') ?: [];
        $now = time();
        $end = $now + ($days * 24 * 60 * 60);
        $subs[$username] = [
            'start' => date('Y-m-d H:i:s', $now),
            'end' => date('Y-m-d H:i:s', $end),
            'days' => $days
        ];
        $this->writeJson('subscriptions.json', $subs);
    }
}

// 初始化默认数据
function initDefaultData() {
    $dataDir = __DIR__ . '/../data/';
    if (!file_exists($dataDir . 'users.json')) {
        $defaultUsers = [[
            'id' => 1,
            'username' => 'Celichenli1',
            'password' => 'Admin162534#',
            'role' => 'Admin',
            'ai_trial_count' => 0
        ]];
        file_put_contents($dataDir . 'users.json', json_encode($defaultUsers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
    if (!file_exists($dataDir . 'logs.json')) {
        file_put_contents($dataDir . 'logs.json', '[]');
    }
    if (!file_exists($dataDir . 'announcement.json')) {
        file_put_contents($dataDir . 'announcement.json', json_encode(['enabled' => false, 'content' => '']));
    }
    if (!file_exists($dataDir . 'subscriptions.json')) {
        file_put_contents($dataDir . 'subscriptions.json', '{}');
    }
}

// 初始化
initDefaultData();