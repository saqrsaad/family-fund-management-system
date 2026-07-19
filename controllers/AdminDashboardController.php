<?php
// controllers/AdminDashboardController.php

require_once __DIR__ . '/../models/Application.php';
require_once __DIR__ . '/../config/database.php';

$appModel = new ApplicationModel($pdo);
$statsRows = $appModel->countByStatus();
$recent = $appModel->listRecent(30);

//  المصفوفة الإحصائية
$stats = ['pending'=>0, 'under_review'=>0, 'approved'=>0, 'rejected'=>0];

foreach ($statsRows as $r) {
    $status = $r['application_status'];
    if (isset($stats[$status])) {
        $stats[$status] = (int)$r['cnt'];
    }
}


require __DIR__ . '/../views/admin/dashboard.php';
