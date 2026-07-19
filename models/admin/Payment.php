
<?php
// models/admin/Payment.php
require_once __DIR__ . "/../../core/log.php";
class Payment {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // جلب جميع المدفوعات مع الفلترة والبحث
    public function getAll($type = null, $status = null, $keyword = null) {

        try {
            $sql = "SELECT * FROM payments_view WHERE 1=1"; 
            $params = [];

            if (!empty($type)) {
                $sql .= " AND payment_type = ?";
                $params[] = $type;
            }

            if (!empty($status)) {
                $sql .= " AND status = ?";
                $params[] = $status;
            }

            if (!empty($keyword)) {
                $sql .= " AND (
                    user_name LIKE ? OR 
                    depositor_name LIKE ? OR 
                    bank_ref_no LIKE ? OR 
                    member_id LIKE ?
                )";

                $term = "%$keyword%";
                $params[] = $term;
                $params[] = $term;
                $params[] = $term;
                $params[] = $term;
            }

            $sql .= " ORDER BY created_at DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            Log::error("Payment::getAll SQL Error: " . $e->getMessage());
            return []; // تجنب توقف المشروع
        }
    }

    // جلب عملية دفع واحدة بالتفصيل
    public function findById($id) {

        try {

            $stmt = $this->pdo->prepare("
                SELECT 
                    p.*, 
                    u.full_name AS user_name, 
                    u.member_id AS membership_number, 
                    a.file_path AS attachment
                FROM payments p
                LEFT JOIN users u ON p.user_id = u.id
                LEFT JOIN attachments a ON p.receipt_attachment_id = a.id
                WHERE p.id = ?
            ");

            $stmt->execute([$id]);
            $payment = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$payment) {
                return null;
            }

            return $payment;

        } catch (PDOException $e) {
            Log::error("Payment::findById Error: " . $e->getMessage());
            return null;
        }
    }

    // تحديث الحالة والملاحظات
    public function updateStatus($id, $status, $notes = null) {

        try {
            $stmt = $this->pdo->prepare("
                UPDATE payments SET status = ?, notes = ? WHERE id = ?
            ");

            return $stmt->execute([$status, $notes, $id]);

        } catch (PDOException $e) {
            Log::error("Payment::updateStatus Error: " . $e->getMessage());
            return false;
        }
    }
}
