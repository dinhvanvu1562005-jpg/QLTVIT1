<?php
require_once '../core/functions.php';
require_login();
require_role(['thuthu', 'admin']);

// số tiền phạt mỗi ngày trễ
$FINE_PER_DAY = 2000;

// Lấy ngày từ form, mặc định 30 ngày gần nhất
$today       = new DateTime();
$defaultFrom = (clone $today)->modify('-30 days')->format('Y-m-d');
$defaultTo   = $today->format('Y-m-d');

$date_from = $_GET['date_from'] ?? $defaultFrom;
$date_to   = $_GET['date_to']   ?? $defaultTo;

// Nếu from > to thì đảo lại
if ($date_from > $date_to) {
    $tmp       = $date_from;
    $date_from = $date_to;
    $date_to   = $tmp;
}

// Lấy toàn bộ phiếu mượn trong khoảng thời gian
$sqlBorrows = "
    SELECT id,
           borrow_date,
           due_date,
           return_date,
           status,
           book_id
    FROM borrow
    WHERE borrow_date BETWEEN :from AND :to
";
$stmt = $pdo->prepare($sqlBorrows);
$stmt->execute([':from' => $date_from, ':to' => $date_to]);
$borrows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Tính tổng lượt mượn, lượt trả, tổng tiền phạt
$totalBorrow = 0;
$totalReturn = 0;
$totalFine   = 0;

foreach ($borrows as $b) {
    $totalBorrow++;

    if (!empty($b['return_date'])) {
        $totalReturn++;
    }

    // tính tiền phạt nếu có trả và trễ hạn
    if (!empty($b['due_date']) && !empty($b['return_date'])) {
        try {
            $dDue    = new DateTime($b['due_date']);
            $dReturn = new DateTime($b['return_date']);

            if ($dReturn > $dDue) {
                $diff     = $dDue->diff($dReturn);
                $daysLate = (int)$diff->days;
                $totalFine += $daysLate * $FINE_PER_DAY;
            }
        } catch (Exception $e) {
            // nếu lỗi ngày tháng thì bỏ qua
        }
    }
}

// Top 5 sách mượn nhiều nhất trong khoảng thời gian
$sqlTopBooks = "
    SELECT bk.id,
           bk.title,
           COUNT(*) AS borrow_count
    FROM borrow b
    JOIN books bk ON b.book_id = bk.id
    WHERE b.borrow_date BETWEEN :from AND :to
    GROUP BY bk.id, bk.title
    ORDER BY borrow_count DESC
    LIMIT 5
";
$stmt = $pdo->prepare($sqlTopBooks);
$stmt->execute([':from' => $date_from, ':to' => $date_to]);
$topBooks = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../core/header.php';
?>

<link rel="stylesheet" href="../assets/bao_cao.css?v=1">

<div class="bc-page">
    <div class="bc-card">

        <!-- Cột trái: tiêu đề -->
        <div class="bc-sidebar">
            <span class="bc-sidebar-title">
                Báo cáo /<br>Thống kê<br>mượn – trả
            </span>
        </div>

        <!-- Cột phải: nội dung -->
        <div class="bc-main">
            <!-- Form lọc -->
            <form method="get" class="bc-form">
                <div class="bc-form-row-inline">
                    <div class="bc-form-group">
                        <label class="bc-label">Từ ngày:</label>
                        <input type="date"
                               name="date_from"
                               class="bc-input"
                               value="<?= e($date_from) ?>">
                    </div>
                    <div class="bc-form-group">
                        <label class="bc-label">Đến ngày:</label>
                        <input type="date"
                               name="date_to"
                               class="bc-input"
                               value="<?= e($date_to) ?>">
                    </div>
                    <div class="bc-form-group bc-form-group-button">
                        <label class="bc-label">&nbsp;</label>
                        <button type="submit" class="bc-btn-primary">Xem báo cáo</button>
                    </div>
                </div>
            </form>

            <!-- Khối tổng quan -->
            <div class="bc-summary">
                <h3 class="bc-summary-title">Tổng quan</h3>
                <ul class="bc-summary-list">
                    <li>Tổng lượt mượn: <strong><?= $totalBorrow ?></strong></li>
                    <li>Tổng lượt trả: <strong><?= $totalReturn ?></strong></li>
                    <li>
                        Tổng tiền phạt (tính theo ngày trễ):
                        <strong><?= number_format($totalFine, 0, ',', '.') ?> đ</strong>
                        <span class="bc-summary-note">(<?= number_format($FINE_PER_DAY, 0, ',', '.') ?> đ/ngày)</span>
                    </li>
                </ul>
            </div>

            <!-- Bảng Top sách -->
            <div class="bc-table-block">
                <h3 class="bc-table-title">Top 5 sách mượn nhiều nhất</h3>
                <div class="bc-table-wrapper">
                    <table class="bc-table">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Mã sách</th>
                            <th>Tên sách</th>
                            <th>Số lượt mượn</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($topBooks)): ?>
                            <tr>
                                <td colspan="4" class="bc-no-data">Không có dữ liệu trong khoảng thời gian đã chọn.</td>
                            </tr>
                        <?php else: ?>
                            <?php $i = 1; foreach ($topBooks as $b): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= e($b['id']) ?></td>
                                    <td><?= e($b['title']) ?></td>
                                    <td><?= e($b['borrow_count']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include '../core/footer.php'; ?>
