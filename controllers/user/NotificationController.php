<?php
// controllers/NotificationController.php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: /family_fund/user/login.php'); exit; }
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/user/Notification.php';

$notifModel = new Notification($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // علامة كمقروء (post: action=mark_read id=..)
    $action = $_POST['action'] ?? '';
    $id = intval($_POST['id'] ?? 0);
    if ($action === 'mark_read' && $id) {
        $stmt = $pdo->prepare("UPDATE notifications SET is_read=1 WHERE id=:id AND user_id=:uid");
        $stmt->execute([':id'=>$id, ':uid'=>$_SESSION['user_id']]);
    }
    header('Location: /family_fund/user/notifications.php');
    exit;
}

// عرض
$notifs = $notifModel->getLatest($_SESSION['user_id'], 50);
require __DIR__ . '/../views/user/notifications_view.php';
