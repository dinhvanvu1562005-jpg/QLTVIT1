<?php
// thu_kho/statistics.php
require_once '../core/functions.php';
require_login();
require_role(['thukho', 'admin']);   // chỉ thủ kho + admin

global $pdo;

// === Thống kê sách (tổng đầu sách, tổng số bản) ===
$totals = $pdo->query("
    SELECT 
        COUNT(*) AS titles, 
        COALESCE(SUM(total), 0) AS copies
    FROM books
")->fetch(PDO::FETCH_ASSOC);

// === Thống kê tiền đã thu ===
$fee_stats = $pdo->query("
    SELECT 
        COALESCE(SUM(amount), 0) AS total_fees
    FROM fee_receipts
")->fetch(PDO::FETCH_ASSOC);

// === Top 10 sách được mượn nhiều nhất ===
$top_books = $pdo->query("
    SELECT 
        b.id, 
        b.title, 
        COUNT(br.id) AS times_borrowed
    FROM books b
    LEFT JOIN borrow br ON b.id = br.book_id
    GROUP BY b.id, b.title
    ORDER BY times_borrowed DESC
    LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);

// === Top 10 bạn đọc mượn nhiều nhất ===
$top_readers = $pdo->query("
    SELECT 
        r.id,
        r.fullname,
        COUNT(br.id) AS times_borrow
    FROM readers r
    LEFT JOIN borrow br ON r.id = br.reader_id
    GROUP BY r.id, r.fullname
    ORDER BY times_borrow DESC
    LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);

// === Top 5 lý do thu tiền phổ biến nhất ===
$top_reasons = $pdo->query("
    SELECT 
        reason,
        COALESCE(SUM(amount), 0) AS total_amount,
        COUNT(id) AS times_collected
    FROM fee_receipts
    GROUP BY reason
    ORDER BY total_amount DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

include '../core/header.php';
?>

<link rel="stylesheet" href="../assets/statistics.css?v=1">

<div class="stats-page">
  <div class="stats-card">

    <!-- HEADER -->
    <div class="stats-header">
      <div class="stats-header-icon">📊</div>
      <div class="stats-header-text">
        <h2>Thống kê Thư viện</h2>
        <p>Tổng quan tình hình sách và tiền đã thu trong hệ thống.</p>
      </div>
    </div>

    <!-- HÀNG TRÊN: 3 Ô TỔNG QUAN + LÝ DO THU TIỀN -->
    <div class="stats-top-row">

      <div class="stats-boxes">
        <div class="stat-card-small">
          <div class="stat-label">Tổng đầu sách</div>
          <div class="stat-value"><?= (int)($totals['titles'] ?? 0) ?></div>
        </div>

        <div class="stat-card-small">
          <div class="stat-label">Tổng số bản</div>
          <div class="stat-value"><?= (int)($totals['copies'] ?? 0) ?></div>
        </div>

        <div class="stat-card-small">
          <div class="stat-label">Tổng tiền đã thu</div>
          <div class="stat-value money">
            <?= number_format((float)($fee_stats['total_fees'] ?? 0), 0, ',', '.') ?> VNĐ
          </div>
        </div>
      </div>

      <div class="stats-top-right">
        <h3 class="stats-subtitle">🎯 Top lý do thu tiền</h3>
        <table class="stats-table">
          <thead>
            <tr>
              <th>Lý do</th>
              <th>Số lần</th>
              <th>Tổng số tiền</th>
            </tr>
          </thead>
          <tbody>
          <?php if (empty($top_reasons)): ?>
            <tr><td colspan="3" class="stats-empty">Chưa có dữ liệu thu tiền.</td></tr>
          <?php else: ?>
            <?php foreach ($top_reasons as $tr): ?>
              <tr>
                <td><?= e($tr['reason']) ?></td>
                <td><?= (int)$tr['times_collected'] ?></td>
                <td><?= number_format((float)$tr['total_amount'], 0, ',', '.') ?> VNĐ</td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
          </tbody>
        </table>
      </div>

    </div><!-- /stats-top-row -->

    <!-- HÀNG DƯỚI: TOP SÁCH & TOP BẠN ĐỌC -->
    <div class="stats-bottom-row">

      <div class="stats-half">
        <h3 class="stats-subtitle">🏆 Top 10 sách được mượn nhiều nhất</h3>
        <table class="stats-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Tên sách</th>
              <th>Lượt mượn</th>
            </tr>
          </thead>
          <tbody>
          <?php if (empty($top_books)): ?>
            <tr><td colspan="3" class="stats-empty">Chưa có phiếu mượn nào.</td></tr>
          <?php else: ?>
            <?php foreach ($top_books as $b): ?>
              <tr>
                <td><?= (int)$b['id'] ?></td>
                <td><?= e($b['title']) ?></td>
                <td><?= (int)$b['times_borrowed'] ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div class="stats-half">
        <h3 class="stats-subtitle">👥 Top 10 bạn đọc mượn nhiều nhất</h3>
        <table class="stats-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Tên bạn đọc</th>
              <th>Lượt mượn</th>
            </tr>
          </thead>
          <tbody>
          <?php if (empty($top_readers)): ?>
            <tr><td colspan="3" class="stats-empty">Chưa có dữ liệu bạn đọc mượn sách.</td></tr>
          <?php else: ?>
            <?php foreach ($top_readers as $r): ?>
              <tr>
                <td><?= (int)$r['id'] ?></td>
                <td><?= e($r['fullname'] ?? $r['name']) ?></td>
                <td><?= (int)$r['times_borrow'] ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
          </tbody>
        </table>
      </div>

    </div><!-- /stats-bottom-row -->

  </div>
</div>

<?php include '../core/footer.php'; ?>
