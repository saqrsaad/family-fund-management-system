<?php
$pageTitle = "الملف الشخصي";
include '../../src/components/header.php';
?>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-3xl mx-auto">
        
        <!-- صف العنوان وزر العودة (موحد) -->
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl md:text-4xl font-black text-purple-600">
                <i class="fas fa-user-circle ml-2"></i> الملف الشخصي
            </h1>
            <a href="/family_fund/views/users/dashboard_views.php" class="btn btn-outline btn-sm flex items-center gap-2">
                <i class="fas fa-arrow-right"></i>
                <span>العودة</span>
            </a>
        </div>

        <!-- رسالة نجاح أو تحديث -->
        <?php if (!empty($message)): ?>
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-2xl">
                <p class="text-green-700 font-medium flex items-center gap-2">
                    <i class="fas fa-check-circle text-green-500"></i>
                    <?= htmlspecialchars($message) ?>
                </p>
            </div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data" class="space-y-10">
            
            <!-- المجموعة الأولى: معلومات الحساب -->
            <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-id-card"></i>
                    </span>
                    معلومات الحساب
                </h2>
                
                <!-- الاسم الكامل (عرض كامل) -->
                <div class="mb-6">
                    <label class="block font-bold text-gray-800 text-lg mb-3">الاسم الكامل</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-500 text-xl"></i>
                        </div>
                        <input name="full_name" 
                               value="<?= isset($user['full_name']) ? htmlspecialchars($user['full_name']) : '' ?>" 
                               class="w-full border-2 border-gray-400 bg-white pr-12 py-5 text-lg rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 outline-none transition"
                               placeholder="أدخل اسمك الكامل">
                    </div>
                </div>

                <!-- البريد والهاتف (صفين) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block font-bold text-gray-800 text-lg mb-3">البريد الإلكتروني</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-500 text-xl"></i>
                            </div>
                            <input name="email" 
                                   value="<?= isset($user['email']) ? htmlspecialchars($user['email']) : '' ?>" 
                                   class="w-full border-2 border-gray-400 bg-white pr-12 py-5 text-lg rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 outline-none transition"
                                   placeholder="example@email.com">
                        </div>
                    </div>
                    <div>
                        <label class="block font-bold text-gray-800 text-lg mb-3">رقم الهاتف</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-phone text-gray-500 text-xl"></i>
                            </div>
                            <input name="phone" 
                                   value="<?= isset($user['phone']) ? htmlspecialchars($user['phone']) : '' ?>" 
                                   class="w-full border-2 border-gray-400 bg-white pr-12 py-5 text-lg rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 outline-none transition"
                                   placeholder="777000000">
                        </div>
                    </div>
                </div>
            </section>

            <!-- المجموعة الثانية: تغيير كلمة المرور -->
            <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-lock"></i>
                    </span>
                    تغيير كلمة المرور
                </h2>
                <div class="max-w-md">
                    <label class="block font-bold text-gray-800 text-lg mb-3">كلمة المرور الجديدة</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fas fa-key text-gray-500 text-xl"></i>
                        </div>
                        <input name="password" type="password" 
                               class="w-full border-2 border-gray-400 bg-white pr-12 py-5 text-lg rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 outline-none transition"
                               placeholder="اتركه فارغاً إن لم ترغب في التغيير">
                    </div>
                    <p class="text-sm text-gray-500 mt-2">يجب أن تتكون من 8 أحرف على الأقل</p>
                </div>
            </section>

            <!-- المجموعة الثالثة: الوثائق -->
            <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-file-upload"></i>
                    </span>
                    الوثائق
                </h2>
                <div>
                    <label class="block font-bold text-gray-800 text-lg mb-3">صورة الهوية (اختياري)</label>
                    <div class="border-2 border-dashed border-gray-400 hover:border-purple-500 rounded-2xl p-8 text-center bg-gray-50 hover:bg-purple-50 transition cursor-pointer relative">
                        <input type="file" name="id_card" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        <i class="fas fa-cloud-upload-alt text-5xl text-gray-400 mb-3 block"></i>
                        <p class="text-gray-800 font-bold text-lg">ارفع صورة الهوية</p>
                        <p class="text-sm text-gray-500 mt-1">يفضل صورة واضحة بصيغة JPG أو PDF</p>
                    </div>
                </div>
            </section>

            <!-- المجموعة الرابعة: الأزرار -->
            <section class="flex flex-col sm:flex-row items-center justify-between gap-5 pt-2">
                <a href="/family_fund/views/users/dashboard_views.php" class="w-full sm:w-auto text-center border-2 border-purple-600 text-purple-600 px-8 py-4 rounded-2xl font-bold text-lg hover:bg-purple-600 hover:text-white transition duration-300">
                    <i class="fas fa-arrow-right ml-2"></i> العودة للوحة التحكم
                </a>
                
                <button type="submit" class="w-full sm:w-auto bg-purple-600 hover:bg-purple-700 text-white font-black text-xl px-12 py-5 rounded-2xl shadow-2xl hover:shadow-3xl transition transform hover:-translate-y-1 flex items-center justify-center gap-3">
                    <i class="fas fa-save text-2xl"></i>
                    <span>حفظ التعديلات</span>
                </button>
            </section>

        </form>
    </div>
</div>

<?php include '../../src/components/footer.php'; ?>