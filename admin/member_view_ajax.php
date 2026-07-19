<?php
//family_fund/admin/member_view_ajax.php
require_once __DIR__ . '/../config/database.php';

$id = $_GET['id'] ?? 0;

try {
    $stmt = $pdo->prepare("SELECT * FROM v_approved_members WHERE member_id = :id");
    $stmt->execute(['id' => $id]);
    $m = $stmt->fetch();
} catch (PDOException $e) {
    echo "<p class='text-red-500 text-center'>خطأ في قاعدة البيانات: " . htmlspecialchars($e->getMessage()) . "</p>";
    return;
}

if (!$m) {
    echo "<p class='text-red-500 text-center'>لم يتم العثور على العضو.</p>";
    return;
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="/family_fund/src/styles/theme.css">

<div class="space-y-6">
    <!-- معلومات العضو -->
    <section class="bg-white rounded-2xl border border-purple-100 p-5">
        <h2 class="text-lg font-black text-gray-800 mb-4 flex items-center gap-2">
            <span class="w-8 h-8 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center">
                <i class="fas fa-user"></i>
            </span>
            تفاصيل العضو
        </h2>
        <div class="grid grid-cols-1 gap-3 text-gray-700">
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="font-bold">الاسم:</span>
                <span><?= htmlspecialchars($m['full_name']) ?></span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="font-bold">رقم العضوية:</span>
                <span class="font-mono text-purple-600"><?= htmlspecialchars($m['member_code']) ?></span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="font-bold">البريد:</span>
                <span><?= htmlspecialchars($m['email']) ?></span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="font-bold">رقم الهوية:</span>
                <span><?= htmlspecialchars($m['national_id']) ?></span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="font-bold">الهاتف:</span>
                <span><?= htmlspecialchars($m['phone_primary']) ?></span>
            </div>
            <div class="flex justify-between py-2">
                <span class="font-bold">حالة العضوية:</span>
                <span class="badge badge-approved"><?= htmlspecialchars($m['application_status'] ?? 'غير معروف') ?></span>
            </div>
        </div>
    </section>

    <!-- إجراءات العضوية بأزرار موحّدة -->
    <section class="bg-white rounded-2xl border border-purple-100 p-5">
        <h2 class="text-lg font-black text-gray-800 mb-4 flex items-center gap-2">
            <span class="w-8 h-8 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center">
                <i class="fas fa-cogs"></i>
            </span>
            إجراءات العضوية
        </h2>
        <div class="space-y-3">
            <!-- تفعيل (Elevated – بنفسجي) -->
            <form method="POST" action="#">
                <input type="hidden" name="member_id" value="<?= htmlspecialchars($m['member_id']) ?>">
                <button type="submit" class="btn btn-primary w-full py-3 text-base">
                    <i class="fas fa-check-circle ml-2"></i> تفعيل العضو
                </button>
            </form>

            <!-- تعليق (Outlined – بنفسجي) -->
            <form method="POST" action="#">
                <input type="hidden" name="member_id" value="<?= htmlspecialchars($m['member_id']) ?>">
                <button type="submit" class="btn btn-outline w-full py-3 text-base">
                    <i class="fas fa-pause-circle ml-2"></i> تعليق العضو
                </button>
            </form>

            <!-- حذف (Danger – أحمر) -->
            <form method="POST" action="#" onsubmit="return confirm('هل تريد حذف هذا العضو نهائيًا؟')">
                <input type="hidden" name="member_id" value="<?= htmlspecialchars($m['member_id']) ?>">
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-2xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5 text-base flex items-center justify-center gap-2">
                    <i class="fas fa-trash-alt ml-2"></i> حذف العضو
                </button>
            </form>
        </div>
    </section>
</div>