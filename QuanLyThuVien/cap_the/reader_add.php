<?php
require_once '../core/functions.php';
global $pdo;

require_login();
// Cho phép Thủ thư, Admin và Cấp thẻ thêm bạn đọc
require_role(['thuthu', 'admin', 'capthe']); 

$err = '';
$success = '';

// Khởi tạo giá trị mặc định cho form
$default_post = [
    'code'     => '',
    'fullname' => '',
    'email'    => '',
    'phone'    => '',
    'address'  => '',
    'dob'      => '',
    'gender'   => 'Nam',
];

// Nếu chưa submit thì gán mặc định
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_POST = $default_post;
}

// === 1. Xử lý form thêm mới ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu từ POST và làm sạch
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
    } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = 'Email không hợp lệ.';
    } else {
        // Kiểm tra Mã độc giả trùng
        $stmt_check = $pdo->prepare("SELECT id FROM readers WHERE code = ?");
        $stmt_check->execute([$code]);

        if ($stmt_check->fetch()) {
            $err = 'Mã độc giả này đã tồn tại trong hệ thống.';
        }

        if ($err === '') {
            try {
                $stmt_insert = $pdo->prepare("
                    INSERT INTO readers (code, fullname, email, phone, address, dob, gender)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                
                $stmt_insert->execute([
                    $code,
                    $fullname,
                    $email,
                    $phone,
                    $address,
                    $dob,
                    $gender,
                ]);

                $new_id = $pdo->lastInsertId();

                audit_log('add_reader', "Added new reader id=$new_id ($fullname) by user_id=" . ($_SESSION['user_id'] ?? 'NULL'));
                
                flash_set('success', "Đã thêm bạn đọc **$fullname** (ID: $new_id) thành công!");
                header('Location: readers.php');
                exit;

            } catch (PDOException $e) {
                $err = "Lỗi khi thêm bạn đọc: " . $e->getMessage();
            }
        }
    }
}

include '../core/header.php';
?>

<h2>➕ Thêm Bạn Đọc Mới</h2>

<?php if ($err): ?>
    <div class="flash error"><?= e($err) ?></div>
<?php endif; ?>

<form method="post" class="form-narrow">
    
    <label for="code">Mã Độc giả (*):</label>
    <input type="text" 
           name="code" 
           id="code" 
           placeholder="Mã độc giả (VD: DG003)" 
           value="<?= e($_POST['code']) ?>" 
           required>

    <label for="fullname">Họ và tên (*):</label>
    <input type="text" 
           name="fullname" 
           id="fullname" 
           placeholder="Họ và tên đầy đủ" 
           value="<?= e($_POST['fullname']) ?>" 
           required>
    
    <label for="email">Email:</label>
    <input type="email" 
           name="email" 
           id="email" 
           placeholder="Địa chỉ email" 
           value="<?= e($_POST['email']) ?>">

    <label for="phone">Điện thoại:</label>
    <input type="text" 
           name="phone" 
           id="phone" 
           placeholder="Số điện thoại liên hệ" 
           value="<?= e($_POST['phone']) ?>">

    <label for="address">Địa chỉ:</label>
    <textarea name="address" id="address" rows="3"><?= e($_POST['address']) ?></textarea>

    <label for="dob">Ngày sinh:</label>
    <input type="date" 
           name="dob" 
           id="dob" 
           value="<?= e($_POST['dob']) ?>">

    <label for="gender">Giới tính:</label>
    <select name="gender" id="gender">
        <option value="Nam"   <?= (($_POST['gender']) === 'Nam')   ? 'selected' : '' ?>>Nam</option>
        <option value="Nữ"    <?= (($_POST['gender']) === 'Nữ')    ? 'selected' : '' ?>>Nữ</option>
        <option value="Khác"  <?= (($_POST['gender']) === 'Khác')  ? 'selected' : '' ?>>Khác</option>
    </select>
    
    <button type="submit" class="primary-button">Thêm Bạn Đọc</button>
</form>

<div class="actions">
    <a href="readers.php" class="button secondary-button">⬅️ Quay lại Danh sách</a>
</div>

<?php include '../core/footer.php'; ?>
