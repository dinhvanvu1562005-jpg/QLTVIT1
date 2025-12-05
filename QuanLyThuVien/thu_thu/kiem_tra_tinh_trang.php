<?php
require_once '../core/functions.php';
require_login();
require_role(['thuthu','admin']);

global $pdo;

$q      = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? 'borrowing';

$where  = [];
$params = [];

// Tìm kiếm theo tên bạn đọc / tên sách
if ($q !== '') {
    $where[] = "(r.fullname LIKE :kw OR bk.title LIKE :kw)";
    $params[':kw'] = "%$q%";
}

// Lọc trạng thái
if ($status === 'borrowing') {
    $where[] = "b.status = 'dang_muon'";
} elseif ($status === 'returned') {
    $where[] = "b.status = 'da_tra'";
} elseif ($status === 'overdue') {
    $where[] = "b.status = 'dang_muon' AND b.due_date < CURDATE()";
}

$sql = "
    SELECT b.*, 
           r.fullname AS reader_name, 
           bk.title   AS book_title
    FROM borrow b
    JOIN readers r ON r.id = b.reader_id
    JOIN books   bk ON bk.id = b.book_id
";

if ($where) {
    $sql .= " WHERE " . implode(' AND ', $where);
}

$sql .= " ORDER BY b.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$list = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../core/header.php';
?>

<link rel="stylesheet" href="../assets/kiem_tra_tinh_trang.css?v=1">

<div class="page-container">
    <div class="card-xl kt-card">

        <h2 class="kt-title">Kiểm tra tình trạng mượn</h2>

        <form method="get" class="kt-form">
            <div class="form-row">
                <label>Từ khóa:</label>
                <input type="text" name="q" placeholder="Tên bạn đọc / tên sách" value="<?= e($q) ?>">
            </div>

            <div class="form-row">
                <label>Tình trạng:</label>
                <select name="status">
                    <option value="borrowing" <?= $status=='borrowing'?'selected':'' ?>>Đang mượn</option>
                    <option value="returned"  <?= $status=='returned'?'selected':'' ?>>Đã trả</option>
                    <option value="overdue"   <?= $status=='overdue'?'selected':'' ?>>Quá hạn</option>
                    <option value="all"       <?= $status=='all'?'selected':'' ?>>Tất cả</option>
                </select>
            </div>

            <button class="btn-primary">Lọc</button>
        </form>

        <table class="kt-table">
            <thead>
            <tr>
                <th>Mã phiếu</th>
                <th>Bạn đọc</th>
                <th>Sách</th>
                <th>Ngày mượn</th>
                <th>Hạn trả</th>
                <th>Ngày trả</th>
                <th>Trạng thái</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($list)): ?>
                <tr>
                    <td colspan="7" class="no-data">Không có dữ liệu.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($list as $row): ?>
                    <tr>
                        <td><?= e(format_borrow_code((int)$row['id'])) ?></td>
                        <td><?= e($row['reader_name']) ?></td>
                        <td><?= e($row['book_title']) ?></td>
                        <td><?= e($row['borrow_date']) ?></td>
                        <td><?= e($row['due_date']) ?></td>
                        <td><?= e($row['return_date'] ?? '—') ?></td>
                        <td><?= e($row['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>

    </div>
</div>

<?php include '../core/footer.php'; ?>



