<?php
// admin/actions/activate_member.php
// معالج حذف العضو - يجب أن يستقبل طلب POST
// يجب تعديل مسار قاعدة البيانات ليتناسب مع موقع هذا الملف
require_once __DIR__ . '/../../config/database.php'; 

// التحقق من أن طريقة الطلب هي POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed. This action requires a POST request.');
}

// 1. استلام وتطهير معرّف العضو من بيانات POST
$member_id = filter_input(INPUT_POST, 'member_id', FILTER_VALIDATE_INT);

if (!$member_id) {
    // إظهار خطأ إذا كان المعرّف غير صالح
    header('Location: /family_fund/admin/members.php?error=invalid_id');
    exit();
}

try {
    // 2. حذف العضو من قاعدة البيانات
    $stmt = $pdo->prepare("
        DELETE FROM members WHERE member_id = :id
    ");
    $stmt->execute(['id' => $member_id]);

    // 3. التحقق من نجاح العملية
    if ($stmt->rowCount() > 0) {
        // توجيه المستخدم إلى صفحة قائمة الأعضاء بعد الحذف مع رسالة نجاح
        header('Location: /family_fund/admin/members.php?status=deleted_success');
        exit();
    } else {
        // لم يتم العثور على العضو
        header('Location: /family_fund/admin/members.php?error=not_found_to_delete');
        exit();
    }

} catch (PDOException $e) {
    // تسجيل الخطأ وعرض رسالة للمستخدم
    error_log("Database Error (Delete): " . $e->getMessage());
    header('Location: /family_fund/admin/error.php?message=db_error_delete');
    exit();
}
?>