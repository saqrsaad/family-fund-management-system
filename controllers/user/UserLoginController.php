<?php
// controllers/user/UserLoginController.php
session_start();
require_once __DIR__ . '/../../config/database.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // استقبال وتنظيف المدخلات
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // التحقق من المدخلات
    if (empty($email))  $errors[] = 'البريد الإلكتروني مطلوب.';
    if (empty($password)) $errors[] = 'كلمة المرور مطلوبة.';

    if (empty($errors)) {

        $stmt = $pdo->prepare("SELECT * FROM users WHERE LOWER(email) = LOWER(?)");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        //print_r($user);

        if ($user && strcmp($password, $user['password']) === 0) {
            // نجاح تسجيل الدخول: حفظ بيانات الجلسة
           $_SESSION['user_id'] = $user['id'];
            $_SESSION['email']   = $user['email'];
          // $_SESSION['name']    = $user['full_name'];
            $_SESSION['name']    = $user['full_name'] ?? '';   
    $_SESSION['phone']   = $user['phone'] ?? '';       

            //  لتغيير كلمة المرور
            /*if (!empty($user['must_change_password'])) {
                header("Location: /family_fund/user/change_password.php");
                exit;
            }
            */

            header("Location: /family_fund/user/dashboard_User.php");
            exit;

        } else {
            $errors[] = "البريد الإلكتروني أو كلمة المرور غير صحيحة.";
        }
    }
}

// عرض صفحة تسجيل الدخول
require __DIR__ . '/../../views/users/login_view.php';
