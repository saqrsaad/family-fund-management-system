<?php
// يعتمد على المتغير $list (يُمرر من المتحكم)
$pageTitle = "طلبات التمويل";
include '../src/components/header.php';
?>

<div class="flex flex-col min-h-[80vh]">
    <div class="flex-1 container mx-auto px-4 py-8 max-w-full lg:max-w-6xl">
        
        <!-- صف العنوان وزر العودة وطلب جديد -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-8 gap-4">
            <h1 class="text-3xl md:text-4xl font-black text-purple-600">
                <i class="fas fa-file-invoice-dollar ml-2"></i> طلبات التمويل
            </h1>
            <div class="flex items-center gap-3 w-full sm:w-auto">
                <a href="javascript:history.back()" class="btn btn-outline btn-sm flex items-center gap-2">
                    <i class="fas fa-arrow-right"></i>
                    <span>العودة</span>
                </a>
                <a href="/family_fund/controllers/LoanController.php?action=create" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus ml-1"></i> طلب جديد
                </a>
            </div>
        </div>

        <?php if(empty($list)): ?>
            <!-- حالة عدم وجود طلبات (تملأ المساحة) -->
            <div class="flex-1 flex items-center justify-center py-20">
                <div class="text-center max-w-md">
                    <div class="w-28 h-28 bg-purple-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-file-invoice text-purple-300 text-5xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">لا توجد طلبات بعد</h3>
                    <p class="text-gray-500 text-lg mb-8">لم يتم تقديم أي طلب تمويل حتى الآن.</p>
                    <a href="/family_fund/controllers/LoanController.php?action=create" class="btn btn-primary px-8 py-4 text-lg">
                        <i class="fas fa-plus ml-2"></i> تقديم أول طلب
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- قائمة الطلبات -->
            <div class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 overflow-hidden">
                <div class="p-6 md:p-8 border-b border-gray-200">
                    <h2 class="text-xl font-black text-gray-800 flex items-center gap-3">
                        <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-list"></i>
                        </span>
                        قائمة الطلبات
                    </h2>
                </div>
                <!-- عرض كامل مع جدول بعرض 100% -->
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b-2 border-gray-200">
                                <th class="p-4 text-right font-bold text-gray-700 text-base">الغرض من الطلب</th>
                                <th class="p-4 text-right font-bold text-gray-700 text-base">المبلغ</th>
                                <th class="p-4 text-right font-bold text-gray-700 text-base">الحالة</th>
                                <th class="p-4 text-center font-bold text-gray-700 text-base">تفاصيل</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach($list as $r): ?>
                                <tr class="hover:bg-purple-50 transition">
                                    <td class="p-4">
                                        <div class="font-bold text-gray-800"><?= htmlspecialchars($r['purpose']) ?></div>
                                    </td>
                                    <td class="p-4 text-gray-700 font-medium">
                                        <?= number_format($r['amount'], 2) ?> ر.س
                                    </td>
                                    <td class="p-4">
                                        <?php
                                        $status = $r['status'] ?? 'pending';
                                        $badgeClass = 'badge-pending';
                                        $statusText = 'قيد المراجعة';
                                        if ($status === 'approved' || $status === 'مقبول') {
                                            $badgeClass = 'badge-approved';
                                            $statusText = 'مقبول';
                                        } elseif ($status === 'rejected' || $status === 'مرفوض') {
                                            $badgeClass = 'badge-rejected';
                                            $statusText = 'مرفوض';
                                        }
                                        ?>
                                        <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($r['status'] ?? $statusText) ?></span>
                                    </td>
                                    <td class="p-4 text-center">
                                        <a href="/family_fund/controllers/LoanController.php?action=view&id=<?= $r['id'] ?>" 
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

            <!-- ملخص سريع -->
            <div class="mt-6 bg-purple-50 rounded-2xl border border-purple-200 p-5 text-center text-base text-purple-700">
                <i class="fas fa-info-circle ml-2"></i>
                إجمالي الطلبات: <span class="font-bold text-purple-800"><?= count($list) ?></span> طلب
            </div>
        <?php endif; ?>

    </div>
</div>

<?php include '../src/components/footer.php'; ?>