<?php
require_once '../core/functions.php';  // ✔ sửa đường dẫn
require_login();
require_role(['thukho','thuthu']);     // ✔ thêm phân quyền nếu cần

global $pdo;

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {

    // Kiểm tra xem sách có phiếu mượn chưa trả không
    // status đúng là 'dang_muon'
    $stmt = $pdo->prepare("
        SELECT COUNT(*) 
        FROM borrow 
        WHERE book_id = ? 
          AND status = 'dang_muon'
    ");
    $stmt->execute([$id]);

    if ($stmt->fetchColumn() > 0) {
        flash_set('error', 'Không thể xóa: sách đang được mượn và chưa trả.');
    } else {

        // Xóa sách
        $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
        $stmt->execute([$id]);

        audit_log('delete_book', "Deleted book id=$id");

        flash_set('success', 'Xóa sách thành công.');
    }
}

header('Location: book_delete_list.php');  // ✔ chuyển về trang danh sách xóa
exit;
