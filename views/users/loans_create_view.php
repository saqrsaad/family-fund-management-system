<?php
$pageTitle = "تقديم طلب جديد";
include '../../src/components/header.php';
?>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        
        <!-- صف العنوان وزر العودة (موحد) -->
        <div class="flex items-center justify-between mb-10">
            <h1 class="text-3xl md:text-4xl font-black text-purple-600">
                <i class="fas fa-hand-holding-usd ml-2"></i> تقديم طلب جديد
            </h1>
            <a href="/family_fund/user/dashboard_User.php" class="text-purple-600 font-semibold hover:underline flex items-center gap-1 text-base">
                <i class="fas fa-arrow-right"></i>
                <span>العودة للوحة التحكم</span>
            </a>
        </div>

        <!-- عرض الأخطاء إن وجدت -->
        <?php if (!empty($flash_errors)): ?>
            <div class="mb-6 p-4 bg-red-50 border-2 border-red-200 rounded-2xl">
                <h3 class="font-bold text-red-700 mb-2">تنبيه:</h3>
                <ul class="list-disc list-inside text-sm text-red-600">
                    <?php foreach ($flash_errors as $e): ?>
                        <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" 
              action="/family_fund/controllers/user/LoanController.php?action=create"
              enctype="multipart/form-data"
              class="space-y-10">

            <!-- المجموعة الأولى: تفاصيل الطلب الأساسية -->
            <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-file-invoice"></i>
                    </span>
                    تفاصيل الطلب
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- نوع الطلب -->
                    <div>
                        <label class="block font-bold text-gray-800 text-lg mb-3">نوع الطلب <span class="text-red-600">*</span></label>
                        <select name="request_type" id="request_type"
                                class="w-full border-2 border-gray-400 bg-white py-5 px-4 text-lg rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 outline-none transition"
                                required>
                            <option value="loan">قرض</option>
                            <option value="grant">منحة</option>
                        </select>
                    </div>
                    <!-- المبلغ -->
                    <div id="amount_section">
                        <label class="block font-bold text-gray-800 text-lg mb-3">المبلغ المطلوب</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-money-bill-wave text-gray-500 text-xl"></i>
                            </div>
                            <input name="amount" type="text"
                                   class="w-full border-2 border-gray-400 bg-white pr-12 py-5 text-lg rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 outline-none transition"
                                   placeholder="أدخل المبلغ">
                        </div>
                    </div>
                </div>
            </section>

            <!-- المجموعة الثانية: خطة السداد (للقرض فقط) -->
            <section id="loan_term_section" class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-calendar-alt"></i>
                    </span>
                    خطة السداد
                </h2>
                <div class="max-w-md">
                    <label class="block font-bold text-gray-800 text-lg mb-3">مدة السداد (بالشهور)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fas fa-clock text-gray-500 text-xl"></i>
                        </div>
                        <input name="term_months" type="number"
                               class="w-full border-2 border-gray-400 bg-white pr-12 py-5 text-lg rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 outline-none transition"
                               placeholder="مثال: 12">
                    </div>
                </div>
            </section>

            <!-- المجموعة الثالثة: الغرض والمرفقات -->
            <section class="bg-white rounded-2xl shadow-sm border-2 border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-align-left"></i>
                    </span>
                    الغرض والمرفقات
                </h2>
                <!-- الغرض من الطلب: ملء العرض الكامل -->
                <div class="mb-8">
                    <label class="block font-bold text-gray-800 text-lg mb-3">الغرض من الطلب <span class="text-red-600">*</span></label>
                    <textarea name="purpose" required
                              placeholder="وضح سبب تقديم الطلب بالتفصيل... هذا الحقل ضروري للموافقة على طلبك."
                              class="w-full border-2 border-gray-400 bg-white py-5 px-4 text-lg rounded-2xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 outline-none transition h-56 resize-y"></textarea>
                    <p class="text-sm text-gray-500 mt-2">يرجى كتابة وصف واضح ومفصل ليساعدنا في معالجة طلبك</p>
                </div>
                <!-- المرفقات -->
                <div>
                    <label class="block font-bold text-gray-800 text-lg mb-3">المرفقات الداعمة</label>
                    <div class="border-2 border-dashed border-gray-400 hover:border-purple-500 rounded-2xl p-8 text-center bg-gray-50 hover:bg-purple-50 transition cursor-pointer relative">
                        <input type="file" name="attachments[]" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        <i class="fas fa-cloud-upload-alt text-5xl text-gray-400 mb-3 block"></i>
                        <p class="text-gray-800 font-bold text-lg">ارفع المرفقات هنا</p>
                        <p class="text-sm text-gray-500 mt-1">يمكنك رفع صور، PDF، أو مستندات (اختياري)</p>
                    </div>
                </div>
            </section>

            <!-- المجموعة الرابعة: الأزرار -->
            <section class="flex flex-col sm:flex-row items-center justify-between gap-5 pt-6">
                <!-- زر متابعة الطلب (Outlined) -->
                <a href="/family_fund/user/loans.php" class="w-full sm:w-auto text-center border-2 border-purple-600 text-purple-600 px-8 py-4 rounded-2xl font-bold text-lg hover:bg-purple-600 hover:text-white transition duration-300">
                    <i class="fas fa-search ml-2"></i> متابعة الطلبات
                </a>
                
                <!-- زر الإرسال (Elevated كبير جداً) -->
                <button type="submit" class="w-full sm:w-auto bg-purple-600 hover:bg-purple-700 text-white font-black text-xl px-12 py-5 rounded-2xl shadow-2xl hover:shadow-3xl transition transform hover:-translate-y-1 flex items-center justify-center gap-3">
                    <i class="fas fa-paper-plane text-2xl"></i>
                    <span>إرسال الطلب</span>
                </button>
            </section>

        </form>
    </div>
</div>

<script>
    const typeSelect = document.getElementById("request_type");
    const loanTermSection = document.getElementById("loan_term_section");

    function updateVisibility() {
        if (typeSelect.value === "grant") {
            loanTermSection.style.display = "none";
        } else {
            loanTermSection.style.display = "block";
        }
    }

    typeSelect.addEventListener("change", updateVisibility);
    updateVisibility();
</script>

<?php include '../../src/components/footer.php'; ?>