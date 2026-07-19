<?php
// views/admin/loan_view.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header("Location: /family_fund/admin/login.php");
    exit;
}
$pageTitle = "مراجعة طلب #" . ($loan['id'] ?? '—');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= $pageTitle ?> | صندوق الأسرة</title>
<link rel="stylesheet" href="http://localhost:5173/src/styles/main.css">
     <script type="module" src="./src/main.js"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: var(--font-family-base); }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

<div class="flex h-screen overflow-hidden">

    <!-- الشريط الجانبي الإداري -->
    <aside id="sidebar" class="bg-purple-900 text-white w-64 flex-shrink-0 flex flex-col z-50 fixed md:relative h-full shadow-2xl transition-transform duration-300 transform translate-x-0 lg:translate-x-0">
        <div class="h-16 flex items-center justify-center border-b border-purple-800">
            <h2 class="text-xl font-black text-purple-300 flex items-center gap-2">
                <i class="fas fa-building"></i> لوحة الإدارة
            </h2>
        </div>
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            <a href="/family_fund/admin/dashboard.php" class="flex items-center px-4 py-3 text-purple-200 hover:text-white hover:bg-purple-800 rounded-lg transition">
                <i class="fas fa-tachometer-alt ml-3"></i> <span>الرئيسية</span>
            </a>
            <a href="/family_fund/views/admin/approved_members.php" class="flex items-center px-4 py-3 text-purple-200 hover:text-white hover:bg-purple-800 rounded-lg transition">
                <i class="fas fa-users ml-3"></i> <span>إدارة الأعضاء</span>
            </a>
            <a href="/family_fund/views/admin/loan_requests.php" class="flex items-center px-4 py-3 text-white bg-purple-700 rounded-lg shadow-lg transition">
                <i class="fas fa-coins ml-3"></i> <span class="font-bold">طلبات التمويل</span>
            </a>
            <a href="/family_fund/admin/deposit_requests.php" class="flex items-center px-4 py-3 text-purple-200 hover:text-white hover:bg-purple-800 rounded-lg transition">
                <i class="fas fa-piggy-bank ml-3"></i> <span>طلبات الإيداع</span>
            </a>
        </nav>
        <div class="p-4 border-t border-purple-800">
            <a href="/family_fund/admin/logout.php" class="flex items-center px-4 py-2 text-red-400 bg-purple-950 hover:bg-red-500/10 rounded-lg transition w-full justify-center">
                <i class="fas fa-sign-out-alt ml-2"></i> <span>تسجيل خروج</span>
            </a>
        </div>
    </aside>

    <!-- المحتوى الرئيسي -->
    <div class="flex-1 flex flex-col h-full overflow-hidden relative">
        
        <!-- هيدر علوي -->
        <header class="bg-white border-b border-gray-200 h-16 flex items-center justify-between px-6 lg:px-10">
            <button id="mobileMenuBtn" class="md:hidden text-gray-500 hover:text-purple-600 focus:outline-none">
                <i class="fas fa-bars text-xl"></i>
            </button>
            <h1 class="text-xl font-bold text-gray-800 hidden md:block">
                <i class="fas fa-coins text-purple-600 ml-2"></i> مراجعة طلب التمويل
            </h1>
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-500">رقم الطلب: <strong class="text-purple-600">#<?= $loan['id'] ?? '—' ?></strong></span>
            </div>
        </header>

        <!-- المحتوى -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6 lg:p-10 space-y-8">
            
            <!-- صف العنوان وزر العودة -->
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <h1 class="text-3xl font-black text-purple-600">
                    <i class="fas fa-coins ml-2"></i> مراجعة طلب التمويل #<?= $loan['id'] ?? '—' ?>
                </h1>
                <a href="javascript:history.back()" class="btn btn-outline btn-sm flex items-center gap-2">
                    <i class="fas fa-arrow-right"></i>
                    <span>العودة</span>
                </a>
            </div>

            <!-- المجموعة الأولى: معلومات الطلب -->
            <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-info-circle"></i>
                    </span>
                    معلومات الطلب
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-3">
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="font-bold text-gray-700">نوع الطلب:</span>
                            <span class="text-gray-900"><?= htmlspecialchars($loan['request_type'] ?? '—') ?></span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="font-bold text-gray-700">المبلغ:</span>
                            <span class="text-purple-600 font-bold"><?= isset($loan['amount']) ? number_format($loan['amount'], 2) . ' ريال' : '—' ?></span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="font-bold text-gray-700">مدة السداد:</span>
                            <span class="text-gray-900"><?= isset($loan['term_months']) ? intval($loan['term_months']) . ' شهر' : '—' ?></span>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="font-bold text-gray-700">مقدم الطلب:</span>
                            <span class="text-gray-900"><?= htmlspecialchars($loan['owner']['member_full_name'] ?? '—') ?></span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="font-bold text-gray-700">رقم العضوية:</span>
                            <span class="text-gray-900 font-mono"><?= htmlspecialchars($loan['owner']['member_number'] ?? '—') ?></span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="font-bold text-gray-700">اسم المستخدم:</span>
                            <span class="text-gray-900"><?= htmlspecialchars($loan['owner']['user_full_name'] ?? '—') ?></span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="font-bold text-gray-700">البريد:</span>
                            <span class="text-gray-900"><?= htmlspecialchars($loan['owner']['member_email'] ?? '—') ?></span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="font-bold text-gray-700">الهاتف:</span>
                            <span class="text-gray-900"><?= htmlspecialchars($loan['owner']['member_phone'] ?? '—') ?></span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- المجموعة الثانية: الغرض والمرفقات -->
            <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-align-left"></i>
                    </span>
                    الغرض والمرفقات
                </h2>
                <div class="mb-6">
                    <h3 class="font-bold text-gray-800 mb-2">الغرض من الطلب</h3>
                    <p class="text-gray-700 leading-relaxed bg-gray-50 rounded-2xl p-5 border border-gray-200">
                        <?= nl2br(htmlspecialchars($loan['purpose'] ?? '—')) ?>
                    </p>
                </div>

                <?php if (!empty($loan['attachments'])): ?>
                    <div>
                        <h3 class="font-bold text-gray-800 mb-3">المرفقات</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            <?php foreach ($loan['attachments'] as $att): ?>
                                <a href="/family_fund/<?= htmlspecialchars($att['file_path']) ?>" target="_blank" 
                                   class="card border border-purple-100 p-4 rounded-2xl hover:bg-purple-50 transition flex items-center gap-3">
                                    <div class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-file"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-medium text-gray-800 truncate"><?= htmlspecialchars(basename($att['file_path'])) ?></p>
                                        <p class="text-xs text-gray-500">اضغط للتحميل</p>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-6 bg-gray-50 rounded-2xl">
                        <p class="text-gray-500">لا توجد مرفقات مرفقة بالطلب</p>
                    </div>
                <?php endif; ?>
            </section>

            <!-- المجموعة الثالثة: إجراءات المراجعة -->
            <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-tasks"></i>
                    </span>
                    إجراءات المراجعة
                </h2>
                <form method="POST" class="space-y-8">
                    <!-- حقل الملاحظات كبير وواضح -->
                    <div class="form-group">
                        <label class="block font-bold text-gray-800 text-lg mb-3">ملاحظات للمستخدم (اختياري)</label>
                        <textarea name="notes" rows="6" 
                                  class="w-full border-2 border-gray-400 bg-gray-50 py-5 px-4 text-base rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 outline-none transition resize-y"
                                  placeholder="اكتب ملاحظاتك للمستخدم بخصوص هذا الطلب... ستظهر هذه الملاحظات في تفاصيل الطلب للمستخدم."></textarea>
                        <p class="text-sm text-gray-500 mt-2">يمكنك ترك الملاحظات فارغة، سيتم إرسال إشعار للمستخدم بالحالة الجديدة.</p>
                    </div>

                    <!-- الأزرار: ثلاثة أنواع مختلفة -->
                    <div class="flex flex-wrap items-center gap-5">
                        <!-- زر الموافقة (ElevatedButton أساسي) -->
                        <button type="submit" name="action" value="approve" 
                                class="flex-1 min-w-[140px] bg-purple-600 hover:bg-purple-700 text-white font-black text-lg py-5 px-8 rounded-2xl shadow-xl hover:shadow-2xl transition transform hover:-translate-y-1 flex items-center justify-center gap-3">
                            <i class="fas fa-check-circle text-xl"></i>
                            <span>الموافقة</span>
                        </button>
                        
                        <!-- زر طلب مستند (OutlinedButton) -->
                        <button type="submit" name="action" value="request_document" 
                                class="flex-1 min-w-[140px] border-2 border-purple-600 text-purple-600 font-bold text-lg py-5 px-8 rounded-2xl hover:bg-purple-600 hover:text-white transition flex items-center justify-center gap-3">
                            <i class="fas fa-file-upload text-xl"></i>
                            <span>طلب مستند</span>
                        </button>
                        
                        <!-- زر الرفض (Danger) -->
                        <button type="submit" name="action" value="reject" 
                                onclick="return confirm('هل أنت متأكد من رفض الطلب؟')"
                                class="flex-1 min-w-[140px] bg-red-600 hover:bg-red-700 text-white font-black text-lg py-5 px-8 rounded-2xl shadow-xl hover:shadow-2xl transition transform hover:-translate-y-1 flex items-center justify-center gap-3">
                            <i class="fas fa-times-circle text-xl"></i>
                            <span>الرفض</span>
                        </button>
                    </div>
                </form>
            </section>

            <!-- المجموعة الرابعة: خطة السداد (إذا تمت الموافقة) -->
            <?php if (($loan['status'] ?? '') === 'approved'): ?>
            <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-calendar-alt"></i>
                    </span>
                    خطة السداد (أقساط متساوية)
                </h2>
                <?php
                    $amount = floatval($loan['amount'] ?? 0);
                    $months = intval($loan['term_months'] ?? 0);
                    if ($amount > 0 && $months > 0):
                        $monthly = round($amount / $months, 2);
                ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>الشهر</th>
                                    <th>المبلغ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i = 1; $i <= $months; $i++): ?>
                                <tr>
                                    <td>قسط <?= $i ?></td>
                                    <td><?= number_format($monthly, 2) ?> ريال</td>
                                </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-6 bg-gray-50 rounded-2xl">
                        <p class="text-gray-500">لا توجد بيانات كافية لخطة السداد.</p>
                    </div>
                <?php endif; ?>
            </section>
            <?php endif; ?>

        </main>
    </div>
</div>

<!-- طبقة خلفية للجوال -->
<div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden" onclick="toggleSidebar()"></div>

<script>
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    function toggleSidebar() {
        sidebar.classList.toggle('hidden');
        sidebar.classList.toggle('fixed');
        sidebar.classList.toggle('inset-y-0');
        sidebar.classList.toggle('right-0');
        overlay.classList.toggle('hidden');
    }

    mobileMenuBtn.addEventListener('click', toggleSidebar);
    overlay.addEventListener('click', toggleSidebar);
</script>

</body>
</html>