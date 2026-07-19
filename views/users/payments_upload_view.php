<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><script src="https://cdn.tailwindcss.com"></script><title>رفع إيصال</title></head>
<body class="bg-gray-100 p-6">
  <div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-xl font-bold mb-4">رفع إيصال / إثبات دفع</h1>
    <form method="POST" action="/family_fund/controllers/PaymentController.php?action=upload" enctype="multipart/form-data" class="space-y-3">
      <div><label>المبلغ</label><input name="amount" required class="w-full border p-2 rounded"/></div>
      <div><label>نوع الدفع</label>
        <select name="payment_type" class="w-full border p-2 rounded"><option value="subscription">اشتراك</option><option value="loan_payment">سداد قرض</option><option value="deposit">ايداع</option></select>
      </div>
      <div><label>الطريقة</label><select name="method" class="w-full border p-2 rounded"><option value="bank_transfer">bank_transfer</option><option value="cash">cash</option><option value="online">online</option></select></div>
      <div><label>ارفاق الإيصال</label><input type="file" name="receipt" required class="w-full"/></div>
      <div class="flex gap-3"><button class="bg-blue-600 text-white px-4 py-2 rounded">رفع</button><a href="/family_fund/user/payments.php" class="px-4 py-2 border rounded">إلغاء</a></div>
    </form>
  </div>
</body></html>
