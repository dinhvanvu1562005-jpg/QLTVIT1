<?php
require_once '../core/functions.php';
require_login();
require_role(['taivu', 'admin']);

include '../core/header.php';
?>

<h2>📊 Xuất Báo Cáo Thu Tiền</h2>

<form method="get" action="export.php" class="report-form">

    <label>Chọn loại báo cáo:</label>
    <select name="type" required>
        <option value="fee_receipts">Danh sách phiếu thu</option>
        <option value="fee_by_date">Theo khoảng ngày</option>
    </select>

    <label>Từ ngày:</label>
    <input type="date" name="from_date">

    <label>Đến ngày:</label>
    <input type="date" name="to_date">

    <button type="submit">📥 Xuất báo cáo</button>
</form>

<?php include '../core/footer.php'; ?>

<style>
.report-form {
    max-width: 450px;
    background: white;
    padding: 20px;
    margin: 20px auto;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.report-form label {
    font-weight: bold;
    margin-top: 10px;
    display: block;
}
.report-form input,
.report-form select {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 6px;
}
.report-form button {
    margin-top: 20px;
    width: 100%;
    padding: 12px;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
.report-form button:hover {
    background: #0056b3;
}
</style>
