<?php
// admin/action.php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Application.php';
require_once __DIR__ . '/../models/Notification.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: /family_fund/admin/login.php");
    exit();
}

$action = $_POST['action'] ?? null;
$appId = $_POST['application_id'] ?? null;
$notes = $_POST['notes'] ?? '';

$appModel = new ApplicationModel($pdo);
$notif = new Notification($pdo);

if (!$action || !$appId) {
    header("Location: /family_fund/admin/dashboard.php");
    exit();
}

// جلب بيانات الطلب
$app = $appModel->findById($appId);
if (!$app) {
    $_SESSION['flash'] = "خطأ: الطلب غير موجود.";
    header("Location: /family_fund/admin/dashboard.php");
    exit();
}

// جلب بيانات العضو من جدول members
$stmtMember = $pdo->prepare("SELECT * FROM members WHERE id = ?");
$stmtMember->execute([$app['member_id']]);
$memberData = $stmtMember->fetch(PDO::FETCH_ASSOC);

if (!$memberData) {
    $_SESSION['flash'] = "خطأ: بيانات العضو غير موجودة.";
    header("Location: /family_fund/admin/dashboard.php");
    exit();
}

if ($action === 'approve') {
    // تحديث حالة الطلب
    $appModel->updateStatus($appId, 'approved', $_SESSION['admin_id'], $notes);

    // توليد رقم عضوية فريد
    $birth = str_replace('-', '', $memberData['birth_date']);
    $last4 = substr($memberData['national_id'], -4);
    $count = $pdo->query("SELECT COUNT(*) AS total FROM approved_members")->fetch()['total'] + 1;
    $member_number = $birth . $last4 . str_pad($count, 2, '0', STR_PAD_LEFT);

    // توليد كلمة مرور عشوائية للمستخدم
    $plainPassword = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 10);
    $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

    // إضافة العضو إلى جدول approved_members
    $sqlApproved = "INSERT INTO approved_members (
        member_number, full_name, birth_date, national, national_id,
        marital_status, street, city, postal_code, country,
        phone_primary, phone_secondary, email,
        education_level, employment_status, monthly_income,
        id_file, other_files,temp_password
    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
    
    $stmtApproved = $pdo->prepare($sqlApproved);
    $stmtApproved->execute([
        $member_number,
        $memberData['full_name'],
        $memberData['birth_date'],
        $memberData['national'],
        $memberData['national_id'],
        $memberData['marital_status'],
        $memberData['street'],
        $memberData['city'],
        $memberData['postal_code'],
        $memberData['country'],
        $memberData['phone_primary'],
        $memberData['phone_secondary'],
        $memberData['email'],
        $memberData['education_level'],
        $memberData['employment_status'],
        $memberData['monthly_income'],
        $memberData['id_file'],
        $memberData['other_files'],
        $plainPassword


    ]);

    // إنشاء حساب المستخدم في جدول users
    $stmtUser = $pdo->prepare("INSERT INTO users (member_id, full_name,email, phone, password, must_change_password) VALUES (?, ?,?,?, ?, 1)");
    $stmtUser->execute([$member_number,$memberData['full_name'], $memberData['email'],$memberData['phone_primary'], $plainPassword]);

    // إشعار العضو بالموافقة
    $notif->create(
        $app['member_id'],
        'تمت الموافقة على طلبك',
        'تمت الموافقة على طلبك رقم #' . $appId . '. يمكنك تسجيل الدخول باستخدام البريد وكلمة المرور المرسلة.',
        '/family_fund/views/users/login_view.php'
    );


// حفظ كلمة المرور المؤقتة في الجلسة لعرضها في صفحة متابعة الطلب
$_SESSION['temp_password'] = $plainPassword;

// إعادة التوجيه لصفحة متابعة الطلب للمستخدم
//header("Location: /family_fund/user/track_request.php?id=" . $appId);
//exit();

    $_SESSION['flash'] = "تمت الموافقة وإشعار المستخدم.";

} elseif ($action === 'reject') {
    // رفض الطلب
    $appModel->updateStatus($appId, 'rejected', $_SESSION['admin_id'], $notes);
    
    $notif->create(
        $app['member_id'],
        'تم رفض طلبك',
        'تم رفض طلبك رقم #' . $appId . '. الملاحظات: ' . $notes,
        '/contact.php'
    );

    $_SESSION['flash'] = "تم رفض الطلب وإشعار المستخدم.";
}

// إعادة التوجيه لصفحة عرض الطلب
header("Location: /family_fund/admin/application.php?id=" . $appId);
exit();
?>
