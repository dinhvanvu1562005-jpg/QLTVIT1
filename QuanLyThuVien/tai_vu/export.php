<?php
// File: tai_vu/export.php  (TÀI VỤ)
require_once '../core/functions.php';
require_login();
require_role(['taivu', 'admin']);   // chỉ Tài vụ + Admin được export

global $pdo;

/**
 * Chuyển chuỗi ngày người dùng nhập về định dạng Y-m-d
 * Hỗ trợ cả "d/m/Y" (01/12/2025) và "Y-m-d" (2025-12-01)
 */
function normalize_date(string $input): string
{
    $input = trim($input);
    if ($input === '') return '';

    // d/m/Y
    if (preg_match('~^\d{2}/\d{2}/\d{4}$~', $input)) {
        $dt = DateTime::createFromFormat('d/m/Y', $input);
        if ($dt) return $dt->format('Y-m-d');
    }

    // Y-m-d
    if (preg_match('~^\d{4}-\d{2}-\d{2}$~', $input)) {
        return $input;
    }

    // Nếu format lạ thì trả về rỗng để không dùng vào query
    return '';
}

$type = $_GET['type'] ?? 'fees';   // mặc định export phiếu thu

//
// ===================== 1. EXPORT PHIẾU THU (TÀI VỤ) =====================
//  Gọi:  tai_vu/export.php?type=fees&from=...&to=...
//
if ($type === 'fees') {

    // Nhận ngày từ form (có thể là dd/mm/YYYY)
    $from = normalize_date($_GET['from'] ?? '');
    $to   = normalize_date($_GET['to'] ?? '');

    $sql    = "SELECT * FROM fee_receipts WHERE 1";
    $params = [];

    if ($from !== '') {
        $sql .= " AND created_at >= :from";
        $params[':from'] = $from . ' 00:00:00';
    }
    if ($to !== '') {
        $sql .= " AND created_at <= :to";
        $params[':to'] = $to . ' 23:59:59';
    }

    $sql .= " ORDER BY created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Header trả về file CSV
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=fee_receipts.csv');

    $out = fopen('php://output', 'w');

    if (!empty($rows)) {
        // Dòng tiêu đề: dùng tên cột trong CSDL
        fputcsv($out, array_keys($rows[0]));
        foreach ($rows as $row) {
            fputcsv($out, $row);
        }
    } else {
        fputcsv($out, ['message']);
        fputcsv($out, ['Không có dữ liệu phiếu thu trong khoảng này']);
    }

    fclose($out);
    exit;
}

//
// ===================== 2. EXPORT SÁCH (DÙNG CHUNG NẾU CẦN) =====================
//  Gọi:  tai_vu/export.php?type=books&q=...
//
if ($type === 'books') {
    $q       = trim($_GET['q'] ?? '');
    $params  = [];

    if ($q !== '') {
        $sql = "
            SELECT b.*, c.name AS category 
            FROM books b
            LEFT JOIN categories c ON b.category_id = c.id
            WHERE b.title  LIKE :kw
               OR b.author LIKE :kw
               OR b.isbn   LIKE :kw
            ORDER BY b.title
        ";
        $params[':kw'] = "%$q%";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
    } else {
        $stmt = $pdo->query("
            SELECT b.*, c.name AS category 
            FROM books b
            LEFT JOIN categories c ON b.category_id = c.id
            ORDER BY b.title
        ");
    }

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=books.csv');

    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID','Title','Author','Category','Total','Available','ISBN']);

    foreach ($rows as $r) {
        fputcsv($out, [
            $r['id'],
            $r['title'],
            $r['author'],
            $r['category'],
            $r['total'],
            $r['available'],
            $r['isbn']
        ]);
    }

    fclose($out);
    exit;
}

// Nếu type không khớp 2 loại trên
echo "Loại export không hợp lệ.";
exit;
