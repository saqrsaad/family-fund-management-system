<?php
$pageTitle = "تم استلام الطلب";
include '../src/components/header.php';

// التأكد من وجود البيانات (حتى لا يظهر خطأ في حال عدم وجود المتغيرات)
$application_id = $application_id ?? 'غير متوفر';
$application = $application ?? [];
$full_name = htmlspecialchars($application['full_name'] ?? '');
$email = htmlspecialchars($application['email'] ?? '');
$monthly_income = htmlspecialchars($application['monthly_income'] ?? '');
$id_file = $application['id_file'] ?? '';
$other_files = $application['other_files'] ?? '';
?>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-2xl mx-auto">
        <!-- بطاقة النجاح -->
        <div class="bg-white rounded-2xl shadow-xl border border-purple-100 p-8 text-center">
            <!-- أيقونة النجاح -->
            <div class="flex justify-center mb-6">
                <div class="w-24 h-24 bg-purple-50 rounded-full flex items-center justify-center shadow-inner">
                    <i class="fas fa-check-circle text-green-500 text-6xl"></i>
                </div>
            </div>
            
            <h1 class="text-3xl md:text-4xl font-black text-gray-800 mb-3">تم استلام طلبك بنجاح!</h1>
            <p class="text-gray-600 text-lg mb-8">سيتم مراجعة طلبك وإعلامك خلال 48 ساعة</p>

            <!-- بطاقة تفاصيل الطلب -->
            <div class="bg-purple-50/50 rounded-xl p-6 text-right mb-8 border border-purple-100">
                <h3 class="text-xl font-black text-purple-700 mb-4 flex items-center">
                    <i class="fas fa-info-circle ml-2"></i>
                    تفاصيل الطلب
                </h3>
                <div class="space-y-3 text-gray-700">
                    <p><span class="font-bold text-gray-800">رقم الطلب:</span> <?= htmlspecialchars($application_id) ?></p>
                    <?php if ($full_name): ?>
                        <p><span class="font-bold text-gray-800">الاسم:</span> <?= $full_name ?></p>
                    <?php endif; ?>
                    <?php if ($email): ?>
                        <p><span class="font-bold text-gray-800">البريد:</span> <?= $email ?></p>
                    <?php endif; ?>
                    <?php if ($monthly_income): ?>
                        <p><span class="font-bold text-gray-800">رسوم الانضمام:</span> <?= $monthly_income ?> ريال يمني</p>
                    <?php endif; ?>
                    
                    <?php if (!empty($id_file)): ?>
                        <div class="mt-4">
                            <p class="font-bold text-gray-800 mb-2">ملف الهوية:</p>
                            <img src="../<?= htmlspecialchars($id_file) ?>" alt="هوية" class="w-32 rounded-lg shadow border border-gray-200">
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($other_files)): 
                        $files = is_string($other_files) ? json_decode($other_files, true) : $other_files;
                        if (is_array($files) && count($files) > 0):
                    ?>
                        <div class="mt-4">
                            <p class="font-bold text-gray-800 mb-2">مرفقات أخرى:</p>
                            <ul class="list-disc list-inside space-y-1">
                                <?php foreach ($files as $file): ?>
                                    <li>
                                        <a href="../<?= htmlspecialchars($file) ?>" target="_blank" class="text-purple-600 hover:underline font-semibold">
                                            <i class="fas fa-paperclip ml-1 text-sm"></i>
                                            <?= basename($file) ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- الأزرار -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <!-- زر ElevatedButton (الإجراء الأساسي) -->
                <a href="../views/track_application.php" class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-3.5 rounded-xl font-bold shadow-lg hover:shadow-xl transition duration-300 transform hover:-translate-y-0.5 w-full sm:w-auto text-center">
                    <i class="fas fa-search ml-2"></i>
                    متابعة حالة الطلب
                </a>
                
                <!-- زر OutlinedButton (إجراء ثانوي) -->
                <a href="../views/register_form.php" class="border-2 border-purple-600 text-purple-600 px-8 py-3.5 rounded-xl font-bold hover:bg-purple-600 hover:text-white transition duration-300 w-full sm:w-auto text-center">
                    <i class="fas fa-plus ml-2"></i>
                    طلب جديد
                </a>
                
                <!-- زر TextButton (تعطيل مؤقت مع تنبيه) -->
                <button onclick="alert('سيتم تفعيل حسابك بعد مراجعة الطلب')" class="text-purple-600 font-semibold hover:underline px-4 py-3 flex items-center justify-center w-full sm:w-auto">
                    <i class="fas fa-sign-in-alt ml-2"></i>
                    تسجيل الدخول
                </button>
            </div>
        </div>

        <!-- رابط العودة للرئيسية -->
        <div class="text-center mt-6">
            <a href="../views/indexHome.php" class="text-gray-500 hover:text-purple-600 text-sm flex items-center justify-center">
                <i class="fas fa-arrow-right ml-1"></i>
                العودة للصفحة الرئيسية
            </a>
        </div>
    </div>
</div>

<?php include '../src/components/footer.php'; ?>