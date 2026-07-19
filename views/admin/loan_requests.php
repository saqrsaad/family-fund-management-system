<?php
// views/admin/loan_requests.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header("Location: /family_fund/admin/login.php");
    exit;
}
$pageTitle = "طلبات التمويل - الإدارة";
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
        /* ضمان ظهور ألوان البادج */
        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
            line-height: 1.6;
        }
        .badge-pending { background-color: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
        .badge-review { background-color: #ffedd5; color: #9a3412; border: 1px solid #fed7aa; }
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
                <i class="fas fa-coins text-purple-600 ml-2"></i> طلبات التمويل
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
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6 lg:p-10 space-y-8">
            
            <!-- المجموعة الأولى: البحث والفلترة -->
            <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-filter"></i>
                    </span>
                    بحث وتصفية
                </h2>
                <form method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-4">
                    <!-- حقل البحث -->
                    <div class="md:col-span-6">
                        <label class="block font-bold text-gray-800 text-base mb-2">بحث</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-gray-500 text-xl"></i>
                            </div>
                            <input type="text" name="search" value="<?= htmlspecialchars($_POST['search'] ?? '') ?>" placeholder="ابحث باسم العضو، رقم العضوية، أو اسم المستخدم..." class="w-full border-2 border-gray-400 bg-white pr-12 py-4 text-base rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 outline-none transition">
                        </div>
                    </div>
                    <!-- فلترة الحالة -->
                    <div class="md:col-span-3">
                        <label class="block font-bold text-gray-800 text-base mb-2">الحالة</label>
                        <select name="status" class="w-full border-2 border-gray-400 bg-white px-4 py-4 text-base rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 outline-none transition">
                            <option value="">كل الحالات</option>
                            <option value="pending" <?= (($_POST['status'] ?? '') === 'pending') ? 'selected' : '' ?>>قيد المراجعة</option>
                            <option value="under_review" <?= (($_POST['status'] ?? '') === 'under_review') ? 'selected' : '' ?>>طلب مستند</option>
                            <option value="approved" <?= (($_POST['status'] ?? '') === 'approved') ? 'selected' : '' ?>>مقبول</option>
                            <option value="rejected" <?= (($_POST['status'] ?? '') === 'rejected') ? 'selected' : '' ?>>مرفوض</option>
                        </select>
                    </div>
                    <!-- أزرار التحكم -->
                    <div class="md:col-span-3 flex items-end gap-3">
                        <button type="submit" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white font-bold py-4 px-6 rounded-2xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5 text-base">
                            <i class="fas fa-search ml-1"></i> بحث
                        </button>
                        <a href="/family_fund/admin/loan_requests.php" class="flex-1 border-2 border-purple-600 text-purple-600 font-bold py-4 px-6 rounded-2xl hover:bg-purple-600 hover:text-white transition text-base text-center">
                            <i class="fas fa-redo ml-1"></i> إعادة ضبط
                        </a>
                    </div>
                </form>
            </section>

            <!-- المجموعة الثانية: جدول طلبات التمويل -->
            <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 overflow-hidden">
                <div class="p-6 md:p-8 border-b border-gray-200">
                    <h2 class="text-xl font-black text-gray-800 flex items-center gap-3">
                        <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-table"></i>
                        </span>
                        قائمة الطلبات
                    </h2>
                </div>

                <?php if (empty($loans)): ?>
                    <!-- حالة عدم وجود طلبات -->
                    <div class="flex items-center justify-center py-20">
                        <div class="text-center max-w-md">
                            <div class="w-24 h-24 bg-purple-50 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-file-invoice text-purple-300 text-4xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-3">لا توجد طلبات</h3>
                            <p class="text-gray-500 text-lg">لم يتم تقديم أي طلب تمويل مطابق للبحث أو التصفية الحالية.</p>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b-2 border-gray-200">
                                    <th class="p-4 text-right font-bold text-gray-700 text-base">#</th>
                                    <th class="p-4 text-right font-bold text-gray-700 text-base">العضو</th>
                                    <th class="p-4 text-right font-bold text-gray-700 text-base">رقم العضوية</th>
                                    <th class="p-4 text-right font-bold text-gray-700 text-base">نوع الطلب</th>
                                    <th class="p-4 text-right font-bold text-gray-700 text-base">المبلغ</th>
                                    <th class="p-4 text-center font-bold text-gray-700 text-base">الحالة</th>
                                    <th class="p-4 text-right font-bold text-gray-700 text-base">تاريخ التقديم</th>
                                    <th class="p-4 text-center font-bold text-gray-700 text-base">إجراءات</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php foreach ($loans as $loan): ?>
                                    <tr class="hover:bg-purple-50 transition">
                                        <td class="p-4 text-sm font-mono"><?= $loan['loan_id'] ?></td>
                                        <td class="p-4 text-sm font-bold text-gray-800"><?= htmlspecialchars($loan['full_name'] ?? '-') ?></td>
                                        <td class="p-4 text-sm font-mono"><?= htmlspecialchars($loan['member_number'] ?? '-') ?></td>
                                        <td class="p-4 text-sm"><?= htmlspecialchars($loan['request_type']) ?></td>
                                        <td class="p-4 text-sm font-medium"><?= $loan['amount'] ? number_format($loan['amount'],2) : '-' ?> ر.س</td>
                                        <td class="p-4 text-center">
                                            <?php 
                                                $status = $loan['status'] ?? 'pending';
                                                $badgeClass = 'badge-pending';
                                                $statusText = 'قيد الانتظار';
                                                
                                                if ($status === 'under_review') {
                                                    $badgeClass = 'badge-review';
                                                    $statusText = 'مطلوب مستند';
                                                } elseif ($status === 'approved') {
                                                    $badgeClass = 'badge-approved';
                                                    $statusText = 'مقبول';
                                                } elseif ($status === 'rejected') {
                                                    $badgeClass = 'badge-rejected';
                                                    $statusText = 'مرفوض';
                                                }
                                            ?>
                                            <span class="badge <?= $badgeClass ?>"><?= $statusText ?></span>
                                        </td>
                                        <td class="p-4 text-sm text-gray-500"><?= $loan['submitted_at'] ?></td>
                                        <td class="p-4 text-center">
                                            <a href="/family_fund/admin/loan_view.php?id=<?= $loan['loan_id'] ?>" class="btn btn-outline btn-sm">
                                                <i class="fas fa-eye ml-1"></i> مراجعة
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>

        </main>
    </div>
</div>

<!-- طبقة خلفية للجوال -->
<div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden" onclick="toggleSidebar()"></div>

<script>
    // التحكم بالقائمة الجانبية على الموبايل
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