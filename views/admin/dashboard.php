<?php
//session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: /family_fund/admin/login.php");
    exit;
}

// المتغيرات $stats و $recent يُفترض أنهما قادمان من المتحكم أو الكود السابق
// إذا لم تكن معرفة، يمكنك إضافتها هنا أو تركها كما هي.

$pageTitle = "لوحة الإدارة";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= $pageTitle ?> | صندوق الأسرة</title>
    
    <!-- ملف التصميم الموحد -->
    <link rel="stylesheet" href="http://localhost:5173/src/styles/main.css">
      <script type="module" src="./src/main.js"></script>

    <!-- Font Awesome -->
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: var(--font-family-base); }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

<div class="flex h-screen overflow-hidden">

    <!-- الشريط الجانبي الإداري -->
    <aside id="sidebar" class="bg-purple-900 text-white w-64 flex-shrink-0 flex flex-col z-50 fixed md:relative h-full shadow-2xl transition-transform duration-300 transform translate-x-0 lg:translate-x-0">
        
        <!-- رأس الشريط -->
        <div class="h-16 flex items-center justify-center border-b border-purple-800">
            <h2 class="text-xl font-black text-purple-300 flex items-center gap-2">
                <i class="fas fa-building"></i> لوحة الإدارة
            </h2>
        </div>

        <!-- روابط التنقل -->
        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1 no-scrollbar">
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

        <!-- تذييل الشريط (تسجيل الخروج) -->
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
                <i class="fas fa-tachometer-alt text-purple-600 ml-2"></i> لوحة الإدارة
            </h1>
            <div class="flex items-center gap-3">
                <div class="text-left hidden sm:block">
                    <p class="text-sm font-bold text-gray-800"><?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?></p>
                    <p class="text-xs text-gray-500">مشرف النظام</p>
                </div>
                <div class="h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 font-bold border border-purple-200">
                    <i class="fas fa-user-shield"></i>
                </div>
            </div>
        </header>

        <!-- المحتوى -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6 lg:p-10 space-y-10">
            
            <!-- المجموعة الأولى: الإحصائيات -->
            <section>
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-chart-pie"></i>
                    </span>
                    ملخص الحالة
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- قيد المراجعة -->
                    <div class="card border-t-4 border-yellow-500 p-6 rounded-2xl hover:shadow-lg transition">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">قيد المراجعة</p>
                                <h3 class="text-3xl font-black text-gray-800 mt-1"><?= $stats['pending'] ?? 0 ?></h3>
                            </div>
                            <div class="p-3 bg-yellow-50 text-yellow-600 rounded-xl">
                                <i class="fas fa-clock text-xl"></i>
                            </div>
                        </div>
                    </div>
                    <!-- تحت المراجعة -->
                    <div class="card border-t-4 border-blue-500 p-6 rounded-2xl hover:shadow-lg transition">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">تحت المراجعة</p>
                                <h3 class="text-3xl font-black text-gray-800 mt-1"><?= $stats['under_review'] ?? 0 ?></h3>
                            </div>
                            <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                                <i class="fas fa-search text-xl"></i>
                            </div>
                        </div>
                    </div>
                    <!-- مقبولة -->
                    <div class="card border-t-4 border-green-500 p-6 rounded-2xl hover:shadow-lg transition">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">مقبولة</p>
                                <h3 class="text-3xl font-black text-gray-800 mt-1"><?= $stats['approved'] ?? 0 ?></h3>
                            </div>
                            <div class="p-3 bg-green-50 text-green-600 rounded-xl">
                                <i class="fas fa-check-circle text-xl"></i>
                            </div>
                        </div>
                    </div>
                    <!-- مرفوضة -->
                    <div class="card border-t-4 border-red-500 p-6 rounded-2xl hover:shadow-lg transition">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">مرفوضة</p>
                                <h3 class="text-3xl font-black text-gray-800 mt-1"><?= $stats['rejected'] ?? 0 ?></h3>
                            </div>
                            <div class="p-3 bg-red-50 text-red-600 rounded-xl">
                                <i class="fas fa-times-circle text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- المجموعة الثانية: أحدث الطلبات -->
            <section>
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-list"></i>
                    </span>
                    أحدث الطلبات
                </h2>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-5 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="font-bold text-lg text-gray-800">طلبات الانضمام الأخيرة</h3>
                        <a href="#" class="btn btn-outline btn-sm">
                            عرض الكل
                        </a>
                    </div>
                    
                    <?php if (empty($recent)): ?>
                        <div class="p-8 text-center text-gray-500">لا توجد طلبات حديثة</div>
                    <?php else: ?>
                        <div class="divide-y divide-gray-100">
                            <?php foreach ($recent as $r): ?>
                                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center p-4 hover:bg-purple-50 transition-colors">
                                    <div class="flex items-center gap-3 mb-2 sm:mb-0">
                                        <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 font-bold">
                                            <?= mb_substr($r['full_name'] ?? '?', 0, 1) ?>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-800"><?= htmlspecialchars($r['full_name'] ?? '—') ?></div>
                                            <div class="text-sm text-gray-500 flex items-center gap-2">
                                                <span class="font-mono bg-gray-100 px-2 rounded text-xs">#<?= $r['id'] ?></span>
                                                <span><?= htmlspecialchars($r['email'] ?? '') ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-4 w-full sm:w-auto justify-between sm:justify-end">
                                        <span class="text-sm text-gray-500 bg-gray-50 px-3 py-1 rounded-full">
                                            <?= htmlspecialchars($r['submitted_at'] ?? '') ?>
                                        </span>
                                        <a href="/family_fund/admin/application.php?id=<?= $r['id'] ?>" class="btn btn-outline btn-sm">
                                            <i class="fas fa-eye ml-1"></i> عرض
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

        </main>
    </div>
</div>

<!-- طبقة خلفية للجوال -->
<div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden"></div>

<script>
    // التحكم بالقائمة الجانبية على الموبايل
    const btn = document.getElementById('mobileMenuBtn');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    function toggleSidebar() {
        sidebar.classList.toggle('hidden');
        sidebar.classList.toggle('fixed');
        sidebar.classList.toggle('inset-y-0');
        sidebar.classList.toggle('right-0');
        overlay.classList.toggle('hidden');
    }

    btn.addEventListener('click', toggleSidebar);
    overlay.addEventListener('click', toggleSidebar);
</script>

</body>
</html>