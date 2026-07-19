<?php // expects $notifs ?>
<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><script src="https://cdn.tailwindcss.com"></script><title>الإشعارات</title></head>
<body class="bg-gray-100 p-6">
  <div class="max-w-4xl mx-auto">
    <h1 class="text-xl font-bold mb-4">الإشعارات</h1>
    <div class="bg-white p-4 rounded shadow">
      <?php if(empty($notifs)): ?><p class="text-gray-600">لا توجد إشعارات.</p><?php else: foreach($notifs as $n): ?>
        <div class="border-b py-3 flex justify-between items-start">
          <div>
            <div class="font-semibold"><?= htmlspecialchars($n['title']) ?> <?php if(!$n['is_read']): ?><span class="text-sm text-white bg-red-500 rounded px-2 mr-2">جديد</span><?php endif;?></div>
            <div class="text-sm text-gray-600"><?= htmlspecialchars($n['message']) ?></div>
            <div class="text-xs text-gray-400 mt-1"><?= $n['created_at'] ?></div>
          </div>
          <div class="flex flex-col gap-2">
            <?php if(!$n['is_read']): ?>
            <form method="POST" action="/family_fund/controllers/NotificationController.php">
              <input type="hidden" name="action" value="mark_read">
              <input type="hidden" name="id" value="<?= $n['id'] ?>">
              <button class="text-blue-600">تمييز كمقروء</button>
            </form>
            <?php endif; ?>
            <?php if(!empty($n['link'])): ?><a href="<?= htmlspecialchars($n['link']) ?>" class="text-blue-600">فتح</a><?php endif; ?>
          </div>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</body>
</html>
