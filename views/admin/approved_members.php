<!--views/admin/approved_members.php-->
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
        .panel-transition { transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        /* ضمان ظهور ألوان البادج حتى لو لم تُحمّل theme.css */
        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
            line-height: 1.6;
        }
        .badge-pending { background-color: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
        .badge-approved { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .badge-rejected { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .badge-info { background-color: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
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
            <a href="/family_fund/views/admin/approved_members.php" class="flex items-center px-4 py-3 text-white bg-purple-700 rounded-lg shadow-lg transition">
                <i class="fas fa-users ml-3"></i> <span class="font-bold">إدارة الأعضاء</span>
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
                <i class="fas fa-users text-purple-600 ml-2"></i> إدارة الأعضاء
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
                <form action="/family_fund/admin/approvedPoint.php" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-4">
                    <div class="md:col-span-5">
                        <label class="block font-bold text-gray-800 text-base mb-2">بحث</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-gray-500 text-xl"></i>
                            </div>
                            <input type="text" name="search" value="<?= htmlspecialchars($_POST['search'] ?? '') ?>" placeholder="الاسم، الهوية، أو رقم العضوية..." class="w-full border-2 border-gray-400 bg-white pr-12 py-4 text-base rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 outline-none transition">
                        </div>
                    </div>
                    <div class="md:col-span-3">
                        <label class="block font-bold text-gray-800 text-base mb-2">الحالة</label>
                        <select name="status" class="w-full border-2 border-gray-400 bg-white px-4 py-4 text-base rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 outline-none transition">
                            <option value="">جميع الحالات</option>
                            <option value="approved" <?= (($_POST['status'] ?? '') == 'approved') ? 'selected' : '' ?>>نشط</option>
                            <option value="pending" <?= (($_POST['status'] ?? '') == 'pending') ? 'selected' : '' ?>>قيد المراجعة</option>
                            <option value="rejected" <?= (($_POST['status'] ?? '') == 'rejected') ? 'selected' : '' ?>>مرفوض</option>
                        </select>
                    </div>
                    <div class="md:col-span-2 flex items-end">
                        <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-4 px-6 rounded-2xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5 text-base">
                            <i class="fas fa-search ml-1"></i> بحث
                        </button>
                    </div>
                    <div class="md:col-span-2 flex items-end">
                        <a href="?" class="w-full border-2 border-purple-600 text-purple-600 font-bold py-4 px-6 rounded-2xl hover:bg-purple-600 hover:text-white transition text-base text-center">
                            <i class="fas fa-redo ml-1"></i> إلغاء
                        </a>
                    </div>
                </form>
            </section>

            <!-- المجموعة الثانية: جدول الأعضاء -->
            <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 overflow-hidden">
                <div class="p-6 md:p-8 border-b border-gray-200">
                    <h2 class="text-xl font-black text-gray-800 flex items-center gap-3">
                        <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-table"></i>
                        </span>
                        قائمة الأعضاء
                    </h2>
                </div>
                
                <?php if (!empty($members)): ?>
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b-2 border-gray-200">
                                    <th class="p-4 text-right font-bold text-gray-700 text-base">معلومات العضو</th>
                                    <th class="p-4 text-right font-bold text-gray-700 text-base">رقم الهوية</th>
                                    <th class="p-4 text-right font-bold text-gray-700 text-base">الاتصال</th>
                                    <th class="p-4 text-center font-bold text-gray-700 text-base">الحالة</th>
                                    <th class="p-4 text-right font-bold text-gray-700 text-base">تاريخ الاعتماد</th>
                                    <th class="p-4 text-center font-bold text-gray-700 text-base">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php foreach ($members as $member): ?>
                                    <tr class="hover:bg-purple-50 transition">
                                        <td class="p-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 font-bold text-sm">
                                                    <?= mb_substr($member['full_name'], 0, 1, 'UTF-8') ?>
                                                </div>
                                                <div>
                                                    <div class="font-bold text-gray-800"><?= htmlspecialchars($member['full_name']) ?></div>
                                                    <div class="text-xs text-purple-600 font-mono bg-purple-50 px-2 py-0.5 rounded-full w-fit mt-1">
                                                        #<?= htmlspecialchars($member['member_code']) ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-4 text-sm font-mono text-gray-600"><?= htmlspecialchars($member['national_id']) ?></td>
                                        <td class="p-4 text-sm text-gray-600"><?= htmlspecialchars($member['email']) ?></td>
                                        <td class="p-4 text-center">
                                            <?php 
                                                $status = $member['application_status'] ?? 'pending';
                                                $badgeClass = 'badge-pending';
                                                $statusText = 'قيد المراجعة';
                                                
                                                if ($status === 'approved') {
                                                    $badgeClass = 'badge-approved';
                                                    $statusText = 'نشط';
                                                } elseif ($status === 'rejected') {
                                                    $badgeClass = 'badge-rejected';
                                                    $statusText = 'مرفوض';
                                                }
                                            ?>
                                            <span class="badge <?= $badgeClass ?>"><?= $statusText ?></span>
                                        </td>
                                        <td class="p-4 text-sm text-gray-500"><?= date('Y/m/d', strtotime($member['reviewed_at'] ?? '')) ?></td>
                                        <td class="p-4">
                                            <div class="flex items-center justify-center gap-2">
                                                <button class="showMember p-2 rounded-xl text-purple-600 hover:bg-purple-100 transition" data-id="<?= $member['member_id'] ?>" title="عرض التفاصيل">
                                                    <i class="fas fa-eye text-lg"></i>
                                                </button>
                                                <a href="/family_fund/admin/member_view.php?id=<?= $member['member_id'] ?>" class="p-2 rounded-xl text-gray-500 hover:bg-gray-100 transition" title="صفحة العضو">
                                                    <i class="fas fa-external-link-alt text-lg"></i>
                                                </a>
                                            </div>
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
                                <i class="fas fa-users text-purple-300 text-4xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-3">لا توجد نتائج</h3>
                            <p class="text-gray-500 text-lg">لم يتم العثور على أعضاء مطابقين للبحث أو التصفية الحالية.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </section>

        </main>
    </div>
</div>

<!-- طبقة خلفية للجوال -->
<div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden" onclick="toggleSidebar()"></div>

<!-- النافذة الجانبية (Side Panel) -->
<div id="panelOverlay" onclick="closePanel()" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 hidden transition-opacity opacity-0"></div>
<div id="sidePanel" class="fixed top-0 right-0 w-full md:w-[500px] h-full bg-white shadow-2xl transform translate-x-full panel-transition z-50 flex flex-col">
    <div class="p-5 border-b flex justify-between items-center bg-gray-50">
        <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-user-circle text-purple-600 text-2xl ml-2"></i> تفاصيل العضو
        </h2>
        <button onclick="closePanel()" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-red-100 hover:text-red-600 transition">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <div id="panelContent" class="flex-1 p-6 overflow-y-auto">
        <div class="flex flex-col items-center justify-center h-40 space-y-4">
            <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-purple-600"></div>
            <span class="text-gray-500">جاري تحميل البيانات...</span>
        </div>
    </div>
    <div class="p-4 border-t bg-gray-50 text-center">
        <button onclick="closePanel()" class="btn btn-outline w-full">إغلاق</button>
    </div>
</div>

<script>
    // فتح/إغلاق القائمة الجانبية على الموبايل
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

    // فتح/إغلاق النافذة الجانبية
    const sidePanel = document.getElementById('sidePanel');
    const panelOverlay = document.getElementById('panelOverlay');
    const panelContent = document.getElementById('panelContent');

    function openPanel() {
        panelOverlay.classList.remove('hidden');
        setTimeout(() => panelOverlay.classList.remove('opacity-0'), 10);
        sidePanel.classList.remove('translate-x-full');
        document.body.style.overflow = 'hidden';
    }

    function closePanel() {
        sidePanel.classList.add('translate-x-full');
        panelOverlay.classList.add('opacity-0');
        setTimeout(() => {
            panelOverlay.classList.add('hidden');
        }, 300);
        document.body.style.overflow = '';
    }

    document.querySelectorAll('.showMember').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;
            panelContent.innerHTML = `
                <div class="flex flex-col items-center justify-center h-full space-y-4 pt-10">
                    <div class="animate-spin rounded-full h-8 w-8 border-4 border-gray-200 border-t-purple-600"></div>
                    <span class="text-gray-500 text-sm">جاري جلب البيانات...</span>
                </div>
            `;
            openPanel();
            fetch(`/family_fund/admin/member_view_ajax.php?id=${id}`)
                .then(res => {
                    if(!res.ok) throw new Error('Network error');
                    return res.text();
                })
                .then(html => {
                    panelContent.innerHTML = html;
                })
                .catch(err => {
                    panelContent.innerHTML = `
                        <div class="text-center text-red-500 p-4">
                            <p>حدث خطأ أثناء تحميل البيانات.</p>
                            <button onclick="closePanel()" class="mt-2 text-sm underline">إغلاق</button>
                        </div>
                    `;
                });
        });
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === "Escape") closePanel();
    });
</script>

</body>
</html>