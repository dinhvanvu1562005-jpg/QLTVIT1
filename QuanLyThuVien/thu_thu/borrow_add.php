<?php
require_once '../core/functions.php';
require_login();
require_role(array('thuthu', 'admin'));

global $pdo;

// Gọi DAO(tạo phiếu mượn nhanh)
require_once '../core/dao/BookDAO.php';
require_once '../core/dao/BorrowDAO.php';

$bookDao   = new BookDAO($pdo);
$borrowDao = new BorrowDAO($pdo);

$err   = '';
$today = date('Y-m-d');

// Hàm tạo mã phiếu đẹp từ ID (vd: 5 -> PM00005)
function format_borrow_code(int $id): string {
    return 'PM' . str_pad((string)$id, 5, '0', STR_PAD_LEFT);
}

/* ================== LẤY DỮ LIỆU CHO FORM ================== */

// Lấy danh sách sách (chỉ lấy sách còn bản để mượn)
$books = $bookDao->getAvailableBooks();

// Lấy danh sách bạn đọc (giữ nguyên truy vấn cũ để có cả email, phone)
$readers = $pdo->query("
    SELECT id, fullname, email, phone 
    FROM readers 
    ORDER BY fullname
")->fetchAll(PDO::FETCH_ASSOC);

// Nếu đi từ màn tìm kiếm sách sang (books.php?book_id=..)
$selectedBookId = intval($_GET['book_id'] ?? 0);

/* ================== XỬ LÝ LƯU PHIẾU MƯỢN ================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf($_POST['csrf'] ?? '')) {
        $err = 'Token không hợp lệ.';
    } else {
        $book_id     = intval($_POST['book_id'] ?? 0);
        $reader_id   = intval($_POST['reader_id'] ?? 0);
        $borrow_date = $_POST['borrow_date'] ?: $today;
        $due_date    = $_POST['due_date'] ?? '';

        // Lưu lại để form hiển thị lại nếu lỗi
        $selectedBookId = $book_id;

        if ($book_id <= 0 || $reader_id <= 0) {
            $err = 'Vui lòng chọn sách và bạn đọc.';
        } elseif ($due_date === '') {
            $err = 'Vui lòng nhập hạn trả.';
        } else {

            // Kiểm tra tồn tại sách + còn số lượng (qua DAO)
            $book = $bookDao->getById($book_id);

            if (!$book) {
                $err = 'Sách không tồn tại.';
            } elseif ((int)$book['available'] <= 0) {
                $err = 'Sách đã hết bản để mượn.';
            } else {

                try {
                    // Bắt đầu transaction để đảm bảo đồng bộ
                    $pdo->beginTransaction();

                    // 1. Tạo phiếu mượn qua DAO
                    $borrow_id = (int)$borrowDao->createBorrow(
                        $reader_id,
                        $_SESSION['user_id'] ?? null,
                        $book_id,
                        $borrow_date,
                        $due_date
                    );

                    // 2. Giảm số bản còn lại của sách qua DAO
                    $bookDao->decreaseAvailable($book_id, 1);

                    // 3. Commit
                    $pdo->commit();

                    // Tạo mã hiển thị
                    $borrow_code = format_borrow_code($borrow_id);

                    audit_log(
                        'add_borrow',
                        "Create borrow_id=$borrow_id book_id=$book_id reader_id=$reader_id"
                    );

                    // Thông báo: dùng mã PM00005 ở các màn khác
                    flash_set(
                        'success',
                        "Tạo phiếu mượn thành công. Mã phiếu là: <strong>{$borrow_code}</strong> (ID gốc: {$borrow_id}). " .
                        "Hãy dùng mã này ở chức năng 'Kiểm tra tình trạng mượn' hoặc 'Tính số ngày quá hạn & tiền phạt'."
                    );

                    header('Location: borrow.php');
                    exit;

                } catch (Exception $e) {
                    $pdo->rollBack();
                    $err = 'Có lỗi khi tạo phiếu mượn. Vui lòng thử lại.';
                }
            }
        }
    }
}

// HEADER đúng thư mục core
include '../core/header.php';
?>

<link rel="stylesheet" href="../assets/style.css?v=2">

<div class="borrow-wrapper">

  <div class="borrow-card">
    <!-- Cột trái: thông tin sách -->
    <div class="borrow-book-column">
      <h2 class="borrow-title">📚 Tạo phiếu mượn</h2>

      <?php
      // Tìm sách đang chọn để hiển thị thông tin
      $currentBook = null;
      if ($selectedBookId) {
          foreach ($books as $b) {
              if ((int)$b['id'] === $selectedBookId) {
                  $currentBook = $b;
                  break;
              }
          }
      }
      ?>

      <div class="borrow-book-box">
        <?php if ($currentBook && !empty($currentBook['cover'])): ?>
          <div class="borrow-cover">
            <img src="../uploads/books/<?= e($currentBook['cover']) ?>" alt="Bìa sách">
          </div>
        <?php else: ?>
          <div class="borrow-cover borrow-cover-placeholder">
            📖
          </div>
        <?php endif; ?>

        <div class="borrow-book-info">
          <?php if ($currentBook): ?>
            <div class="borrow-book-title"><?= e($currentBook['title']) ?></div>
            <div class="borrow-book-meta">
              Tác giả: <b><?= e($currentBook['author']) ?></b><br>
              Còn: <b><?= (int)$currentBook['available'] ?></b> bản trong kho
            </div>
          <?php else: ?>
            <div class="borrow-book-title">Chưa chọn sách</div>
            <div class="borrow-book-meta">
              Hãy chọn một cuốn sách ở khung bên phải.
            </div>
          <?php endif; ?>
        </div>
      </div>

      <p class="borrow-note">
        💡 Mẹo: Nên chọn hạn trả trước <b>7–14 ngày</b> kể từ ngày mượn.
      </p>
    </div>

    <!-- Cột phải: form -->
    <div class="borrow-form-column">

      <?php if ($err): ?>
        <div class="borrow-alert error"><?= e($err) ?></div>
      <?php endif; ?>

      <form method="post" class="borrow-form">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

        <!-- Chọn sách -->
        <div class="form-row">
          <label>Sách</label>
          <select name="book_id" required>
            <option value="">-- Chọn sách --</option>
            <?php foreach ($books as $b): ?>
              <option value="<?= e($b['id']) ?>"
                <?= ($selectedBookId == $b['id']) ? 'selected' : '' ?>>
                <?= e($b['title']) ?> (còn: <?= (int)$b['available'] ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Chọn bạn đọc -->
        <div class="form-row">
          <label>Bạn đọc</label>
          <select name="reader_id" required>
            <option value="">-- Chọn bạn đọc --</option>
            <?php foreach ($readers as $r): ?>
              <option value="<?= e($r['id']) ?>"
                <?= (isset($_POST['reader_id']) && $_POST['reader_id'] == $r['id']) ? 'selected' : '' ?>>
                <?= e($r['fullname']) ?>
                <?php if ($r['phone']): ?> (<?= e($r['phone']) ?>)<?php endif; ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-row-inline">
          <div class="form-row">
            <label>Ngày mượn</label>
            <input type="date" name="borrow_date"
                   value="<?= e($_POST['borrow_date'] ?? $today) ?>">
          </div>

          <div class="form-row">
            <label>Hạn trả</label>
            <input type="date" name="due_date"
                   value="<?= e($_POST['due_date'] ?? '') ?>" required>
          </div>
        </div>

        <div class="borrow-actions">
          <a href="borrow.php" class="btn-cancel">← Hủy</a>
          <button type="submit" class="btn-save-green">💾 Lưu phiếu mượn</button>
        </div>
      </form>

    </div>
  </div>

</div>

<?php include '../core/footer.php'; ?>
