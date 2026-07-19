<?php
// controllers/AdminAuthController.php
session_start();
require_once __DIR__ . '/../models/Admin.php';
require_once __DIR__ . '/../config/database.php';

$adminModel = new Admin($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($adminModel->verifyPassword($username, $password)) {
        $admin = $adminModel->findByUsername($username);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header("Location: /family_fund/admin/dashboard.php");
        exit();
    } else {
        $error = "خطأ في اسم المستخدم أو كلمة المرور.";
        require __DIR__ . '/../admin/login.php';
    }
} else {
    require __DIR__ . '/../admin/login.php';
}
