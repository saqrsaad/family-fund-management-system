<?php
// models/user/LoanRequest.php
class LoanRequest {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /** إنشاء طلب تمويل جديد - يستخدم معاملات مسماة */
    public function create($data) {
        $sql = "INSERT INTO loan_requests (member_id, amount, term_months, purpose, request_type, submitted_at)
                VALUES (:member_id, :amount, :term_months, :purpose, :request_type, NOW())";
        $stmt = $this->pdo->prepare($sql);

        // اجعل قيم null تتحول إلى NULL في SQL
        $params = [
    ':member_id' => $data[':member_id'] ?? $data[':user_id'],
    ':amount' => $data[':amount'] ?? null,
    ':term_months' => $data[':term_months'] ?? null,
    ':purpose' => $data[':purpose'] ?? '',
    ':request_type' => $data[':request_type'] ?? 'loan'
];
/*
        $params = [
            ':member_id' => $data[':member_id'],
            ':amount' => $data[':amount'] ?? null,
            ':term_months' => $data[':term_months'] ?? null,
            ':purpose' => $data[':purpose'] ?? '',
            ':request_type' => $data[':request_type'] ?? 'loan'
        ];
        */
        return $stmt->execute($params);
    }

    public function listByUser($userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM loan_requests WHERE member_id = ? ORDER BY id DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM loan_requests WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // إن أردت: method getByUser تبقى كما هي
    public function getByUser($userId) {
        return $this->listByUser($userId);
    }
}

