<?php // expects $payments ?>
<!doctype html>
<html lang="ar" dir="rtl"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<script src="https://cdn.tailwindcss.com"></script><title>سجل المدفوعات</title></head>
<body class="bg-gray-100 p-6">
  <div class="max-w-4xl mx-auto">
    <h1 class="text-xl font-bold mb-4">سجل المدفوعات</h1>
    <div class="bg-white p-4 rounded shadow">
      <?php if(empty($payments)): ?><p class="text-gray-600">لا توجد دفعات بعد.</p><?php else: ?>
        <?php foreach($payments as $p): ?>
          <div class="border-b py-3">
            <div class="text-sm text-gray-500"><?= $p['created_at'] ?></div>
            <div class="font-semibold"><?= number_format($p['amount'],2) ?> — <?= htmlspecialchars($p['payment_type']) ?></div>
            <div class="text-sm text-gray-600">الحالة: <?= htmlspecialchars($p['status']) ?></div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</body></html>
