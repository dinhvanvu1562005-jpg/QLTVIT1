<?php
// Vì file này nằm trong thư mục taivu/, phải gọi functions.php từ core/
require_once '../core/functions.php';
require_login();
require_role(['taivu', 'admin']); // Chỉ cho phép Tài vụ và Admin truy cập

global $pdo;

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: fee_receipts.php');
    exit;
}

// === Truy vấn chi tiết phiếu thu ===
$stmt = $pdo->prepare("
    SELECT 
        fr.*,
        r.fullname AS reader_name,
        r.code AS reader_code,
        r.phone AS reader_phone,
        u.fullname AS user_name,
        u.username AS user_username
    FROM fee_receipts fr
    LEFT JOIN readers r ON fr.reader_id = r.id
    LEFT JOIN users u ON fr.user_id = u.id
    WHERE fr.id = ?
");

$stmt->execute([$id]);
$receipt = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$receipt) {
    $err = 'Phiếu thu không tồn tại.';
    include '../core/header.php';
    echo '<div class="flash error">' . e($err) . '</div>';
    include '../core/footer.php';
    exit;
}

include '../core/header.php';
?>

<h2>📄 Chi Tiết Phiếu Thu #<?= e($receipt['id']) ?></h2>

<div class="detail-box">
    
    <h3>Thông tin Phiếu Thu</h3>
    <p><strong>ID Phiếu:</strong> <?= e($receipt['id']) ?></p>

    <p><strong>Số tiền thu:</strong> 
        <strong style="color: green; font-size: 1.2em;">
            <?= number_format($receipt['amount'], 0, ',', '.') ?> VNĐ
        </strong>
    </p>

    <p><strong>Lý do thu:</strong> <?= e($receipt['reason']) ?></p>
    <p><strong>Ngày lập phiếu:</strong> <?= date('d/m/Y', strtotime($receipt['receipt_date'])) ?></p>
    <p><strong>Ngày tạo bản ghi:</strong> <?= date('H:i:s d/m/Y', strtotime($receipt['created_at'])) ?></p>
    
    <?php if ($receipt['related_borrow_id']): ?>
        <p>
            <strong>Liên quan Phiếu Mượn:</strong> 
            <!-- Link chuẩn dành cho tài vụ → thư mục thủ thư -->
            <a href="../thuthu/borrow_view.php?id=<?= e($receipt['related_borrow_id']) ?>">
                #<?= e($receipt['related_borrow_id']) ?>
            </a>
        </p>
    <?php endif; ?>

    <?php if ($receipt['note']): ?>
        <p><strong>Ghi chú:</strong> <br><?= nl2br(e($receipt['note'])) ?></p>
    <?php endif; ?>

    <hr>
    
    <h3>Thông tin Độc Giả</h3>
    <p><strong>Tên Độc giả:</strong> <?= e($receipt['reader_name']) ?></p>
    <p><strong>Mã Độc giả:</strong> <?= e($receipt['reader_code']) ?></p>
    <p><strong>Số điện thoại:</strong> <?= e($receipt['reader_phone']) ?></p>

    <hr>
    
    <h3>Thông tin Người Lập Phiếu</h3>
    <p><strong>Người lập:</strong> <?= e($receipt['user_name']) ?> (<?= e($receipt['user_username']) ?>)</p>

</div>

<div class="actions" style="margin-top: 20px;">
    <a href="fee_edit.php?id=<?= e($receipt['id']) ?>" class="button primary-button">
        ✏️ Sửa Phiếu Thu
    </a>
    
    <a href="fee_receipts.php" class="button secondary-button">
        ⬅️ Quay lại Danh sách
    </a>
</div>

<?php include '../core/footer.php'; ?>
