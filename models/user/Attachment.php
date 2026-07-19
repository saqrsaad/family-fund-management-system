<?php
// models/user/Attachment.php
class Attachment {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function create($data) {
        $sql = "INSERT INTO attachments (user_id, loan_request_id, file_type, file_path, uploaded_at)
                VALUES (:user_id, :loan_request_id, :file_type, :file_path, NOW())";
        $stmt = $this->pdo->prepare($sql);

        $params = [
            ':user_id' => $data[':user_id'] ?? null,
            ':loan_request_id' => $data[':loan_request_id'] ?? null,
            ':file_type' => $data[':file_type'] ?? 'other',
            ':file_path' => $data[':file_path'] ?? ''
        ];

        return $stmt->execute($params);
    }

    public function getByLoan($loanId) {
        $stmt = $this->pdo->prepare("SELECT * FROM attachments WHERE loan_request_id = ? ORDER BY id DESC");
        $stmt->execute([$loanId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
