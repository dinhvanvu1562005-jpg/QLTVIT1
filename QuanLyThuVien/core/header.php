<?php
// core/header.php
require_once __DIR__ . '/functions.php';
require_login();

// Lấy thông tin user + role
$user   = current_user() ?? [];
$role   = $user['role'] ?? '';
$active = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hệ thống quản lý thư viện</title>

    <!-- CSS dùng chung -->
    <link rel="stylesheet" href="../assets/style.css?v=4">
</head>

<body>

<?php
// Hiển thị flash nếu có
if (function_exists('display_flash')) {
    display_flash();
}
?>

<?php if ($role === 'thuthu'): ?>
    <!-- ============================ THỦ THƯ ============================ -->
    <div class="top-nav">
        <div class="nav-left">

            <a href="../thu_thu/borrow.php"
               class="menu-item <?= $active === 'borrow.php' ? 'active-menu' : '' ?>">
                📝 Lập phiếu mượn – trả
            </a>

            <a href="../thu_thu/xu_ly_sach.php"
               class="menu-item <?= $active === 'xu_ly_sach.php' ? 'active-menu' : '' ?>">
                📚 Xử lý sách
            </a>

            <a href="../thu_thu/kiem_tra_tinh_trang.php"
               class="menu-item <?= $active === 'kiem_tra_tinh_trang.php' ? 'active-menu' : '' ?>">
                🔍 Kiểm tra tình trạng mượn
            </a>

            <a href="../thu_thu/tinh_qua_han.php"
               class="menu-item <?= $active === 'tinh_qua_han.php' ? 'active-menu' : '' ?>">
                ⏳ Tính quá hạn & tiền phạt
            </a>

            <a href="../thu_thu/lich_su_muon.php"
               class="menu-item <?= $active === 'lich_su_muon.php' ? 'active-menu' : '' ?>">
                📖 Lịch sử mượn – trả
            </a>

            <a href="../thu_thu/bao_cao.php"
               class="menu-item <?= $active === 'bao_cao.php' ? 'active-menu' : '' ?>">
                📊 Xuất báo cáo
            </a>

        </div>

        <div class="nav-right">
            Xin chào <?= e($user['fullname'] ?? '') ?> (Thủ thư)
            <a href="../auth/logout.php" class="logout-link">🚪 Đăng xuất</a>
        </div>
    </div>

<?php elseif ($role === 'thukho'): ?>
    <!-- ============================ THỦ KHO ============================ -->
    <div class="top-nav">
        <div class="nav-left">

            <a href="../thu_kho/books.php"
               class="menu-item <?= $active === 'books.php' ? 'active-menu' : '' ?>">
                📚 Danh sách sách
            </a>

            <a href="../thu_kho/book_add.php"
               class="menu-item <?= $active === 'book_add.php' ? 'active-menu' : '' ?>">
                ➕ Nhập sách mới
            </a>

            <a href="../thu_kho/categories.php"
               class="menu-item <?= $active === 'categories.php' ? 'active-menu' : '' ?>">
                📂 Thể loại
            </a>

            <a href="../thu_kho/book_edit_list.php"
               class="menu-item <?= $active === 'book_edit_list.php' ? 'active-menu' : '' ?>">
                ✏️ Sửa / Xóa sách
            </a>

            <a href="../thu_kho/statistics.php"
               class="menu-item <?= $active === 'statistics.php' ? 'active-menu' : '' ?>">
                📊 Thống kê
            </a>

        </div>

        <div class="nav-right">
            Xin chào <?= e($user['fullname'] ?? '') ?> (Thủ kho)
            <a href="../auth/logout.php" class="logout-link">🚪 Đăng xuất</a>
        </div>
    </div>

<?php elseif ($role === 'capthe'): ?>
    <!-- ============================ CẤP THẺ ============================ -->
    <div class="top-nav">
        <div class="nav-left">

            <a href="../cap_the/readers.php"
               class="menu-item <?= $active === 'readers.php' ? 'active-menu' : '' ?>">
                👥 Danh sách bạn đọc
            </a>

            <a href="../cap_the/capthe_issue.php"
               class="menu-item <?= $active === 'capthe_issue.php' ? 'active-menu' : '' ?>">
                ➕ Cấp / Gia hạn thẻ
            </a>

            <a href="../cap_the/capthe_lock.php"
               class="menu-item <?= $active === 'capthe_lock.php' ? 'active-menu' : '' ?>">
                🔒 Khóa thẻ
            </a>

            <a href="../cap_the/capthe_stats.php"
               class="menu-item <?= $active === 'capthe_stats.php' ? 'active-menu' : '' ?>">
                📊 Thống kê thẻ
            </a>

        </div>

        <div class="nav-right">
            Xin chào <?= e($user['fullname'] ?? '') ?> (Cấp thẻ)
            <a href="../auth/logout.php" class="logout-link">🚪 Đăng xuất</a>
        </div>
    </div>

<?php elseif ($role === 'taivu'): ?>
    <!-- ============================ TÀI VỤ ============================ -->
    <div class="top-nav">
        <div class="nav-left">

            <a href="../tai_vu/fee_receipts.php"
               class="menu-item <?= $active === 'fee_receipts.php' ? 'active-menu' : '' ?>">
                💰 Quản lý Phiếu Thu
            </a>

            <a href="../tai_vu/fee_add.php"
               class="menu-item <?= $active === 'fee_add.php' ? 'active-menu' : '' ?>">
                ➕ Lập phiếu thu
            </a>

            <a href="../tai_vu/statistics.php"
               class="menu-item <?= $active === 'statistics.php' ? 'active-menu' : '' ?>">
                📈 Thống kê
            </a>

            <a href="../tai_vu/fee_export_form.php"
               class="menu-item <?= $active === 'fee_export_form.php' ? 'active-menu' : '' ?>">
                📊 Xuất báo cáo
            </a>

        </div>

        <div class="nav-right">
            Xin chào <?= e($user['fullname'] ?? '') ?> (Tài vụ)
            <a href="../auth/logout.php" class="logout-link">🚪 Đăng xuất</a>
        </div>
    </div>

<?php elseif ($role === 'admin'): ?>
    <!-- ============================ ADMIN ============================ -->
    <div class="top-nav">
        <div class="nav-left">

            <a href="../thu_kho/books.php"
               class="menu-item">📚 Sách</a>

            <a href="../thu_thu/borrow.php"
               class="menu-item">📖 Mượn / Trả</a>

            <a href="../cap_the/readers.php"
               class="menu-item">👥 Bạn đọc</a>

            <a href="../thu_kho/categories.php"
               class="menu-item">📂 Thể loại</a>

            <a href="../thu_kho/statistics.php"
               class="menu-item">📊 Thống kê</a>

            <a href="../admin/audit_log.php"
               class="menu-item">📝 Nhật ký hệ thống</a>

        </div>

        <div class="nav-right">
            Xin chào <?= e($user['fullname'] ?? '') ?> (Admin)
            <a href="../auth/logout.php" class="logout-link">🚪 Đăng xuất</a>
        </div>
    </div>
<?php endif; ?>

<main>
