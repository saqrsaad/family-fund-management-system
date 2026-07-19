<?php
$pageTitle = "تم الإرسال بنجاح";
include '../src/components/header.php';
?>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-2xl mx-auto space-y-8">
        
        <!-- المجموعة الأولى: تأكيد النجاح -->
        <section class="bg-white rounded-2xl shadow-sm border border-purple-100 p-8 md:p-10 text-center">
            <!-- أيقونة النجاح -->
            <div class="w-24 h-24 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-check-circle text-green-600 text-5xl"></i>
            </div>

            <h1 class="text-3xl md:text-4xl font-black text-gray-800 mb-3">تم استلام طلبك بنجاح!</h1>
            <p class="text-gray-500 text-lg">سيتم مراجعة طلبك من قبل الإدارة في أقرب وقت</p>
        </section>

        <!-- المجموعة الثانية: تفاصيل العملية -->
        <section class="bg-white rounded-2xl shadow-sm border border-purple-100 p-6 md:p-8">
            <h2 class="text-xl font-black text-gray-800 mb-4 flex items-center gap-3">
                <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-info-circle"></i>
                </span>
                تفاصيل العملية
            </h2>
            <div class="bg-purple-50 border border-purple-200 rounded-2xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-gray-700 font-bold">رقم العملية:</span>
                    <span class="text-xl font-black text-purple-600 font-mono">#<?= htmlspecialchars($transactionId) ?></span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700 font-bold">الحالة:</span>
                    <span class="inline-flex items-center gap-2 bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-bold border border-yellow-300">
                        <i class="fas fa-clock text-xs"></i>
                        قيد المراجعة
                    </span>
                </div>
            </div>
        </section>

        <!-- المجموعة الثالثة: الإجراءات المتاحة -->
        <section class="bg-white rounded-2xl shadow-sm border border-purple-100 p-6 md:p-8">
            <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-tasks"></i>
                </span>
                الإجراءات المتاحة
            </h2>
            <div class="space-y-4">
                <a href="deposit_receipt.php?id=<?= htmlspecialchars($transactionId) ?>" class="btn btn-primary w-full py-4 text-base">
                    <i class="fas fa-download ml-2"></i> تحميل السند (PDF / صورة)
                </a>
                <a href="deposit.php" class="btn btn-outline w-full py-4 text-base">
                    <i class="fas fa-plus ml-2"></i> إرسال إيداع آخر
                </a>
            </div>
        </section>

        <!-- المجموعة الرابعة: روابط سريعة -->
        <section class="bg-white rounded-2xl shadow-sm border border-purple-100 p-6 md:p-8">
            <h2 class="text-xl font-black text-gray-800 mb-4 flex items-center gap-3">
                <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-link"></i>
                </span>
                روابط سريعة
            </h2>
            <div class="flex flex-wrap items-center gap-4">
                <a href="/family_fund/user/dashboard_User.php" class="inline-flex items-center gap-2 bg-purple-50 text-purple-700 px-5 py-3 rounded-xl font-medium hover:bg-purple-100 transition">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>لوحة التحكم</span>
                </a>
                <a href="/family_fund/indexHome.php" class="inline-flex items-center gap-2 bg-gray-100 text-gray-700 px-5 py-3 rounded-xl font-medium hover:bg-gray-200 transition">
                    <i class="fas fa-home"></i>
                    <span>الرئيسية</span>
                </a>
            </div>
        </section>

    </div>
</div>

<?php include '../src/components/footer.php'; ?>