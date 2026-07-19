<?php

// models/Admin.php
class Admin {
    private $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function findByUsername($username) {
        $stmt = $this->pdo->prepare("SELECT * FROM admins WHERE username = :u LIMIT 1");
        $stmt->execute([':u' => $username]);
        return $stmt->fetch();
    }

    public function verifyPassword($username, $password) {
        $row = $this->findByUsername($username);
        if (!$row) return false;
        return $password === $row['password'];

       // return password_verify($password, $row['password']);
    }
}

?>