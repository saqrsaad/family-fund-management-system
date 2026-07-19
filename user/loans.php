<?php
// user/loans.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /family_fund/user/login.php");
    exit;
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/user/LoanRequest.php';

$loanModel = new LoanRequest($pdo);
$loans = $loanModel->listByUser($_SESSION['user_id']);

$pageTitle = "طلبات التمويل";
include '../src/components/header.php';
?>

<!-- الحاوية الرئيسية: تملأ الشاشة عمودياً -->
<div class="flex flex-col min-h-[80vh]">
    <div class="flex-1 container mx-auto px-4 py-8 max-w-full lg:max-w-6xl">
        
        <!-- صف العنوان وزر العودة -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-8 gap-4">
            <h1 class="text-3xl md:text-4xl font-black text-purple-600">
                <i class="fas fa-hand-holding-usd ml-2"></i> طلبات التمويل
            </h1>
            <div class="flex items-center gap-3 w-full sm:w-auto">
                <a href="/family_fund/user/dashboard_User.php" class="btn btn-outline btn-sm flex items-center gap-2">
                    <i class="fas fa-arrow-right"></i>
                    <span>العودة</span>
                </a>
                <a href="/family_fund/controllers/user/LoanController.php?action=create" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus ml-1"></i> طلب جديد
                </a>
            </div>
        </div>

        <?php if (empty($loans)) : ?>
            <!-- رسالة عدم وجود طلبات تملأ المساحة المتبقية -->
            <div class="flex-1 flex items-center justify-center">
                <div class="text-center max-w-md mx-auto py-16">
                    <div class="w-28 h-28 bg-purple-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-file-invoice text-purple-300 text-5xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">لا توجد طلبات مسجلة</h3>
                    <p class="text-gray-500 text-lg mb-8">لم تقم بتقديم أي طلب تمويل حتى الآن.</p>
                    <a href="/family_fund/controllers/user/LoanController.php?action=create" class="btn btn-primary px-8 py-4 text-lg">
                        <i class="fas fa-plus ml-2"></i> تقديم أول طلب
                    </a>
                </div>
            </div>
        <?php else : ?>
            <!-- جدول الطلبات بعرض كامل -->
            <div class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 overflow-hidden">
                <div class="p-6 md:p-8 border-b border-gray-200">
                    <h2 class="text-xl font-black text-gray-800 flex items-center gap-3">
                        <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-list"></i>
                        </span>
                        قائمة الطلبات
                    </h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b-2 border-gray-200">
                                <th class="p-4 text-right font-bold text-gray-700 text-base">رقم الطلب</th>
                                <th class="p-4 text-right font-bold text-gray-700 text-base">المبلغ</th>
                                <th class="p-4 text-right font-bold text-gray-700 text-base">المدة</th>
                                <th class="p-4 text-right font-bold text-gray-700 text-base">نوع الطلب</th>
                                <th class="p-4 text-right font-bold text-gray-700 text-base">الحالة</th>
                                <th class="p-4 text-center font-bold text-gray-700 text-base">تفاصيل</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($loans as $loan): ?>
                                <tr class="hover:bg-purple-50 transition">
                                    <td class="p-4 text-gray-800 font-bold">#<?= htmlspecialchars($loan['id']) ?></td>
                                    <td class="p-4 text-gray-700"><?= htmlspecialchars($loan['amount'] ?? '-') ?> ر.س</td>
                                    <td class="p-4 text-gray-700"><?= htmlspecialchars($loan['term_months'] ?? '-') ?> شهر</td>
                                    <td class="p-4">
                                        <?php if (($loan['request_type'] ?? '') === 'grant'): ?>
                                            <span class="badge badge-info">منحة</span>
                                        <?php else: ?>
                                            <span class="badge badge-pending">قرض</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4">
                                        <?php
                                        $status = $loan['status'] ?? 'pending';
                                        $badgeClass = 'badge-pending';
                                        $statusText = 'قيد المراجعة';
                                        if ($status === 'approved') {
                                            $badgeClass = 'badge-approved';
                                            $statusText = 'مقبول';
                                        } elseif ($status === 'rejected') {
                                            $badgeClass = 'badge-rejected';
                                            $statusText = 'مرفوض';
                                        }
                                        ?>
                                        <span class="badge <?= $badgeClass ?>"><?= $statusText ?></span>
                                    </td>
                                    <td class="p-4 text-center">
                                        <a href="/family_fund/controllers/user/LoanController.php?action=view&id=<?= $loan['id'] ?>" 
                                           class="btn btn-outline btn-sm">
                                            <i class="fas fa-eye ml-1"></i> عرض
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ملخص سريع بعرض كامل -->
            <div class="mt-6 bg-purple-50 rounded-2xl border border-purple-200 p-5 text-center text-base text-purple-700">
                <i class="fas fa-info-circle ml-2"></i>
                إجمالي الطلبات: <span class="font-bold text-purple-800"><?= count($loans) ?></span> طلب
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include '../src/components/footer.php'; ?>