<?php
session_start();
$pageTitle = "لوحة التحكم";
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
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

<div class="flex min-h-screen relative">
    <!-- الشريط الجانبي -->
    <aside id="sidebar" class="fixed inset-y-0 right-0 z-30 w-64 bg-purple-900 text-white shadow-2xl transform transition-transform duration-300 translate-x-0 lg:translate-x-0">
        <!-- رأس الشريط -->
        <div class="flex items-center justify-between px-6 h-20 border-b border-purple-800 bg-purple-950">
            <div>
                <h1 class="text-xl font-black text-purple-300">صندوق الأسرة</h1>
            </div>
            <button id="closeSidebarBtn" class="lg:hidden text-purple-300 hover:text-white">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- روابط التنقل -->
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <a href="/family_fund/views/users/dashboard_views.php" class="flex items-center px-4 py-3 text-white bg-purple-700 rounded-lg shadow-lg transition">
                <i class="fas fa-home ml-3"></i> <span class="font-bold">الرئيسية</span>
            </a>
            <a href="/family_fund/views/users/loans_create_view.php" class="flex items-center px-4 py-3 text-purple-200 hover:text-white hover:bg-purple-800 rounded-lg transition">
                <i class="fas fa-hand-holding-usd ml-3"></i> <span>طلبات التمويل</span>
            </a>
            <a href="/family_fund/user/deposit.php" class="flex items-center px-4 py-3 text-purple-200 hover:text-white hover:bg-purple-800 rounded-lg transition">
                <i class="fas fa-wallet ml-3"></i> <span>الإيداعات</span>
            </a>
            <a href="/family_fund/views/users/notifications_view.php" class="flex items-center px-4 py-3 text-purple-200 hover:text-white hover:bg-purple-800 rounded-lg transition">
                <i class="fas fa-bell ml-3"></i> <span>الإشعارات</span>
            </a>
            <a href="/family_fund/views/users/profile_view.php" class="flex items-center px-4 py-3 text-purple-200 hover:text-white hover:bg-purple-800 rounded-lg transition">
                <i class="fas fa-user-circle ml-3"></i> <span>الملف الشخصي</span>
            </a>
        </nav>

        <!-- تذييل الشريط -->
        <div class="p-4 border-t border-purple-800 bg-purple-950">
            <a href="/family_fund/user/logout.php" class="flex items-center px-4 py-2 text-red-400 hover:bg-red-500/10 rounded-lg transition">
                <i class="fas fa-sign-out-alt ml-3"></i> <span>خروج</span>
            </a>
        </div>
    </aside>

    <!-- المحتوى الرئيسي -->
    <div class="flex-1 flex flex-col min-h-screen lg:mr-64 transition-all duration-300" id="mainContent">
        
        <!-- هيدر علوي -->
        <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200 shadow-sm sticky top-0 z-10">
            <div class="flex items-center">
                <button id="toggleSidebarBtn" class="text-gray-500 hover:bg-gray-100 hover:text-purple-600 p-2 rounded-lg transition focus:outline-none ml-4">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <h2 class="text-xl font-bold text-gray-700">لوحة التحكم</h2>
            </div>

            <div class="flex items-center gap-4">
                <div class="text-left hidden sm:block">
                    <p class="text-sm font-bold text-gray-700"><?= htmlspecialchars($_SESSION['user_name'] ?? 'المستخدم') ?></p>
                    <p class="text-xs text-gray-500">عضو</p>
                </div>
                <div class="h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 font-bold border border-purple-200">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </header>

        <!-- المحتوى -->
        <main class="flex-1 p-6 space-y-8">
            
            <!-- المجموعة الأولى: الترحيب والإحصائيات السريعة -->
            <section class="bg-gradient-to-r from-purple-600 to-purple-700 rounded-2xl shadow-lg p-6 md:p-8 text-white">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-2xl md:text-3xl font-black mb-2">مرحباً بك، <?= htmlspecialchars($_SESSION['user_name'] ?? 'المستخدم') ?>!</h1>
                        <p class="text-purple-100 text-sm md:text-base">مرحباً بك في صندوق الأسرة للتكافل والاستدامة. هذه لمحة سريعة عن حسابك.</p>
                    </div>
                    <div class="flex-shrink-0">
                        <span class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full text-sm border border-white/20">
                            <i class="fas fa-circle text-green-400 text-xs"></i>
                            الحالة: نشط
                        </span>
                    </div>
                </div>
            </section>

            <!-- المجموعة الثانية: بطاقات الإحصائيات -->
            <section>
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-chart-bar"></i>
                    </span>
                    ملخص الحساب
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- بطاقة الرصيد -->
                    <div class="card border-t-4 border-purple-500 p-6 rounded-2xl hover:shadow-lg transition">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">الرصيد المتاح</p>
                                <h3 class="text-2xl font-black text-gray-800 mt-1">500 <span class="text-sm text-gray-500">ر.س</span></h3>
                            </div>
                            <div class="p-3 bg-purple-50 text-purple-600 rounded-xl">
                                <i class="fas fa-wallet text-xl"></i>
                            </div>
                        </div>
                        <div class="text-xs text-gray-500">
                            <i class="fas fa-arrow-up text-green-500 ml-1"></i> +12% هذا الشهر
                        </div>
                    </div>

                    <!-- بطاقة الطلبات -->
                    <div class="card border-t-4 border-green-500 p-6 rounded-2xl hover:shadow-lg transition">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">الطلبات النشطة</p>
                                <h3 class="text-2xl font-black text-gray-800 mt-1">2 <span class="text-sm text-gray-500">طلب</span></h3>
                            </div>
                            <div class="p-3 bg-green-50 text-green-600 rounded-xl">
                                <i class="fas fa-coins text-xl"></i>
                            </div>
                        </div>
                        <div class="text-xs text-gray-500">
                            <i class="fas fa-clock text-yellow-500 ml-1"></i> 1 قيد المراجعة
                        </div>
                    </div>

                    <!-- بطاقة الإشعارات -->
                    <div class="card border-t-4 border-purple-500 p-6 rounded-2xl hover:shadow-lg transition">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">الإشعارات</p>
                                <h3 class="text-2xl font-black text-gray-800 mt-1">3 <span class="text-sm text-gray-500">جديد</span></h3>
                            </div>
                            <div class="p-3 bg-purple-50 text-purple-600 rounded-xl">
                                <i class="fas fa-bell text-xl"></i>
                            </div>
                        </div>
                        <div class="text-xs text-gray-500">
                            <i class="fas fa-info-circle text-purple-500 ml-1"></i> آخر إشعار اليوم
                        </div>
                    </div>

                    <!-- بطاقة العضوية -->
                    <div class="card border-t-4 border-amber-500 p-6 rounded-2xl hover:shadow-lg transition">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">العضوية</p>
                                <h3 class="text-2xl font-black text-gray-800 mt-1">نشطة</h3>
                            </div>
                            <div class="p-3 bg-amber-50 text-amber-600 rounded-xl">
                                <i class="fas fa-id-card text-xl"></i>
                            </div>
                        </div>
                        <div class="text-xs text-gray-500">
                            <i class="fas fa-calendar-check text-green-500 ml-1"></i> صالحة حتى 2025
                        </div>
                    </div>
                </div>
            </section>

            <!-- المجموعة الثالثة: روابط سريعة -->
            <section class="bg-white rounded-2xl shadow-sm border border-purple-100 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-link"></i>
                    </span>
                    إجراءات سريعة
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="/family_fund/views/users/loans_create_view.php" class="card p-5 text-center hover:bg-purple-50 transition group border border-gray-100 hover:border-purple-200 rounded-2xl">
                        <div class="w-14 h-14 bg-purple-100 text-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-3 group-hover:bg-purple-600 group-hover:text-white transition">
                            <i class="fas fa-hand-holding-usd text-2xl"></i>
                        </div>
                        <h3 class="font-bold text-gray-800 mb-1">طلب تمويل</h3>
                        <p class="text-xs text-gray-500">تقديم طلب قرض جديد</p>
                    </a>
                    <a href="/family_fund/user/deposit.php" class="card p-5 text-center hover:bg-purple-50 transition group border border-gray-100 hover:border-purple-200 rounded-2xl">
                        <div class="w-14 h-14 bg-purple-100 text-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-3 group-hover:bg-purple-600 group-hover:text-white transition">
                            <i class="fas fa-piggy-bank text-2xl"></i>
                        </div>
                        <h3 class="font-bold text-gray-800 mb-1">إيداع جديد</h3>
                        <p class="text-xs text-gray-500">تسجيل إيداع مالي</p>
                    </a>
                    <a href="/family_fund/views/users/notifications_view.php" class="card p-5 text-center hover:bg-purple-50 transition group border border-gray-100 hover:border-purple-200 rounded-2xl">
                        <div class="w-14 h-14 bg-purple-100 text-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-3 group-hover:bg-purple-600 group-hover:text-white transition">
                            <i class="fas fa-bell text-2xl"></i>
                        </div>
                        <h3 class="font-bold text-gray-800 mb-1">الإشعارات</h3>
                        <p class="text-xs text-gray-500">متابعة آخر التحديثات</p>
                    </a>
                    <a href="/family_fund/views/users/profile_view.php" class="card p-5 text-center hover:bg-purple-50 transition group border border-gray-100 hover:border-purple-200 rounded-2xl">
                        <div class="w-14 h-14 bg-purple-100 text-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-3 group-hover:bg-purple-600 group-hover:text-white transition">
                            <i class="fas fa-user-circle text-2xl"></i>
                        </div>
                        <h3 class="font-bold text-gray-800 mb-1">الملف الشخصي</h3>
                        <p class="text-xs text-gray-500">تعديل بيانات الحساب</p>
                    </a>
                </div>
            </section>

        </main>
    </div>
</div>

<!-- سكربت التحكم بالشريط الجانبي -->
<script>
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggleSidebarBtn');
    const closeBtn = document.getElementById('closeSidebarBtn');
    const mainContent = document.getElementById('mainContent');

    function openSidebar() {
        sidebar.classList.remove('translate-x-full');
        sidebar.classList.add('translate-x-0');
        mainContent.classList.add('lg:mr-64');
    }

    function closeSidebar() {
        sidebar.classList.add('translate-x-full');
        sidebar.classList.remove('translate-x-0');
        mainContent.classList.remove('lg:mr-64');
    }

    toggleBtn.addEventListener('click', () => {
        if (sidebar.classList.contains('translate-x-full')) {
            openSidebar();
        } else {
            closeSidebar();
        }
    });

    closeBtn.addEventListener('click', closeSidebar);

    // الاستجابة لحجم الشاشة
    function handleResize() {
        if (window.innerWidth >= 1024) {
            openSidebar();
        } else {
            closeSidebar();
        }
    }

    window.addEventListener('resize', handleResize);
    handleResize(); // تطبيق الحالة الابتدائية
</script>

</body>
</html>