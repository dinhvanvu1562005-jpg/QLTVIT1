<?php
// reset_thuthu.php (đặt trong thư mục gốc QuanLyThuVien)
require_once 'core/config.php';

$plain = '123456'; // mật khẩu mới
$hash  = password_hash($plain, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'thuthu'");
$stmt->execute([$hash]);

echo "<p>Đã cập nhật mật khẩu cho user <b>thuthu</b>.</p>";
echo "<p>Mật khẩu mới là: <b>{$plain}</b></p>";
echo "<p>Hash lưu trong DB là:</p>";
echo "<pre>{$hash}</pre>";

