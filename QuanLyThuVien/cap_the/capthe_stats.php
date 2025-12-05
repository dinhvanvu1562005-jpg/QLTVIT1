<?php
require_once '../core/functions.php';
global $pdo;

require_login();
// Chỉ cho phép người cấp thẻ, admin và thủ thư xem
require_role(['capthe', 'admin', 'thuthu']);

// === 1. Lấy dữ liệu danh sách thẻ ===
try {
    $stmt = $pdo->prepare("
        SELECT
            rc.id AS card_id,
            rc.reader_id,
            r.code AS reader_code,
            r.fullname AS reader_name,
            rc.issued_date,
            rc.expiry_date,
            rc.duration_months,
            rc.benefit_plan,
            rc.card_status,
            u.fullname AS creator_name,
            rc.created_at
        FROM reader_cards rc
        JOIN readers r ON rc.reader_id = r.id
        LEFT JOIN users u ON rc.created_by_user_id = u.id
        ORDER BY rc.created_at DESC
    ");
    $stmt->execute();
    $cards = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Base table or view not found') !== false) {
        $error_message = 'Lỗi: Bảng `reader_cards` chưa tồn tại. Vui lòng chạy lệnh SQL đã cung cấp để tạo bảng.';
    } else {
        $error_message = 'Lỗi truy vấn cơ sở dữ liệu: ' . $e->getMessage();
    }
    flash_set('error', $error_message);
    $cards = [];
}

// Map trạng thái để hiển thị tiếng Việt
$status_map = [
    'active'  => ['text' => 'Đang hoạt động', 'class' => 'status-active'],
    'expired' => ['text' => 'Hết hạn',        'class' => 'status-expired'],
    'locked'  => ['text' => 'Bị khóa',        'class' => 'status-locked'],
];

include '../core/header.php'; // header đã tự display_flash()
?>

<div class="content-container">
    <h2 class="page-title">💳 Quản lý thẻ bạn đọc</h2>

    <div class="actions">
        <!-- nếu card_issue.php nằm cùng thư mục cap_the thì để nguyên như này là đúng -->
        <a href="card_issue.php" class="button primary-button">➕ Cấp thẻ mới</a>
    </div>

    <?php if (empty($cards)): ?>
        <p class="no-data">Chưa có thẻ đọc nào được cấp trong hệ thống.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID thẻ</th>
                        <th>Mã độc giả</th>
                        <th>Họ tên bạn đọc</th>
                        <th>Gói lợi ích</th>
                        <th>Ngày cấp</th>
                        <th>Ngày hết hạn</th>
                        <th>Thời hạn (tháng)</th>
                        <th>Trạng thái</th>
                        <th>Người cấp</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cards as $card):
                        $status_info = $status_map[$card['card_status']] ?? [
                            'text'  => 'Không rõ',
                            'class' => 'status-unknown'
                        ];
                    ?>
                        <tr>
                            <td><?= e($card['card_id']) ?></td>
                            <td>
                                <a href="reader_view.php?id=<?= e($card['reader_id']) ?>" title="Xem chi tiết bạn đọc">
                                    <?= e($card['reader_code']) ?>
                                </a>
                            </td>
                            <td><?= e($card['reader_name']) ?></td>
                            <td><?= e($card['benefit_plan']) ?></td>
                            <td><?= date('d/m/Y', strtotime($card['issued_date'])) ?></td>
                            <td><?= date('d/m/Y', strtotime($card['expiry_date'])) ?></td>
                            <td><?= e($card['duration_months']) ?></td>
                            <td>
                                <span class="status-badge <?= $status_info['class'] ?>">
                                    <?= $status_info['text'] ?>
                                </span>
                            </td>
                            <td><?= e($card['creator_name'] ?? 'Hệ thống/Không rõ') ?></td>
                            <td>
                                <a href="card_edit.php?id=<?= e($card['card_id']) ?>" title="Gia hạn/Sửa thẻ">
                                    ✏️ Sửa
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include '../core/footer.php'; ?>
