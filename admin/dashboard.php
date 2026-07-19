<?php
// family_fund/admin/dashboard.php

session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: /family_fund/admin/login.php");
    exit();
}

require_once __DIR__ . '/../controllers/AdminDashboardController.php';
?>