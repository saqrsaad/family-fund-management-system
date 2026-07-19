<?php
// controllers/PaymentController.php
session_start();
// تحقق من وجود جلسة المستخدم
if (!isset($_SESSION['user_id'])) {
    header('Location: /family_fund/controllers/user/UserLoginController.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/user/Payment.php';
require_once __DIR__ . '/../models/user/Attachment.php';

$paymentModel = new Payment($pdo);
$attachModel = new Attachment($pdo);

$action = $_GET['action'] ?? 'history';

if ($action === 'upload') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // التحقق من حجم/نوع الملف قبل الرفع
        $tmp = $_FILES['receipt']['tmp_name'];
        $ext = pathinfo($_FILES['receipt']['name'], PATHINFO_EXTENSION);
        $targetRel = 'uploads/documents/' . uniqid() . '.' . $ext;
        move_uploaded_file($tmp, __DIR__ . '/../' . $targetRel);

        // create attachment
        $attachModel->create([
            ':user_id'=>$_SESSION['user_id'],
            ':loan_request_id'=>null,
            ':file_type'=>'bank_receipt',
            ':file_path'=>$targetRel
        ]);
        $receipt_id = $pdo->lastInsertId();

        // create payment
        $paymentModel->create([
            ':user_id'=>$_SESSION['user_id'],
            ':amount'=>$_POST['amount'],
            ':payment_type'=>$_POST['payment_type'],
            ':method'=>$_POST['method'],
            ':receipt_attachment_id'=>$receipt_id
        ]);

        header('Location: /family_fund/user/payments.php');
        exit;
    } else {
        require __DIR__ . '/../views/users/payments_upload_view.php';
    }
} else {
    // history
    $stmt = $pdo->prepare("SELECT * FROM payments WHERE user_id=:uid ORDER BY created_at DESC");
    $stmt->execute([':uid'=>$_SESSION['user_id']]);
    $payments = $stmt->fetchAll();
    require __DIR__ . '/../views/users/payments_history_view.php';
}
?>