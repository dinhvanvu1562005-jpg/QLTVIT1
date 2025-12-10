<?php
require_once '../core/functions.php';
require_login();
require_role(array('thuthu','admin'));

global $pdo;

// Gọi DAO để đồng bộ mô hình, dù trang không truy vấn DB
require_once '../core/dao/BorrowDAO.php';
require_once '../core/dao/BookDAO.php';

$borrowDao = new BorrowDAO($pdo);
$bookDao   = new BookDAO($pdo);

include '../core/header.php';
?>

<link rel="stylesheet" href="../assets/xu_ly_sach.css?v=1">

<div class="page-container">
    <div class="card-xl xu-ly-sach-card">
        <div class="xuly-header">
            <h2>Xử lý sách</h2>
            <p>Chọn chức năng bạn muốn thực hiện:</p>
        </div>

        <div class="xuly-actions">

            <a class="xuly-item" href="kiem_tra_tinh_trang.php">
                <span class="xuly-icon">📘</span>
                <div>
                    <span class="xuly-title">Kiểm tra tình trạng mượn</span><br>
                    <span class="xuly-desc">Xem sách đang mượn, quá hạn, đã trả</span>
                </div>
            </a>

            <a class="xuly-item" href="tinh_qua_han.php">
                <span class="xuly-icon">⏳</span>
                <div>
                    <span class="xuly-title">Tính số ngày quá hạn</span><br>
                    <span class="xuly-desc">Tính tiền phạt nếu trả trễ hạn</span>
                </div>
            </a>

            <a class="xuly-item" href="lich_su_muon_tra.php">
                <span class="xuly-icon">📜</span>
                <div>
                    <span class="xuly-title">Lịch sử mượn – trả</span><br>
                    <span class="xuly-desc">Xem toàn bộ lịch sử mượn trả của độc giả</span>
                </div>
            </a>

            <a class="xuly-item" href="borrow.php">
                <span class="xuly-icon">➕</span>
                <div>
                    <span class="xuly-title">Tạo phiếu mượn</span><br>
                    <span class="xuly-desc">Lập phiếu mượn mới cho độc giả</span>
                </div>
            </a>

        </div>
    </div>
</div>

<?php include '../core/footer.php'; ?>
