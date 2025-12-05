<?php
require_once '../core/functions.php';
global $pdo;

require_login();
// Chỉ cho phép người cấp thẻ, admin và thủ thư thực hiện cấp thẻ
require_role(['capthe', 'admin', 'thuthu']);

$err = '';

// === 1. Chuẩn bị dữ liệu cho Form ===

// Lấy danh sách bạn đọc HIỆN CHƯA CÓ THẺ
try {
    $stmt_available_readers = $pdo->prepare("
        SELECT r.id, r.fullname, r.code
        FROM readers r
        LEFT JOIN reader_cards rc ON r.id = rc.reader_id
        WHERE rc.reader_id IS NULL
        ORDER BY r.fullname ASC
    ");
    $stmt_available_readers->execute();
    $available_readers = $stmt_available_readers->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $err = 'Lỗi truy vấn danh sách bạn đọc: ' . $e->getMessage();
    $available_readers = [];
}

// Khởi tạo giá trị mặc định cho form
$default_post = [
    'reader_id'        => $_POST['reader_id']        ?? '',
    'duration_months'  => $_POST['duration_months']  ?? 12,
    'benefit_plan'     => $_POST['benefit_plan']     ?? 'Standard',
];

// === 2. Xử lý Form Cấp Thẻ (POST) ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $err === '') {
    $reader_id        = (int) $default_post['reader_id'];
    $duration_months  = (int) $default_post['duration_months'];
    $benefit_plan     = trim($default_post['benefit_plan']);

    // Validation
    if ($reader_id <= 0) {
        $err = 'Vui lòng chọn một bạn đọc hợp lệ.';
    } elseif ($duration_months <= 0) {
        $err = 'Thời hạn thẻ không hợp lệ.';
    } else {
        // Kiểm tra bạn đọc có chưa có thẻ không
        $is_available = false;
        foreach ($available_readers as $reader) {
            if ($reader['id'] == $reader_id) {
                $is_available = true;
                $reader_name = $reader['fullname'];
                $reader_code = $reader['code'];
                break;
            }
        }

        if (!$is_available) {
            $err = 'Bạn đọc này đã có thẻ hoặc không tồn tại. Vui lòng chọn bạn đọc khác.';
        }
    }

    if ($err === '') {
        try {
            // Ngày cấp – ngày hết hạn
            $issued_date = date('Y-m-d');
            $expiry_date = date('Y-m-d', strtotime("+$duration_months months", strtotime($issued_date)));
            $user_id     = $_SESSION['user_id'] ?? null;

            // Insert thẻ mới
            $stmt_insert = $pdo->prepare("
                INSERT INTO reader_cards 
                    (reader_id, issued_date, expiry_date, duration_months, benefit_plan, card_status, created_by_user_id)
                VALUES (?, ?, ?, ?, ?, 'active', ?)
            ");

            $stmt_insert->execute([
                $reader_id,
                $issued_date,
                $expiry_date,
                $duration_months,
                $benefit_plan,
                $user_id
            ]);

            $new_card_id = $pdo->lastInsertId();

            // Ghi log
            audit_log('issue_card', 
                "Issued new card id=$new_card_id for reader_id=$reader_id ($reader_name) by user_id=" . $user_id
            );

            flash_set(
                'success',
                "Đã cấp thẻ mới (ID: $new_card_id) cho bạn đọc **$reader_name** (Mã: $reader_code). 
                Thẻ hết hạn ngày " . date('d/m/Y', strtotime($expiry_date))
            );

            header('Location: card_management.php');
            exit;

        } catch (PDOException $e) {
            $err = "Lỗi khi cấp thẻ: " . $e->getMessage();
        }
    }
}

include '../core/header.php';
?>

<h2>💳 Cấp Thẻ Đọc Mới</h2>

<?php if ($err): ?>
    <div class="flash error"><?= e($err) ?></div>
<?php endif; ?>

<?php if (empty($available_readers) && !$err): ?>
    <div class="flash info">
        Không có bạn đọc nào đủ điều kiện cấp thẻ mới.
    </div>
<?php endif; ?>

<?php if (!empty($available_readers)): ?>
<form method="post" class="form-narrow">

    <label for="reader_id">Chọn Bạn Đọc (*):</label>
    <select name="reader_id" id="reader_id" required>
        <option value="">-- Chọn Bạn Đọc --</option>
        <?php foreach ($available_readers as $reader): ?>
            <option value="<?= e($reader['id']) ?>"
                <?= ($default_post['reader_id'] == $reader['id']) ? 'selected' : '' ?>>
                <?= e($reader['fullname']) ?> (Mã: <?= e($reader['code']) ?>)
            </option>
        <?php endforeach; ?>
    </select>

    <label for="duration_months">Thời Hạn Thẻ (Tháng) (*):</label>
    <select name="duration_months" id="duration_months" required>
        <option value="12" <?= ($default_post['duration_months'] == 12) ? 'selected' : '' ?>>12 tháng</option>
        <option value="24" <?= ($default_post['duration_months'] == 24) ? 'selected' : '' ?>>24 tháng</option>
        <option value="36" <?= ($default_post['duration_months'] == 36) ? 'selected' : '' ?>>36 tháng</option>
    </select>

    <label for="benefit_plan">Gói Lợi Ích:</label>
    <input type="text"
           name="benefit_plan"
           id="benefit_plan"
           placeholder="Ví dụ: Standard, VIP, Sinh viên"
           value="<?= e($default_post['benefit_plan']) ?>">

    <button type="submit" class="primary-button">✅ Cấp Thẻ Đọc</button>
</form>
<?php endif; ?>

<div class="actions">
    <a href="card_management.php" class="button secondary-button">⬅️ Quay lại Quản lý Thẻ</a>
</div>

<?php include '../core/footer.php'; ?>
