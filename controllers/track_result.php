<?php
// controller/track_result.php

session_start();

require_once __DIR__ . '/../config/database.php';

require_once __DIR__ . '/../models/resultApplication.php';

$application_id = $_GET['application_id'] ?? null;

if (!$application_id) {
    die("<h2 style='text-align:center; margin-top:40px;'>رقم الطلب غير موجود!</h2>");
}

$applicationModel = new resultApplication($conn);
$application_data = $applicationModel->getApplicationById($application_id);
$tempPassword = $_SESSION['temp_password'] ?? null;

// مسح كلمة المرور من الجلسة بعد العرض
//unset($_SESSION['temp_password']);

if (!$application_data) {
    die("<h2 style='text-align:center; margin-top:40px;'>لم يتم العثور على طلب بهذا الرقم!</h2>");
}

require_once __DIR__ . '/../views/track_result_views.php';

?>
