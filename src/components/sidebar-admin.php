<!-- src/components/sidebar-admin.php -->
<aside class="bg-gray-900 text-white w-64 min-h-screen shadow-xl fixed top-0 right-0 z-40 pt-20">
  <nav class="flex flex-col h-full">
    <div class="px-4 py-6 space-y-1">
      <a href="/family_fund/admin/dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-primary-600 hover:text-white transition">
        <i class="fas fa-tachometer-alt w-6 text-center"></i>
        <span>الرئيسية</span>
      </a>
      <a href="/family_fund/admin/members.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-primary-600 hover:text-white transition">
        <i class="fas fa-users w-6 text-center"></i>
        <span>إدارة الأعضاء</span>
      </a>
      <a href="/family_fund/admin/funding.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-primary-600 hover:text-white transition">
        <i class="fas fa-file-invoice-dollar w-6 text-center"></i>
        <span>طلبات التمويل</span>
      </a>
      <a href="/family_fund/admin/deposits.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-primary-600 hover:text-white transition">
        <i class="fas fa-piggy-bank w-6 text-center"></i>
        <span>الإيداعات</span>
      </a>
    </div>
    <div class="mt-auto p-4 border-t border-gray-800">
      <a href="/family_fund/logout.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-500 hover:text-red-400 hover:bg-gray-800 transition">
        <i class="fas fa-sign-out-alt w-6 text-center"></i>
        <span>تسجيل الخروج</span>
      </a>
    </div>
  </nav>
</aside>