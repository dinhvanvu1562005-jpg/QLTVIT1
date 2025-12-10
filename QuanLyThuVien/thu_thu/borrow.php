<?php
require_once '../core/functions.php';
require_login();
require_role(array('thuthu','admin'));  // dùng array() cho chắc ăn với mọi phiên bản PHP

global $pdo;

// Gọi các DAO(Tạo phiếu mượn trả)
require_once '../core/dao/BookDAO.php';
require_once '../core/dao/ReaderDAO.php';
require_once '../core/dao/BorrowDAO.php';

$bookDao   = new BookDAO($pdo);
$readerDao = new ReaderDAO($pdo);
$borrowDao = new BorrowDAO($pdo);

$err = '';

// ================== LẤY DỮ LIỆU CHO FORM ==================

// Lấy danh sách sách còn available > 0
$books = $bookDao->getAvailableBooks();

// Lấy danh sách bạn đọc
$readers = $readerDao->getAll();

// Lấy danh sách phiếu đang mượn để dùng cho phiếu trả
$borrowing_list = $borrowDao->getBorrowingList();

// ================== XỬ LÝ SUBMIT ==================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? 'borrow'; // mặc định là tạo phiếu mượn

    if (!check_csrf($_POST['csrf'] ?? '')) {
        $err = 'Token không hợp lệ.';
    } else {

        /* ========== TẠO PHIẾU TRẢ ========== */
        if ($action === 'return') {

            $borrow_id   = intval($_POST['borrow_id'] ?? 0);
            $return_date = trim($_POST['return_date'] ?? '');

            if ($borrow_id <= 0) {
                $err = 'Vui lòng chọn phiếu mượn để trả.';
            } elseif ($return_date === '') {
                $err = 'Vui lòng nhập ngày trả.';
            } else {

                // Lấy phiếu mượn đang "đang mượn"
                $row = $borrowDao->getById($borrow_id);

                if (!$row || $row['status'] !== 'dang_muon') {
                    $err = 'Phiếu mượn không tồn tại hoặc đã trả.';
                } else {

                    // Bắt đầu transaction cho an toàn
                    $pdo->beginTransaction();

                    try {
                        // 1. Cập nhật phiếu mượn -> đã trả
                        $borrowDao->markReturned($borrow_id, $return_date);

                        // 2. Trả lại 1 bản sách
                        $bookDao->increaseAvailable($row['book_id'], 1);

                        $pdo->commit();

                        audit_log(
                            'return_book',
                            "Return borrow_id=$borrow_id book_id={$row['book_id']} reader_id={$row['reader_id']}"
                        );

                        flash_set(
                            'success',
                            "Lập phiếu trả thành công cho mã phiếu mượn <strong>#{$borrow_id}</strong>."
                        );
                        header('Location: borrow.php');
                        exit;

                    } catch (Exception $e) {
                        $pdo->rollBack();
                        $err = 'Có lỗi khi lập phiếu trả. Vui lòng thử lại.';
                    }
                }
            }

        /* ========== TẠO PHIẾU MƯỢN ========== */
        } else {

            $book_id     = intval($_POST['book_id'] ?? 0);
            $reader_id   = intval($_POST['reader_id'] ?? 0);
            $borrow_date = trim($_POST['borrow_date'] ?? '');
            $due_date    = trim($_POST['due_date'] ?? '');

            if ($book_id <= 0) {
                $err = 'Vui lòng chọn sách.';
            } elseif ($reader_id <= 0) {
                $err = 'Vui lòng chọn bạn đọc.';
            } elseif ($borrow_date === '' || $due_date === '') {
                $err = 'Vui lòng chọn ngày mượn và hạn trả.';
            } else {

                // Kiểm tra sách còn không
                $book = $bookDao->getById($book_id);

                if (!$book || $book['available'] <= 0) {
                    $err = 'Sách đã hết số bản có thể mượn.';
                } else {

                    $pdo->beginTransaction();

                    try {
                        // Tạo phiếu mượn
                        $borrow_id = $borrowDao->createBorrow(
                            $reader_id,
                            $_SESSION['user_id'] ?? null,
                            $book_id,
                            $borrow_date,
                            $due_date
                        );

                        // Giảm số lượng còn lại
                        $bookDao->decreaseAvailable($book_id, 1);

                        $pdo->commit();

                        audit_log('add_borrow', "Borrow book_id=$book_id reader_id=$reader_id");

                        // Thông báo có kèm mã phiếu để dùng cho trang tính quá hạn
                        flash_set(
                            'success',
                            "Tạo phiếu mượn thành công. Mã phiếu là: <strong>#{$borrow_id}</strong>. " .
                            "Hãy dùng mã này ở chức năng 'Tính số ngày quá hạn & tiền phạt'."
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
}

include '../core/header.php';
?>

<link rel="stylesheet" href="../assets/borrow.css?v=1">

<div class="book-form-container">
  <div class="book-form-card">
    <h2 class="page-title">📘 Tạo phiếu mượn</h2>

    <?php if ($err): ?>
      <p style="color:#d00000; margin-bottom:12px;"><?= e($err) ?></p>
    <?php endif; ?>

    <!-- ================== FORM TẠO PHIẾU MƯỢN ================== -->
    <form method="post">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="action" value="borrow">

      <!-- CHỌN SÁCH -->
      <div class="form-group">
        <label>Sách <span class="required">*</span></label>
        <select name="book_id" required>
          <option value="">-- Chọn sách --</option>
          <?php foreach ($books as $b): ?>
            <option value="<?= e($b['id']) ?>"
              <?= (($_POST['book_id'] ?? '') == $b['id']) ? 'selected' : '' ?>>
              <?= e($b['title']) ?>
              (mã: <?= e($b['code']) ?>, còn: <?= e($b['available']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- CHỌN BẠN ĐỌC -->
      <div class="form-group">
        <label>Bạn đọc <span class="required">*</span></label>
        <select name="reader_id" required>
          <option value="">-- Chọn bạn đọc --</option>
          <?php foreach ($readers as $r): ?>
            <option value="<?= e($r['id']) ?>"
              <?= (($_POST['reader_id'] ?? '') == $r['id']) ? 'selected' : '' ?>>
              <?= e($r['fullname']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- NGÀY MƯỢN / HẠN TRẢ -->
      <div class="form-group">
        <label>Ngày mượn <span class="required">*</span></label>
        <input type="date" name="borrow_date"
               value="<?= e($_POST['borrow_date'] ?? date('Y-m-d')) ?>" required>
      </div>

      <div class="form-group">
        <label>Hạn trả <span class="required">*</span></label>
        <input type="date" name="due_date"
               value="<?= e($_POST['due_date'] ?? '') ?>" required>
      </div>

      <div class="form-actions">
        <a href="borrow.php" class="btn-cancel">⬅ Hủy</a>
        <button type="submit" class="btn-save">💾 Lưu phiếu mượn</button>
      </div>
    </form>

    <p style="margin-top:12px; font-size:13px; color:#555;">
      Sau khi lưu, hệ thống sẽ hiển thị <strong>Mã phiếu mượn</strong> ở thanh thông báo
      phía trên. Bạn dùng mã đó để nhập vào chức năng
      <em>“Tính số ngày quá hạn &amp; tiền phạt”</em>.
    </p>

    <!-- ================== FORM TẠO PHIẾU TRẢ ================== -->
    <hr style="margin:32px 0; border:none; border-top:1px solid #eee;">

    <h2 class="page-title">📗 Tạo phiếu trả</h2>

    <form method="post">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="action" value="return">

      <div class="form-group">
        <label>Phiếu mượn <span class="required">*</span></label>
        <select name="borrow_id" required>
          <option value="">-- Chọn phiếu mượn đang mượn --</option>
          <?php foreach ($borrowing_list as $br): ?>
            <option value="<?= e($br['id']) ?>">
              #<?= e($br['id']) ?> - <?= e($br['book_title']) ?> - <?= e($br['reader_name']) ?>
              (Mượn: <?= e($br['borrow_date']) ?>, Hạn: <?= e($br['due_date']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Ngày trả <span class="required">*</span></label>
        <input type="date" name="return_date"
               value="<?= e($_POST['return_date'] ?? date('Y-m-d')) ?>" required>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-save">📗 Lưu phiếu trả</button>
      </div>
    </form>

  </div>
</div>

<?php include '../core/footer.php'; ?>
