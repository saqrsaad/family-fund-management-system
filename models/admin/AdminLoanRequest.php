<?php
// models/AdminLoanRequest.php
class AdminLoanRequest {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    
    public function search($search = null, $status = null) {
        $sql = "SELECT * FROM v_loan_requests WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (full_name LIKE :s OR member_number LIKE :s OR full_name LIKE :s)";
            $params[':s'] = "%$search%";
        }
        if (!empty($status)) {
            $sql .= " AND status = :status";
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY submitted_at DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * جلب تفاصيل طلب واحد (مع المرفقات إن وُجدت)
     */
    public function findByIdWithAttachments($loanId) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM loan_requests WHERE id = ?
        ");
        $stmt->execute([$loanId]);
        $loan = $stmt->fetch(PDO::FETCH_ASSOC);

    // جلب بيانات المستخدم/العضو المرتبط
  
    
    if ($loan && isset($loan['member_id']) && $loan['member_id']) { 
        
        $stmt2 = $this->pdo->prepare("
            SELECT 
                am.id AS member_id, 
                am.member_number, 
                am.full_name AS member_full_name, 
                am.email AS member_email,
                am.phone_primary AS member_phone         

            FROM approved_members am
            WHERE am.id = ?
        ");
        
        $stmt2->execute([$loan['member_id']]);
        $owner = $stmt2->fetch(PDO::FETCH_ASSOC);
        
        if ($owner) {
            $loan['owner'] = array_merge($owner, [
                'user_full_name' => 'غير متوفر (عضو معتمد)', 
                'user_id' => null
            ]);
        } else {
            $loan['owner'] = [];
        }
    } 
    else if ($loan) {
        $loan['owner'] = []; 
    }
 

        // attachments related to this loan (attachments.related_type = 'loan', related_id = loanId)
        $stmt3 = $this->pdo->prepare("SELECT * FROM attachments WHERE loan_request_id = ?"); 
        
        $stmt3->execute([$loanId]);
        $loan['attachments'] = $stmt3->fetchAll(PDO::FETCH_ASSOC);

        return $loan;
        /*

        $stmt3 = $this->pdo->prepare("SELECT * FROM attachments WHERE related_type = 'loan' AND related_id = ?");
        $stmt3->execute([$loanId]);
        $loan['attachments'] = $stmt3->fetchAll(PDO::FETCH_ASSOC);

        return $loan;
        */
    }

    public function approve($loanId, $adminId, $notes = null) {
        $stmt = $this->pdo->prepare("UPDATE loan_requests SET status = 'approved', reviewed_at = NOW(), admin_id = ?, review_notes = ? WHERE id = ?");
        return $stmt->execute([$adminId, $notes, $loanId]);
    }

    public function reject($loanId, $adminId, $notes = null) {
        $stmt = $this->pdo->prepare("UPDATE loan_requests SET status = 'rejected', reviewed_at = NOW(), admin_id = ?, review_notes = ? WHERE id = ?");
        return $stmt->execute([$adminId, $notes, $loanId]);
    }

    public function requestDocument($loanId, $adminId, $notes = null) {
        $note = "Requested document: " . ($notes ?? '');
        $stmt = $this->pdo->prepare("UPDATE loan_requests SET status = 'under_review', reviewed_at = NOW(), admin_id = ?, review_notes = CONCAT(IFNULL(review_notes,''), :note) WHERE id = ?");
        return $stmt->execute([$adminId, $note, $loanId]);
    }
}
