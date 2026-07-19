<!-- src/components/buttons.php -->
<!-- يمكنك نسخ أي من هذه الأزرار ولصقها مباشرة في صفحاتك -->

<!-- زر أساسي -->
<a href="#" class="btn btn-primary btn-sm">
  <i class="fas fa-plus ml-1"></i> إضافة جديد
</a>

<!-- زر ثانوي -->
<button class="btn btn-secondary btn-sm">
  <i class="fas fa-filter ml-1"></i> تصفية
</button>

<!-- زر نجاح (موافقة) -->
<button type="submit" class="btn btn-success btn-sm">
  <i class="fas fa-check ml-1"></i> موافقة
</button>

<!-- زر خطر (رفض) -->
<button class="btn btn-danger btn-sm">
  <i class="fas fa-times ml-1"></i> رفض
</button>

<!-- زر تحذير (عودة للمراجعة) -->
<button class="btn btn-warning btn-sm">
  <i class="fas fa-undo ml-1"></i> إعادة للمراجعة
</button>

<!-- زر معلومات (تفاصيل) -->
<a href="view.php?id=1" class="btn btn-info btn-sm">
  <i class="fas fa-eye ml-1"></i> عرض
</a>

<!-- زر مخطط (outline) -->
<a href="javascript:history.back()" class="btn btn-outline btn-sm">
  <i class="fas fa-arrow-right ml-1"></i> رجوع
</a>

<!-- زر مع أيقونة العودة للخلف -->
<a href="list.php" class="btn btn-outline btn-sm">
  <i class="fas fa-chevron-right ml-1"></i> العودة للقائمة
</a>

<!-- زر كبير (رئيسي في الصفحات) -->
<a href="#" class="btn btn-primary btn-lg">
  <i class="fas fa-paper-plane ml-2"></i> إرسال الطلب
</a>

<!-- زر طباعة PDF -->
<button onclick="window.print()" class="btn btn-secondary btn-sm">
  <i class="fas fa-print ml-1"></i> طباعة PDF
</button>

<!-- زر أيقونة العين (لجدول الإجراءات) -->
<a href="view.php?id=5" class="text-primary-600 hover:text-primary-800 p-1" title="عرض التفاصيل">
  <i class="fas fa-eye"></i>
</a>

<!-- أيقونة الحذف -->
<button onclick="confirmDelete(5)" class="text-red-600 hover:text-red-800 p-1" title="حذف">
  <i class="fas fa-trash"></i>
</button>

<!-- أيقونة التفعيل -->
<button class="text-green-600 hover:text-green-800 p-1" title="تفعيل العضوية">
  <i class="fas fa-check-circle"></i>
</button>

<!-- أيقونة التعليق -->
<button class="text-yellow-600 hover:text-yellow-800 p-1" title="تعليق العضوية">
  <i class="fas fa-pause-circle"></i>
</button>