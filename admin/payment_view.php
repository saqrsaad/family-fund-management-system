<?php
// family_fund/admin/payment_view.php
//require_once __DIR__ . "/../views/admin/payment_views.php";
session_start();
require_once __DIR__ . '/../models/admin/Payment.php';
require_once __DIR__ . '/../config/database.php';

$id = $_GET['id'] ?? $_POST['payment_id'] ?? null;
if (!$id) {
    die("لم يتم تحديد العملية.");
}

$paymentModel = new Payment($pdo);
$payment = $paymentModel->findById($id);

if (!$payment) {
    die("لم يتم العثور على العملية برقم #$id");
}

require __DIR__ . '/../views/admin/payment_views.php';
