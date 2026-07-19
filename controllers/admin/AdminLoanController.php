<?php
// controllers/AdminLoanController.php

require_once __DIR__ . '/../../models/admin/AdminLoanRequest.php';
require_once __DIR__ . '/../../config/database.php';

class AdminLoanController {
    private $model;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->model = new AdminLoanRequest($pdo);
    }

 public function index() {
        $search = $_POST['search'] ?? null;
        $status = $_POST['status'] ?? null;
        
        
        $loans = $this->model->search($search, $status);

        require __DIR__ . '/../../views/admin/loan_requests.php';
    }


    public function view() {
        $id = intval($_GET['id'] ?? 0);
        if ($id <= 0) {
            header("Location: /family_fund/admin/loan_requests.php");
            exit;
        }

        // معالجة الإجراءات (POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $adminId = $_SESSION['admin_id'] ?? null;
            if ($action === 'approve') {
                $notes = $_POST['notes'] ?? null;
                $this->model->approve($id, $adminId, $notes);

                header("Location: /family_fund/admin/loan_view.php?id={$id}&ok=approved");
                exit;
            }

            if ($action === 'reject') {
                $notes = $_POST['notes'] ?? null;
                $this->model->reject($id, $adminId, $notes);
                header("Location: /family_fund/admin/loan_view.php?id={$id}&ok=rejected");
                exit;
            }

            if ($action === 'request_document') {
                $notes = $_POST['notes'] ?? 'Please upload additional document';
                $this->model->requestDocument($id, $adminId, $notes);
                header("Location: /family_fund/admin/loan_view.php?id={$id}&ok=requested");
                exit;
            }
        }

        // GET -> عرض التفاصيل
        $loan = $this->model->findByIdWithAttachments($id);
      
        require __DIR__ . '/../../views/admin/loan_view.php';
    }
}
