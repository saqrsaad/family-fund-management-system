<?php
// views/admin/login.php
$pageTitle = "تسجيل الدخول - لوحة الإدارة";
include '../src/components/header.php';
?>

<div class="container mx-auto px-4 py-20 flex justify-center">
    <div class="w-full max-w-md">
        <!-- بطاقة تسجيل الدخول -->
        <div class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 p-8 md:p-10 space-y-8">
            <!-- المجموعة الأولى: العنوان -->
            <div class="text-center space-y-2">
                <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-shield text-purple-600 text-2xl"></i>
                </div>
                <h1 class="text-2xl font-black text-purple-600">لوحة الإدارة</h1>
                <p class="text-gray-500 text-sm">صندوق الأسرة للتكافل والاستدامة</p>
            </div>

            <!-- رسالة الخطأ -->
            <?php if (!empty($error)): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-2xl flex items-center gap-2">
                    <i class="fas fa-exclamation-circle text-red-500"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <!-- المجموعة الثانية: نموذج الدخول -->
            <form method="POST" action="/family_fund/controllers/AdminAuthController.php" class="space-y-6">
                <!-- حقل اسم المستخدم داخل بطاقة -->
                <div class="card border border-purple-100 p-4 rounded-2xl">
                    <label class="form-label text-base mb-3">اسم المستخدم</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-purple-400 text-xl"></i>
                        </div>
                        <input type="text" name="username" required 
                               class="form-input pr-12 py-4 text-base rounded-2xl bg-gray-50 border-gray-300 focus:border-purple-500 focus:ring-4 focus:ring-purple-200"
                               placeholder="أدخل اسم المستخدم">
                    </div>
                </div>

                <!-- حقل كلمة المرور داخل بطاقة -->
                <div class="card border border-purple-100 p-4 rounded-2xl">
                    <label class="form-label text-base mb-3">كلمة المرور</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-purple-400 text-xl"></i>
                        </div>
                        <input type="password" name="password" required 
                               class="form-input pr-12 py-4 text-base rounded-2xl bg-gray-50 border-gray-300 focus:border-purple-500 focus:ring-4 focus:ring-purple-200"
                               placeholder="أدخل كلمة المرور">
                    </div>
                </div>

                <!-- زر الدخول (Elevated Button) -->
                <button type="submit" class="btn btn-primary w-full py-4 text-lg font-black shadow-xl hover:shadow-2xl transform hover:-translate-y-0.5 transition">
                    <i class="fas fa-sign-in-alt ml-2"></i> دخول
                </button>
            </form>

            <!-- المجموعة الثالثة: روابط مساعدة -->
            <div class="text-center text-sm text-gray-500">
                <a href="/family_fund/index.php" class="text-purple-600 font-semibold hover:underline">
                    <i class="fas fa-arrow-right ml-1"></i> العودة للرئيسية
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../src/components/footer.php'; ?>