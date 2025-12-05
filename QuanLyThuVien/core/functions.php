<?php
// Đảm bảo load đúng file config.php
require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Kiểm tra đã đăng nhập chưa
 */
function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Bắt buộc đăng nhập
 */
function require_login(): void
{
    if (!is_logged_in()) {

        // DÙNG đường dẫn tuyệt đối để tránh lỗi khi gọi từ thư mục con
        header('Location: /QuanLyThuVien/auth/login.php');
        exit;
    }
}

/**
 * Lấy thông tin user hiện tại
 */
function current_user(): ?array
{
    global $pdo;

    if (!is_logged_in()) {
        return null;
    }

    static $user = null;
    if ($user === null) {
        $stmt = $pdo->prepare("SELECT id, username, fullname, role FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
    return $user;
}

/**
 * Yêu cầu user phải có 1 trong các role cho phép
 */
function require_role(array $roles = []): void
{
    if (empty($roles)) {
        return;
    }

    $role = $_SESSION['role'] ?? '';

    if (!$role) {
        header('Location: /QuanLyThuVien/auth/login.php');
        exit;
    }

    if (!in_array($role, $roles, true)) {
        echo "<h2 style='color:red; text-align:center; margin-top:30px'>
                🚫 Bạn không có quyền truy cập chức năng này.
              </h2>";
        exit;
    }
}

/**
 * Ghi nhật ký thao tác
 */
function audit_log(string $action, ?string $detail = null): void
{
    global $pdo;

    if (!isset($pdo) || !$pdo) return;

    $user_id = $_SESSION['user_id'] ?? null;

    if ($detail !== null && $detail !== '') {
        $action .= ' - ' . $detail;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO audit_log (user_id, action) VALUES (?, ?)");
        $stmt->execute([$user_id, $action]);
    } catch (PDOException $e) {
        // Không echo lỗi để tránh phá giao diện
    }
}

/**
 * Escape HTML
 */
function e($str): string
{
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * CSRF token
 */
function csrf_token(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf_token'];
}

function check_csrf(string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Flash message
 */
function flash_set(string $key, string $message): void
{
    if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        $_SESSION['flash'] = [];
    }

    $_SESSION['flash'][$key] = $message;
}

function flash_get(string $key): ?string
{
    if (isset($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

function display_flash(): void
{
    $types = ['success', 'error', 'info'];

    foreach ($types as $t) {
        $msg = flash_get($t);
        if ($msg) {
            echo "<div class='flash {$t}'>" . e($msg) . "</div>";
        }
    }
}
/**
 * Format mã phiếu mượn từ ID (vd: 5 -> PM00005)
 */
function format_borrow_code(int $id): string
{
    return 'PM' . str_pad((string)$id, 5, '0', STR_PAD_LEFT);
}

?>

