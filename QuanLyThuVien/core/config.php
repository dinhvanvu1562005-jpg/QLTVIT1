<?php
// THÔNG SỐ KẾT NỐI DATABASE
$host   = 'localhost';
$dbname = 'quanlythuvien';
$user   = 'root';
$pass   = '';
$port   = '3306'; // cổng mặc định XAMPP MySQL

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("<h3 style='color:red'>❌ Kết nối MySQL thất bại:</h3>" . $e->getMessage());
}




