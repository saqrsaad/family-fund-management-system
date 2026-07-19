<?php
// models/User.php

class User {

    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /** إنشاء مستخدم جديد */
    public function create($data) {
        $sql = "INSERT INTO users (full_name, email, phone, password)
                VALUES (:full_name, :email, :phone, :password)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    /** البحث عن مستخدم بواسطة البريد */
    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** البحث عن مستخدم بواسطة ID */
    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** التحقق من كلمة المرور */
    public function verifyPassword($email, $password) {
        $user = $this->findByEmail($email);
        if (!$user) return false;

        return $password === $user['password'];


       // return password_verify($password, $user['password']);
    }
    
    public function updateProfile($id, $data) {

    $fields = "full_name = :full_name, email = :email, phone = :phone";

    if (!empty($data['password'])) {
        $fields .= ", password = :password";
    }

    $sql = "UPDATE users SET $fields WHERE id = :id";
    $stmt = $this->pdo->prepare($sql);

    $data['id'] = $id;
    return $stmt->execute($data);
}

    /** تحديث الملف الشخصي */
    /*
    public function updateProfile($id, $data) {
        $sql = "UPDATE users SET full_name = :full_name, email = :email, phone = :phone
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $data['id'] = $id;
        return $stmt->execute($data);
    }
        */

        /** تغيير كلمة المرور  */
    public function changePassword($id, $password) {
        $stmt = $this->pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        return $stmt->execute([$password, $id]);
    }

    /** تغيير كلمة المرور */
    /*
    public function changePassword($id, $password) {
        $stmt = $this->pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        return $stmt->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
    }
        */
}
