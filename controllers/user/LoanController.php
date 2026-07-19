
<?php
// controllers/user/LoanController.php
session_start();
// تحقق من وجود جلسة المستخدم
if (!isset($_SESSION['user_id'])) {
    header('Location: /family_fund/controllers/user/UserLoginController.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/user/LoanRequest.php';
require_once __DIR__ . '/../../models/user/Attachment.php';
/*
if (!isset($_SESSION['user_id'])) {
    header('Location: /family_fund/views/users/login_view.php'); 
    exit;
}
    */

$loanModel = new LoanRequest($pdo);
$attachModel = new Attachment($pdo);

$action = $_GET['action'] ?? 'list';

if ($action === 'create') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // تنظيف والتحقق الأساسي للمدخلات
        $userId = $_SESSION['user_id'];
        $amount = isset($_POST['amount']) && $_POST['amount'] !== '' ? trim($_POST['amount']) : null;
        $term_months = isset($_POST['term_months']) && $_POST['term_months'] !== '' ? intval($_POST['term_months']) : null;
        $purpose = trim($_POST['purpose'] ?? '');

        $errors = [];

        if (empty($purpose)) {
            $errors[] = 'الغرض من الطلب مطلوب.';
        }

        if (isset($_POST['request_type']) && $_POST['request_type'] === 'loan') {
            if ($amount === null || !is_numeric($amount) || floatval($amount) <= 0) {
                $errors[] = 'المبلغ مطلوب ويجب أن يكون رقمياً أكبر من صفر.';
            }
            if ($term_months === null || $term_months <= 0) {
                $errors[] = 'مدة السداد بالشهور مطلوبة ويجب أن تكون أكبر من صفر.';
            }
        } else {
            if ($amount !== null && (!is_numeric($amount) || floatval($amount) <= 0)) {
                $errors[] = 'إن أدخلت المبلغ يجب أن يكون رقمياً أكبر من صفر.';
            }
        }

        if (!empty($errors)) {
            // عرض النموذج مع الأخطاء
            $flash_errors = $errors;
            require __DIR__ . '/../../views/users/loans_create_view.php';
            exit;
        }

        $data = [
            ':member_id' => $userId,
            ':amount' => $amount,
            ':term_months' => $term_months,
            ':purpose' => $purpose,
            ':request_type' => $_POST['request_type'] ?? 'loan'
        ];
       


        $ok = $loanModel->create($data);
        if ($ok) {
            $loan_id = $pdo->lastInsertId();

            // --- رفع المرفقات ---
            $uploadDirRel = 'uploads/documents/';
            $uploadDirAbs = dirname(__DIR__, 2) . '/' . $uploadDirRel;

            if (!is_dir($uploadDirAbs)) {
                mkdir($uploadDirAbs, 0755, true);
            }

            if (!empty($_FILES['attachments']['name'][0])) {
                foreach ($_FILES['attachments']['tmp_name'] as $idx => $tmp) {
                    if (empty($tmp)) continue;
                    $origName = $_FILES['attachments']['name'][$idx];
                    $ext = pathinfo($origName, PATHINFO_EXTENSION);
                    $safeBase = bin2hex(random_bytes(8));
                    $targetRel = $uploadDirRel . $safeBase . ($ext ? '.' . $ext : '');
                    $targetAbs = $uploadDirAbs . $safeBase . ($ext ? '.' . $ext : '');
                    if (move_uploaded_file($tmp, $targetAbs)) {
                        $attachModel->create([
                            ':user_id' => $userId,
                            ':loan_request_id' => $loan_id,
                            ':file_type' => 'other',
                            ':file_path' => $targetRel
                        ]);
                    }
                }
            }

            header('Location: /family_fund/user/loans.php');
            exit;
        } else {
            $flash_errors = ['حدث خطأ أثناء حفظ الطلب، حاول مرة أخرى.'];
            require __DIR__ . '/../../views/users/loans_create_view.php';
            exit;
        }

    } else {
        // عرض نموذج الإنشاء
        require __DIR__ . '/../../views/users/loans_create_view.php';
    }

} elseif ($action === 'view') {
    $id = intval($_GET['id'] ?? 0);
    $loan = $loanModel->findById($id);
    $attachments = $attachModel->getByLoan($id);
    require __DIR__ . '/../../views/users/loans_view_view.php'; 
    exit;
} else {
    // قائمة الطلبات
    header('Location: /family_fund/user/loans.php');
    exit;
}
 