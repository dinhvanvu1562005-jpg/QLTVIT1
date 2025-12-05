<?php
require_once '../core/functions.php';   // ⭐ Sửa đường dẫn đúng cho thư mục tai_vu
require_login();
require_role(['taivu', 'admin']); // Chỉ Tài vụ + Admin được phép xóa

global $pdo;

$id = (int) ($_GET['id'] ?? 0);

// Nếu ID không hợp lệ → quay lại danh sách
if ($id <= 0) {
    flash_set('error', 'ID phiếu thu không hợp lệ.');
    header('Location: fee_receipts.php');
    exit;
}

// 1. Kiểm tra phiếu thu có tồn tại không
$stmt = $pdo->prepare("SELECT id FROM fee_receipts WHERE id = ?");
$stmt->execute([$id]);
$receipt = $stmt->fetch();

if (!$receipt) {
    flash_set('error', "Phiếu thu #$id không tồn tại hoặc đã bị xóa.");
    header('Location: fee_receipts.php');
    exit;
}

try {
    $pdo->beginTransaction();

    // 2. Xóa phiếu thu
    $stmt = $pdo->prepare("DELETE FROM fee_receipts WHERE id = ?");
    $stmt->execute([$id]);

    // 3. Ghi log
    audit_log('delete_fee_receipt', "Deleted fee receipt id=$id by user_id=" . $_SESSION['user_id']);

    $pdo->commit();

    flash_set('success', "Đã xóa phiếu thu #$id thành công.");
    header('Location: fee_receipts.php');
    exit;

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    flash_set('error', "Lỗi khi xóa phiếu thu #$id: " . $e->getMessage());
    header('Location: fee_receipts.php');
    exit;
}
?>
