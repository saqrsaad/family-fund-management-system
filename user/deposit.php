<?php
// deposit.php
session_start();

require_once __DIR__ . '/../config/database.php'; 

// . استدعاء المتحكم
require_once __DIR__ . '/../controllers/user/DepositController.php';

if (!isset($pdo)) {
    die("خطأ في الاتصال بقاعدة البيانات");
}

// . تهيئة المتحكم ومعالجة الطلب
$controller = new DepositController($pdo);
$controller->handleRequest();
