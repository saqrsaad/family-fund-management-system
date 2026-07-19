<?php
// models/user/Payment.php

class Payment {

    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /** إضافة مدفوعات جديدة */
    public function create($data) {
        $sql = "INSERT INTO payments (user_id, amount, payment_type, method, receipt_attachment_id)
                VALUES (:user_id, :amount, :payment_type, :method, :receipt_attachment_id)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    /** الحصول على دفعات المستخدم */
    public function getByUser($userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM payments WHERE user_id = ? ORDER BY id DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** دفعة واحدة */
    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM payments WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
