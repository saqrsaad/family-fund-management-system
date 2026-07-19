<?php
// admin/approvedPoint.php

session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: /family_fund/admin/login.php");
    exit();
}
    

require_once __DIR__ . '/../config/database.php'; 

require_once __DIR__ . '/../controllers/admin/ApprovedMemberController.php';

// 4. تهيئة المتحكم وتنفيذ الدالة
$controller = new ApprovedMemberController($pdo);
$controller->index();