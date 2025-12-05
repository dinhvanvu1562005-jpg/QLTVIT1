<?php
// file nằm trong cap_the → phải trỏ tới core
require_once '../core/functions.php';
require_login();
require_role(['capthe']); // chỉ bộ phận cấp thẻ được truy cập

include '../core/header.php';
?>

<div class="content-container">
    <h2 class="page-title">🎫 Quản lý thẻ bạn đọc</h2>
    <p>Đây là màn hình quản lý thẻ cho bộ phận cấp thẻ. Bạn sẽ thiết kế nội dung chi tiết sau.</p>
</div>

<?php include '../core/footer.php'; ?>
