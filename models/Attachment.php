<?php
// models/Attachment.php
class Attachment {
    private $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function getByApplication($application_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM application_files WHERE application_id = :id ORDER BY uploaded_at");
        $stmt->execute([':id' => $application_id]);
        return $stmt->fetchAll();
    }
}
?>