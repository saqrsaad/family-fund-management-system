<?php
// models/Application.php

class ApplicationModel {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function countByStatus() {
    $stmt = $this->pdo->query("
        SELECT application_status, COUNT(*) AS cnt
        FROM membership_applications
        GROUP BY application_status
    ");

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

  
    public function listRecent($limit = 50) {
        $stmt = $this->pdo->prepare("
            SELECT 
                a.*, 
                m.full_name, 
                m.email, 
                m.phone_primary, 
                m.monthly_income
            FROM membership_applications a
            LEFT JOIN members m ON a.member_id = m.id
            ORDER BY a.submitted_at DESC
            LIMIT :lim
        ");

        $stmt->bindValue(':lim', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * جلب تفاصيل طلب واحد فقط
     */
    public function findById($id) {
        $stmt = $this->pdo->prepare("
            SELECT 
                a.*, 
                m.full_name, 
                m.email, 
                m.phone_primary,
                m.monthly_income
            FROM membership_applications a
            LEFT JOIN members m ON a.member_id = m.id
            WHERE a.id = :id
            LIMIT 1
        ");

        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    
    public function updateStatus($id, $status, $admin_id, $notes = null) {
        $sql = "
            UPDATE membership_applications
            SET 
                application_status = :s,
                review_notes = :notes,
                admin_id = :admin,
                reviewed_at = NOW()
            WHERE id = :id
        ";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':s'     => $status,
            ':notes' => $notes,
            ':admin' => $admin_id,
            ':id'    => $id
        ]);
    }
}
?>

