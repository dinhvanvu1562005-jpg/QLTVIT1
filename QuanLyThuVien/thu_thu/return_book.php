<?php
require_once '../core/functions.php';
require_role(['thuthu', 'admin']);

global $pdo;

$id = intval($_GET['id'] ?? 0);
if (!$id) { 
    header('Location: borrow.php'); 
    exit; 
}

// Lấy phiếu mượn đang mượn
$stmt = $pdo->prepare("SELECT * FROM borrow WHERE id = ? AND status = 'borrowed'");
$stmt->execute([$id]);
$rec = $stmt->fetch();

if (!$rec) {
    $_SESSION['flash'] = 'Phiếu mượn không tồn tại hoặc đã trả.';
    header('Location: borrow.php');
    exit;
}

// Cập nhật trạng thái trả sách
$pdo->prepare("UPDATE borrow 
               SET status='returned', return_date = ? 
               WHERE id = ?")
    ->execute([date('Y-m-d'), $id]);

// Cộng lại số lượng sách
$pdo->prepare("UPDATE books 
               SET available = available + 1 
               WHERE id = ?")
    ->execute([$rec['book_id']]);

// Ghi log
audit_log('return_book', "Return borrow_id=$id book_id={$rec['book_id']} reader_id={$rec['reader_id']}");

$_SESSION['flash'] = 'Trả sách thành công.';

header('Location: borrow.php');
exit;

