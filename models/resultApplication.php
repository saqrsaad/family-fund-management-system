<?php
// This class is responsible for handling operations related to membership applications in the database.
//model/resultApplication.php
class resultApplication {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getApplicationById($application_id) {
        $sql = "
            SELECT a.*, 
                   m.full_name, m.email, m.submission_date, m.monthly_income, m.phone_primary, m.phone_secondary 
            FROM membership_applications a
            JOIN members m ON a.member_id = m.id
            WHERE a.id = :id
        ";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $application_id, PDO::PARAM_INT);
        $stmt->execute();

        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$data) return null;

        if (!isset($data['review_notes'])) $data['review_notes'] = '—';
        if (!isset($data['expected_completion'])) $data['expected_completion'] = '—';

        $data['status'] = $data['application_status'] ?? 'pending';

        return $data;
    }
}


?>
