<?php
class BookDAO
{
    protected $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAvailableBooks()
    {
        $sql = "SELECT id, code, title, author, available 
                FROM books 
                WHERE available > 0 
                ORDER BY title";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM books WHERE id = ?");
        $stmt->execute(array($id));
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function decreaseAvailable($id, $qty)
    {
        $stmt = $this->pdo->prepare("
            UPDATE books 
            SET available = available - ? 
            WHERE id = ? AND available >= ?
        ");
        return $stmt->execute(array($qty, $id, $qty));
    }

    public function increaseAvailable($id, $qty)
    {
        $stmt = $this->pdo->prepare("
            UPDATE books 
            SET available = available + ? 
            WHERE id = ?
        ");
        return $stmt->execute(array($qty, $id));
    }

    // Dùng cho báo cáo
    public function countAll()
    {
        return $this->pdo->query("SELECT COUNT(*) FROM books")->fetchColumn();
    }

    public function countAvailable()
    {
        return $this->pdo->query("SELECT COUNT(*) FROM books WHERE available > 0")->fetchColumn();
    }
}
