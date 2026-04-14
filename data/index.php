<?php
// 禁止直接访问目录下的任何文件
$request = $_SERVER['REQUEST_URI'] ?? '';
$script = $_SERVER['SCRIPT_NAME'] ?? '';

// 如果直接请求 JSON 文件，返回 403
if (preg_match('/\.json$/i', $request)) {
    http_response_code(403);
    echo 'Forbidden';
    exit;
}

// 如果是直接访问此目录（没有指定文件），显示空页面
if (strtolower(basename($_SERVER['REQUEST_URI'])) === 'data') {
    http_response_code(403);
    echo 'Forbidden';
    exit;
}