<!-- src/components/sidebar-user.php -->
<aside class="bg-white w-64 min-h-screen shadow-lg border-l border-gray-200 fixed top-0 right-0 z-40 pt-20">
  <nav class="flex flex-col h-full">
    <div class="px-4 py-6 space-y-1">
      <a href="/family_fund/views/dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition">
        <i class="fas fa-home w-6 text-center"></i>
        <span>الرئيسية</span>
      </a>
      <a href="/family_fund/views/funding_requests.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition">
        <i class="fas fa-hand-holding-usd w-6 text-center"></i>
        <span>طلبات التمويل</span>
      </a>
      <a href="/family_fund/views/creations.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition">
        <i class="fas fa-lightbulb w-6 text-center"></i>
        <span>الإبداعات</span>
      </a>
      <a href="/family_fund/views/notifications.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition">
        <i class="fas fa-bell w-6 text-center"></i>
        <span>الإشعارات</span>
      </a>
      <a href="/family_fund/views/profile.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition">
        <i class="fas fa-user w-6 text-center"></i>
        <span>الملف الشخصي</span>
      </a>
    </div>
    <div class="mt-auto p-4 border-t border-gray-100">
      <a href="/family_fund/logout.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-500 hover:text-danger hover:bg-danger-light transition">
        <i class="fas fa-sign-out-alt w-6 text-center"></i>
        <span>تسجيل الخروج</span>
      </a>
    </div>
  </nav>
</aside>