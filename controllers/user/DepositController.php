<?php
// controllers/user/DepositController.php
require_once __DIR__ . '/../../models/user/DepositModel.php';
require_once __DIR__ . '/../../config/database.php';


class DepositController {
    private $model;

    public function __construct($pdo) {
        $this->model = new DepositModel($pdo);
    }

    public function handleRequest() {
        // التحقق من تسجيل الدخول )
        if (!isset($_SESSION['user_id'])) {
            header("Location:  family_fund/controllers/user/UserLoginController.php");
            exit;
        }
        

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processDeposit();
        } else {
            require __DIR__ . '/../../views/users/deposit_form.php';
        }
    }

    private function processDeposit() {
        $errors = [];
        $userId = $_SESSION['user_id'];

        $data = [
            'payment_type'    => filter_input(INPUT_POST, 'payment_type', FILTER_SANITIZE_STRING),
            'amount'          => filter_input(INPUT_POST, 'amount', FILTER_VALIDATE_FLOAT),
            'method'          => filter_input(INPUT_POST, 'method', FILTER_SANITIZE_STRING),
            'depositor_name'  => filter_input(INPUT_POST, 'depositor_name', FILTER_SANITIZE_STRING),
            'bank_account_no' => filter_input(INPUT_POST, 'bank_account_no', FILTER_SANITIZE_STRING),
            'bank_ref_no'     => filter_input(INPUT_POST, 'bank_ref_no', FILTER_SANITIZE_STRING),
        ];

        //. التحقق من صحة البيانات
        if (!$data['amount'] || $data['amount'] <= 0) $errors[] = "يرجى إدخال مبلغ صحيح.";
        if (empty($data['depositor_name'])) $errors[] = "اسم المودع مطلوب.";
        if (empty($data['bank_ref_no'])) $errors[] = "الرقم المرجعي مطلوب.";

        // . معالجة الملف
        $uploadResult = $this->handleFileUpload($_FILES['receipt_attachment']);
        if (!$uploadResult['success']) {
            $errors[] = $uploadResult['message'];
        }

        // .  عرض النموذج مع الأخطاء
        if (!empty($errors)) {
            require __DIR__ . '/../../views/users/deposit_form.php';
            return;
        }

        // . الحفظ في قاعدة البيانات
        try {
            $paymentId = $this->model->createDeposit($userId, $data, $uploadResult['filePath']);
            
          
$transactionId = $paymentId;
    require __DIR__ . '/../../views/users/deposit_success.php';
    exit;

          
        } catch (Exception $e) {
            $errors[] = "حدث خطأ في قاعدة البيانات: " . $e->getMessage();
            require __DIR__ . '/../../views/users/deposit_form.php';
        }
    }

    // دالة مساعدة لرفع الملفات
    private function handleFileUpload($file) {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => "يرجى إرفاق صورة الإيصال."];
        }

        $allowedExts = ['jpg', 'jpeg', 'png', 'pdf'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExts)) {
            return ['success' => false, 'message' => "نوع الملف غير مدعوم (فقط صور أو PDF)."];
        }

        // تحديد مسار الرفر د)
        $uploadDir = __DIR__ . '/../uploads/receipts/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $fileName = uniqid('rec_', true) . '.' . $ext;
        $destPath = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $destPath)) {
            // نرجع المسار النسبي لحفظه في قاعدة البيانات  ز
            return ['success' => true, 'filePath' => 'uploads/receipts/' . $fileName];
        }

        return ['success' => false, 'message' => "فشل في رفع الملف للسيرفر."];
    }
}

