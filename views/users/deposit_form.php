<?php
$pageTitle = "تسجيل إيداع جديد";
include '../src/components/header.php';
?>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        
        <!-- صف العنوان وزر العودة (موحد في كل الصفحات) -->
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-4">
                <h1 class="text-3xl md:text-4xl font-black text-purple-600">
                    <i class="fas fa-piggy-bank ml-2"></i> إيداع جديد
                </h1>
            </div>
            <a href="/family_fund/user/dashboard_User.php" class="btn btn-outline btn-sm flex items-center gap-2">
                <i class="fas fa-arrow-right"></i>
                <span>العودة</span>
            </a>
        </div>

        <p class="text-gray-600 text-lg mb-10 text-center md:text-right">يرجى تعبئة بيانات التحويل بدقة لضمان اعتماد الطلب</p>

        <?php if (!empty($errors)): ?>
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-2xl">
                <h3 class="font-bold text-red-700 mb-2">تنبيه:</h3>
                <ul class="list-disc list-inside text-sm text-red-600">
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data" class="space-y-10">
            
            <!-- المجموعة الأولى: تفاصيل الإيداع -->
            <section class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-coins"></i>
                    </span>
                    تفاصيل الإيداع
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- نوع الإيداع -->
                    <div>
                        <label class="form-label text-base mb-3">نوع الإيداع</label>
                        <select name="payment_type" class="form-select bg-gray-50 border-gray-300 py-4 text-base rounded-2xl focus:border-purple-500 focus:ring-purple-200">
                            <option value="subscription">اشتراك شهري</option>
                            <option value="loan_payment">سداد قرض</option>
                            <option value="deposit">إيداع عام</option>
                        </select>
                    </div>
                    <!-- المبلغ -->
                    <div>
                        <label class="form-label text-base mb-3">المبلغ (ر.ي) <span class="text-red-600">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-money-bill-wave text-gray-400 text-xl"></i>
                            </div>
                            <input type="number" step="0.01" name="amount" required 
                                   class="form-input pr-12 py-4 text-base rounded-2xl bg-gray-50 border-gray-300 focus:border-purple-500 focus:ring-purple-200"
                                   placeholder="0.00"
                                   value="<?= htmlspecialchars($_POST['amount'] ?? '') ?>">
                        </div>
                    </div>
                </div>
            </section>

            <!-- المجموعة الثانية: طريقة الدفع -->
            <section class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-credit-card"></i>
                    </span>
                    طريقة الدفع
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <label class="bg-gray-50 border border-gray-300 p-5 rounded-2xl cursor-pointer hover:bg-purple-50 transition flex items-center gap-3 has-[:checked]:bg-purple-50 has-[:checked]:border-purple-400">
                        <input type="radio" name="method" value="bank_transfer" checked class="text-purple-600 focus:ring-purple-500 w-5 h-5">
                        <div>
                            <span class="font-bold text-gray-800 block">تحويل بنكي</span>
                            <span class="text-xs text-gray-500">حساب الصندوق</span>
                        </div>
                    </label>
                    <label class="bg-gray-50 border border-gray-300 p-5 rounded-2xl cursor-pointer hover:bg-purple-50 transition flex items-center gap-3 has-[:checked]:bg-purple-50 has-[:checked]:border-purple-400">
                        <input type="radio" name="method" value="online" class="text-purple-600 focus:ring-purple-500 w-5 h-5">
                        <div>
                            <span class="font-bold text-gray-800 block">دفع إلكتروني</span>
                            <span class="text-xs text-gray-500">بوابة الدفع</span>
                        </div>
                    </label>
                    <label class="bg-gray-50 border border-gray-300 p-5 rounded-2xl cursor-pointer hover:bg-purple-50 transition flex items-center gap-3 has-[:checked]:bg-purple-50 has-[:checked]:border-purple-400">
                        <input type="radio" name="method" value="cash" class="text-purple-600 focus:ring-purple-500 w-5 h-5">
                        <div>
                            <span class="font-bold text-gray-800 block">نقدي</span>
                            <span class="text-xs text-gray-500">مباشر</span>
                        </div>
                    </label>
                </div>
            </section>

            <!-- المجموعة الثالثة: معلومات المودع والتحويل -->
            <section class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-user-tie"></i>
                    </span>
                    معلومات المودع والتحويل
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- اسم المودع -->
                    <div>
                        <label class="form-label text-base mb-3">اسم المودع (كما في البنك) <span class="text-red-600">*</span></label>
                        <input type="text" name="depositor_name" required 
                               class="form-input py-4 text-base rounded-2xl bg-gray-50 border-gray-300 focus:border-purple-500 focus:ring-purple-200" 
                               placeholder="أدخل الاسم الكامل"
                               value="<?= htmlspecialchars($_POST['depositor_name'] ?? '') ?>">
                    </div>
                    <!-- رقم الحساب -->
                    <div>
                        <label class="form-label text-base mb-3">رقم الحساب (اختياري)</label>
                        <input type="text" name="bank_account_no" 
                               class="form-input py-4 text-base rounded-2xl bg-gray-50 border-gray-300 focus:border-purple-500 focus:ring-purple-200"
                               placeholder="XXXX-XXXX-XXXX"
                               value="<?= htmlspecialchars($_POST['bank_account_no'] ?? '') ?>">
                    </div>
                    <!-- الرقم المرجعي (يمتد عرضيًا) -->
                    <div class="md:col-span-2">
                        <label class="form-label text-base mb-3">الرقم المرجعي للعملية <span class="text-red-600">*</span></label>
                        <input type="text" name="bank_ref_no" required 
                               class="form-input py-4 text-base rounded-2xl bg-gray-50 border-gray-300 focus:border-purple-500 focus:ring-purple-200 font-mono" 
                               placeholder="مثال: 10023455"
                               value="<?= htmlspecialchars($_POST['bank_ref_no'] ?? '') ?>">
                    </div>
                </div>
            </section>

            <!-- المجموعة الرابعة: المرفقات -->
            <section class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">
                <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center gap-3">
                    <span class="w-10 h-10 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-paperclip"></i>
                    </span>
                    المرفقات
                </h2>
                <div class="border-2 border-dashed border-gray-300 hover:border-purple-400 rounded-2xl p-8 text-center bg-gray-50 hover:bg-purple-50/30 transition cursor-pointer relative">
                    <input type="file" name="receipt_attachment" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    <i class="fas fa-cloud-upload-alt text-5xl text-gray-400 mb-3 block"></i>
                    <p class="text-gray-700 font-bold">صورة الإيصال <span class="text-red-600">*</span></p>
                    <p class="text-sm text-gray-500 mt-1">اضغط لرفع الصورة أو اسحبها هنا</p>
                </div>
            </section>

            <!-- زر الإرسال (Elevated Button مميز جداً) -->
            <div class="flex justify-center pt-4">
                <button type="submit" class="w-full md:w-auto bg-purple-600 hover:bg-purple-700 text-white font-black text-lg px-12 py-5 rounded-2xl shadow-xl hover:shadow-2xl transition transform hover:-translate-y-0.5 flex items-center justify-center gap-3">
                    <i class="fas fa-paper-plane text-xl"></i>
                    <span>إرسال طلب الإيداع</span>
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../src/components/footer.php'; ?>