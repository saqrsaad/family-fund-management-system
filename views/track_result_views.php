<?php
$pageTitle = "حالة طلب العضوية";
include '../src/components/header.php';

$application_id = $application_id ?? '';
$application_data = $application_data ?? [];
$tempPassword = $tempPassword ?? '';
?>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto space-y-12">
        
        <!-- الهيدر المدمج مع الحالة -->
        <div class="flex flex-col md:flex-row md:items-center justify-between">
            <div>
                <h1 class="text-3xl md:text-4xl font-black text-purple-600 mb-2">
                    <i class="fas fa-file-invoice ml-2"></i> حالة طلب العضوية
                </h1>
                <p class="text-gray-600">
                    رقم الطلب: <span class="font-bold text-purple-600">#<?= htmlspecialchars($application_id) ?></span>
                </p>
            </div>
            <div class="mt-4 md:mt-0">
                <?php
                $statusClass = 'bg-yellow-100 text-yellow-700 border-yellow-300';
                $statusIcon = 'fa-clock';
                $statusText = 'قيد المراجعة';
                if ($application_data['status'] == 'approved') {
                    $statusClass = 'bg-green-100 text-green-700 border-green-300';
                    $statusIcon = 'fa-check-circle';
                    $statusText = 'مقبول';
                } elseif ($application_data['status'] == 'rejected') {
                    $statusClass = 'bg-red-100 text-red-700 border-red-300';
                    $statusIcon = 'fa-times-circle';
                    $statusText = 'مرفوض';
                }
                ?>
                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold border <?= $statusClass ?> shadow-sm">
                    <i class="fas <?= $statusIcon ?> ml-2"></i> <?= $statusText ?>
                </span>
            </div>
        </div>

        <!-- شريط التقدم (مجموعة مستقلة) -->
        <section class="bg-white rounded-2xl shadow-sm border border-purple-100 p-6 md:p-8">
            <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center">
                <span class="w-8 h-8 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center ml-2">
                    <i class="fas fa-tasks text-sm"></i>
                </span>
                حالة الطلب
            </h2>
            <div class="bg-gray-100 rounded-full h-3 mb-6 overflow-hidden">
                <?php
                $progressWidth = 'w-2/3';
                $progressColor = 'bg-yellow-500';
                if ($application_data['status'] == 'approved') {
                    $progressWidth = 'w-full';
                    $progressColor = 'bg-green-500';
                } elseif ($application_data['status'] == 'rejected') {
                    $progressWidth = 'w-full';
                    $progressColor = 'bg-red-500';
                }
                ?>
                <div class="<?= $progressWidth ?> <?= $progressColor ?> h-full rounded-full transition-all duration-700 ease-in-out shadow-inner"></div>
            </div>
            <div class="flex justify-between text-sm text-gray-700 font-medium">
                <span><i class="fas fa-check-circle text-purple-500 ml-1"></i> تقديم الطلب</span>
                <span><i class="fas fa-spinner text-purple-500 ml-1"></i> قيد المراجعة</span>
                <span>
                    <?php if ($application_data['status'] == 'pending'): ?>
                        <i class="fas fa-hourglass-half text-yellow-500 ml-1"></i> بانتظار النتيجة
                    <?php elseif ($application_data['status'] == 'approved'): ?>
                        <i class="fas fa-check-circle text-green-500 ml-1"></i> تم القبول
                    <?php else: ?>
                        <i class="fas fa-times-circle text-red-500 ml-1"></i> تم الرفض
                    <?php endif; ?>
                </span>
            </div>
        </section>

        <!-- المجموعة 1: معلومات الطلب -->
        <section class="bg-white rounded-2xl shadow-sm border border-purple-100 p-6 md:p-8">
            <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center">
                <span class="w-8 h-8 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center ml-2">
                    <i class="fas fa-info-circle text-sm"></i>
                </span>
                معلومات الطلب
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex justify-between py-3 border-b border-gray-100">
                    <span class="font-bold text-gray-700">الاسم الكامل:</span>
                    <span class="text-gray-900"><?= htmlspecialchars($application_data['full_name'] ?? '') ?></span>
                </div>
                <div class="flex justify-between py-3 border-b border-gray-100">
                    <span class="font-bold text-gray-700">البريد الإلكتروني:</span>
                    <span class="text-gray-900"><?= htmlspecialchars($application_data['email'] ?? '') ?></span>
                </div>
                <div class="flex justify-between py-3 border-b border-gray-100">
                    <span class="font-bold text-gray-700">تاريخ التقديم:</span>
                    <span class="text-gray-900"><?= htmlspecialchars($application_data['submission_date'] ?? '') ?></span>
                </div>
                <div class="flex justify-between py-3 border-b border-gray-100">
                    <span class="font-bold text-gray-700">رسوم الانضمام:</span>
                    <span class="text-gray-900"><?= htmlspecialchars($application_data['monthly_income'] ?? '') ?> ريال يمني</span>
                </div>
            </div>
        </section>

        <!-- المجموعة 2: تفاصيل الحالة -->
        <section class="bg-white rounded-2xl shadow-sm border border-purple-100 p-6 md:p-8">
            <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center">
                <span class="w-8 h-8 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center ml-2">
                    <i class="fas fa-clipboard-list text-sm"></i>
                </span>
                تفاصيل الحالة
            </h2>
            <?php if ($application_data['status'] == 'pending'): ?>
                <div class="flex items-start gap-4">
                    <div class="bg-yellow-100 p-3 rounded-full">
                        <i class="fas fa-clock text-yellow-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 mb-2">جاري مراجعة طلبك</h3>
                        <p class="text-gray-600 mb-2"><?= htmlspecialchars($application_data['review_notes'] ?? 'طلبك قيد المراجعة حاليًا.') ?></p>
                        <p class="text-sm text-gray-500">
                            <i class="far fa-calendar-alt ml-1"></i>
                            متوقع الانتهاء: <?= htmlspecialchars($application_data['expected_completion'] ?? 'خلال 48 ساعة') ?>
                        </p>
                    </div>
                </div>
            <?php elseif ($application_data['status'] == 'approved' && $tempPassword): ?>
                <div class="flex items-start gap-4">
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-green-700 mb-3">تمت الموافقة على طلبك!</h3>
                        <p class="text-gray-600 mb-4">يمكنك الآن تسجيل الدخول باستخدام البيانات التالية:</p>
                        <div class="bg-purple-50 border border-purple-200 rounded-2xl p-5 mb-6">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-envelope text-purple-600 ml-2"></i>
                                <span class="font-bold text-gray-700">البريد الإلكتروني:</span>
                                <span class="mr-2 text-gray-900 font-mono"><?= htmlspecialchars($application_data['email']) ?></span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-key text-purple-600 ml-2"></i>
                                <span class="font-bold text-gray-700">كلمة المرور المؤقتة:</span>
                                <span class="mr-2 text-purple-600 font-bold font-mono bg-white px-2 py-0.5 rounded border border-purple-200"><?= htmlspecialchars($tempPassword) ?></span>
                            </div>
                        </div>
                        <!-- زر رئيسي Elevated -->
                        <a href="/family_fund/views/users/login_view.php" class="btn btn-primary text-base px-8 py-3.5">
                            <i class="fas fa-sign-in-alt ml-2"></i> تسجيل الدخول
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="flex items-start gap-4">
                    <div class="bg-red-100 p-3 rounded-full">
                        <i class="fas fa-times-circle text-red-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-red-700 mb-3">لم يتم قبول طلبك</h3>
                        <p class="text-gray-600 mb-5">نأسف لإبلاغك بعدم قبول طلب انضمامك في هذا الوقت. يمكنك التواصل مع الإدارة لمعرفة الأسباب أو تقديم طلب جديد.</p>
                        <div class="flex flex-wrap gap-3">
                            <a href="contact.php" class="btn btn-outline btn-sm">
                                <i class="fas fa-headset ml-2"></i> الاتصال بالإدارة
                            </a>
                            <a href="register_form.php" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus ml-2"></i> تقديم طلب جديد
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </section>

        <!-- المجموعة 3: الخطوات التالية -->
        <section class="bg-white rounded-2xl shadow-sm border border-purple-100 p-6 md:p-8">
            <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center">
                <span class="w-8 h-8 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center ml-2">
                    <i class="fas fa-forward text-sm"></i>
                </span>
                الخطوات التالية
            </h2>
            <div class="space-y-5">
                <?php if ($application_data['status'] == 'pending'): ?>
                <div class="flex items-center gap-4">
                    <div class="bg-purple-600 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold shadow">1</div>
                    <p class="text-gray-700">ستتلقى رسالة تأكيد عبر البريد الإلكتروني عند اكتمال المراجعة</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="bg-purple-600 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold shadow">2</div>
                    <p class="text-gray-700">في حالة الموافقة، ستستلم بيانات الدخول إلى حسابك الشخصي</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="bg-purple-600 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold shadow">3</div>
                    <p class="text-gray-700">يمكنك متابعة حالة الطلب في أي وقت باستخدام رقم الطلب والبريد الإلكتروني</p>
                </div>
                <?php elseif ($application_data['status'] == 'approved'): ?>
                <div class="flex items-center gap-4">
                    <div class="bg-green-600 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold shadow">1</div>
                    <p class="text-gray-700">تحقق من بريدك الإلكتروني للحصول على بيانات الدخول</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="bg-green-600 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold shadow">2</div>
                    <p class="text-gray-700">سجل الدخول إلى حسابك وابدأ باستخدام خدمات الصندوق</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="bg-green-600 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold shadow">3</div>
                    <p class="text-gray-700">غير كلمة المرور الافتراضية بعد أول دخول للحساب</p>
                </div>
                <?php else: ?>
                <div class="flex items-center gap-4">
                    <div class="bg-purple-600 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold shadow">1</div>
                    <p class="text-gray-700">يمكنك التواصل مع إدارة الصندوق لمعرفة أسباب الرفض</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="bg-purple-600 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold shadow">2</div>
                    <p class="text-gray-700">تقديم طلب جديد بعد معالجة أسباب الرفض إن أمكن</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="bg-purple-600 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold shadow">3</div>
                    <p class="text-gray-700">استمرار متابعة حالة أي طلبات جديدة تقدمها</p>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- المجموعة 4: روابط سريعة محسنة -->
        <section class="bg-white rounded-2xl shadow-sm border border-purple-100 p-6 md:p-8">
            <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center justify-center md:justify-start">
                <span class="w-8 h-8 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center ml-2">
                    <i class="fas fa-link text-sm"></i>
                </span>
                روابط سريعة
            </h2>
            <div class="flex flex-wrap items-center justify-center md:justify-start gap-4 md:gap-6">
                <a href="../views/track_application.php" class="inline-flex items-center gap-2 bg-purple-50 text-purple-700 px-5 py-3 rounded-xl font-medium hover:bg-purple-100 transition">
                    <i class="fas fa-search text-lg"></i>
                    <span>متابعة طلب آخر</span>
                </a>
                <a href="../views/register_form.php" class="inline-flex items-center gap-2 bg-purple-50 text-purple-700 px-5 py-3 rounded-xl font-medium hover:bg-purple-100 transition">
                    <i class="fas fa-plus text-lg"></i>
                    <span>تقديم طلب جديد</span>
                </a>
                <a href="/family_fund/indexHome.php" class="inline-flex items-center gap-2 bg-gray-100 text-gray-700 px-5 py-3 rounded-xl font-medium hover:bg-gray-200 transition">
                    <i class="fas fa-home text-lg"></i>
                    <span>العودة للرئيسية</span>
                </a>
            </div>
        </section>

    </div>
</div>

<?php include '../src/components/footer.php'; ?>