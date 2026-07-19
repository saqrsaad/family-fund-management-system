<?php
// يعتمد على المتغيرات $loan و $attachments (تُمرر من المتحكم)
$pageTitle = "عرض طلب #" . htmlspecialchars($loan['id'] ?? '');
include '../../src/components/header.php';
?>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        
        <!-- صف العنوان وزر العودة (موحد) -->
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl md:text-4xl font-black text-purple-600">
                <i class="fas fa-file-invoice ml-2"></i> طلب #<?= htmlspecialchars($loan['id']) ?>
            </h1>
            <a href="/family_fund/user/loans.php" class="btn btn-outline btn-sm flex items-center gap-2">
                <i class="fas fa-arrow-right"></i>
                <span>العودة للقائمة</span>
            </a>
        </div>

        <div class="space-y-8">
            <!-- المجموعة الأولى: معلومات الطلب الأساسية -->
            <section class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-info-circle"></i>
                    </span>
                    معلومات الطلب
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex justify-between py-3 border-b border-gray-100">
                        <span class="font-bold text-gray-700">تاريخ التقديم:</span>
                        <span class="text-gray-900"><?= htmlspecialchars($loan['submitted_at'] ?? '-') ?></span>
                    </div>
                    <div class="flex justify-between py-3 border-b border-gray-100">
                        <span class="font-bold text-gray-700">المبلغ:</span>
                        <span class="text-gray-900 font-bold"><?= number_format($loan['amount'], 2) ?> ريال</span>
                    </div>
                    <div class="flex justify-between py-3 border-b border-gray-100">
                        <span class="font-bold text-gray-700">الحالة:</span>
                        <span>
                            <?php
                            $status = $loan['status'] ?? 'pending';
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
                            <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($loan['status'] ?? $statusText) ?></span>
                        </span>
                    </div>
                    <?php if (!empty($loan['term_months'])): ?>
                    <div class="flex justify-between py-3 border-b border-gray-100">
                        <span class="font-bold text-gray-700">مدة السداد:</span>
                        <span class="text-gray-900"><?= htmlspecialchars($loan['term_months']) ?> شهر</span>
                    </div>
                    <?php endif; ?>
                </div>
            </section>

            <!-- المجموعة الثانية: ملاحظات المراجعة -->
            <section class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-clipboard-check"></i>
                    </span>
                    ملاحظات المراجعة
                </h2>
                <div class="bg-gray-50 border border-gray-200 rounded-2xl p-5 min-h-[100px]">
                    <?php if (!empty($loan['review_notes'])): ?>
                        <p class="text-gray-800 leading-relaxed"><?= nl2br(htmlspecialchars($loan['review_notes'])) ?></p>
                    <?php else: ?>
                        <p class="text-gray-500 italic">لا توجد ملاحظات حتى الآن.</p>
                    <?php endif; ?>
                </div>
            </section>

            <!-- المجموعة الثالثة: المرفقات -->
            <?php if (!empty($attachments)): ?>
            <section class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-paperclip"></i>
                    </span>
                    المرفقات
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php foreach ($attachments as $a): ?>
                        <a href="/family_fund/<?= htmlspecialchars($a['file_path']) ?>" target="_blank" 
                           class="card border border-purple-100 p-4 rounded-2xl hover:bg-purple-50 transition flex items-center gap-3">
                            <div class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-file"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="font-medium text-gray-800 truncate"><?= basename($a['file_path']) ?></p>
                                <p class="text-xs text-gray-500">اضغط للتحميل</p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>

            <!-- المجموعة الرابعة: إجراءات -->
            <section class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2">
                <a href="/family_fund/user/loans.php" class="btn btn-outline px-6 py-3 text-base">
                    <i class="fas fa-list ml-2"></i> جميع الطلبات
                </a>
                <a href="/family_fund/controllers/LoanController.php?action=create" class="btn btn-primary px-6 py-3 text-base">
                    <i class="fas fa-plus ml-2"></i> طلب جديد
                </a>
            </section>
        </div>

    </div>
</div>

<?php include '../../src/components/footer.php'; ?>