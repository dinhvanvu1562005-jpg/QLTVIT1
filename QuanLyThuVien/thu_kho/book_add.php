<?php
require_once '../core/functions.php';   // ✔ sửa đường dẫn
require_login();
require_role(['thukho','thuthu']);

global $pdo;

// Lấy danh sách thể loại
$cats = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf($_POST['csrf'] ?? '')) {
        $err = 'Token không hợp lệ.';
    } else {

        // ===== LẤY DỮ LIỆU FORM =====
        $code        = trim($_POST['code'] ?? '');
        $title       = trim($_POST['title'] ?? '');
        $author      = trim($_POST['author'] ?? '');
        $category_id = $_POST['category_id'] ?: null;
        $total       = max(1, intval($_POST['total'] ?? 1));

        $cover = null;

        // ===== VALIDATION =====
        if ($code === '') {
            $err = "Mã sách không được để trống.";
        } elseif ($title === '' || $author === '') {
            $err = "Tiêu đề và tác giả không được để trống.";
        } else {
            // Kiểm tra mã sách trùng
            $check = $pdo->prepare("SELECT COUNT(*) FROM books WHERE code = ?");
            $check->execute([$code]);
            if ($check->fetchColumn() > 0) {
                $err = "Mã sách đã tồn tại, hãy nhập mã khác.";
            }
        }

        // ===== UPLOAD ẢNH BÌA =====
        if (!$err && !empty($_FILES['cover']['name'])) {

            $target_dir = "../uploads/books/";   // ✔ Sửa đúng đường dẫn

            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            $ext = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

            if (!in_array($ext, $allowed)) {
                $err = "Chỉ chấp nhận các định dạng JPG, PNG, GIF, WEBP.";
            } else {
                $filename = uniqid('book_') . "." . $ext;
                $target_file = $target_dir . $filename;

                if (move_uploaded_file($_FILES['cover']['tmp_name'], $target_file)) {
                    $cover = $filename;
                } else {
                    $err = "Không thể tải ảnh bìa lên.";
                }
            }
        }

        // ===== LƯU VÀO DATABASE =====
        if (!$err) {
            $available = $total; // lúc nhập mới: available = total

            $stmt = $pdo->prepare("
                INSERT INTO books (code, title, author, category_id, total, available, cover)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $code,
                $title,
                $author,
                $category_id,
                $total,
                $available,
                $cover
            ]);

            audit_log("add_book", "Added book $title (code=$code)");

            flash_set('success', "Thêm sách mới thành công!");
            header("Location: books.php");
            exit;
        }
    }
}

include '../core/header.php';   // ✔ sửa đường dẫn
?>

<link rel="stylesheet" href="../assets/books.css?v=1">  <!-- nếu có CSS riêng -->

<div class="book-form-container">
  <div class="book-form-card">
    <h2 class="page-title">📘 Thêm sách mới</h2>

    <?php if ($err): ?>
        <p class="error-msg"><?= e($err) ?></p>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

        <div class="form-group">
            <label>Mã sách *</label>
            <input name="code" value="<?= e($_POST['code'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label>Tiêu đề *</label>
            <input name="title" value="<?= e($_POST['title'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label>Tác giả *</label>
            <input name="author" value="<?= e($_POST['author'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label>Thể loại</label>
            <select name="category_id">
                <option value="">-- Chọn thể loại --</option>
                <?php foreach ($cats as $c): ?>
                    <option value="<?= e($c['id']) ?>"
                        <?= (($_POST['category_id'] ?? '') == $c['id']) ? 'selected' : '' ?>>
                        <?= e($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Tổng số bản *</label>
            <input type="number" min="1" name="total" value="<?= e($_POST['total'] ?? 1) ?>" required>
        </div>

        <div class="form-group">
            <label>Ảnh bìa</label>
            <input type="file" name="cover" accept="image/*">
        </div>

        <div class="form-actions">
            <a href="books.php" class="btn-cancel">⬅ Hủy</a>
            <button type="submit" class="btn-save">💾 Lưu</button>
        </div>

    </form>
  </div>
</div>

<?php include '../core/footer.php'; ?>

