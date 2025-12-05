<?php
require_once '../core/functions.php'; // Đường dẫn đúng trong thư mục tai_vu
require_login();
require_role(['taivu']); // Chỉ tài vụ được truy cập

global $pdo;

$err = '';
$success = '';

// Lấy danh sách độc giả
$readers = $pdo->query("
    SELECT id, fullname, code 
    FROM readers 
    ORDER BY fullname ASC
")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $reader_id = (int) ($_POST['reader_id'] ?? 0);
    $amount_raw = trim($_POST['amount'] ?? '');
    $reason = trim($_POST['reason'] ?? '');
    $related_borrow_id = (int) ($_POST['related_borrow_id'] ?? 0);
    $note = trim($_POST['note'] ?? NULL);
    $receipt_date = trim($_POST['receipt_date'] ?? date('Y-m-d'));

    // Chuẩn hóa số tiền: bỏ dấu . ngăn cách hàng nghìn, đổi , thành . cho thập phân
    $amount_clean = str_replace(['.', ','], ['', '.'], $amount_raw);
    $amount = (float) $amount_clean;

    // VALIDATION
    if ($reader_id <= 0) {
        $err = 'Vui lòng chọn độc giả nộp tiền.';
    } elseif ($amount <= 0) {
        $err = 'Số tiền thu phải lớn hơn 0.';
    } elseif ($reason === '') {
        $err = 'Vui lòng nhập lý do thu tiền.';
    } else {

        // Nếu có nhập ID phiếu mượn → kiểm tra tồn tại
        if ($related_borrow_id > 0) {
            $check = $pdo->prepare("SELECT id FROM borrow WHERE id = ?");
            $check->execute([$related_borrow_id]);
            if (!$check->fetch()) {
                $err = "Phiếu mượn #$related_borrow_id không tồn tại.";
            }
        }

        if ($err === '') {
            try {
                // CHÈN PHIẾU THU
                $stmt = $pdo->prepare("
                    INSERT INTO fee_receipts 
                        (reader_id, user_id, amount, reason, related_borrow_id, receipt_date, note)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $reader_id,
                    $_SESSION['user_id'],
                    $amount,
                    $reason,
                    $related_borrow_id > 0 ? $related_borrow_id : NULL,
                    $receipt_date,
                    $note
                ]);

                $last_id = $pdo->lastInsertId();

                audit_log(
                    'add_fee_receipt',
                    "Created fee receipt id=$last_id for reader_id=$reader_id, amount=$amount"
                );

                $success = "Đã lập phiếu thu <strong>#$last_id</strong> thành công! Số tiền: <strong>"
                    . number_format($amount, 0, ',', '.') . " VNĐ</strong>";

                // Xóa dữ liệu form sau khi thành công
                $_POST = [];

            } catch (PDOException $e) {
                $err = "Lỗi khi lưu phiếu thu: " . $e->getMessage();
            }
        }
    }
}

include '../core/header.php';
?>

<h2>💰 Lập Phiếu Thu Tiền</h2>

<?php if ($success): ?>
    <div class="flash success"><?= $success ?></div>
<?php endif; ?>

<?php if ($err): ?>
    <div class="flash error"><?= e($err) ?></div>
<?php endif; ?>

<form method="post" class="form-narrow">
    
    <label for="reader_id">Độc giả nộp tiền (*):</label>
    <select name="reader_id" id="reader_id" required>
        <option value="">-- Chọn độc giả --</option>
        <?php foreach ($readers as $r): ?>
            <option value="<?= e($r['id']) ?>"
                <?= ($_POST['reader_id'] ?? '') == $r['id'] ? 'selected' : '' ?>>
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

    <label for="related_borrow_id">ID Phiếu mượn liên quan (nếu có):</label>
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
    
    <button type="submit">Lập Phiếu Thu</button>
</form>

<?php include '../core/footer.php'; ?>

<style>
/* ==============================
   CSS CHO FORM LẬP PHIẾU THU
   ============================== */

.form-narrow {
    max-width: 600px;
    margin: 20px auto 40px auto;
    padding: 20px 30px;
    background-color: #ffffff;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(15, 110, 255, 0.10);
}

h2 {
    color: #0069ff;
    text-align: center;
    margin-top: 20px;
    margin-bottom: 20px;
    font-size: 24px;
    font-weight: 700;
}

label {
    display: block;
    margin-top: 14px;
    margin-bottom: 6px;
    font-weight: 600;
    color: #333;
    font-size: 14px;
}

input[type="text"],
input[type="number"],
input[type="date"],
select,
textarea {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 4px;
    border: 1px solid #d0d7de;
    border-radius: 8px;
    box-sizing: border-box;
    font-size: 14px;
    transition: border-color 0.2s, box-shadow 0.2s, transform 0.05s;
    background-color: #fdfdfd;
}

input:focus,
select:focus,
textarea:focus {
    border-color: #0d6efd;
    outline: none;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.18);
    transform: translateY(-1px);
}

textarea {
    resize: vertical;
    min-height: 80px;
}

/* Nút submit */
button[type="submit"] {
    display: block;
    width: 100%;
    padding: 12px;
    margin-top: 22px;
    background: linear-gradient(135deg, #28a745, #20c997);
    color: #ffffff;
    border: none;
    border-radius: 999px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 700;
    letter-spacing: 0.3px;
    box-shadow: 0 8px 16px rgba(40, 167, 69, 0.25);
    transition: transform 0.12s ease, box-shadow 0.12s ease, opacity 0.12s ease;
}

button[type="submit"]:hover {
    transform: translateY(-1px);
    box-shadow: 0 10px 20px rgba(40, 167, 69, 0.3);
    opacity: 0.97;
}

button[type="submit"]:active {
    transform: translateY(1px);
    box-shadow: 0 4px 10px rgba(40, 167, 69, 0.25);
}

/* Flash message */
.flash {
    max-width: 600px;
    margin: 15px auto 0 auto;
    padding: 12px 15px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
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

@media (max-width: 768px) {
    .form-narrow {
        margin: 10px 15px 30px 15px;
        padding: 18px 16px;
    }
}
</style>
