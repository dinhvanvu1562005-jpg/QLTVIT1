<?php
require_once '../core/functions.php';
require_login();
require_role(['taivu', 'admin']);

include '../core/header.php';
?>

<!-- CSS riêng cho trang xuất báo cáo -->
<link rel="stylesheet" href="../assets/fee_export.css?v=1">

<div class="fee-export-wrapper">
    <div class="fee-export-card">
        <h2 class="fee-export-title">
            📚 Xuất Báo Cáo Phiếu Thu
        </h2>

        <form method="get" action="export.php" class="fee-export-form">
            <input type="hidden" name="type" value="fees">

            <div class="fee-export-row">
                <div class="fee-export-field">
                    <label for="from">Từ ngày:</label>
                    <input type="date" name="from" id="from">
                </div>

                <div class="fee-export-field">
                    <label for="to">Đến ngày:</label>
                    <input type="date" name="to" id="to">
                </div>

                <div class="fee-export-actions">
                    <button type="submit" class="fee-export-btn">
                        📤 Xuất báo cáo
                    </button>
                </div>
            </div>

            <p class="fee-export-note">
                💡 Để trống cả hai ô ngày nếu muốn xuất <b>tất cả</b> phiếu thu.
            </p>
        </form>
    </div>
</div>

<?php include '../core/footer.php'; ?>

