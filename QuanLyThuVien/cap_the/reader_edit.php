<?php
require_once '../core/functions.php';
global $pdo;

require_login();
// Cho phép Thủ thư, Admin và Cấp thẻ sửa bạn đọc
require_role(['thuthu', 'admin', 'capthe']); 

$id = (int) ($_GET['id'] ?? 0);
$err = '';
$success = '';

if ($id <= 0) {
    flash_set('error', 'ID bạn đọc không hợp lệ.');
    header('Location: readers.php');
    exit;
}

// === 1. Lấy dữ liệu bạn đọc hiện tại ===
$stmt = $pdo->prepare("SELECT * FROM readers WHERE id = ?");
$stmt->execute([$id]);
$current_reader = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$current_reader) {
    flash_set('error', 'Bạn đọc không tồn tại hoặc đã bị xóa.');
    header('Location: readers.php');
    exit;
}

// Nếu chưa submit thì đổ dữ liệu hiện tại vào form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_POST = $current_reader;
}

// === 2. Xử lý form cập nhật ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code     = trim($_POST['code']     ?? '');
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $phone    = trim($_POST['phone']    ?? '');
    $address  = trim($_POST['address']  ?? '');
    $dob      = trim($_POST['dob']      ?? '');
    $gender   = trim($_POST['gender']   ?? 'Nam'); 
    
    // Validation
    if ($fullname === '') {
        $err = 'Vui lòng nhập Họ và tên.';
    } elseif ($code === '') {
        $err = 'Vui lòng nhập Mã độc giả.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = 'Email không hợp lệ.';
    } else {
        // Kiểm tra Mã độc giả có bị trùng với người khác không
        $stmt_check = $pdo->prepare("SELECT id FROM readers WHERE code = ? AND id != ?");
        $stmt_check->execute([$code, $id]);
        if ($stmt_check->fetch()) {
            $err = 'Mã độc giả đã tồn tại cho một bạn đọc khác.';
        }
        
        if ($err === '') {
            try {
                $stmt_update = $pdo->prepare("
                    UPDATE readers 
                    SET 
                        code     = ?, 
                        fullname = ?, 
                        name     = ?,       -- cột name lưu giống fullname
                        email    = ?, 
                        phone    = ?, 
                        address  = ?, 
                        dob      = ?, 
                        gender   = ?
                    WHERE id = ?
                ");
                
                $stmt_update->execute([
                    $code,
                    $fullname,
                    $fullname, // cho cột name
                    $email,
                    $phone,
                    $address,
                    $dob,
                    $gender,
                    $id
                ]);

                audit_log('edit_reader', "Updated reader id=$id ($fullname) by user_id=" . ($_SESSION['user_id'] ?? 'NULL'));
                
                $success = "Đã cập nhật thông tin bạn đọc **$fullname** thành công!";

                // Tải lại dữ liệu mới nhất để hiển thị trong form
                $stmt_reload = $pdo->prepare("SELECT * FROM readers WHERE id = ?");
                $stmt_reload->execute([$id]);
                $_POST = $stmt_reload->fetch(PDO::FETCH_ASSOC);

            } catch (PDOException $e) {
                $err = "Lỗi khi cập nhật bạn đọc: " . $e->getMessage();
            }
        }
    }
}

include '../core/header.php';
display_flash();
?>

<h2>✏️ Sửa Thông Tin Bạn Đọc #<?= e($id) ?></h2>

<?php if ($success): ?>
    <div class="flash success"><?= e($success) ?></div>
<?php endif; ?>

<?php if ($err): ?>
    <div class="flash error"><?= e($err) ?></div>
<?php endif; ?>

<form method="post" class="form-narrow">
    
    <label for="code">Mã Độc giả (*):</label>
    <input type="text" 
           name="code" 
           id="code" 
           placeholder="Mã độc giả (VD: DG001)" 
           value="<?= e($_POST['code'] ?? '') ?>" 
           required>

    <label for="fullname">Họ và tên (*):</label>
    <input type="text" 
           name="fullname" 
           id="fullname" 
           placeholder="Họ và tên đầy đủ" 
           value="<?= e($_POST['fullname'] ?? '') ?>" 
           required>
    
    <label for="email">Email (*):</label>
    <input type="email" 
           name="email" 
           id="email" 
           placeholder="Địa chỉ email" 
           value="<?= e($_POST['email'] ?? '') ?>" 
           required>

    <label for="phone">Điện thoại:</label>
    <input type="text" 
           name="phone" 
           id="phone" 
           placeholder="Số điện thoại liên hệ" 
           value="<?= e($_POST['phone'] ?? '') ?>">

    <label for="address">Địa chỉ:</label>
    <textarea name="address" id="address" rows="3"><?= e($_POST['address'] ?? '') ?></textarea>

    <label for="dob">Ngày sinh:</label>
    <input type="date" 
           name="dob" 
           id="dob" 
           value="<?= e($_POST['dob'] ?? '') ?>">

    <label for="gender">Giới tính:</label>
    <select name="gender" id="gender">
        <option value="Nam"   <?= (($_POST['gender'] ?? '') === 'Nam')   ? 'selected' : '' ?>>Nam</option>
        <option value="Nữ"    <?= (($_POST['gender'] ?? '') === 'Nữ')    ? 'selected' : '' ?>>Nữ</option>
        <option value="Khác"  <?= (($_POST['gender'] ?? '') === 'Khác')  ? 'selected' : '' ?>>Khác</option>
    </select>
    
    <button type="submit" class="primary-button">Cập Nhật Bạn Đọc</button>
</form>

<div class="actions">
    <a href="reader_view.php?id=<?= e($id) ?>" class="button secondary-button">⬅️ Xem chi tiết</a>
    <a href="readers.php" class="button secondary-button">⬅️ Quay lại Danh sách</a>
</div>

<?php include '../core/footer.php'; ?>
