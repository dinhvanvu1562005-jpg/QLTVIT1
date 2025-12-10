<?php
class StatisticDAO
{
    protected $bookDao;
    protected $borrowDao;
    protected $readerDao;

    public function __construct($pdo)
    {
        $this->bookDao   = new BookDAO($pdo);
        $this->borrowDao = new BorrowDAO($pdo);
        $this->readerDao = new ReaderDAO($pdo);
    }

    public function getStatistics()
    {
        $totalBooks     = $this->bookDao->countAll();
        $availableBooks = $this->bookDao->countAvailable();

        $borrowedBooks  = $this->borrowDao->countBorrowed();
        $returnedBooks  = $this->borrowDao->countReturned();
        $overdueBooks   = $this->borrowDao->countOverdue(date('Y-m-d'));

        $totalReaders   = $this->readerDao->countAll();
        $bannedReaders  = $this->readerDao->countViolated();

        return array(
            'totalBooks'     => $totalBooks,
            'availableBooks' => $availableBooks,
            'borrowedBooks'  => $borrowedBooks,
            'returnedBooks'  => $returnedBooks,
            'overdueBooks'   => $overdueBooks,
            'totalReaders'   => $totalReaders,
            'bannedReaders'  => $bannedReaders
        );
    }
}
