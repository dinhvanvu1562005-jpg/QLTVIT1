<?php
require_once '../core/functions.php';
require_login();
require_role(['thuthu', 'admin']);

global $pdo;

// Cấu hình mức phạt / ngày
const FINE_PER_DAY = 2000;

$ma_phieu_raw = trim($_GET['ma_phieu'] ?? '');
$ma_phieu_id  = 0;
$thong_tin    = null;
$loi          = '';
$ket_qua      = null;

// Nếu người dùng nhập gì đó
if ($ma_phieu_raw !== '') {

    // Cho phép nhập 5 hoặc PM00005
    if (preg_match('/^PM0*(\d+)$/i', $ma_phieu_raw, $m)) {
        $ma_phieu_id = (int)$m[1];   // PM00005 -> 5
    } else {
        $ma_phieu_id = (int)$ma_phieu_raw;
    }

    if ($ma_phieu_id <= 0) {
        $loi = 'Mã phiếu không hợp lệ.';
    } else {
        try {
            // Lấy thông tin phiếu mượn
            $sql = "
                SELECT  b.*,
                        r.fullname AS reader_name,
                        bk.title   AS book_title
                FROM borrow b
                JOIN readers r ON b.reader_id = r.id
                JOIN books   bk ON b.book_id   = bk.id
                WHERE b.id = :id
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $ma_phieu_id]);
            $thong_tin = $stmt->fetch();

            if (!$thong_tin) {
                $loi = 'Không tìm thấy phiếu mượn với mã này.';
            } else {
                $due   = new DateTime($thong_tin['due_date']);
                $today = new DateTime();

                // Nếu đã trả thì tính đến ngày trả, chưa trả thì tính đến hôm nay
                if (!empty($thong_tin['return_date'])) {
                    $end = new DateTime($thong_tin['return_date']);
                } else {
                    $end = $today;
                }

                $overdueDays = 0;
                if ($end > $due) {
                    $overdueDays = (int)$due->diff($end)->format('%a');
                }

                $fine = $overdueDays * FINE_PER_DAY;

                $ket_qua = [
                    'code'        => format_borrow_code($ma_phieu_id), // dùng hàm trong core
                    'reader_name' => $thong_tin['reader_name'],
                    'book_title'  => $thong_tin['book_title'],
                    'borrow_date' => $thong_tin['borrow_date'],
                    'due_date'    => $thong_tin['due_date'],
                    'return_date' => $thong_tin['return_date'],
                    'status'      => $thong_tin['status'],
                    'days'        => $overdueDays,
                    'fine'        => $fine,
                ];
            }
        } catch (Exception $e) {
            $loi = 'Có lỗi khi xử lý dữ liệu. Vui lòng thử lại.';
        }
    }
}

include '../core/header.php';
?>

<link rel="stylesheet" href="../assets/tinh_qua_han.css?v=1">

<div class="page-container">
    <div class="card-xl tqh-card">
        <h2 class="tqh-title">Tính số ngày quá hạn &amp; tiền phạt</h2>

        <form method="get" class="tqh-form">
            <label class="tqh-label">
                Mã phiếu mượn:
                <input
                    type="text"
                    name="ma_phieu"
                    value="<?= e($ma_phieu_raw) ?>"
                    placeholder="Nhập mã (vd: 5 hoặc PM00005)">
            </label>

            <button type="submit" class="btn-primary">Tính</button>
        </form>

        <?php if ($loi): ?>
            <div class="tqh-alert tqh-alert-error">
                <?= e($loi) ?>
            </div>
        <?php elseif ($ket_qua): ?>
            <div class="tqh-result">
                <h3>Kết quả cho phiếu <?= e($ket_qua['code']) ?></h3>
                <ul>
                    <li><strong>Bạn đọc:</strong> <?= e($ket_qua['reader_name']) ?></li>
                    <li><strong>Sách:</strong> <?= e($ket_qua['book_title']) ?></li>
                    <li><strong>Ngày mượn:</strong> <?= e($ket_qua['borrow_date']) ?></li>
                    <li><strong>Hạn trả:</strong> <?= e($ket_qua['due_date']) ?></li>
                    <li><strong>Ngày trả:</strong> <?= e($ket_qua['return_date'] ?? 'Chưa trả') ?></li>
                    <li><strong>Trạng thái:</strong> <?= e($ket_qua['status']) ?></li>
                    <li><strong>Số ngày quá hạn:</strong>
                        <?= $ket_qua['days'] > 0 ? $ket_qua['days'] . ' ngày' : 'Không quá hạn' ?>
                    </li>
                    <li><strong>Tiền phạt ước tính:</strong>
                        <?= number_format($ket_qua['fine'], 0, ',', '.') ?> đ
                    </li>
                </ul>
            </div>
        <?php else: ?>
            <p class="tqh-hint">
                Nhập mã phiếu mượn ở trên rồi bấm <strong>Tính</strong>.
            </p>
        <?php endif; ?>

    </div>
</div>

<?php include '../core/footer.php'; ?>





