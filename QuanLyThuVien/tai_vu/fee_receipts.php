<?php
// File này thuộc Tài vụ, nằm trong thư mục con (vd: tai_vu/fee_receipts.php)
// nên require từ thư mục core ở ngoài:
require_once '../core/functions.php';
require_login();
require_role(['taivu', 'admin']); // Cho phép Tài vụ và Admin truy cập

global $pdo;

// === 1. Thiết lập phân trang và tìm kiếm ===
$limit = 15; // Số lượng bản ghi mỗi trang
$page = (int) ($_GET['page'] ?? 1);
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

$search_term = trim($_GET['s'] ?? '');
$search_query = '';
$search_params = [];

if (!empty($search_term)) {
    // Tìm kiếm theo ID phiếu thu, Lý do, Tên độc giả, hoặc Tên nhân viên lập phiếu
    $search_query = "
        WHERE 
            fr.id = :id_search OR 
            fr.reason LIKE :reason_search OR
            r.fullname LIKE :reader_search OR
            u.fullname LIKE :user_search
    ";
    
    // Đảm bảo tìm kiếm theo ID là số nguyên (cho ID phiếu thu)
    $id_search = is_numeric($search_term) ? (int)$search_term : 0;

    $search_params = [
        ':id_search'     => $id_search,
        ':reason_search' => "%$search_term%",
        ':reader_search' => "%$search_term%",
        ':user_search'   => "%$search_term%",
    ];
}

// === 2. Lấy dữ liệu danh sách phiếu thu ===
$stmt = $pdo->prepare("
    SELECT 
        fr.*,
        r.fullname AS reader_name,
        u.fullname AS user_name,
        b.id AS borrow_id
    FROM fee_receipts fr
    LEFT JOIN readers r ON fr.reader_id = r.id
    LEFT JOIN users   u ON fr.user_id = u.id
    LEFT JOIN borrow  b ON fr.related_borrow_id = b.id
    {$search_query}
    ORDER BY fr.receipt_date DESC, fr.id DESC
    LIMIT :limit OFFSET :offset
");

// Bind limit và offset
$stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
$stmt->bindParam(':offset', $offset, PDO::PARAM_INT);

// Bind các tham số tìm kiếm nếu có
if (!empty($search_params)) {
    foreach ($search_params as $key => $value) {
        if ($key === ':id_search') {
            $stmt->bindParam($key, $id_search, PDO::PARAM_INT);
        } else {
            $stmt->bindValue($key, $value);
        }
    }
}

$stmt->execute();
$receipts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// === 3. Tính tổng số lượng bản ghi để phân trang ===
$count_stmt = $pdo->prepare("
    SELECT COUNT(fr.id)
    FROM fee_receipts fr
    LEFT JOIN readers r ON fr.reader_id = r.id
    LEFT JOIN users   u ON fr.user_id = u.id
    {$search_query}
");

if (!empty($search_params)) {
    foreach ($search_params as $key => $value) {
        if ($key === ':id_search') {
            $count_stmt->bindParam($key, $id_search, PDO::PARAM_INT);
        } else {
            $count_stmt->bindValue($key, $value);
        }
    }
}
$count_stmt->execute();
$total_rows  = $count_stmt->fetchColumn();
$total_pages = ceil($total_rows / $limit);

// Header/footer cũng dùng bản trong core
include '../core/header.php';
display_flash();
?>

<h2>💰 Danh Sách Phiếu Thu Tiền</h2>

<form method="get" class="search-form">
    <input type="text" 
           name="s" 
           placeholder="Tìm kiếm theo ID/Lý do/Tên độc giả/Người lập" 
           value="<?= e($search_term) ?>">
    <button type="submit">🔍 Tìm kiếm</button>
</form>

<?php if (empty($receipts)): ?>
    <div class="flash info">Không tìm thấy phiếu thu nào.</div>
<?php else: ?>

<table class="data-table">
    <thead>
        <tr>
            <th>ID Phiếu</th>
            <th>Độc giả</th>
            <th>Số tiền</th>
            <th>Lý do thu</th>
            <th>Ngày lập</th>
            <th>Người lập</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($receipts as $r): ?>
            <tr>
                <td><?= e($r['id']) ?></td>
                <td><?= e($r['reader_name']) ?></td>
                <td><strong><?= number_format($r['amount'], 0, ',', '.') ?> VNĐ</strong></td>
                <td>
                    <?= e($r['reason']) ?>
                    <?php if ($r['related_borrow_id']): ?>
                        <span class="note">
                            (PM: <a href="../thu_thu/borrow_view.php?id=<?= e($r['related_borrow_id']) ?>">
                                <?= e($r['related_borrow_id']) ?>
                            </a>)
                        </span>
                    <?php endif; ?>
                </td>
                <td><?= date('d/m/Y', strtotime($r['receipt_date'])) ?></td>
                <td><?= e($r['user_name']) ?></td>
                <td class="actions">
                    <a href="fee_view.php?id=<?= e($r['id']) ?>" class="action-link">Xem</a>
                    <a href="fee_edit.php?id=<?= e($r['id']) ?>" class="action-link edit-link">Sửa</a>
                    <a href="fee_delete.php?id=<?= e($r['id']) ?>" class="action-link delete-link" 
                       onclick="return confirm('Bạn có chắc chắn muốn xóa phiếu thu #<?= e($r['id']) ?> không? Hành động này không thể hoàn tác.')">
                        Xóa
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php if ($total_pages > 1): ?>
    <div class="pagination">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="?page=<?= $i ?><?= !empty($search_term) ? '&s=' . urlencode($search_term) : '' ?>"
               class="page-link <?= ($i == $page) ? 'active' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
<?php endif; ?>

<?php endif; ?>

<?php include '../core/footer.php'; ?>

<style>
	/* ====================================
   CSS CHO TRANG DANH SÁCH (fee_receipts.php)
   ==================================== */

/* Form Tìm kiếm */
.search-form {
    display: flex;
    gap: 10px;
    margin: 20px 0;
    padding: 15px;
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    max-width: 800px;
    margin-left: auto;
    margin-right: auto;
}

.search-form input[type="text"] {
    flex-grow: 1;
    padding: 8px 12px;
    border: 1px solid #ced4da;
    border-radius: 4px;
    font-size: 16px;
}

.search-form button {
    padding: 8px 15px;
    background-color: #6c757d; /* Màu xám */
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s;
    font-weight: 600;
}

.search-form button:hover {
    background-color: #5a6268;
}

/* Bảng Dữ liệu */
.data-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    background-color: #ffffff;
}

.data-table th, .data-table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #e9ecef;
}

.data-table thead th {
    background-color: #007bff; /* Màu header bảng */
    color: white;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.9em;
}

.data-table tbody tr:hover {
    background-color: #f1f1f1;
}

/* Cột Thao tác */
.data-table .actions {
    white-space: nowrap; /* Ngăn các nút bị xuống dòng */
}

.action-link {
    margin-right: 8px;
    text-decoration: none;
    padding: 5px 10px;
    border-radius: 3px;
    font-size: 0.9em;
    font-weight: 500;
}

.action-link:hover {
    text-decoration: underline;
    opacity: 0.8;
}

.action-link.edit-link {
    color: #28a745; /* Xanh lá cho Sửa */
    border: 1px solid #28a745;
}

.action-link.delete-link {
    color: #dc3545; /* Đỏ cho Xóa */
    border: 1px solid #dc3545;
}

/* Phân trang */
.pagination {
    margin: 25px 0;
    text-align: center;
}

.page-link {
    display: inline-block;
    padding: 8px 12px;
    margin: 0 4px;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    text-decoration: none;
    color: #007bff;
    transition: background-color 0.3s, color 0.3s;
}

.page-link:hover {
    background-color: #e9ecef;
}

.page-link.active {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
    font-weight: bold;
}
</style>
