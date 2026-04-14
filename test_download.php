<?php
// 测试下载文件是否存在
$file1 = __DIR__ . '/Downloads/极域Tool最终版 [修正].exe';
$file2 = __DIR__ . '/Downloads/SkiesKillerV1.0.1.exe';

echo "测试下载文件是否存在：<br>";
echo "文件1: " . $file1 . " - " . (file_exists($file1) ? "存在" : "不存在") . "<br>";
echo "文件2: " . $file2 . " - " . (file_exists($file2) ? "存在" : "不存在") . "<br>";

echo "<br>从Users目录的相对路径：<br>";
echo "../Downloads/极域Tool最终版 [修正].exe<br>";
echo "../Downloads/SkiesKillerV1.0.1.exe<br>";

echo "<br>测试直接链接：<br>";
echo '<a href="../Downloads/极域Tool最终版 [修正].exe">下载文件1</a><br>';
echo '<a href="../Downloads/SkiesKillerV1.0.1.exe">下载文件2</a><br>';
?>