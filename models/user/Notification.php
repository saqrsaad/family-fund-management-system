<?php
// models/Notification.php

class Notification {

    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /** إنشاء إشعار جديد */
    public function create($data) {
        $sql = "INSERT INTO notifications (user_id, title, message, link)
                VALUES (:user_id, :title, :message, :link)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($data);
    }

    /** عرض إشعارات المستخدم */
    public function getByUser($userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY id DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLatest($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM notifications WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** وضع الإشعار كمقروء */
    public function markAsRead($id) {
        $stmt = $this->pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
}
