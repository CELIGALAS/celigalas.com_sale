<?php
// 文件下载处理器
$files = [
    '1' => '极域Tool最终版 [修正].exe',
    '2' => 'SkiesKillerV1.0.1.exe'
];

$fileId = $_GET['id'] ?? '';

if (!isset($files[$fileId])) {
    die('文件不存在');
}

$filename = $files[$fileId];
$filepath = __DIR__ . '/Downloads/' . $filename;

if (!file_exists($filepath)) {
    die('文件不存在: ' . $filename);
}

// 设置下载头信息
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . rawurlencode($filename) . '"');
header('Content-Transfer-Encoding: binary');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($filepath));

// 清空输出缓冲区
ob_clean();
flush();

// 读取文件并输出
readfile($filepath);
exit;
?>