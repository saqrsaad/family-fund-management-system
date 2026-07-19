<?php
// /controllers/successController.php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['last_application']) || !isset($_SESSION['application_id'])) {
    header("Location: ../views/register_form.php");
    exit();
}

// جلب البيانات من الجلسة
$application = $_SESSION['last_application'];
$application_id = $_SESSION['application_id'];

require_once __DIR__ . '/../views/application_success.php';

?>