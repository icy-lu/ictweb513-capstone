<?php
class StaffModel
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = db();
    }

    public function verify($username, $password)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM staff WHERE username = ?');
        $stmt->execute([$username]);
        $row = $stmt->fetch();
        if ($row && password_verify($password, $row['password_hash'])) {
            return $row;
        }
        return null;
    }
}
