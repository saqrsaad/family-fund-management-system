<?php
$pageTitle = "تسجيل الدخول";
include '../../src/components/header.php';
?>

<div class="bg-gray-50 min-h-screen py-12">
    <div class="container mx-auto px-4 flex justify-center">
        <div class="w-full max-w-lg">
            <!-- البطاقة الرئيسية -->
            <div class="bg-white rounded-3xl shadow-xl border border-purple-100 p-8 md:p-10 space-y-8">
                
                <!-- المجموعة الأولى: العنوان الرئيسي -->
                <div class="text-center space-y-2">
                    <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-sign-in-alt text-purple-600 text-2xl"></i>
                    </div>
                    <h1 class="text-3xl font-black text-purple-600">تسجيل الدخول</h1>
                    <p class="text-gray-500 text-sm">أدخل بيانات حسابك للوصول إلى لوحة التحكم</p>
                </div>

                <!-- المجموعة الثانية: عرض الأخطاء (إن وجدت) -->
                <?php if(!empty($errors)): ?>
                    <div class="bg-red-50 border border-red-200 rounded-2xl p-4 text-red-700">
                        <ul class="list-disc pr-5 space-y-1">
                        <?php foreach($errors as $e): ?>
                            <li><?= htmlspecialchars($e) ?></li>
                        <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- المجموعة الثالثة: نموذج تسجيل الدخول -->
                <form method="POST" action="/family_fund/controllers/user/UserLoginController.php" class="space-y-6">
                    <!-- حقل البريد الإلكتروني (داخل بطاقة) -->
                    <div class="card border border-purple-100 p-4 rounded-2xl">
                        <label class="form-label text-base mb-3">البريد الإلكتروني</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-purple-400 text-xl"></i>
                            </div>
                            <input 
                                type="email" 
                                name="email" 
                                required 
                                placeholder="أدخل بريدك الإلكتروني" 
                                class="form-input pr-12 py-4 text-base rounded-2xl border-gray-300 focus:border-purple-500 focus:ring-purple-200"
                            >
                        </div>
                    </div>

                    <!-- حقل كلمة المرور (داخل بطاقة) -->
                    <div class="card border border-purple-100 p-4 rounded-2xl">
                        <label class="form-label text-base mb-3">كلمة المرور</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-purple-400 text-xl"></i>
                            </div>
                            <input 
                                type="password" 
                                id="passwordField" 
                                name="password" 
                                required 
                                placeholder="أدخل كلمة المرور" 
                                class="form-input pr-12 py-4 text-base rounded-2xl border-gray-300 focus:border-purple-500 focus:ring-purple-200"
                            >
                            <button type="button" onclick="togglePassword()" class="absolute inset-y-0 left-3 flex items-center text-gray-400 hover:text-purple-600 transition">
                                <i id="eyeIcon" class="fas fa-eye text-xl"></i>
                            </button>
                        </div>
                    </div>

                    <!-- زر تسجيل الدخول (Elevated Button مميز جداً) -->
                    <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-black text-lg py-5 rounded-2xl shadow-xl hover:shadow-2xl transition transform hover:-translate-y-0.5 flex items-center justify-center gap-3">
                        <i class="fas fa-sign-in-alt text-xl"></i>
                        <span>تسجيل الدخول</span>
                    </button>
                </form>

                <!-- المجموعة الرابعة: روابط مساعدة -->
                <div class="card border border-purple-100 p-5 rounded-2xl">
                    <div class="flex items-center justify-between">
                        <a href="/family_fund/views/track_application.php" class="text-purple-600 font-semibold hover:underline flex items-center gap-1 text-sm">
                            <i class="fas fa-search"></i>
                            تتبع الطلب
                        </a>
                        <a href="../views/indexHome.php" class="text-gray-500 hover:text-purple-600 font-medium flex items-center gap-1 text-sm transition">
                            <i class="fas fa-home"></i>
                            الرئيسية
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    let input = document.getElementById("passwordField");
    let icon = document.getElementById("eyeIcon");
    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>

<?php include '../../src/components/footer.php'; ?>