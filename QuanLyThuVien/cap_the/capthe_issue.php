<?php
require_once '../core/functions.php';
require_login();
require_role(['capthe', 'admin']);

include '../core/header.php';
?>

<div class="content-container">
  <h2 class="page-title">✏️ Cấp / Gia hạn thẻ</h2>

  <p>Trang này dùng để tạo hoặc gia hạn thẻ cho bạn đọc. Bạn sẽ bổ sung form và xử lý dữ liệu sau.</p>
</div>

<?php include '../core/footer.php'; ?>


