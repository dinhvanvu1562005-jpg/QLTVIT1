<?php
class ReaderDAO
{
    protected $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $sql = "SELECT id, fullname FROM readers ORDER BY fullname";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll()
    {
        return $this->pdo->query("SELECT COUNT(*) FROM readers")->fetchColumn();
    }

    public function countViolated()
    {
        // sửa điều kiện theo DB của bạn (ví dụ is_banned = 1)
        return $this->pdo->query("SELECT COUNT(*) FROM readers WHERE is_banned = 1")->fetchColumn();
    }
}
