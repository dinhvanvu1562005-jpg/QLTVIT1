<?php
require_once '../core/functions.php';
require_login();                // đã login mới vào được
// nếu muốn chỉ Thủ kho + Admin dùng thì mở comment dưới:
// require_role(['thukho','admin']);

global $pdo;

$action = $_GET['action'] ?? 'list';

//
// ========================== LIST ==========================
//
if ($action === 'list') {
    $cats = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

    include '../core/header.php';
    ?>
    <!-- GẮN CSS RIÊNG CHO TRANG THỂ LOẠI -->
    <link rel="stylesheet" href="../assets/categories.css?v=2">

    <div class="cat-page">
      <div class="cat-card">

        <div class="cat-header">
          <h2 class="cat-title">Thể loại sách</h2>

          <a href="categories.php?action=add" class="cat-add-btn">
            ➕ Thêm thể loại
          </a>
        </div>

        <table class="cat-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Tên thể loại</th>
              <th>Hành động</th>
            </tr>
          </thead>
          <tbody>
          <?php if (empty($cats)): ?>
            <tr>
              <td colspan="3" class="cat-empty">Chưa có thể loại nào.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($cats as $c): ?>
              <tr>
                <td><?= e($c['id']) ?></td>
                <td><?= e($c['name']) ?></td>
                <td class="cat-actions">
                  <a href="categories.php?action=edit&id=<?= e($c['id']) ?>" class="cat-link-edit">
                    Sửa
                  </a>
                  <span class="cat-sep">|</span>
                  <a href="categories.php?action=delete&id=<?= e($c['id']) ?>"
                     class="cat-link-delete"
                     onclick="return confirm('Xóa thể loại này?');">
                    Xóa
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
          </tbody>
        </table>

      </div>
    </div>

    <?php
    include '../core/footer.php';
    exit;
}

//
// ========================== ADD ==========================
//
if ($action === 'add') {
    $err = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!check_csrf($_POST['csrf'] ?? '')) {
            $err = 'Token không hợp lệ.';
        } else {
            $name = trim($_POST['name'] ?? '');
            if ($name === '') {
                $err = 'Tên không được rỗng.';
            } else {
                $pdo->prepare("INSERT INTO categories (name) VALUES (?)")
                    ->execute([$name]);
                audit_log('add_category', "Added category: $name");
                flash_set('success', 'Thêm thể loại thành công.');
                header('Location: categories.php');
                exit;
            }
        }
    }

    include '../core/header.php';
    ?>
    <link rel="stylesheet" href="../assets/categories.css?v=2">

    <div class="cat-page">
      <div class="cat-card">
        <div class="cat-header">
          <h2 class="cat-title">Thêm thể loại</h2>
        </div>

        <?php if ($err): ?>
          <div class="cat-error"><?= e($err) ?></div>
        <?php endif; ?>

        <form method="post" class="cat-form">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

          <label class="cat-label">
            Tên thể loại:
            <input
              type="text"
              name="name"
              class="cat-input"
              value="<?= e($_POST['name'] ?? '') ?>"
              autofocus
            >
          </label>

          <div class="cat-form-actions">
            <button type="submit" class="cat-btn-primary">💾 Lưu</button>
            <a href="categories.php" class="cat-btn-secondary">⬅ Quay lại</a>
          </div>
        </form>
      </div>
    </div>

    <?php
    include '../core/footer.php';
    exit;
}

//
// ========================== EDIT ==========================
//
if ($action === 'edit') {
    $id = intval($_GET['id'] ?? 0);

    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    $c = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$c) {
        flash_set('error', 'Thể loại không tồn tại.');
        header('Location: categories.php');
        exit;
    }

    $err = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!check_csrf($_POST['csrf'] ?? '')) {
            $err = 'Token không hợp lệ.';
        } else {
            $name = trim($_POST['name'] ?? '');
            if ($name === '') {
                $err = 'Tên không được rỗng.';
            } else {
                $pdo->prepare("UPDATE categories SET name = ? WHERE id = ?")
                    ->execute([$name, $id]);
                audit_log('edit_category', "Edited category id=$id");
                flash_set('success', 'Cập nhật thể loại thành công.');
                header('Location: categories.php');
                exit;
            }
        }
    }

    include '../core/header.php';
    ?>
    <link rel="stylesheet" href="../assets/categories.css?v=2">

    <div class="cat-page">
      <div class="cat-card">
        <div class="cat-header">
          <h2 class="cat-title">Sửa thể loại</h2>
        </div>

        <?php if ($err): ?>
          <div class="cat-error"><?= e($err) ?></div>
        <?php endif; ?>

        <form method="post" class="cat-form">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

          <label class="cat-label">
            Tên thể loại:
            <input
              type="text"
              name="name"
              class="cat-input"
              value="<?= e($_POST['name'] ?? $c['name']) ?>"
            >
          </label>

          <div class="cat-form-actions">
            <button type="submit" class="cat-btn-primary">💾 Lưu</button>
            <a href="categories.php" class="cat-btn-secondary">⬅ Quay lại</a>
          </div>
        </form>
      </div>
    </div>

    <?php
    include '../core/footer.php';
    exit;
}

//
// ========================== DELETE ==========================
//
if ($action === 'delete') {
    $id = intval($_GET['id'] ?? 0);

    if ($id) {
        // set category_id của sách về NULL
        $pdo->prepare("UPDATE books SET category_id = NULL WHERE category_id = ?")
            ->execute([$id]);

        $pdo->prepare("DELETE FROM categories WHERE id = ?")
            ->execute([$id]);

        audit_log('delete_category', "Deleted category id=$id");
        flash_set('success', 'Xóa thể loại thành công.');
    }

    header('Location: categories.php');
    exit;
}
