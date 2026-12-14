<?php
class SupportModel
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = db();
    }

    public function create($name, $email, $subject, $message)
    {
        $stmt = $this->pdo->prepare('INSERT INTO support_tickets (name, email, subject, message) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $email, $subject, $message]);
        return (int) $this->pdo->lastInsertId();
    }

    public function all()
    {
        return $this->pdo->query('SELECT * FROM support_tickets ORDER BY created_at DESC')->fetchAll();
    }
}
