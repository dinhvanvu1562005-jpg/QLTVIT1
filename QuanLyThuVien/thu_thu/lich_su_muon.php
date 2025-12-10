<?php
require_once '../core/functions.php';
require_login();
require_role(array('thuthu', 'admin')); // dùng array() cho PHP cũ

global $pdo;

// cấu hình tiền phạt / ngày
const FINE_PER_DAY = 2000;

// Gọi DAO
require_once '../core/dao/BorrowDAO.php';
$borrowDao = new BorrowDAO($pdo);

// Lấy tham số lọc
$q          = trim($_GET['q'] ?? '');
$date_from  = $_GET['date_from'] ?? '';
$date_to    = $_GET['date_to']   ?? '';
$status     = $_GET['status']    ?? 'all'; // all | borrowing | returned | overdue

// Lấy dữ liệu qua DAO
$rows = $borrowDao->searchHistory($q, $date_from, $date_to, $status, 300);

include '../core/header.php';
?>

<link rel="stylesheet" href="../assets/lich_su_muon.css?v=1">

<div class="lsm-page">
    <div class="lsm-card">

        <!-- Cột trái: tiêu đề lớn -->
        <div class="lsm-sidebar">
            <span class="lsm-sidebar-title">Tìm kiếm<br>lịch sử mượn – trả</span>
        </div>

        <!-- Cột phải: form + bảng -->
        <div class="lsm-main">
            <form method="get" class="lsm-form">
                <div class="lsm-form-row">
                    <label class="lsm-label">Từ khóa:</label>
                    <input type="text"
                           name="q"
                           class="lsm-input"
                           placeholder="Tên bạn đọc / mã thẻ / tên sách / mã sách"
                           value="<?= e($q) ?>">
                </div>

                <div class="lsm-form-row lsm-form-row-inline">
                    <div>
                        <label class="lsm-label">Từ ngày mượn:</label>
                        <input type="date" name="date_from" class="lsm-input" value="<?= e($date_from) ?>">
                    </div>
                    <div>
                        <label class="lsm-label">Đến ngày mượn:</label>
                        <input type="date" name="date_to" class="lsm-input" value="<?= e($date_to) ?>">
                    </div>
                    <div>
                        <label class="lsm-label">Trạng thái:</label>
                        <select name="status" class="lsm-input">
                            <option value="all"       <?= $status === 'all' ? 'selected' : '' ?>>Tất cả</option>
                            <option value="borrowing" <?= $status === 'borrowing' ? 'selected' : '' ?>>Đang mượn</option>
                            <option value="returned"  <?= $status === 'returned' ? 'selected' : '' ?>>Đã trả</option>
                            <option value="overdue"   <?= $status === 'overdue' ? 'selected' : '' ?>>Quá hạn</option>
                        </select>
                    </div>
                </div>

                <div class="lsm-form-actions">
                    <button type="submit" class="lsm-btn-primary">Lọc</button>
                </div>
            </form>

            <div class="lsm-table-wrapper">
                <table class="lsm-table">
                    <thead>
                    <tr>
                        <th>Mã phiếu</th>
                        <th>Bạn đọc</th>
                        <th>Sách</th>
                        <th>Ngày mượn</th>
                        <th>Hạn trả</th>
                        <th>Ngày trả</th>
                        <th>Trạng thái</th>
                        <th>Tiền phạt<br>(tính theo ngày)</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!$rows): ?>
                        <tr>
                            <td colspan="8" class="lsm-no-data">Không có dữ liệu phù hợp.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($rows as $r): ?>
                            <?php
                            // Tính tiền phạt theo ngày
                            $fine = 0;
                            if (!empty($r['due_date']) && !empty($r['return_date'])) {
                                try {
                                    $dDue    = new DateTime($r['due_date']);
                                    $dReturn = new DateTime($r['return_date']);

                                    if ($dReturn > $dDue) {
                                        $diff     = $dDue->diff($dReturn);
                                        $daysLate = (int)$diff->days;
                                        $fine     = $daysLate * FINE_PER_DAY;
                                    }
                                } catch (Exception $e) {
                                    $fine = 0;
                                }
                            }

                            // Mã phiếu đẹp PM00001
                            $code = format_borrow_code((int)$r['id']);
                            ?>
                            <tr>
                                <td><?= e($code) ?></td>
                                <td><?= e($r['reader_name']) ?> (<?= e($r['reader_id']) ?>)</td>
                                <td><?= e($r['book_title']) ?> (<?= e($r['book_id']) ?>)</td>
                                <td><?= e($r['borrow_date']) ?></td>
                                <td><?= e($r['due_date']) ?></td>
                                <td><?= e($r['return_date'] ?? '-') ?></td>
                                <td><?= e($r['status']) ?></td>
                                <td><?= number_format($fine, 0, ',', '.') ?> đ</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<?php include '../core/footer.php'; ?>
