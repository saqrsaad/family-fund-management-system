<?php
// models/Notification.php
class Notification {
    private $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function create($member_id, $title, $message, $link = null) {
        $stmt = $this->pdo->prepare("INSERT INTO notifications (member_id, title, message, link, created_at, seen) VALUES (:m, :t, :msg, :link, NOW(), 0)");
        return $stmt->execute([':m'=>$member_id, ':t'=>$title, ':msg'=>$message, ':link'=>$link]);
    }
}
