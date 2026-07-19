<?php
// views/admin/application_view.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header("Location: /family_fund/admin/login.php");
    exit;
}
$pageTitle = "عرض الطلب #" . htmlspecialchars($application['id'] ?? '—');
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
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
            line-height: 1.6;
        }
        .badge-pending { background-color: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
        .badge-approved { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .badge-rejected { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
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
            <a href="/family_fund/admin/dashboard.php" class="flex items-center px-4 py-3 text-white bg-purple-700 rounded-lg shadow-lg transition">
                <i class="fas fa-tachometer-alt ml-3"></i> <span class="font-bold">الرئيسية</span>
            </a>
            <a href="/family_fund/views/admin/approved_members.php" class="flex items-center px-4 py-3 text-purple-200 hover:text-white hover:bg-purple-800 rounded-lg transition">
                <i class="fas fa-users ml-3"></i> <span>إدارة الأعضاء</span>
            </a>
            <a href="/family_fund/views/admin/loan_requests.php" class="flex items-center px-4 py-3 text-purple-200 hover:text-white hover:bg-purple-800 rounded-lg transition">
                <i class="fas fa-coins ml-3"></i> <span>طلبات التمويل</span>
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
                <i class="fas fa-file-invoice text-purple-600 ml-2"></i> عرض الطلب
            </h1>
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-500">رقم الطلب: <strong class="text-purple-600">#<?= htmlspecialchars($application['id']) ?></strong></span>
            </div>
        </header>

        <!-- المحتوى -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6 lg:p-10 space-y-8">
            
            <!-- صف العنوان وزر العودة -->
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-black text-purple-600">
                        <i class="fas fa-file-invoice ml-2"></i> طلب #<?= htmlspecialchars($application['id']) ?>
                    </h1>
                    <p class="text-gray-500 text-sm mt-1">تاريخ التقديم: <?= htmlspecialchars($application['submitted_at'] ?? '—') ?></p>
                </div>
                <div class="flex items-center gap-3">
                    <?php 
                        $status = $application['application_status'] ?? 'pending';
                        $badgeClass = 'badge-pending';
                        $statusText = 'قيد المراجعة';
                        if ($status === 'approved') { $badgeClass = 'badge-approved'; $statusText = 'مقبول'; }
                        elseif ($status === 'rejected') { $badgeClass = 'badge-rejected'; $statusText = 'مرفوض'; }
                    ?>
                    <span class="badge <?= $badgeClass ?>"><?= $statusText ?></span>
                    <a href="/family_fund/admin/dashboard.php" class="btn btn-outline btn-sm flex items-center gap-2">
                        <i class="fas fa-arrow-right"></i>
                        <span>العودة</span>
                    </a>
                </div>
            </div>

            <!-- رسالة نجاح -->
            <?php if (!empty($_SESSION['flash'])): ?>
                <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-2xl flex items-center gap-2">
                    <i class="fas fa-check-circle text-green-500"></i>
                    <?= htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?>
                </div>
            <?php endif; ?>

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
                            <span class="font-bold text-gray-700">المقدم:</span>
                            <span class="text-gray-900"><?= htmlspecialchars($application['full_name'] ?? '—') ?></span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="font-bold text-gray-700">البريد الإلكتروني:</span>
                            <span class="text-gray-900"><?= htmlspecialchars($application['email'] ?? '—') ?></span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="font-bold text-gray-700">الهاتف:</span>
                            <span class="text-gray-900"><?= htmlspecialchars($application['phone_primary'] ?? '—') ?></span>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="font-bold text-gray-700">مبلغ الاشتراك:</span>
                            <span class="text-purple-600 font-bold"><?= htmlspecialchars($application['monthly_income'] ?? '—') ?> ريال</span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="font-bold text-gray-700">تاريخ متوقع:</span>
                            <span class="text-gray-900"><?= htmlspecialchars($application['expected_completion'] ?? '—') ?></span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- المجموعة الثانية: المرفقات -->
            <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-paperclip"></i>
                    </span>
                    المرفقات
                </h2>
                <?php if (!empty($application_files)): ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?php foreach ($application_files as $att): ?>
                            <div class="card border border-purple-100 p-4 rounded-2xl flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-file"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800"><?= htmlspecialchars($att['file_type'] ?? 'مرفق') ?></p>
                                        <p class="text-xs text-gray-500"><?= basename($att['file_path']) ?></p>
                                    </div>
                                </div>
                                <a href="/family_fund/<?= htmlspecialchars($att['file_path']) ?>" target="_blank" class="btn btn-outline btn-sm">
                                    <i class="fas fa-eye ml-1"></i> عرض
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8 bg-gray-50 rounded-2xl">
                        <p class="text-gray-500">لا توجد مرفقات</p>
                    </div>
                <?php endif; ?>
            </section>

            <!-- المجموعة الثالثة: ملاحظات المراجعة -->
            <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-clipboard-check"></i>
                    </span>
                    ملاحظات المراجعة
                </h2>
                <div class="bg-gray-50 border border-gray-200 rounded-2xl p-5 min-h-[100px]">
                    <?= nl2br(htmlspecialchars($application['review_notes'] ?? '—')) ?>
                </div>
            </section>

            <!-- المجموعة الرابعة: إجراءات المراجعة -->
            <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-tasks"></i>
                    </span>
                    إجراءات المراجعة
                </h2>
                <form action="/family_fund/admin/action.php" method="POST" class="space-y-8">
                    <input type="hidden" name="application_id" value="<?= htmlspecialchars($application['id']) ?>">
                    
                    <!-- حقل الملاحظات كبير وواضح -->
                    <div class="form-group">
                        <label class="block font-bold text-gray-800 text-lg mb-3">ملاحظات للإخطار (اختياري)</label>
                        <textarea name="notes" rows="5" 
                                  class="w-full border-2 border-gray-400 bg-gray-50 py-5 px-4 text-base rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 outline-none transition resize-y"
                                  placeholder="أضف ملاحظة تظهر للمستخدم مع إشعار القبول أو الرفض..."></textarea>
                    </div>

                    <!-- الأزرار -->
                    <div class="flex flex-wrap items-center gap-5">
                        <!-- زر القبول (Elevated) -->
                        <button type="submit" name="action" value="approve" 
                                class="flex-1 min-w-[140px] bg-purple-600 hover:bg-purple-700 text-white font-black text-lg py-5 px-8 rounded-2xl shadow-xl hover:shadow-2xl transition transform hover:-translate-y-1 flex items-center justify-center gap-3">
                            <i class="fas fa-check-circle text-xl"></i>
                            <span>قبول الطلب</span>
                        </button>
                        
                        <!-- زر الرفض (Danger) -->
                        <button type="submit" name="action" value="reject" 
                                onclick="return confirm('هل أنت متأكد من رفض الطلب؟')"
                                class="flex-1 min-w-[140px] bg-red-600 hover:bg-red-700 text-white font-black text-lg py-5 px-8 rounded-2xl shadow-xl hover:shadow-2xl transition transform hover:-translate-y-1 flex items-center justify-center gap-3">
                            <i class="fas fa-times-circle text-xl"></i>
                            <span>رفض الطلب</span>
                        </button>
                    </div>
                </form>
            </section>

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