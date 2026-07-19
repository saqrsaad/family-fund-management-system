<?php
// views/admin/payment_view.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header("Location: /family_fund/admin/login.php");
    exit;
}
$pageTitle = "تفاصيل عملية الدفع #" . ($payment['id'] ?? '—');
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
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

<div class="flex h-screen overflow-hidden">

    <!-- الشريط الجانبي الإداري -->
    <aside id="sidebar" class="bg-purple-900 text-white w-64 flex-shrink-0 flex flex-col z-50 fixed md:relative h-full shadow-2xl transition-transform duration-300 transform translate-x-0 lg:translate-x-0 no-print">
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
        <header class="bg-white border-b border-gray-200 h-16 flex items-center justify-between px-6 lg:px-10 no-print">
            <button id="mobileMenuBtn" class="md:hidden text-gray-500 hover:text-purple-600 focus:outline-none">
                <i class="fas fa-bars text-xl"></i>
            </button>
            <h1 class="text-xl font-bold text-gray-800 hidden md:block">
                <i class="fas fa-file-invoice-dollar text-purple-600 ml-2"></i> تفاصيل عملية الدفع
            </h1>
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-500">رقم العملية: <strong class="text-purple-600">#<?= $payment['id'] ?? '—' ?></strong></span>
            </div>
        </header>

        <!-- المحتوى -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6 lg:p-10 space-y-8">
            
            <!-- صف العنوان وزر العودة -->
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 no-print">
                <div>
                    <h1 class="text-3xl font-black text-purple-600">
                        <i class="fas fa-file-invoice-dollar ml-2"></i> تفاصيل عملية الدفع
                    </h1>
                    <p class="text-gray-500 text-sm mt-1">تاريخ العملية: <?= $payment['created_at'] ?? '—' ?></p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="/family_fund/admin/deposit_requests.php" class="btn btn-outline btn-sm flex items-center gap-2">
                        <i class="fas fa-arrow-right"></i>
                        <span>العودة للقائمة</span>
                    </a>
                    <button onclick="window.print()" class="btn btn-secondary btn-sm flex items-center gap-2">
                        <i class="fas fa-print"></i>
                        <span>طباعة</span>
                    </button>
                </div>
            </div>

            <!-- شارات الحالة والنوع -->
            <div class="flex flex-wrap gap-3 no-print">
                <?php 
                    $statusBadge = 'badge-pending';
                    $statusIcon = 'fa-clock';
                    $statusText = 'قيد المراجعة';
                    if (($payment['status'] ?? '') === 'approved') { $statusBadge = 'badge-approved'; $statusIcon = 'fa-check-circle'; $statusText = 'مقبول'; }
                    elseif (($payment['status'] ?? '') === 'rejected') { $statusBadge = 'badge-rejected'; $statusIcon = 'fa-times-circle'; $statusText = 'مرفوض'; }
                ?>
                <span class="badge <?= $statusBadge ?>"><i class="fas <?= $statusIcon ?>"></i> <?= $statusText ?></span>
                <span class="badge" style="background-color:#e0f2fe; color:#0369a1; border:1px solid #bae6fd;">
                    <i class="fas fa-tag"></i>
                    <?= ($payment['payment_type'] ?? '') === 'subscription' ? 'اشتراك' : (($payment['payment_type'] ?? '') === 'loan_payment' ? 'سداد قرض' : 'إيداع عام') ?>
                </span>
                <span class="badge" style="background-color:#f3e8ff; color:#7c3aed; border:1px solid #ddd6fe;">
                    <i class="fas fa-credit-card"></i>
                    <?= ($payment['method'] ?? '') === 'bank_transfer' ? 'تحويل بنكي' : (($payment['method'] ?? '') === 'cash' ? 'نقدًا' : 'دفع إلكتروني') ?>
                </span>
            </div>

            <!-- المجموعة الأولى: بيانات العضو وتفاصيل الدفع -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- بطاقة بيانات العضو -->
                <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 p-6 md:p-8">
                    <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                        <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user-circle"></i>
                        </span>
                        بيانات العضو
                    </h2>
                    <div class="space-y-4">
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="font-bold text-gray-700">الاسم الكامل:</span>
                            <span class="text-gray-900"><?= htmlspecialchars($payment['user_name'] ?? '—') ?></span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="font-bold text-gray-700">رقم العضوية:</span>
                            <span class="text-gray-900 font-mono"><?= htmlspecialchars($payment['membership_number'] ?? '—') ?></span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="font-bold text-gray-700">اسم المودع:</span>
                            <span class="text-gray-900"><?= htmlspecialchars($payment['depositor_name'] ?? '—') ?></span>
                        </div>
                    </div>
                </section>

                <!-- بطاقة تفاصيل الدفع -->
                <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 p-6 md:p-8">
                    <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                        <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-receipt"></i>
                        </span>
                        تفاصيل الدفع
                    </h2>
                    <div class="space-y-4">
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="font-bold text-gray-700">رقم السند/العملية:</span>
                            <span class="text-gray-900 font-mono"><?= htmlspecialchars($payment['bank_ref_no'] ?? 'غير محدد') ?></span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="font-bold text-gray-700">رقم الحساب البنكي:</span>
                            <span class="text-gray-900 font-mono"><?= htmlspecialchars($payment['bank_account_no'] ?? 'غير محدد') ?></span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-gray-100">
                            <span class="font-bold text-gray-700">المبلغ المدفوع:</span>
                            <span class="text-purple-600 font-black text-xl"><?= number_format($payment['amount'] ?? 0, 2) ?> ريال</span>
                        </div>
                    </div>
                </section>
            </div>

            <!-- المجموعة الثانية: المرفقات -->
            <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-paperclip"></i>
                    </span>
                    المرفقات
                </h2>
                <?php if (!empty($payment['attachment'])): ?>
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 bg-purple-50 rounded-2xl p-5 border border-purple-200">
                        <div class="w-16 h-16 bg-purple-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-file-invoice text-2xl text-purple-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-gray-900 font-bold mb-1">مستند الدفع</p>
                            <p class="text-gray-600 text-sm">معاينة المرفق المرفق بعملية الدفع</p>
                        </div>
                        <a href="/family_fund/uploads/<?= htmlspecialchars($payment['attachment']) ?>" target="_blank" class="btn btn-outline btn-sm">
                            <i class="fas fa-eye ml-1"></i> عرض المرفق
                        </a>
                    </div>
                <?php else: ?>
                    <div class="text-center py-10 bg-gray-50 rounded-2xl">
                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-file-excel text-3xl text-gray-300"></i>
                        </div>
                        <p class="text-gray-500 font-medium">لا يوجد مرفقات لهذه العملية</p>
                    </div>
                <?php endif; ?>
            </section>

            <!-- المجموعة الثالثة: تحديث الحالة (نموذج) -->
            <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 p-6 md:p-8 no-print">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-edit"></i>
                    </span>
                    تحديث حالة الدفع
                </h2>
                <form method="POST" class="space-y-6">
                    <input type="hidden" name="payment_id" value="<?= $payment['id'] ?>">
                    <input type="hidden" name="update_status" value="1">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="form-group">
                            <label class="form-label text-base">تغيير الحالة</label>
                            <select name="status" class="form-select bg-gray-50 border-gray-300 py-4 text-base rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 outline-none transition">
                                <option value="approved">✅ موافقة</option>
                                <option value="rejected">❌ رفض</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label text-base">ملاحظات</label>
                            <textarea name="notes" rows="4" class="form-textarea bg-gray-50 border-gray-300 py-4 text-base rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 outline-none transition" placeholder="أضف ملاحظات حول عملية الدفع..."></textarea>
                        </div>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row gap-4 pt-4">
                        <button type="submit" class="btn btn-primary px-8 py-4 text-lg">
                            <i class="fas fa-save ml-2"></i> حفظ التعديلات
                        </button>
                        <a href="/family_fund/admin/deposit_requests.php" class="btn btn-outline px-8 py-4 text-lg">
                            <i class="fas fa-arrow-right ml-2"></i> العودة للقائمة
                        </a>
                    </div>
                </form>
            </section>

            <!-- المجموعة الرابعة: معلومات سريعة -->
            <section class="bg-purple-50 rounded-2xl border border-purple-200 p-6 md:p-8 no-print">
                <h2 class="text-xl font-black text-gray-800 mb-4 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-info-circle"></i>
                    </span>
                    معلومات سريعة
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-clock text-gray-500"></i>
                        <span>تاريخ العملية: <strong><?= $payment['created_at'] ?? '—' ?></strong></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-user-check text-gray-500"></i>
                        <span>المودع: <strong><?= htmlspecialchars($payment['depositor_name'] ?? '—') ?></strong></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-tag text-gray-500"></i>
                        <span>النوع: <strong><?= ($payment['payment_type'] ?? '') === 'subscription' ? 'اشتراك' : (($payment['payment_type'] ?? '') === 'loan_payment' ? 'سداد قرض' : 'إيداع') ?></strong></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-credit-card text-gray-500"></i>
                        <span>طريقة الدفع: <strong><?= ($payment['method'] ?? '') === 'bank_transfer' ? 'تحويل بنكي' : (($payment['method'] ?? '') === 'cash' ? 'نقدًا' : 'دفع إلكتروني') ?></strong></span>
                    </div>
                </div>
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

    // تأكيد قبل تغيير الحالة
    const form = document.querySelector('form[method="POST"]');
    if (form) {
        form.addEventListener('submit', function(e) {
            const statusSelect = this.querySelector('select[name="status"]');
            const statusText = statusSelect.options[statusSelect.selectedIndex].text;
            if (!confirm(`هل أنت متأكد من تغيير حالة الدفع إلى "${statusText}"؟`)) {
                e.preventDefault();
            }
        });
    }
</script>

</body>
</html>