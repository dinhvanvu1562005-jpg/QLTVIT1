<?php
// setup_admin.php (đặt trong thư mục gốc QuanLyThuVien)
require_once 'core/config.php';

$username = 'admin';
$pass = 'admin123'; // nhớ đổi sau khi tạo
$fullname = 'Admin';

// Kiểm tra admin đã tồn tại chưa
$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
$stmt->execute([$username]);

if ($stmt->fetchColumn() > 0) {
    echo "User $username đã tồn tại. Hãy xóa file này để tránh nguy hiểm!";
    exit;
}

// Tạo tài khoản admin
$hash = password_hash($pass, PASSWORD_DEFAULT);

$pdo->prepare("
    INSERT INTO users (username, password, fullname, role)
    VALUES (?, ?, ?, ?)
")->execute([$username, $hash, $fullname, 'admin']);

echo "✔ Admin đã được tạo thành công.<br>";
echo "➡ Username: <b>$username</b><br>";
echo "➡ Password: <b>$pass</b><br><br>";
echo "⚠ Hãy xóa file setup_admin.php ngay lập tức để tránh bị lợi dụng!";
