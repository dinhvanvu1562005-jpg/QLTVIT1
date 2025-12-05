<?php
// File: cap_the/reader_delete.php
require_once '../core/functions.php';
global $pdo;

require_login();

// Chỉ cho phép Admin xóa bạn đọc vì đây là hành động nhạy cảm
require_role(['admin']); 

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    flash_set('error', 'ID bạn đọc không hợp lệ.');
    header('Location: readers.php');
    exit;
}

// === 1. Lấy thông tin bạn đọc để ghi log ===
$stmt_check = $pdo->prepare("SELECT fullname FROM readers WHERE id = ?");
$stmt_check->execute([$id]);
$reader_to_delete = $stmt_check->fetch(PDO::FETCH_ASSOC);

if (!$reader_to_delete) {
    flash_set('error', 'Bạn đọc không tồn tại hoặc đã bị xóa.');
    header('Location: readers.php');
    exit;
}

$reader_fullname = $reader_to_delete['fullname'];

// === 2. Xử lý Xóa ===
try {
    $stmt_delete = $pdo->prepare("DELETE FROM readers WHERE id = ?");
    $stmt_delete->execute([$id]);

    if ($stmt_delete->rowCount() > 0) {
        audit_log(
            'delete_reader',
            "Deleted reader id=$id ($reader_fullname) by user_id=" . ($_SESSION['user_id'] ?? 'NULL')
        );
        
        flash_set('success', "Đã xóa bạn đọc **$reader_fullname** (ID: $id) thành công!");
    } else {
        flash_set('error', 'Không thể xóa bạn đọc. Có lẽ bạn đọc đã bị xóa trước đó.');
    }

} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Integrity constraint violation') !== false) {
        flash_set(
            'error',
            "Không thể xóa bạn đọc **$reader_fullname** vì có dữ liệu liên quan (ví dụ: phiếu mượn, phiếu thu). Vui lòng xử lý dữ liệu liên quan trước."
        );
    } else {
        flash_set('error', "Lỗi hệ thống khi xóa bạn đọc: " . $e->getMessage());
    }
}

// === 3. Chuyển hướng về trang danh sách ===
header('Location: readers.php');
exit;
