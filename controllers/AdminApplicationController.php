<?php
// controllers/AdminApplicationController.php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: /family_fund/admin/login.php");
    exit();
}

require_once __DIR__ . '/../models/Application.php';
require_once __DIR__ . '/../models/Attachment.php';
require_once __DIR__ . '/../models/Notification.php';
require_once __DIR__ . '/../config/database.php';

$appModel = new ApplicationModel($pdo);
$attachModel = new Attachment($pdo);
//$notifModel = new Notification($pdo);

// عرض
$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: /family_fund/admin/dashboard.php");
    exit();
}

$application = $appModel->findById($id);
$attachments = $attachModel->getByApplication($id);

if (!$application) {
    die("الطلب غير موجود.");
}

require __DIR__ . '/../views/admin/application_view.php';
