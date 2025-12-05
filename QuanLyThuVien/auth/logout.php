<?php
require_once '../core/functions.php';

if (is_logged_in()) {
    audit_log('logout', 'User logged out');
}

// Xóa session
session_unset();
session_destroy();

// Chuyển về trang đăng nhập
header('Location: login.php');
exit;
