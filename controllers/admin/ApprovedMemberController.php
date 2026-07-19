<?php
// controllers/admin/ApprovedMemberController.php

require_once __DIR__ . '/../../models/admin/ApprovedMember.php';
require_once __DIR__ . '/../../config/database.php'; 

class ApprovedMemberController {

    private $model;

    public function __construct($pdo) {
        $this->model = new ApprovedMember($pdo);
    }

    public function index() {

        $search = isset($_POST['search']) ? trim($_POST['search']) : null;
        $status = isset($_POST['status']) ? trim($_POST['status']) : null;
        
      
        $allowedStatuses = ['approved', 'pending', 'rejected'];
        if ($status && !in_array($status, $allowedStatuses)) {
            $status = null;
        }

        $members = $this->model->getAll($search, $status);

        require __DIR__ . '/../../views/admin/approved_members.php';
    }
}