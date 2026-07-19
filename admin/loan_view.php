<?php
// family_fund/admin/application.php
require_once __DIR__ . '/../controllers/admin/AdminLoanController.php';
$ctrl = new AdminLoanController($pdo);
$ctrl->view();
