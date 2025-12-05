<?php
require_once '../core/config.php';

// Lấy danh sách user
$stmt = $pdo->query("SELECT id, username, phone, role FROM users");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Hiển thị kết quả
echo "<pre>";
print_r($data);
echo "</pre>";
?>
