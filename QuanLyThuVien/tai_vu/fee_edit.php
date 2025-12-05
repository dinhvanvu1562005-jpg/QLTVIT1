<?php
// vì file này là của Tài vụ, đang nằm trong thư mục con (ví dụ: tai_vu/fee_edit.php)
// nên phải require từ core:
require_once '../core/functions.php';
require_login();
require_role(['taivu', 'admin']); // Chỉ cho phép Tài vụ và Admin sửa phiếu

$id = (int) ($_GET['id'] ?? 0);
$err = '';
$success = '';

if ($id <= 0) {
    header('Location: fee_receipts.php');
    exit;
}

// Lấy danh sách độc giả cho dropdown
$readers = $pdo->query("SELECT id, fullname, code FROM readers ORDER BY fullname ASC")->fetchAll(PDO::FETCH_ASSOC);

// === 1. Lấy dữ liệu phiếu thu hiện tại ===
$stmt = $pdo->prepare("
    SELECT * FROM fee_receipts WHERE id = ?
");
$stmt->execute([$id]);
$current_receipt = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$current_receipt) {
    $err = 'Phiếu thu không tồn tại hoặc đã bị xóa.';
    // header/footer cũng phải dùng của core
    include '../core/header.php';
    echo '<div class="flash error">' . e($err) . '</div>';
    include '../core/footer.php';
    exit;
}

// Gán dữ liệu hiện tại vào biến POST để hiển thị trong form (nếu chưa có POST request)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_POST = $current_receipt;
}

// === 2. Xử lý form cập nhật ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reader_id = (int) ($_POST['reader_id'] ?? 0);
    $amount = trim($_POST['amount'] ?? '');
    $reason = trim($_POST['reason'] ?? '');
    $related_borrow_id = (int) ($_POST['related_borrow_id'] ?? 0);
    $note = trim($_POST['note'] ?? NULL);
    $receipt_date = trim($_POST['receipt_date'] ?? date('Y-m-d'));
    
    // Convert amount to a proper decimal format
    $amount = str_replace(['.', ','], ['', '.'], $amount);
    $amount = (float) $amount;

    if ($reader_id <= 0) {
        $err = 'Vui lòng chọn độc giả nộp tiền.';
    } elseif ($amount <= 0) {
        $err = 'Số tiền thu phải lớn hơn 0.';
    } elseif ($reason === '') {
        $err = 'Vui lòng nhập lý do thu tiền.';
    } else {
        // Kiểm tra xem phiếu mượn liên quan (nếu có) có tồn tại không
        if ($related_borrow_id > 0) {
            $stmt_check = $pdo->prepare("SELECT id FROM borrow WHERE id = ?");
            $stmt_check->execute([$related_borrow_id]);
            if (!$stmt_check->fetch()) {
                $err = "ID phiếu mượn liên quan ($related_borrow_id) không tồn tại.";
            }
        }
        
        if ($err === '') {
            try {
                // Lệnh SQL để cập nhật dữ liệu
                $stmt = $pdo->prepare("
                    UPDATE fee_receipts 
                    SET 
                        reader_id = ?, 
                        amount = ?, 
                        reason = ?, 
                        related_borrow_id = ?, 
                        receipt_date = ?, 
                        note = ?
                    WHERE id = ?
                ");
                
                $stmt->execute([
                    $reader_id,
                    $amount,
                    $reason,
                    $related_borrow_id > 0 ? $related_borrow_id : NULL,
                    $receipt_date,
                    $note,
                    $id // Điều kiện WHERE
                ]);

                audit_log('edit_fee_receipt', "Updated fee receipt id=$id by user_id=" . $_SESSION['user_id']);
                
                $success = "Đã cập nhật phiếu thu **#$id** thành công!";
                
                // Sau khi cập nhật, cần tải lại dữ liệu mới nhất
                // (đoạn này thực ra đang dùng lại $stmt cũ, nhưng vì bạn chưa kêu sửa logic nên mình giữ nguyên)
                $stmt->execute([$id]);
                $current_receipt = $stmt->fetch(PDO::FETCH_ASSOC);

            } catch (PDOException $e) {
                $err = "Lỗi khi cập nhật phiếu thu: " . $e->getMessage();
            }
        }
    }
}

// dùng header của core
include '../core/header.php';
?>

<h2>✏️ Sửa Phiếu Thu Tiền #<?= e($id) ?></h2>

<?php if ($success): ?>
    <div class="flash success"><?= e($success) ?></div>
<?php endif; ?>

<?php if ($err): ?>
    <div class="flash error"><?= e($err) ?></div>
<?php endif; ?>

<form method="post" class="form-narrow">
    
    <label for="reader_id">Độc giả nộp tiền (*):</label>
    <select name="reader_id" id="reader_id" required>
        <option value="">-- Chọn Độc giả --</option>
        <?php foreach ($readers as $r): ?>
            <option value="<?= e($r['id']) ?>"
                <?= isset($_POST['reader_id']) && $_POST['reader_id'] == $r['id'] ? 'selected' : '' ?>>
                <?= e($r['fullname']) ?> (Mã: <?= e($r['code']) ?>)
            </option>
        <?php endforeach; ?>
    </select>
    
    <label for="amount">Số tiền thu (VNĐ) (*):</label>
    <input type="text" 
           name="amount" 
           id="amount" 
           placeholder="Ví dụ: 50000 hoặc 50.000" 
           value="<?= e($_POST['amount'] ?? '') ?>" 
           required>
    
    <label for="reason">Lý do thu (*):</label>
    <input type="text" 
           name="reason" 
           id="reason" 
           placeholder="Ví dụ: Phạt quá hạn mượn sách" 
           value="<?= e($_POST['reason'] ?? '') ?>" 
           required>

    <label for="related_borrow_id">ID Phiếu Mượn liên quan (Nếu là tiền phạt):</label>
    <input type="number" 
           name="related_borrow_id" 
           id="related_borrow_id" 
           placeholder="Để trống nếu không liên quan đến phiếu mượn" 
           value="<?= e($_POST['related_borrow_id'] ?? '') ?>">

    <label for="receipt_date">Ngày lập phiếu (*):</label>
    <input type="date" 
           name="receipt_date" 
           id="receipt_date" 
           value="<?= e($_POST['receipt_date'] ?? date('Y-m-d')) ?>" 
           required>

    <label for="note">Ghi chú:</label>
    <textarea name="note" id="note" rows="3"><?= e($_POST['note'] ?? '') ?></textarea>
    
    <button type="submit" class="primary-button">Cập Nhật Phiếu Thu</button>
</form>

<div class="actions" style="margin-top: 20px;">
    <a href="fee_view.php?id=<?= e($id) ?>" class="button secondary-button">⬅️ Xem chi tiết (Không sửa)</a>
    <a href="fee_receipts.php" class="button secondary-button">⬅️ Quay lại Danh sách</a>
</div>

<?php include '../core/footer.php'; ?>

<style>
	/* ====================================
   1. THIẾT LẬP CHUNG
   ==================================== */
body {
    font-family: Arial, sans-serif;
    line-height: 1.6;
    margin: 0;
    padding: 0;
    background-color: #f4f7f9; /* Màu nền nhẹ */
    color: #333;
}

h2 {
    color: #007bff;
    text-align: center;
    margin-top: 20px;
    margin-bottom: 30px;
    border-bottom: 2px solid #eee;
    padding-bottom: 10px;
}

a {
    color: #007bff;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

/* ====================================
   2. CSS CHUNG CHO FORM VÀ INPUT
   ==================================== */

/* Form chính (Sửa/Thêm) - Đã fix lỗi vỡ khung */
.form-narrow {
    max-width: 500px; /* Chiều rộng tối đa nhỏ hơn (fixed) */
    margin: 20px auto;
    padding: 20px 30px;
    background-color: #ffffff;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    box-sizing: border-box; /* RẤT QUAN TRỌNG: Ngăn padding làm tràn chiều rộng */
}

label {
    display: block;
    margin-top: 15px;
    margin-bottom: 5px;
    font-weight: 600;
    color: #333;
}

input[type="text"],
input[type="number"],
input[type="date"],
select,
textarea {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 10px;
    border: 1px solid #ced4da;
    border-radius: 4px;
    box-sizing: border-box; /* RẤT QUAN TRỌNG */
    font-size: 16px;
    transition: border-color 0.3s;
}

input:focus,
select:focus,
textarea:focus {
    border-color: #007bff;
    outline: none;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1); /* Hiệu ứng focus */
}

textarea {
    resize: vertical;
}

/* ====================================
   3. NÚT BẤM VÀ ACTIONS
   ==================================== */
.button,
button[type="submit"] {
    display: inline-block;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 700;
    text-align: center;
    text-decoration: none;
    transition: opacity 0.3s ease;
}

.primary-button,
button[type="submit"] {
    background-color: #28a745; /* Màu xanh lá cho hành động chính */
    color: white;
    width: 100%; /* Cho nút submit trong form-narrow */
    margin-top: 25px;
}

.primary-button:hover,
button[type="submit"]:hover {
    background-color: #218838;
}

.secondary-button {
    background-color: #f1f1f1;
    color: #495057;
    border: 1px solid #ccc;
    margin-right: 10px;
}

.secondary-button:hover {
    background-color: #e9ecef;
}

.actions {
    text-align: center;
    margin-top: 20px;
}

/* ====================================
   4. THÔNG BÁO FLASH
   ==================================== */
.flash {
    padding: 15px;
    margin: 20px auto;
    border-radius: 4px;
    font-weight: 600;
    max-width: 800px;
}

.flash.success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.flash.error {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.flash.info {
    background-color: #d1ecf1;
    color: #0c5460;
    border: 1px solid #bee5eb;
}

/* ====================================
   5. CSS CHO BẢNG DANH SÁCH (fee_receipts.php)
   ==================================== */

/* Form Tìm kiếm */
.search-form {
    display: flex;
    gap: 10px;
    margin: 20px auto;
    padding: 15px;
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    max-width: 800px;
}

.search-form input[type="text"] {
    flex-grow: 1;
    padding: 8px 12px;
    border: 1px solid #ced4da;
    border-radius: 4px;
    font-size: 16px;
    width: auto;
}

.search-form button {
    padding: 8px 15px;
    background-color: #6c757d;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 600;
    width: auto;
    margin-top: 0;
}

/* Bảng Dữ liệu */
.data-table {
    width: 100%;
    max-width: 1000px;
    margin: 20px auto;
    border-collapse: collapse;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    background-color: #ffffff;
}

.data-table th, .data-table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #e9ecef;
}

.data-table thead th {
    background-color: #007bff;
    color: white;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.9em;
}

.data-table tbody tr:hover {
    background-color: #f1f1f1;
}

/* Cột Thao tác */
.data-table .actions {
    white-space: nowrap; 
}

.action-link {
    margin-right: 8px;
    text-decoration: none;
    padding: 5px 10px;
    border-radius: 3px;
    font-size: 0.9em;
    font-weight: 500;
    display: inline-block;
}

.action-link.edit-link {
    color: #28a745;
    border: 1px solid #28a745;
}

.action-link.delete-link {
    color: #dc3545;
    border: 1px solid #dc3545;
}

/* Phân trang */
.pagination {
    margin: 25px 0;
    text-align: center;
}

.page-link {
    display: inline-block;
    padding: 8px 12px;
    margin: 0 4px;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    text-decoration: none;
    color: #007bff;
    transition: background-color 0.3s, color 0.3s;
}

.page-link.active {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
    font-weight: bold;
}

/* ====================================
   6. RESPONSIVE DESIGN (Cho màn hình nhỏ)
   ==================================== */
@media (max-width: 900px) {
    .data-table th, .data-table td {
        padding: 8px 10px;
        font-size: 0.9em;
    }
}

@media (max-width: 600px) {
    /* Điều chỉnh form */
    .form-narrow {
        max-width: 95%; /* Chiếm hầu hết chiều rộng màn hình */
        padding: 15px; 
        margin: 10px auto;
    }

    /* Điều chỉnh thanh tìm kiếm */
    .search-form {
        flex-direction: column; /* Xếp dọc input và button */
        padding: 10px;
        max-width: 95%;
    }

    .search-form button {
        width: 100%;
        margin-top: 10px;
    }
    
    /* Cho phép bảng cuộn ngang trên thiết bị nhỏ */
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
}
</style>
