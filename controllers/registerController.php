<?php
// /controllers/registerController.php
session_start();
require_once __DIR__ . '/../models/MemberModel.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $member = new MemberModel($pdo); 
    $uploadDir = __DIR__ . '/../uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    // --- حفظ ملف الهوية ---
    $idFilePath = null;
    if (!empty($_FILES['id_file']['name'])) {
        $fileName = time() . '_' . basename($_FILES['id_file']['name']);
        $targetPath = $uploadDir . 'id_cards/';
        if (!is_dir($targetPath)) mkdir($targetPath, 0777, true);

        $fullPath = $targetPath . $fileName;
        if (move_uploaded_file($_FILES['id_file']['tmp_name'], $fullPath)) {
            $idFilePath = 'uploads/id_cards/' . $fileName;
        }
    }

    // --- حفظ الملفات المتعددة ---
    $otherFiles = [];
    if (!empty($_FILES['other_files']['name'][0])) {
        $targetPath = $uploadDir . 'documents/';
        if (!is_dir($targetPath)) mkdir($targetPath, 0777, true);

        foreach ($_FILES['other_files']['name'] as $index => $name) {
            $fileName = time() . '_' . basename($name);
            $destination = $targetPath . $fileName;

            if (move_uploaded_file($_FILES['other_files']['tmp_name'][$index], $destination)) {
                $otherFiles[] = 'uploads/documents/' . $fileName;
            }
        }
    }

    $data = [
        'full_name'            => $_POST['full_name'] ?? '',
        'birth_date'           => $_POST['birth_date'] ?? '',
        'national'             => $_POST['national'] ?? '',
        'national_id'          => $_POST['national_id'] ?? '',
        'marital_status'       => $_POST['marital_status'] ?? '',
        'street'               => $_POST['street'] ?? '',
        'city'                 => $_POST['city'] ?? '',
        'postal_code'          => $_POST['postal_code'] ?? '',
        'country'              => $_POST['country'] ?? '',
        'phone_primary'        => $_POST['phone_primary'] ?? '',
        'phone_secondary'      => $_POST['phone_secondary'] ?? '',
        'email'                => $_POST['email'] ?? '',
        'education_level'      => $_POST['education_level'] ?? '',
        'employment_status'    => $_POST['employment_status'] ?? '',
        'employer_name'        => $_POST['employer_name'] ?? '',
        'monthly_income'       => $_POST['monthly_income'] ?? '',
        'declaration_accepted' => isset($_POST['declaration_accepted']) ? 1 : 0,
        // ملفات
        'id_file'              => $idFilePath,
        'other_files'          => json_encode($otherFiles)
    ];

    // إضافة العضو أولاً
    if ($member->addMember($data)) {
        // الحصول على ID العضو الجديد
        $memberId = $pdo->lastInsertId();

        // إنشاء سجل جديد في جدول membership_applications
        $stmt = $pdo->prepare("
            INSERT INTO membership_applications (member_id, application_status)
            VALUES (:member_id, 'pending')
        ");
        $stmt->execute([':member_id' => $memberId]);

        // الحصول على ID الطلب الجديد
        $applicationId = $pdo->lastInsertId();

        // حفظ البيانات في الجلسة لصفحة النجاح
        $_SESSION['last_application'] = $data;
        $_SESSION['application_id'] = $applicationId; 
        $_SESSION['message'] = "تم إرسال الطلب بنجاح!";

        header("Location: ../controllers/successController.php");
        exit();
    }

}
?>
