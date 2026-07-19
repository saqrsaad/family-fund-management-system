<?php
// controllers/user/UserController.php
session_start();

//  التحقق من وجود جلسة المستخدم
if (!isset($_SESSION['user_id'])) {
    header('Location: /family_fund/controllers/user/UserLoginController.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/User.php';
require_once __DIR__ . '/../../models/Attachment.php';

//  إنشاء كائنات النماذج
$userModel   = new User($pdo);
$attachModel = new Attachment($pdo);

//  جلب بيانات المستخدم من قاعدة البيانات
$user = $userModel->findById($_SESSION['user_id']);

if (!$user) {
    // إذا لم يُعثر على المستخدم، إعادة التوجيه لتسجيل الدخول
    header('Location: /family_fund/controllers/user/UserLoginController.php');
    exit;
}

//  معالجة تحديث البيانات عند الضغط على زر الحفظ
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? $user['full_name']);
    $email     = trim($_POST['email'] ?? $user['email']);
    $phone     = trim($_POST['phone'] ?? $user['phone']);
    $password  = $_POST['password'] ?? '';

    $updateData = [
        'full_name' => $full_name,
        'email'     => $email,
        'phone'     => $phone
    ];

    if (!empty($password)) {
        $updateData['password'] = $password;
    }

    // تحديث البيانات في قاعدة البيانات
    $ok = $userModel->updateProfile($_SESSION['user_id'], $updateData);

    // تحديث بيانات الجلسة لتظهر مباشرة بعد التعديل
    $_SESSION['name']  = $updateData['full_name'];
    $_SESSION['email'] = $updateData['email'];
    $_SESSION['phone'] = $updateData['phone'];

    // رفع صورة الهوية
    if (!empty($_FILES['id_card']['tmp_name'])) {
        $tmp = $_FILES['id_card']['tmp_name'];
        $ext = pathinfo($_FILES['id_card']['name'], PATHINFO_EXTENSION);
        $targetRel = 'uploads/id_cards/' . uniqid() . '.' . $ext;
        move_uploaded_file($tmp, __DIR__ . '/../' . $targetRel);

        $attachModel->create([
            ':user_id'        => $_SESSION['user_id'],
            ':loan_request_id'=> null,
            ':file_type'      => 'id_card',
            ':file_path'      => $targetRel
        ]);
    }

    $message = $ok ? "تم حفظ التعديلات بنجاح" : "حدث خطأ أثناء الحفظ";

    // إعادة جلب البيانات بعد التحديث
    $user = $userModel->findById($_SESSION['user_id']);
}

require __DIR__ . '/../../views/users/profile_view.php';
?>
