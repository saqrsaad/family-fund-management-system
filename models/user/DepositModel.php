<?php
//models/user/DepositModel.php
class DepositModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function createDeposit($userId, $data, $filePath) {
        try {
            $this->pdo->beginTransaction();

            $stmtAtt = $this->pdo->prepare(
                "INSERT INTO attachments (file_path, user_id) VALUES (?, ?)"
            );
            $stmtAtt->execute([$filePath, $userId]);

            //$stmtAtt->execute([$filePath, $userId]);
            $attachmentId = $this->pdo->lastInsertId();

            $sql = "INSERT INTO payments (
                user_id, 
                depositor_name, 
                bank_ref_no, 
                bank_account_no, 
                amount, 
                payment_type, 
                method, 
                receipt_attachment_id, 
                status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')";

            $stmtPay = $this->pdo->prepare($sql);
            $stmtPay->execute([
                $userId,
                $data['depositor_name'],
                $data['bank_ref_no'],
                $data['bank_account_no'],
                $data['amount'],
                $data['payment_type'],
                $data['method'],
                $attachmentId
            ]);

            $paymentId = $this->pdo->lastInsertId();

            // . حفظ التغييرات
            $this->pdo->commit();
            return $paymentId;

        } catch (Exception $e) {
            // التراجع في حال حدوث خطأ
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
