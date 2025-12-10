<?php
require_once '../core/functions.php';
require_login();
require_role(array('thuthu', 'admin'));

global $pdo;

// Gọi DAO(trả sách )
require_once '../core/dao/BorrowDAO.php';
require_once '../core/dao/BookDAO.php';

$borrowDao = new BorrowDAO($pdo);
$bookDao   = new BookDAO($pdo);

// Lấy id phiếu mượn
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    flash_set('error', 'Không xác định được phiếu mượn.');
    header('Location: borrow.php');
    exit;
}

// Lấy phiếu mượn
$rec = $borrowDao->getById($id);

// Kiểm tra tồn tại và trạng thái (phải đang mượn: dang_muon)
if (!$rec || $rec['status'] !== 'dang_muon') {
    flash_set('error', 'Phiếu mượn không tồn tại hoặc đã trả.');
    header('Location: borrow.php');
    exit;
}

$today = date('Y-m-d');

try {
    // Dùng transaction để đảm bảo an toàn
    $pdo->beginTransaction();

    // Cập nhật trạng thái phiếu mượn -> đã trả (da_tra) và set ngày trả
    $borrowDao->markReturned($id, $today);

    // Cộng lại số lượng sách
    $bookDao->increaseAvailable($rec['book_id'], 1);

    $pdo->commit();

    // Ghi log
    audit_log(
        'return_book',
        "Return borrow_id=$id book_id={$rec['book_id']} reader_id={$rec['reader_id']}"
    );

    flash_set('success', 'Trả sách thành công.');

} catch (Exception $e) {
    $pdo->rollBack();
    flash_set('error', 'Có lỗi khi trả sách. Vui lòng thử lại.');
}

header('Location: borrow.php');
exit;
