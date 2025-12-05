<?php
require_once '../core/functions.php';
global $pdo;

require_login();
// Cho phép người cấp thẻ, admin và thủ thư chỉnh sửa thẻ
require_role(['capthe', 'admin', 'thuthu']);

$id = (int) ($_GET['id'] ?? 0);
$err = '';
$success = '';

if ($id <= 0) {
    flash_set('error', 'ID thẻ không hợp lệ.');
    header('Location: card_management.php');
    exit;
}

// === 1. Lấy dữ liệu thẻ hiện tại ===
$stmt = $pdo->prepare("
    SELECT 
        rc.*, 
        r.fullname AS reader_name, 
        r.code AS reader_code
    FROM reader_cards rc
    JOIN readers r ON rc.reader_id = r.id
    WHERE rc.id = ?
");
$stmt->execute([$id]);
$current_card = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$current_card) {
    flash_set('error', 'Thẻ đọc không tồn tại hoặc đã bị xóa.');
    header('Location: card_management.php');
    exit;
}

// Gán dữ liệu hiện tại vào $_POST để hiển thị trong form (nếu chưa có POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_POST = $current_card;
}

// Khởi tạo biến cho gia hạn (chỉ dùng trong POST)
$renewal_months = $_POST['renewal_months'] ?? 0;

// === 2. Xử lý Form Cập Nhật / Gia Hạn (POST) ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $benefit_plan   = trim($_POST['benefit_plan'] ?? '');
    $card_status    = trim($_POST['card_status'] ?? 'active');
    $renewal_months = (int) $renewal_months;

    // Validation cơ bản
    if ($benefit_plan === '') {
        $err = 'Vui lòng nhập Gói lợi ích.';
    } elseif (!in_array($card_status, ['active', 'expired', 'locked'], true)) {
        $err = 'Trạng thái thẻ không hợp lệ.';
    } else {
        try {
            // Ngày hết hạn cũ từ form/DB
            $old_expiry_date     = $_POST['expiry_date'];
            $new_expiry_date     = $old_expiry_date;
            $new_duration_months = (int) ($_POST['duration_months']);

            $log_detail = "Updated card id=$id for reader: " . $current_card['reader_name'];

            // === Gia hạn thẻ ===
            if ($renewal_months > 0) {
                // Nếu đã hết hạn → tính từ hôm nay
                // Nếu chưa hết hạn → tính từ ngày hết hạn cũ
                $base_date = (strtotime($old_expiry_date) < time())
                    ? date('Y-m-d')
                    : $old_expiry_date;

                $new_expiry_date = date(
                    'Y-m-d',
                    strtotime("+$renewal_months months", strtotime($base_date))
                );

                $new_duration_months += $renewal_months;
                $card_status = 'active'; // Gia hạn → kích hoạt lại thẻ

                $log_detail .= " | Renewed for $renewal_months months (New Expiry: $new_expiry_date)";
            }

            // Cập nhật DB
            $stmt_update = $pdo->prepare("
                UPDATE reader_cards 
                SET 
                    expiry_date      = ?, 
                    duration_months  = ?, 
                    benefit_plan     = ?, 
                    card_status      = ?
                WHERE id = ?
            ");

            $stmt_update->execute([
                $new_expiry_date,
                $new_duration_months,
                $benefit_plan,
                $card_status,
                $id
            ]);

            audit_log(
                'edit_card',
                $log_detail . " by user_id=" . ($_SESSION['user_id'] ?? 'NULL')
            );

            $success = "Đã cập nhật thông tin thẻ #$id của bạn đọc **"
                     . $current_card['reader_name'] . "** thành công!";

            // Tải lại dữ liệu mới
            $stmt_reload = $pdo->prepare("SELECT * FROM reader_cards WHERE id = ?");
            $stmt_reload->execute([$id]);
            $_POST = array_merge($current_card, $stmt_reload->fetch(PDO::FETCH_ASSOC));

        } catch (PDOException $e) {
            $err = "Lỗi khi cập nhật thẻ: " . $e->getMessage();
        }
    }
}

include '../core/header.php';
?>

<h2>✏️ Sửa / Gia hạn Thẻ Đọc #<?= e($id) ?></h2>

<?php if ($success): ?>
    <div class="flash success"><?= e($success) ?></div>
<?php endif; ?>

<?php if ($err): ?>
    <div class="flash error"><?= e($err) ?></div>
<?php endif; ?>

<div class="card-info-summary">
    <p>
        <strong>Bạn đọc:</strong>
        <a href="reader_view.php?id=<?= e($current_card['reader_id']) ?>">
            <?= e($current_card['reader_name']) ?>
        </a>
        (Mã: <?= e($current_card['reader_code']) ?>)
    </p>

    <p><strong>Ngày cấp:</strong>
        <?= date('d/m/Y', strtotime(e($_POST['issued_date'] ?? ''))) ?>
    </p>

    <p><strong>Ngày hết hạn hiện tại:</strong>
        <?php
            $expiry_ts = strtotime(e($_POST['expiry_date'] ?? ''));
            $is_expired = $expiry_ts < time();
        ?>
        <span style="font-weight: bold; color: <?= $is_expired ? 'red' : 'green' ?>;">
            <?= date('d/m/Y', $expiry_ts) ?>
        </span>
    </p>

    <p><strong>Tổng thời hạn đã cấp:</strong>
        <?= e($_POST['duration_months'] ?? 0) ?> tháng
    </p>
</div>

<form method="post" class="form-narrow">
    <hr>
    <h3>Cập nhật Thông tin & Trạng thái</h3>

    <label for="benefit_plan">Gói Lợi ích:</label>
    <input type="text"
           name="benefit_plan"
           id="benefit_plan"
           placeholder="Ví dụ: Standard, VIP"
           value="<?= e($_POST['benefit_plan'] ?? '') ?>">

    <label for="card_status">Trạng thái thẻ:</label>
    <select name="card_status" id="card_status">
        <option value="active"  <?= (($_POST['card_status'] ?? '') === 'active')  ? 'selected' : '' ?>>Đang hoạt động</option>
        <option value="expired" <?= (($_POST['card_status'] ?? '') === 'expired') ? 'selected' : '' ?>>Hết hạn</option>
        <option value="locked"  <?= (($_POST['card_status'] ?? '') === 'locked')  ? 'selected' : '' ?>>Bị khóa</option>
    </select>

    <hr>
    <h3>Gia hạn thẻ (Renewal)</h3>
    <p class="info-text">
        Chọn số tháng muốn gia hạn. Ngày hết hạn mới sẽ được tính từ ngày hết hạn cũ
        hoặc từ hôm nay nếu thẻ đã hết hạn.
    </p>

    <label for="renewal_months">Gia hạn thêm:</label>
    <select name="renewal_months" id="renewal_months">
        <option value="0">Không gia hạn</option>
        <option value="12">12 tháng</option>
        <option value="24">24 tháng</option>
        <option value="36">36 tháng</option>
    </select>

    <button type="submit" class="primary-button" style="margin-top: 20px;">
        Cập nhật & Gia hạn
    </button>
</form>

<div class="actions">
    <a href="card_management.php" class="button secondary-button">⬅️ Quay lại Quản lý thẻ</a>
</div>

<?php include '../core/footer.php'; ?>

<style>
.card-info-summary {
    background-color: #f8f9fa;
    border: 1px solid #e9ecef;
    padding: 15px;
    border-radius: 6px;
    margin-bottom: 20px;
}
.card-info-summary p {
    margin: 5px 0;
}
.card-info-summary strong {
    font-weight: 600;
}
.info-text {
    font-size: 0.9em;
    color: #6c757d;
    font-style: italic;
}
</style>
