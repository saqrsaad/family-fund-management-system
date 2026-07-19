<?php
$pageTitle = "متابعة حالة الطلب";
include '../src/components/header.php';
?>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-3xl mx-auto">
        <!-- عنوان الصفحة -->
        <div class="text-center mb-12">
            <h1 class="text-3xl md:text-4xl font-black text-purple-600 mb-3">
                <i class="fas fa-search ml-2"></i> متابعة حالة الطلب
            </h1>
            <p class="text-gray-600 text-lg">أدخل رقم الطلب والبريد الإلكتروني للبحث عن طلبك</p>
        </div>

        <!-- المجموعة الأولى: نموذج البحث (حقول داخل بطاقات منفصلة) -->
        <div class="mb-12">
            <div class="flex items-center gap-3 mb-6">
                <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-search"></i>
                </span>
                <h2 class="text-xl font-black text-gray-800">نموذج البحث</h2>
            </div>

            <form action="../controllers/track_result.php" method="GET" class="space-y-6">
                <!-- حقل رقم الطلب داخل بطاقة -->
                <div class="card border border-purple-100 p-5 rounded-2xl">
                    <label class="form-label text-base mb-3">رقم الطلب <span class="text-red-600">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fas fa-hashtag text-purple-400 text-xl"></i>
                        </div>
                        <input 
                            type="text" 
                            name="application_id" 
                            class="form-input pr-12 py-5 text-base rounded-2xl border-gray-300 focus:border-purple-500 focus:ring-purple-200"
                            placeholder="مثال: APP1234" 
                            required
                        >
                    </div>
                </div>

                <!-- حقل البريد الإلكتروني داخل بطاقة -->
                <div class="card border border-purple-100 p-5 rounded-2xl">
                    <label class="form-label text-base mb-3">البريد الإلكتروني <span class="text-red-600">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-purple-400 text-xl"></i>
                        </div>
                        <input 
                            type="email" 
                            name="email" 
                            class="form-input pr-12 py-5 text-base rounded-2xl border-gray-300 focus:border-purple-500 focus:ring-purple-200"
                            placeholder="example@email.com" 
                            required
                        >
                    </div>
                </div>

                <!-- زر المتابعة (Elevated Button بارز) -->
                <div class="mt-8">
                    <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-black text-lg py-5 rounded-2xl shadow-xl hover:shadow-2xl transition transform hover:-translate-y-0.5 flex items-center justify-center gap-3">
                        <i class="fas fa-search text-xl"></i>
                        <span>متابعة حالة الطلب</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- المجموعة الثانية: الطلب الحالي (إن وجد) -->
        <?php if (!empty($lastApplicationId)): ?>
        <div class="mb-12">
            <div class="flex items-center gap-3 mb-6">
                <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-clock"></i>
                </span>
                <h2 class="text-xl font-black text-gray-800">طلبك الحالي</h2>
            </div>

            <div class="card bg-purple-50 border border-purple-200 rounded-2xl p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center text-purple-600">
                            <i class="fas fa-file-alt text-2xl"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 text-lg">طلب #<?= htmlspecialchars($lastApplicationId) ?></p>
                            <p class="text-sm text-gray-600">
                                <i class="far fa-calendar-alt ml-1"></i> 
                                تاريخ التقديم: <?= isset($lastApplicationDate) ? htmlspecialchars($lastApplicationDate) : date('Y/m/d') ?>
                            </p>
                        </div>
                    </div>
                    <a href="../controllers/track_result.php?application_id=<?= htmlspecialchars($lastApplicationId) ?>" class="btn btn-outline px-5 py-2.5">
                        <i class="fas fa-external-link-alt ml-2"></i> عرض التفاصيل
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- المجموعة الثالثة: معلومات مساعدة (بطاقات أفقية) -->
        <div class="mb-12">
            <div class="flex items-center gap-3 mb-6">
                <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-info-circle"></i>
                </span>
                <h2 class="text-xl font-black text-gray-800">معلومات تهمك</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="card text-center p-6 rounded-2xl">
                    <div class="w-16 h-16 bg-purple-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-clock text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2">مدة المراجعة</h3>
                    <p class="text-sm text-gray-600">من 24 إلى 48 ساعة</p>
                </div>

                <div class="card text-center p-6 rounded-2xl">
                    <div class="w-16 h-16 bg-purple-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-envelope-open-text text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2">الإشعار</h3>
                    <p class="text-sm text-gray-600">ستصلك رسالة بالنتيجة على بريدك</p>
                </div>

                <div class="card text-center p-6 rounded-2xl">
                    <div class="w-16 h-16 bg-purple-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-headset text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 mb-2">الدعم الفني</h3>
                    <p class="text-sm text-gray-600">8001234567</p>
                </div>
            </div>
        </div>

        <!-- المجموعة الرابعة: روابط سريعة -->
        <div class="text-center">
            <div class="flex items-center justify-center gap-3 mb-6">
                <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-link"></i>
                </span>
                <h2 class="text-xl font-black text-gray-800">روابط سريعة</h2>
            </div>

            <div class="card inline-block px-8 py-5 rounded-2xl">
                <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-3">
                    <a href="../views/indexHome.php" class="text-purple-600 font-semibold hover:underline flex items-center">
                        <i class="fas fa-home ml-1"></i> الرئيسية
                    </a>
                    <span class="text-gray-300 hidden md:inline">|</span>
                    <a href="register_form.php" class="text-purple-600 font-semibold hover:underline flex items-center">
                        <i class="fas fa-user-plus ml-1"></i> تسجيل جديد
                    </a>
                    <span class="text-gray-300 hidden md:inline">|</span>
                    <a href="/family_fund/views/users/login_view.php" class="text-purple-600 font-semibold hover:underline flex items-center">
                        <i class="fas fa-sign-in-alt ml-1"></i> تسجيل الدخول
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../src/components/footer.php'; ?>