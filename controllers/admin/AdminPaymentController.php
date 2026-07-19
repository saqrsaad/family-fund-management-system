<?php
// controllers/admin/AdminPaymentController.php

require_once __DIR__ . "/../../core/log.php";
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../models/admin/Payment.php";


$paymentModel = new Payment($pdo);

$type    = isset($_POST['type']) && $_POST['type'] !== '' ? trim($_POST['type']) : null;
$status  = isset($_POST['status']) && $_POST['status'] !== '' ? trim($_POST['status']) : null;
$keyword = isset($_POST['keyword']) ? trim($_POST['keyword']) : null;


try {
    $payments = $paymentModel->getAll($type, $status, $keyword);
} catch (Exception $e) {
    Log::error("Controller Error: " . $e->getMessage());
    $payments = [];
}

require_once __DIR__ . "/../../views/admin/payment.php";

