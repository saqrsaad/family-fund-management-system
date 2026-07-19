<?php
// admin/actions/activate_member.php
// معالج تعليق العضو - يجب أن يستقبل طلب POST
// يجب تعديل مسار قاعدة البيانات ليتناسب مع موقع هذا الملف
require_once __DIR__ . '/../../config/database.php'; 

// التحقق من أن طريقة الطلب هي POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed. This action requires a POST request.');
}

// 1. استلام وتطهير معرّف العضو من بيانات POST
// استخدام filter_input هو أفضل ممارسة أمنية
$member_id = filter_input(INPUT_POST, 'member_id', FILTER_VALIDATE_INT);

if (!$member_id) {
    // إظهار خطأ إذا كان المعرّف غير صالح
    header('Location: /family_fund/admin/members.php?error=invalid_id');
    exit();
}

try {
    // 2. تحديث حالة العضو في قاعدة البيانات إلى 'suspended'
    //'approved', 'pending', 'rejected'
    $stmt = $pdo->prepare("
        UPDATE members SET status = 'rejected' WHERE member_id = :id
    ");
    $stmt->execute(['id' => $member_id]);

    // 3. التحقق من نجاح العملية
    if ($stmt->rowCount() > 0) {
        // توجيه المستخدم إلى صفحة التأكيد أو صفحة تفاصيل العضو مع رسالة نجاح
        header('Location: /family_fund/admin/member_details.php?id=' . $member_id . '&status=suspended_success');
        exit();
    } else {
        // لم يتم العثور على العضو أو لم يتم تغيير الحالة
        header('Location: /family_fund/admin/member_details.php?id=' . $member_id . '&error=no_change_needed');
        exit();
    }

} catch (PDOException $e) {
    // تسجيل الخطأ وعرض رسالة للمستخدم
    error_log("Database Er-ror (Suspend): " . $e->getMessage());
    header('Location: /family_fund/admin/error.php?message=db_error_suspend');
    exit();
}
?>