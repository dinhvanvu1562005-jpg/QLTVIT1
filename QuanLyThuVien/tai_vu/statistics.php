<?php
// tai_vu/statistics.php
require_once '../core/functions.php';
require_login();
require_role(['taivu', 'admin']); // Chỉ tài vụ + admin

global $pdo;

// ==== 1. LẤY KHOẢNG THỜI GIAN LỌC ====
$today = date('Y-m-d');
$default_from = date('Y-m-d', strtotime('-30 days'));

$from_date = $_GET['from_date'] ?? $default_from;
$to_date   = $_GET['to_date']   ?? $today;

// Đảm bảo định dạng hợp lệ
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $from_date)) $from_date = $default_from;
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $to_date))   $to_date   = $today;

// Để dùng trong câu SQL
$params_range = [
    ':from' => $from_date,
    ':to'   => $to_date,
];

// ==== 2. TỔNG QUAN THU TIỀN TRONG KHOẢNG THỜI GIAN ====
$sql_total = "
    SELECT 
        COUNT(*)            AS total_receipts,
        SUM(amount)         AS total_amount,
        MIN(receipt_date)   AS first_date,
        MAX(receipt_date)   AS last_date
    FROM fee_receipts
    WHERE receipt_date BETWEEN :from AND :to
";
$stmt = $pdo->prepare($sql_total);
$stmt->execute($params_range);
$total_stats = $stmt->fetch(PDO::FETCH_ASSOC) ?: [
    'total_receipts' => 0,
    'total_amount'   => 0,
    'first_date'     => null,
    'last_date'      => null,
];

// ==== 3. TOP LÝ DO THU TIỀN ====
$sql_reasons = "
    SELECT 
        reason,
        COUNT(*)        AS times_collected,
        SUM(amount)     AS total_amount
    FROM fee_receipts
    WHERE receipt_date BETWEEN :from AND :to
    GROUP BY reason
    ORDER BY total_amount DESC
    LIMIT 5
";
$stmt = $pdo->prepare($sql_reasons);
$stmt->execute($params_range);
$top_reasons = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ==== 4. TOP ĐỘC GIẢ NỘP NHIỀU TIỀN NHẤT ====
$sql_readers = "
    SELECT 
        r.id,
        r.fullname,
        r.code,
        SUM(fr.amount) AS total_amount,
        COUNT(fr.id)   AS times_pay
    FROM fee_receipts fr
    JOIN readers r ON fr.reader_id = r.id
    WHERE fr.receipt_date BETWEEN :from AND :to
    GROUP BY r.id, r.fullname, r.code
    ORDER BY total_amount DESC
    LIMIT 10
";
$stmt = $pdo->prepare($sql_readers);
$stmt->execute($params_range);
$top_readers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ==== 5. THỐNG KÊ THEO NGÀY (ĐỂ XEM DÒNG TIỀN) ====
$sql_daily = "
    SELECT 
        receipt_date,
        COUNT(*)    AS receipts_count,
        SUM(amount) AS total_amount
    FROM fee_receipts
    WHERE receipt_date BETWEEN :from AND :to
    GROUP BY receipt_date
    ORDER BY receipt_date ASC
";
$stmt = $pdo->prepare($sql_daily);
$stmt->execute($params_range);
$daily_stats = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../core/header.php';
?>

<link rel="stylesheet" href="../assets/taivu_statistics.css?v=1">

<div class="stats-page">

    <h2 class="stats-title">📊 Thống kê Tài vụ</h2>

    <!-- FORM LỌC THỜI GIAN -->
    <form method="get" class="stats-filter-form">
        <label>
            Từ ngày:
            <input type="date" name="from_date" value="<?= e($from_date) ?>">
        </label>
        <label>
            Đến ngày:
            <input type="date" name="to_date" value="<?= e($to_date) ?>">
        </label>
        <button type="submit">Xem báo cáo</button>
    </form>

    <!-- HÀNG THẺ TỔNG QUAN -->
    <div class="stats-top-row">
        <div class="stats-card">
            <div class="stats-card-label">Tổng số phiếu thu</div>
            <div class="stats-card-value">
                <?= (int)($total_stats['total_receipts'] ?? 0) ?>
            </div>
            <div class="stats-card-desc">Trong khoảng thời gian đã chọn</div>
        </div>

        <div class="stats-card">
            <div class="stats-card-label">Tổng số tiền đã thu</div>
            <div class="stats-card-value money">
                <?= number_format((float)($total_stats['total_amount'] ?? 0), 0, ',', '.') ?> VNĐ
            </div>
            <div class="stats-card-desc">
                Từ <?= e(date('d/m/Y', strtotime($from_date))) ?>
                đến <?= e(date('d/m/Y', strtotime($to_date))) ?>
            </div>
        </div>
    </div>

    <div class="stats-grid">
        <!-- KHỐI LÝ DO THU TIỀN -->
        <div class="stats-block">
            <h3 class="stats-block-title">🎯 Top lý do thu tiền</h3>
            <table class="stats-table">
                <thead>
                <tr>
                    <th>Lý do</th>
                    <th>Số lần</th>
                    <th>Tổng tiền</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($top_reasons)): ?>
                    <tr><td colspan="3" class="stats-empty">Chưa có dữ liệu trong khoảng thời gian này.</td></tr>
                <?php else: ?>
                    <?php foreach ($top_reasons as $r): ?>
                        <tr>
                            <td><?= e($r['reason']) ?></td>
                            <td><?= (int)$r['times_collected'] ?></td>
                            <td><?= number_format((float)$r['total_amount'], 0, ',', '.') ?> VNĐ</td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- KHỐI TOP ĐỘC GIẢ -->
        <div class="stats-block">
            <h3 class="stats-block-title">👥 Top 10 độc giả nộp nhiều tiền nhất</h3>
            <table class="stats-table">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Độc giả</th>
                    <th>Mã</th>
                    <th>Số lần</th>
                    <th>Tổng tiền</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($top_readers)): ?>
                    <tr><td colspan="5" class="stats-empty">Chưa có dữ liệu.</td></tr>
                <?php else: ?>
                    <?php foreach ($top_readers as $i => $r): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= e($r['fullname']) ?></td>
                            <td><?= e($r['code']) ?></td>
                            <td><?= (int)$r['times_pay'] ?></td>
                            <td><?= number_format((float)$r['total_amount'], 0, ',', '.') ?> VNĐ</td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- KHỐI THEO NGÀY -->
    <div class="stats-block stats-block-full">
        <h3 class="stats-block-title">📅 Dòng tiền theo ngày</h3>
        <table class="stats-table">
            <thead>
            <tr>
                <th>Ngày</th>
                <th>Số phiếu thu</th>
                <th>Tổng tiền</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($daily_stats)): ?>
                <tr><td colspan="3" class="stats-empty">Không có phiếu thu nào trong khoảng thời gian này.</td></tr>
            <?php else: ?>
                <?php foreach ($daily_stats as $d): ?>
                    <tr>
                        <td><?= e(date('d/m/Y', strtotime($d['receipt_date']))) ?></td>
                        <td><?= (int)$d['receipts_count'] ?></td>
                        <td><?= number_format((float)$d['total_amount'], 0, ',', '.') ?> VNĐ</td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php include '../core/footer.php'; ?>
