<?php
// File: tai_vu/fee_report.php
require_once '../core/functions.php';
require_login();
require_role(['taivu', 'admin']);

include '../core/header.php';
?>

<link rel="stylesheet" href="../assets/fee_report.css?v=1">

<div class="fee-report-page">
  <div class="fee-report-card">
    <h2 class="fee-report-title">📊 Xuất báo cáo Phiếu thu</h2>

    <p class="fee-report-desc">
      Chọn khoảng thời gian cần thống kê. Hệ thống sẽ xuất file <strong>CSV</strong> 
      chứa toàn bộ phiếu thu nằm trong khoảng đó.
    </p>

    <form method="get" action="export.php" class="fee-report-form">
      <!-- Báo cho export.php biết là đang export phí (fees) -->
      <input type="hidden" name="type" value="fees">

      <div class="form-row">
        <label for="from">Từ ngày:</label>
        <input type="date" name="from" id="from">
      </div>

      <div class="form-row">
        <label for="to">Đến ngày:</label>
        <input type="date" name="to" id="to">
      </div>

      <p class="note">
        Nếu bạn để trống cả 2 ô <b>Từ ngày</b> và <b>Đến ngày</b> thì hệ thống sẽ xuất
        <b>tất cả phiếu thu</b> hiện có.
      </p>

      <button type="submit" class="btn-export">
        💾 Xuất file CSV
      </button>
    </form>

    <div class="fee-report-back">
      <a href="fee_receipts.php">⬅ Quay lại danh sách phiếu thu</a>
    </div>
  </div>
</div>

<?php include '../core/footer.php'; ?>
