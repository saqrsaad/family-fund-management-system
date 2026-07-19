<?php
$pageTitle = "طلب انضمام";
include '../src/components/header.php';
?>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        <!-- عنوان الصفحة -->
        <div class="text-center mb-10">
            <h1 class="text-3xl md:text-4xl font-black text-purple-600 mb-3">
                <i class="fas fa-handshake ml-2"></i>
                انضم إلى صندوق الأسرة للتكافل والاستدامة
            </h1>
            <p class="text-gray-600 text-lg">
                شارك في بناء مستقبل مالي أفضل لعائلتك واستفد من خدمات التمويل والادخار
            </p>
        </div>

        <!-- نموذج التسجيل -->
        <form action="../controllers/registerController.php" method="POST" enctype="multipart/form-data" id="registrationForm">
            
            <!-- القسم الأول: المعلومات الشخصية -->
            <div class="bg-white rounded-2xl shadow-md border border-purple-100 p-6 mb-6">
                <h2 class="text-xl font-black text-gray-800 mb-4 border-b-2 border-purple-300 pb-2 flex items-center">
                    <i class="fas fa-user-circle text-purple-600 ml-3 text-2xl"></i>
                    القسم الأول: المعلومات الشخصية
                </h2>
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label class="form-label">الاسم الكامل <span class="text-red-600">*</span></label>
                        <input type="text" name="full_name" required class="form-input focus:border-purple-500 focus:ring-purple-200" placeholder="أدخل اسمك الكامل">
                    </div>
                    <div class="form-group">
                        <label class="form-label">تاريخ الميلاد</label>
                        <input type="date" name="birth_date" class="form-input focus:border-purple-500 focus:ring-purple-200">
                    </div>
                    <div class="form-group">
                        <label class="form-label">الجنسية</label>
                        <input type="text" name="national" class="form-input focus:border-purple-500 focus:ring-purple-200" placeholder="مثال: يمني">
                    </div>
                    <div class="form-group">
                        <label class="form-label">رقم الهوية / الإقامة / الجواز <span class="text-red-600">*</span></label>
                        <input type="text" name="national_id" required class="form-input focus:border-purple-500 focus:ring-purple-200" placeholder="رقم الهوية">
                    </div>
                    <div class="form-group">
                        <label class="form-label">الحالة الاجتماعية</label>
                        <select name="marital_status" class="form-select focus:border-purple-500 focus:ring-purple-200">
                            <option value="">اختر الحالة</option>
                            <option>أعزب</option>
                            <option>متزوج</option>
                            <option>مطلق</option>
                            <option>أرمل</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- القسم الثاني: معلومات الاتصال -->
            <div class="bg-purple-50/50 rounded-2xl shadow-md border border-purple-100 p-6 mb-6">
                <h2 class="text-xl font-black text-gray-800 mb-4 border-b-2 border-purple-300 pb-2 flex items-center">
                    <i class="fas fa-address-card text-purple-600 ml-3 text-2xl"></i>
                    القسم الثاني: معلومات الاتصال
                </h2>
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label class="form-label">الشارع</label>
                        <input type="text" name="street" class="form-input focus:border-purple-500 focus:ring-purple-200" placeholder="اسم الشارع">
                    </div>
                    <div class="form-group">
                        <label class="form-label">المدينة</label>
                        <input type="text" name="city" class="form-input focus:border-purple-500 focus:ring-purple-200" placeholder="المدينة">
                    </div>
                    <div class="form-group">
                        <label class="form-label">الرمز البريدي</label>
                        <input type="text" name="zipcode" class="form-input focus:border-purple-500 focus:ring-purple-200" placeholder="اختياري">
                    </div>
                    <div class="form-group">
                        <label class="form-label">الدولة</label>
                        <input type="text" name="country" class="form-input focus:border-purple-500 focus:ring-purple-200" placeholder="الدولة">
                    </div>
                    <div class="form-group">
                        <label class="form-label">رقم الهاتف الأساسي <span class="text-red-600">*</span></label>
                        <input type="text" name="phone_primary" required class="form-input focus:border-purple-500 focus:ring-purple-200" placeholder="777000000">
                    </div>
                    <div class="form-group">
                        <label class="form-label">رقم هاتف بديل</label>
                        <input type="text" name="phone_secondary" class="form-input focus:border-purple-500 focus:ring-purple-200" placeholder="اختياري">
                    </div>
                    <div class="form-group md:col-span-2">
                        <label class="form-label">البريد الإلكتروني <span class="text-red-600">*</span></label>
                        <input type="email" name="email" required class="form-input focus:border-purple-500 focus:ring-purple-200" placeholder="example@domain.com">
                    </div>
                </div>
            </div>

            <!-- القسم الثالث: المعلومات المهنية والمالية -->
            <div class="bg-white rounded-2xl shadow-md border border-purple-100 p-6 mb-6">
                <h2 class="text-xl font-black text-gray-800 mb-4 border-b-2 border-purple-300 pb-2 flex items-center">
                    <i class="fas fa-briefcase text-purple-600 ml-3 text-2xl"></i>
                    القسم الثالث: المعلومات المهنية والمالية
                </h2>
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="form-group">
                        <label class="form-label">المستوى التعليمي</label>
                        <select name="education_level" class="form-select focus:border-purple-500 focus:ring-purple-200">
                            <option value="">اختر المستوى</option>
                            <option>ابتدائي</option>
                            <option>ثانوي</option>
                            <option>جامعي</option>
                            <option>دراسات عليا</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">الوضع الوظيفي</label>
                        <select name="employment_status" class="form-select focus:border-purple-500 focus:ring-purple-200">
                            <option value="">اختر الحالة</option>
                            <option>موظف حكومي</option>
                            <option>موظف قطاع خاص</option>
                            <option>صاحب عمل</option>
                            <option>باحث عن عمل</option>
                            <option>متقاعد</option>
                            <option>طالب</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">جهة العمل</label>
                        <input type="text" name="employer_name" class="form-input focus:border-purple-500 focus:ring-purple-200" placeholder="اسم جهة العمل">
                    </div>
                    <div class="form-group">
                        <label class="form-label">رسوم الانضمام (بالريال)</label>
                        <input type="text" name="monthly_income" class="form-input focus:border-purple-500 focus:ring-purple-200" placeholder="المبلغ">
                    </div>
                </div>
            </div>

            <!-- القسم الرابع: المرفقات والمستندات -->
            <div class="bg-purple-50/50 rounded-2xl shadow-md border border-purple-100 p-6 mb-6">
                <h2 class="text-xl font-black text-gray-800 mb-4 border-b-2 border-purple-300 pb-2 flex items-center">
                    <i class="fas fa-paperclip text-purple-600 ml-3 text-2xl"></i>
                    القسم الرابع: المرفقات والمستندات
                </h2>
                <div class="space-y-4">
                    <div class="form-group">
                        <label class="form-label">صورة الهوية / الجواز</label>
                        <input type="file" name="id_file" class="form-input focus:border-purple-500 focus:ring-purple-200">
                        <p class="text-xs text-gray-500 mt-1">يفضل صورة واضحة بصيغة JPG أو PDF</p>
                    </div>
                    <div class="form-group">
                        <label class="form-label">صور أو وثائق أخرى</label>
                        <input type="file" name="other_files[]" multiple class="form-input focus:border-purple-500 focus:ring-purple-200">
                        <p class="text-xs text-gray-500 mt-1">يمكنك رفع أكثر من ملف</p>
                    </div>
                </div>
            </div>

            <!-- القسم الخامس: الإقرار والموافقة -->
            <div class="bg-white rounded-2xl shadow-md border border-purple-100 p-6 mb-6">
                <h2 class="text-xl font-black text-gray-800 mb-4 border-b-2 border-purple-300 pb-2 flex items-center">
                    <i class="fas fa-check-circle text-purple-600 ml-3 text-2xl"></i>
                    القسم الخامس: الإقرار والموافقة
                </h2>
                <div class="form-group">
                    <label class="inline-flex items-center cursor-pointer">
                        <input id="agree_terms" type="checkbox" name="agree_terms" required class="w-5 h-5 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                        <span class="mr-2 text-gray-700 font-semibold">أقر بأن جميع المعلومات المقدمة صحيحة وأوافق على الشروط والأحكام.</span>
                    </label>
                </div>
                <div class="form-group mt-4">
                    <label class="form-label">تاريخ التقديم</label>
                    <input type="text" value="<?php echo date('Y-m-d'); ?>" readonly class="form-input bg-gray-100 cursor-not-allowed">
                </div>
            </div>

            <!-- أزرار الإجراءات -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-10">
                <!-- زر العودة (TextButton) -->
                <a href="../views/indexHome.php" class="text-purple-600 font-semibold flex items-center hover:underline text-base">
                    <i class="fas fa-arrow-right ml-2"></i>
                    العودة للرئيسية
                </a>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <!-- زر تسجيل الدخول (OutlinedButton) -->
                    <a href="../views/users/login_view.php" class="border-2 border-purple-600 text-purple-600 px-6 py-3 rounded-xl font-bold hover:bg-purple-600 hover:text-white transition duration-300 text-center">
                        <i class="fas fa-sign-in-alt ml-2"></i>
                        تسجيل الدخول
                    </a>
                    
                    <!-- زر الإرسال (ElevatedButton) -->
                    <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-3 rounded-xl text-lg font-bold shadow-lg hover:shadow-xl transition duration-300 transform hover:-translate-y-0.5">
                        <i class="fas fa-paper-plane ml-2"></i>
                        إرسال طلب العضوية
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>

<!-- سكربت التحقق من الموافقة -->
<script>
    const form = document.getElementById('registrationForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const terms = document.getElementById('agree_terms');
            if (terms && !terms.checked) {
                e.preventDefault();
                alert('يجب الموافقة على الشروط والأحكام للمتابعة');
                terms.focus();
            }
        });
    }
</script>

<?php include '../src/components/footer.php'; ?>