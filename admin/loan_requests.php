<?php
// admin/loan_requests.php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: /family_fund/admin/login.php");
    exit();
}

    
require_once __DIR__ . '/../config/database.php'; 

if (!isset($pdo)) {
    die("خطأ: تعذر الاتصال بقاعدة البيانات.");
}

require_once __DIR__ . '/../controllers/admin/AdminLoanController.php';
$ctrl = new AdminLoanController($pdo);
$ctrl->index();
