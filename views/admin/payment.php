<?php
// views/admin/deposit_requests.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header("Location: /family_fund/admin/login.php");
    exit;
}
$pageTitle = "إدارة الإيداعات";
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
            <a href="/family_fund/admin/dashboard.php" class="flex items-center px-4 py-3 text-purple-200 hover:text-white hover:bg-purple-800 rounded-lg transition">
                <i class="fas fa-tachometer-alt ml-3"></i> <span>الرئيسية</span>
            </a>
            <a href="/family_fund/views/admin/approved_members.php" class="flex items-center px-4 py-3 text-purple-200 hover:text-white hover:bg-purple-800 rounded-lg transition">
                <i class="fas fa-users ml-3"></i> <span>إدارة الأعضاء</span>
            </a>
            <a href="/family_fund/views/admin/loan_requests.php" class="flex items-center px-4 py-3 text-purple-200 hover:text-white hover:bg-purple-800 rounded-lg transition">
                <i class="fas fa-coins ml-3"></i> <span>طلبات التمويل</span>
            </a>
            <a href="/family_fund/admin/deposit_requests.php" class="flex items-center px-4 py-3 text-white bg-purple-700 rounded-lg shadow-lg transition">
                <i class="fas fa-piggy-bank ml-3"></i> <span class="font-bold">طلبات الإيداع</span>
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
                <i class="fas fa-piggy-bank text-purple-600 ml-2"></i> إدارة الإيداعات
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
            
            <!-- المجموعة الأولى: ملخص سريع -->
            <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 p-6 md:p-8">
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-black text-gray-800 flex items-center gap-3">
                            <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                                <i class="fas fa-chart-line"></i>
                            </span>
                            ملخص الإيداعات
                        </h2>
                        <p class="text-gray-500 text-sm mt-2">مراجعة والتحكم في جميع الحركات المالية الواردة</p>
                    </div>
                    <div class="bg-purple-50 border border-purple-200 rounded-2xl p-5 flex items-center gap-4">
                        <div class="bg-purple-100 p-3 rounded-xl text-purple-600">
                            <i class="fas fa-coins text-xl"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">إجمالي الإيداعات</p>
                            <p class="text-2xl font-black text-gray-800"><?= isset($total_payments) ? number_format($total_payments, 0) : '0' ?></p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- المجموعة الثانية: البحث والفلترة -->
            <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-filter"></i>
                    </span>
                    تصفية الإيداعات
                </h2>
                <form method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-4">
                    <!-- بحث -->
                    <div class="md:col-span-4">
                        <label class="block font-bold text-gray-800 text-base mb-2">بحث عام</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-gray-500 text-xl"></i>
                            </div>
                            <input name="keyword" type="text" class="w-full border-2 border-gray-400 bg-white pr-12 py-4 text-base rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 outline-none transition" placeholder="الاسم، رقم العضوية، رقم العملية...">
                        </div>
                    </div>
                    <!-- نوع العملية -->
                    <div class="md:col-span-2">
                        <label class="block font-bold text-gray-800 text-base mb-2">نوع العملية</label>
                        <select name="type" class="w-full border-2 border-gray-400 bg-white px-4 py-4 text-base rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 outline-none transition">
                            <option value="">جميع الأنواع</option>
                            <option value="subscription">اشتراك</option>
                            <option value="loan_payment">سداد قرض</option>
                            <option value="deposit">إيداع عام</option>
                        </select>
                    </div>
                    <!-- الحالة -->
                    <div class="md:col-span-2">
                        <label class="block font-bold text-gray-800 text-base mb-2">حالة الطلب</label>
                        <select name="status" class="w-full border-2 border-gray-400 bg-white px-4 py-4 text-base rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 outline-none transition">
                            <option value="">جميع الحالات</option>
                            <option value="pending">قيد المراجعة</option>
                            <option value="approved">مقبول</option>
                            <option value="rejected">مرفوض</option>
                        </select>
                    </div>
                    <!-- من تاريخ -->
                    <div class="md:col-span-2">
                        <label class="block font-bold text-gray-800 text-base mb-2">من تاريخ</label>
                        <input type="date" name="from_date" class="w-full border-2 border-gray-400 bg-white px-4 py-4 text-base rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 outline-none transition">
                    </div>
                    <!-- أزرار -->
                    <div class="md:col-span-2 flex items-end gap-2">
                        <button type="submit" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white font-bold py-4 px-4 rounded-2xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5 text-base">
                            <i class="fas fa-search ml-1"></i> بحث
                        </button>
                    </div>
                </form>
            </section>

            <!-- المجموعة الثالثة: جدول الإيداعات -->
            <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 overflow-hidden">
                <div class="p-6 md:p-8 border-b border-gray-200 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                    <h2 class="text-xl font-black text-gray-800 flex items-center gap-3">
                        <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-table"></i>
                        </span>
                        قائمة الإيداعات
                    </h2>
                    <span class="text-sm text-gray-500">عدد النتائج: <strong><?= isset($payments) ? count($payments) : 0 ?></strong></span>
                </div>

                <?php if (!empty($payments)): ?>
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b-2 border-gray-200">
                                    <th class="p-4 text-right font-bold text-gray-700 text-base">#</th>
                                    <th class="p-4 text-right font-bold text-gray-700 text-base">بيانات العضو</th>
                                    <th class="p-4 text-right font-bold text-gray-700 text-base">اسم المودع</th>
                                    <th class="p-4 text-right font-bold text-gray-700 text-base">المبلغ</th>
                                    <th class="p-4 text-right font-bold text-gray-700 text-base">النوع / الطريقة</th>
                                    <th class="p-4 text-right font-bold text-gray-700 text-base">التاريخ</th>
                                    <th class="p-4 text-center font-bold text-gray-700 text-base">الحالة</th>
                                    <th class="p-4 text-center font-bold text-gray-700 text-base">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php foreach ($payments as $p): ?>
                                    <tr class="hover:bg-purple-50 transition">
                                        <td class="p-4 text-sm font-mono text-gray-500"><?= $p['id'] ?></td>
                                        <td class="p-4">
                                            <div class="flex flex-col">
                                                <span class="font-bold text-gray-800 text-sm"><?= htmlspecialchars($p['user_name'] ?? '-') ?></span>
                                                <span class="text-xs text-purple-600 bg-purple-50 px-2 py-0.5 rounded-lg mt-1 w-fit">#<?= $p['member_id'] ?? '-' ?></span>
                                            </div>
                                        </td>
                                        <td class="p-4 text-sm text-gray-700"><?= htmlspecialchars($p['depositor_name'] ?? '-') ?></td>
                                        <td class="p-4 text-sm font-bold text-gray-800"><?= number_format($p['amount'] ?? 0, 2) ?> <span class="text-gray-500 text-xs">ر.ي</span></td>
                                        <td class="p-4 text-sm">
                                            <div><?= htmlspecialchars($p['payment_type'] ?? '-') ?></div>
                                            <div class="text-xs text-gray-400"><?= htmlspecialchars($p['method'] ?? '-') ?></div>
                                        </td>
                                        <td class="p-4 text-sm text-gray-500 whitespace-nowrap"><?= date('Y-m-d', strtotime($p['created_at'] ?? '')) ?></td>
                                        <td class="p-4 text-center">
                                            <?php 
                                                $status = $p['status'] ?? 'pending';
                                                $badgeClass = 'badge-pending';
                                                $statusText = 'قيد المراجعة';
                                                $statusIcon = 'fa-clock';
                                                if ($status === 'approved') {
                                                    $badgeClass = 'badge-approved';
                                                    $statusText = 'مقبول';
                                                    $statusIcon = 'fa-check-circle';
                                                } elseif ($status === 'rejected') {
                                                    $badgeClass = 'badge-rejected';
                                                    $statusText = 'مرفوض';
                                                    $statusIcon = 'fa-times-circle';
                                                }
                                            ?>
                                            <span class="badge <?= $badgeClass ?>">
                                                <i class="fas <?= $statusIcon ?> text-xs"></i> <?= $statusText ?>
                                            </span>
                                        </td>
                                        <td class="p-4 text-center">
                                            <form action="/family_fund/admin/payment_view.php" method="POST" class="inline">
                                                <input type="hidden" name="payment_id" value="<?= $p['id'] ?>">
                                                <button type="submit" class="btn btn-outline btn-sm">
                                                    <i class="fas fa-eye ml-1"></i> عرض
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="flex items-center justify-center py-20">
                        <div class="text-center max-w-md">
                            <div class="w-24 h-24 bg-purple-50 rounded-full flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-file-invoice text-purple-300 text-4xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-3">لا توجد إيداعات</h3>
                            <p class="text-gray-500 text-lg">لم يتم العثور على أي إيداعات تطابق معايير البحث المحددة.</p>
                        </div>
                    </div>
                <?php endif; ?>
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