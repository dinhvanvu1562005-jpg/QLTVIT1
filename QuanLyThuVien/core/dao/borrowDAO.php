<?php

class BorrowDAO
{
    protected $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /* ================== TẠO PHIẾU MƯỢN (borrow.php, borrow_add.php) ================== */
    public function createBorrow($readerId, $userId, $bookId, $borrowDate, $dueDate)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO borrow (reader_id, user_id, book_id, borrow_date, due_date, status)
            VALUES (?, ?, ?, ?, ?, 'dang_muon')
        ");
        $stmt->execute(array(
            $readerId,
            $userId,
            $bookId,
            $borrowDate,
            $dueDate
        ));
        return $this->pdo->lastInsertId();
    }

    /* ================== LẤY 1 PHIẾU THEO ID (borrow.php, return_book.php, tinh_qua_han.php) ================== */
    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM borrow WHERE id = ?");
        $stmt->execute(array($id));
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Lấy chi tiết phiếu + tên bạn đọc + tên sách (tinh_qua_han.php)
    public function getDetailById($id)
    {
        $sql = "
            SELECT  b.*,
                    r.fullname AS reader_name,
                    bk.title   AS book_title
            FROM borrow b
            JOIN readers r ON b.reader_id = r.id
            JOIN books   bk ON b.book_id   = bk.id
            WHERE b.id = :id
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array(':id' => $id));
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /* ================== DANH SÁCH ĐANG MƯỢN (borrow.php) ================== */
    public function getBorrowingList()
    {
        $sql = "
            SELECT br.*, b.title AS book_title, r.fullname AS reader_name
            FROM borrow br
            JOIN books b   ON br.book_id = b.id
            JOIN readers r ON br.reader_id = r.id
            WHERE br.status = 'dang_muon'
            ORDER BY br.borrow_date DESC
        ";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ================== CẬP NHẬT ĐÃ TRẢ (borrow.php, return_book.php) ================== */
    public function markReturned($borrowId, $returnDate)
    {
        $stmt = $this->pdo->prepare("
            UPDATE borrow
            SET return_date = ?, status = 'da_tra'
            WHERE id = ? AND status = 'dang_muon'
        ");
        return $stmt->execute(array($returnDate, $borrowId));
    }

    /* ================== LỊCH SỬ ĐƠN GIẢN (nếu cần) ================== */
    public function getHistory($limit)
    {
        $sql = "
            SELECT br.*, b.title AS book_title, r.fullname AS reader_name
            FROM borrow br
            JOIN books b   ON br.book_id = b.id
            JOIN readers r ON br.reader_id = r.id
            ORDER BY br.borrow_date DESC
            LIMIT ?
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ================== DANH SÁCH QUÁ HẠN (nếu cần) ================== */
    public function getOverdue($today)
    {
        $sql = "
            SELECT br.*, b.title AS book_title, r.fullname AS reader_name
            FROM borrow br
            JOIN books b   ON br.book_id = b.id
            JOIN readers r ON br.reader_id = r.id
            WHERE br.status = 'dang_muon' AND br.due_date < ?
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array($today));
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ================== ĐẾM PHIẾU (có thể dùng cho dashboard) ================== */
    public function countBorrowed()
    {
        return $this->pdo
            ->query("SELECT COUNT(*) FROM borrow WHERE status = 'dang_muon'")
            ->fetchColumn();
    }

    public function countReturned()
    {
        return $this->pdo
            ->query("SELECT COUNT(*) FROM borrow WHERE status = 'da_tra'")
            ->fetchColumn();
    }

    public function countOverdue($today)
    {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM borrow 
            WHERE status = 'dang_muon' AND due_date < ?
        ");
        $stmt->execute(array($today));
        return $stmt->fetchColumn();
    }

    /* ================== KIỂM TRA TÌNH TRẠNG (kiem_tra_tinh_trang.php) ================== */
    public function searchByStatus($q, $status)
    {
        $where  = array();
        $params = array();

        // Tìm kiếm theo tên bạn đọc hoặc tên sách
        if ($q !== '') {
            $where[]        = "(r.fullname LIKE :kw OR bk.title LIKE :kw)";
            $params[':kw']  = '%' . $q . '%';
        }

        // Lọc trạng thái (map sang giá trị trong DB)
        if ($status === 'borrowing') {
            $where[] = "b.status = 'dang_muon'";
        } elseif ($status === 'returned') {
            $where[] = "b.status = 'da_tra'";
        } elseif ($status === 'overdue') {
            $where[] = "b.status = 'dang_muon' AND b.due_date < CURDATE()";
        } elseif ($status === 'all') {
            // không thêm gì
        }

        $sql = "
            SELECT b.*,
                   r.fullname AS reader_name,
                   bk.title   AS book_title
            FROM borrow b
            JOIN readers r ON r.id = b.reader_id
            JOIN books   bk ON bk.id = b.book_id
        ";

        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }

        $sql .= " ORDER BY b.id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ================== BÁO CÁO (bao_cao.php) ================== */

    // Lấy toàn bộ phiếu mượn trong khoảng thời gian
    public function getBorrowsBetween($from, $to)
    {
        $sql = "
            SELECT id,
                   borrow_date,
                   due_date,
                   return_date,
                   status,
                   book_id
            FROM borrow
            WHERE borrow_date BETWEEN :from AND :to
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array(
            ':from' => $from,
            ':to'   => $to
        ));
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Top sách mượn nhiều nhất trong khoảng thời gian
    public function getTopBooksBetween($from, $to, $limit = 5)
    {
        $sql = "
            SELECT bk.id,
                   bk.title,
                   COUNT(*) AS borrow_count
            FROM borrow b
            JOIN books bk ON b.book_id = bk.id
            WHERE b.borrow_date BETWEEN :from AND :to
            GROUP BY bk.id, bk.title
            ORDER BY borrow_count DESC
            LIMIT :limit
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':from',  $from);
        $stmt->bindValue(':to',    $to);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ================== LỊCH SỬ MƯỢN – TRẢ (lich_su_muon_tra.php) ================== */
    public function searchHistory($q, $date_from, $date_to, $status, $limit = 300)
    {
        $where  = array();
        $params = array();

        // Lọc theo trạng thái (mapping sang giá trị trong DB)
        if ($status === 'borrowing') {
            $where[] = "b.status = 'dang_muon'";
        } elseif ($status === 'returned') {
            $where[] = "b.status = 'da_tra'";
        } elseif ($status === 'overdue') {
            $where[] = "b.status = 'dang_muon' AND b.due_date < CURDATE()";
        } elseif ($status === 'all') {
            // không thêm điều kiện
        }

        // Lọc theo ngày mượn
        if ($date_from !== '') {
            $where[]           = "b.borrow_date >= :from";
            $params[':from']   = $date_from;
        }
        if ($date_to !== '') {
            $where[]           = "b.borrow_date <= :to";
            $params[':to']     = $date_to;
        }

        // Từ khóa: tên bạn đọc / mã bạn đọc / tên sách / mã sách
        if ($q !== '') {
            $where[]          = "(
                                    r.fullname LIKE :kw
                                 OR r.id       LIKE :kw
                                 OR bk.title   LIKE :kw
                                 OR bk.id      LIKE :kw
                                 )";
            $params[':kw']    = '%' . $q . '%';
        }

        $sql = "
            SELECT b.id,
                   b.borrow_date,
                   b.due_date,
                   b.return_date,
                   b.status,
                   r.fullname AS reader_name,
                   r.id       AS reader_id,
                   bk.title   AS book_title,
                   bk.id      AS book_id
            FROM borrow b
            JOIN readers r ON b.reader_id = r.id
            JOIN books   bk ON b.book_id   = bk.id
        ";

        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY b.borrow_date DESC, b.id DESC LIMIT ' . (int)$limit;

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
