<?php
$pageTitle = "الرئيسية";
include '../src/components/header.php';
?>

<!-- ========== الهيدر الرئيسي ========== -->
<header class="relative bg-gradient-to-br from-gray-900 to-primary-900 text-white overflow-hidden">
    <!-- أشكال خلفية -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-20 -right-20 w-96 h-96 bg-primary-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
        <div class="absolute bottom-20 -left-20 w-96 h-96 bg-secondary-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse" style="animation-delay: 2s"></div>
    </div>

    <div class="container mx-auto px-4 py-24 md:py-32 relative z-10">
        <div class="flex flex-col lg:flex-row items-center justify-between">
            <!-- النص الرئيسي -->
            <div class="lg:w-1/2 text-center lg:text-right mb-12 lg:mb-0 animate-fade-in">
                <span class="inline-block py-2 px-4 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-sm font-semibold mb-6">
                    <i class="fas fa-heart ml-1"></i> تكافل • تنمية • استدامة
                </span>
                <h2 class="text-4xl md:text-5xl lg:text-6xl font-black leading-tight mb-6">
                    مستقبل مالي <br> <span class="text-secondary-400">آمن ومستدام</span> <br>لأسرتنا
                </h2>
                <p class="text-lg md:text-xl text-gray-300 mb-10 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                    منظومة تكافلية رائدة لتعزيز التعاون والدعم المالي بين أفراد الأسرة، عبر خدمات التمويل والإدخار والإدارة الرقمية الحديثة.
                </p>
                <div class="flex flex-col sm:flex-row gap-5 justify-center lg:justify-start">
                    <a href="/family_fund/views/register_form.php" class="btn btn-primary btn-lg shadow-xl hover:shadow-2xl">
                        <i class="fas fa-users ml-2"></i> انضم للعائلة الآن
                    </a>
                    <a href="#about" class="btn btn-outline btn-lg text-white border-white/30 hover:bg-white/10">
                        <i class="fas fa-arrow-down ml-2"></i> اعرف المزيد
                    </a>
                </div>

                <!-- إحصائيات سريعة -->
                <div class="grid grid-cols-3 gap-4 mt-12 max-w-md mx-auto lg:mx-0">
                    <div class="bg-white/5 backdrop-blur-sm rounded-xl p-4 border border-white/10">
                        <div class="text-2xl font-black text-primary-300">+50</div>
                        <div class="text-xs text-gray-300">عائلة مستفيدة</div>
                    </div>
                    <div class="bg-white/5 backdrop-blur-sm rounded-xl p-4 border border-white/10">
                        <div class="text-2xl font-black text-primary-300">24/7</div>
                        <div class="text-xs text-gray-300">خدمة دعم</div>
                    </div>
                    <div class="bg-white/5 backdrop-blur-sm rounded-xl p-4 border border-white/10">
                        <div class="text-2xl font-black text-primary-300">100%</div>
                        <div class="text-xs text-gray-300">شفافية</div>
                    </div>
                </div>
            </div>

            <!-- صورة توضيحية -->
            <div class="lg:w-5/12 w-full animate-fade-in">
                <div class="relative w-full">
                    <div class="absolute -inset-6 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-3xl opacity-20 blur-2xl animate-pulse"></div>
                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/family-protection-illustration-download-in-svg-png-gif-file-formats--shield-insurance-pack-people-illustrations-4441065.png" alt="Family Fund Illustration" class="relative z-10 w-full drop-shadow-2xl hover:scale-105 transition duration-700">
                </div>
            </div>
        </div>
    </div>

    <!-- موجة سفلية -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="#ffffff" fill-opacity="1" d="M0,160L48,176C96,192,192,224,288,218.7C384,213,480,171,576,176C672,181,768,235,864,240C960,245,1056,203,1152,165.3C1248,128,1344,96,1392,80L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>
</header>

<!-- ========== قسم "من نحن" ========== -->
<section id="about" class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center mb-16">
            <h3 class="text-3xl md:text-4xl font-black text-gray-900 mb-4 relative inline-block">
                <span class="relative">
                    من نحن؟
                    <span class="absolute -bottom-3 right-0 w-full h-2 bg-gradient-to-r from-primary-200 to-primary-400 rounded-full"></span>
                </span>
            </h3>
            <p class="text-gray-600 text-lg">نعمل معاً لبناء مجتمع عائلي متماسك ومستقر مالياً.</p>
        </div>

        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- بطاقة الرؤية -->
            <div class="card card-hover bg-gradient-to-br from-gray-50 to-white">
                <div class="flex items-center mb-6">
                    <div class="w-14 h-14 bg-gradient-to-r from-primary-100 to-secondary-100 rounded-xl flex items-center justify-center text-primary-600 text-2xl shadow-sm">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h4 class="text-2xl font-black text-gray-900 mr-4">رؤيتنا ورسالتنا</h4>
                </div>
                <p class="text-gray-700 leading-loose text-lg mb-6">
                    يُعد <strong class="text-primary-700">صندوق الأسرة للتكافل والاستدامة</strong> مبادرة اجتماعية تهدف إلى تعزيز التعاون والدعم المالي بين أفراد الأسرة عبر منظومة مالية مستقرة ومبادئ شفافة.
                </p>
                <ul class="space-y-4">
                    <li class="flex items-center"><div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center text-green-600 ml-3"><i class="fas fa-check text-sm"></i></div>تعزيز روح التكافل والمسؤولية الاجتماعية</li>
                    <li class="flex items-center"><div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center text-green-600 ml-3"><i class="fas fa-check text-sm"></i></div>توفير دعم مالي وتمويلات ميسرة</li>
                    <li class="flex items-center"><div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center text-green-600 ml-3"><i class="fas fa-check text-sm"></i></div>إدارة رقمية حديثة لجميع العمليات</li>
                </ul>
            </div>

            <!-- إحصائيات -->
            <div class="grid grid-cols-2 gap-6">
                <div class="card text-center border-t-4 border-primary-500 bg-gradient-to-br from-primary-50 to-white">
                    <div class="text-4xl font-black text-primary-600 mb-2">+500</div>
                    <div class="font-bold">عضو مسجل</div>
                    <div class="text-sm text-gray-500">ينتمون لأكثر من 50 عائلة</div>
                </div>
                <div class="card text-center border-t-4 border-yellow-500 bg-gradient-to-br from-yellow-50 to-white">
                    <div class="text-4xl font-black text-yellow-600 mb-2">24/7</div>
                    <div class="font-bold">نظام إلكتروني</div>
                    <div class="text-sm text-gray-500">خدمة متاحة على مدار الساعة</div>
                </div>
                <div class="card text-center border-t-4 border-green-500 bg-gradient-to-br from-green-50 to-white col-span-2">
                    <div class="text-4xl font-black text-green-600 mb-2">100%</div>
                    <div class="font-bold">شفافية مالية</div>
                    <div class="text-sm text-gray-500">جميع العمليات مراقبة وموثقة</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- فاصل -->
<div class="section-divider"></div>

<!-- ========== قسم "الخدمات" ========== -->
<section id="services" class="py-20 bg-gray-50 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-64 h-64 bg-primary-200 rounded-full -translate-y-32 translate-x-32 opacity-20 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-64 h-64 bg-secondary-200 rounded-full translate-y-32 -translate-x-32 opacity-20 blur-3xl"></div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16">
            <h3 class="text-3xl md:text-4xl font-black text-gray-900 mb-4">خدمات الصندوق</h3>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg">نقدم مجموعة متكاملة من الخدمات المالية والإدارية المصممة لخدمة أفراد الأسرة.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- الخدمة 1 -->
            <div class="card card-hover group">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-100 to-blue-50 rounded-xl flex items-center justify-center text-blue-600 mb-6 group-hover:from-blue-600 group-hover:to-blue-500 group-hover:text-white transition-all duration-300">
                    <i class="fas fa-hand-holding-usd text-2xl"></i>
                </div>
                <h4 class="text-xl font-black mb-3 text-gray-900 group-hover:text-blue-600 transition">طلبات التمويل</h4>
                <p class="text-gray-600 leading-relaxed mb-4">منصة سهلة لتقديم طلبات القروض والتمويل، مع إمكانية متابعة حالة الطلب وجدولة الدفعات إلكترونياً.</p>
                <a href="#" class="text-blue-600 font-semibold flex items-center group-hover:underline">اقرأ المزيد <i class="fas fa-arrow-left mr-2 text-sm"></i></a>
            </div>

            <!-- الخدمة 2 -->
            <div class="card card-hover group">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-100 to-purple-50 rounded-xl flex items-center justify-center text-purple-600 mb-6 group-hover:from-purple-600 group-hover:to-purple-500 group-hover:text-white transition-all duration-300">
                    <i class="fas fa-file-invoice-dollar text-2xl"></i>
                </div>
                <h4 class="text-xl font-black mb-3 text-gray-900 group-hover:text-purple-600 transition">إدارة الاشتراكات</h4>
                <p class="text-gray-600 leading-relaxed mb-4">نظام تتبع دقيق للاشتراكات الشهرية، مع إمكانية رفع إيصالات السداد والحصول على كشف حساب فوري.</p>
                <a href="#" class="text-purple-600 font-semibold flex items-center group-hover:underline">اقرأ المزيد <i class="fas fa-arrow-left mr-2 text-sm"></i></a>
            </div>

            <!-- الخدمة 3 -->
            <div class="card card-hover group">
                <div class="w-16 h-16 bg-gradient-to-r from-red-100 to-red-50 rounded-xl flex items-center justify-center text-red-600 mb-6 group-hover:from-red-600 group-hover:to-red-500 group-hover:text-white transition-all duration-300">
                    <i class="fas fa-hands-helping text-2xl"></i>
                </div>
                <h4 class="text-xl font-black mb-3 text-gray-900 group-hover:text-red-600 transition">المساعدات والتكافل</h4>
                <p class="text-gray-600 leading-relaxed mb-4">تقديم الدعم المالي للحالات الطارئة والظروف الخاصة وفق آلية عادلة تضمن وصول الدعم لمستحقيه.</p>
                <a href="#" class="text-red-600 font-semibold flex items-center group-hover:underline">اقرأ المزيد <i class="fas fa-arrow-left mr-2 text-sm"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- ========== قسم "نظام SCFS" ========== -->
<section id="scfs" class="py-20 bg-gradient-to-br from-gray-900 to-primary-900 text-white overflow-hidden relative">
    <div class="absolute top-0 right-0 -mr-32 -mt-32 w-96 h-96 bg-primary-600 rounded-full blur-3xl opacity-10"></div>
    <div class="absolute bottom-0 left-0 -ml-32 -mb-32 w-96 h-96 bg-secondary-600 rounded-full blur-3xl opacity-10"></div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-12">
            <!-- النص -->
            <div class="lg:w-1/2">
                <span class="text-primary-300 font-bold tracking-wider uppercase text-sm mb-2 block"><i class="fas fa-microchip ml-1"></i> التقنية في خدمة العائلة</span>
                <h3 class="text-3xl md:text-4xl font-black mb-6">النظام الإلكتروني <span class="text-secondary-400">SCFS</span></h3>
                <p class="text-gray-300 text-lg leading-relaxed mb-10">نظام <strong class="text-primary-300">Smart Cooperative Fund System</strong> هو القلب النابض للصندوق. يتيح لك إدارة حسابك بالكامل من هاتفك دون الحاجة للمعاملات الورقية.</p>

                <div class="space-y-6">
                    <div class="flex items-start gap-4 bg-white/5 backdrop-blur-sm p-4 rounded-xl border border-white/10">
                        <div class="w-12 h-12 rounded-xl bg-primary-800 flex items-center justify-center text-primary-300 font-black text-xl">1</div>
                        <div><h5 class="font-black text-lg mb-1">لوحة تحكم ذكية</h5><p class="text-gray-400 text-sm">عرض رصيدك، مساهماتك، وحالة طلباتك في شاشة واحدة مع رسوم بيانية تفاعلية.</p></div>
                    </div>
                    <div class="flex items-start gap-4 bg-white/5 backdrop-blur-sm p-4 rounded-xl border border-white/10">
                        <div class="w-12 h-12 rounded-xl bg-primary-800 flex items-center justify-center text-primary-300 font-black text-xl">2</div>
                        <div><h5 class="font-black text-lg mb-1">أمان وخصوصية</h5><p class="text-gray-400 text-sm">بيانات مشفرة بمعايير عالية وآمنة لضمان سرية المعلومات المالية.</p></div>
                    </div>
                    <div class="flex items-start gap-4 bg-white/5 backdrop-blur-sm p-4 rounded-xl border border-white/10">
                        <div class="w-12 h-12 rounded-xl bg-primary-800 flex items-center justify-center text-primary-300 font-black text-xl">3</div>
                        <div><h5 class="font-black text-lg mb-1">إشعارات فورية</h5><p class="text-gray-400 text-sm">تنبيهات عبر البريد والهاتف عند قبول الطلبات أو استحقاق الدفعات.</p></div>
                    </div>
                </div>
            </div>

            <!-- محاكاة لوحة التحكم -->
            <div class="lg:w-1/2 w-full">
                <div class="bg-gray-800/50 backdrop-blur-md rounded-2xl p-2 shadow-2xl border border-gray-700">
                    <div class="bg-gray-900/80 rounded-xl p-6 space-y-4">
                        <div class="flex justify-between items-center pb-4 border-b border-gray-700">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                                <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                                <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                <div class="mr-3 text-gray-400 text-sm font-medium">لوحة تحكم SCFS</div>
                            </div>
                            <div class="text-xs text-gray-500">آخر تحديث: الآن</div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-gradient-to-br from-primary-900/50 to-primary-800/30 rounded-xl border border-primary-800/30 p-4">
                                <div class="text-primary-400 mb-2"><i class="fas fa-wallet"></i></div>
                                <div class="h-4 w-20 bg-primary-700/50 rounded animate-pulse mb-2"></div>
                                <div class="h-7 w-28 bg-primary-600/70 rounded animate-pulse"></div>
                            </div>
                            <div class="bg-gray-800/70 rounded-xl border border-gray-700 p-4">
                                <div class="text-gray-500 mb-2"><i class="fas fa-calendar-check"></i></div>
                                <div class="h-4 w-24 bg-gray-700 rounded animate-pulse mb-2"></div>
                                <div class="h-7 w-24 bg-gray-600 rounded animate-pulse"></div>
                            </div>
                        </div>
                        <div class="bg-gray-800/70 rounded-xl border border-gray-700 p-4 h-40 flex items-end justify-between">
                            <!-- أعمدة وهمية -->
                            <div class="flex flex-col items-center"><div class="w-6 bg-gradient-to-t from-primary-600 to-primary-400 rounded-t-lg h-16 mb-2"></div><div class="h-3 w-12 bg-gray-700 rounded"></div></div>
                            <div class="flex flex-col items-center"><div class="w-6 bg-gradient-to-t from-primary-600 to-primary-400 rounded-t-lg h-24 mb-2"></div><div class="h-3 w-12 bg-gray-700 rounded"></div></div>
                            <div class="flex flex-col items-center"><div class="w-6 bg-gradient-to-t from-primary-600 to-primary-400 rounded-t-lg h-20 mb-2"></div><div class="h-3 w-12 bg-gray-700 rounded"></div></div>
                            <div class="flex flex-col items-center"><div class="w-6 bg-gradient-to-t from-primary-600 to-primary-400 rounded-t-lg h-32 mb-2"></div><div class="h-3 w-12 bg-gray-700 rounded"></div></div>
                            <div class="flex flex-col items-center"><div class="w-6 bg-gradient-to-t from-primary-600 to-primary-400 rounded-t-lg h-28 mb-2"></div><div class="h-3 w-12 bg-gray-700 rounded"></div></div>
                        </div>
                        <div class="flex justify-between pt-4">
                            <div class="h-10 w-28 bg-gray-700 rounded-lg animate-pulse"></div>
                            <div class="h-10 w-32 bg-primary-700/70 rounded-lg animate-pulse"></div>
                        </div>
                    </div>
                </div>
                <div class="mt-6 flex items-center justify-center gap-3 text-sm text-gray-300">
                    <i class="fas fa-mobile-alt text-primary-300"></i>
                    <span>متاح أيضًا كتطبيق للهواتف الذكية</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== قسم "كيف تبدأ" ========== -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h3 class="text-3xl md:text-4xl font-black text-gray-900 mb-4">كيف تبدأ مع صندوق الأسرة؟</h3>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg">رحلة بسيطة من 4 خطوات لتصبح عضوًا فاعلاً في عائلتنا المالية</p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- الخطوة 1 -->
            <div class="card text-center relative">
                <div class="absolute -top-5 right-1/2 transform translate-x-1/2 w-10 h-10 bg-primary-600 text-white rounded-full flex items-center justify-center font-black text-lg">1</div>
                <div class="w-16 h-16 bg-gradient-to-r from-primary-100 to-primary-50 rounded-full flex items-center justify-center text-primary-600 text-2xl mx-auto mb-4 mt-4"><i class="fas fa-user-plus"></i></div>
                <h4 class="text-xl font-black mb-3">التسجيل</h4>
                <p class="text-gray-600 text-sm">قم بملء نموذج التسجيل الإلكتروني ببياناتك الأساسية</p>
            </div>
            <!-- الخطوة 2 -->
            <div class="card text-center relative">
                <div class="absolute -top-5 right-1/2 transform translate-x-1/2 w-10 h-10 bg-primary-600 text-white rounded-full flex items-center justify-center font-black text-lg">2</div>
                <div class="w-16 h-16 bg-gradient-to-r from-primary-100 to-primary-50 rounded-full flex items-center justify-center text-primary-600 text-2xl mx-auto mb-4 mt-4"><i class="fas fa-check-circle"></i></div>
                <h4 class="text-xl font-black mb-3">الموافقة</h4>
                <p class="text-gray-600 text-sm">ستتم مراجعة طلبك والموافقة عليه خلال 24 ساعة</p>
            </div>
            <!-- الخطوة 3 -->
            <div class="card text-center relative">
                <div class="absolute -top-5 right-1/2 transform translate-x-1/2 w-10 h-10 bg-primary-600 text-white rounded-full flex items-center justify-center font-black text-lg">3</div>
                <div class="w-16 h-16 bg-gradient-to-r from-primary-100 to-primary-50 rounded-full flex items-center justify-center text-primary-600 text-2xl mx-auto mb-4 mt-4"><i class="fas fa-id-card"></i></div>
                <h4 class="text-xl font-black mb-3">تفعيل العضوية</h4>
                <p class="text-gray-600 text-sm">ستحصل على بيانات الدخول وبطاقة العضوية الرقمية</p>
            </div>
            <!-- الخطوة 4 -->
            <div class="card text-center relative">
                <div class="absolute -top-5 right-1/2 transform translate-x-1/2 w-10 h-10 bg-primary-600 text-white rounded-full flex items-center justify-center font-black text-lg">4</div>
                <div class="w-16 h-16 bg-gradient-to-r from-primary-100 to-primary-50 rounded-full flex items-center justify-center text-primary-600 text-2xl mx-auto mb-4 mt-4"><i class="fas fa-rocket"></i></div>
                <h4 class="text-xl font-black mb-3">البدء</h4>
                <p class="text-gray-600 text-sm">ابدأ باستخدام خدمات الصندوق والاستفادة من مميزاته</p>
            </div>
        </div>

        <div class="text-center mt-12">
            <a href="/family_fund/views/register_form.php" class="btn btn-primary btn-lg">
                <i class="fas fa-play-circle ml-2"></i> ابدأ رحلتك الآن
            </a>
        </div>
    </div>
</section>

<!-- فاصل -->
<div class="section-divider"></div>

<!-- ========== قسم "اتصل بنا" ========== -->
<section id="contact" class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-5xl mx-auto bg-white rounded-3xl p-8 md:p-12 shadow-2xl border border-gray-200">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h3 class="text-2xl md:text-3xl font-black text-gray-900 mb-2">هل لديك استفسار؟</h3>
                    <p class="text-gray-600 mb-8 text-lg">فريق الدعم جاهز للإجابة على جميع أسئلتك المتعلقة بالعضوية والخدمات.</p>
                    <div class="space-y-6">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-gradient-to-r from-primary-100 to-primary-50 rounded-xl flex items-center justify-center text-primary-600 shadow-sm"><i class="fas fa-envelope text-xl"></i></div>
                            <div><h5 class="font-bold text-gray-900">البريد الإلكتروني</h5><a href="mailto:contact@familyfund.com" class="text-gray-600 hover:text-primary-600 transition">contact@familyfund.com</a></div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-gradient-to-r from-primary-100 to-primary-50 rounded-xl flex items-center justify-center text-primary-600 shadow-sm"><i class="fas fa-phone-alt text-xl"></i></div>
                            <div><h5 class="font-bold text-gray-900">رقم الهاتف</h5><a href="tel:777000000" class="text-gray-600 hover:text-primary-600 transition" dir="ltr">777-000-000</a></div>
                        </div>
                    </div>
                </div>

                <!-- نموذج اتصال -->
                <div class="bg-white p-6 rounded-2xl shadow-md border border-gray-100">
                    <h4 class="text-xl font-black mb-6 text-gray-900">أرسل لنا رسالة</h4>
                    <form class="space-y-4">
                        <div class="form-group">
                            <input type="text" placeholder="اسمك الكامل" class="form-input">
                        </div>
                        <div class="form-group">
                            <input type="email" placeholder="بريدك الإلكتروني" class="form-input">
                        </div>
                        <div class="form-group">
                            <textarea placeholder="رسالتك..." rows="3" class="form-textarea"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-full">
                            <i class="fas fa-paper-plane ml-2"></i> إرسال الرسالة
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include '../src/components/footer.php'; ?>