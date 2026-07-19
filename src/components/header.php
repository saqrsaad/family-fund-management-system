<!-- family_fund/src/components/header.php -->
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="description" content="صندوق الأسرة للتكافل والاستدامة">
    <title><?= $pageTitle ?? 'صندوق الأسرة' ?> | صندوق الأسرة</title>
    <!-- Font Awesome فقط (لا نحتاج Tailwind) -->
    
<link rel="stylesheet" href="http://localhost:5173/src/styles/main.css"> 

<script type="module" src="./src/main.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* إعادة ضبط أساسية */
        body { margin: 0; font-family: 'Cairo', sans-serif; background-color: #f9fafb; color: #1f2937; }
        /* شريط التنقل */
        .navbar {
            position: sticky; top: 0; z-index: 50;
            background-color: rgba(255,255,255,0.95); backdrop-filter: blur(8px);
            border-bottom: 1px solid #e5e7eb; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            width: 100%;
        }
        .nav-container {
            display: flex; justify-content: space-between; align-items: center;
            height: 80px; padding: 0 1rem;
            max-width: 1280px; margin: 0 auto;
        }
        /* الشعار */
        .logo { display: flex; align-items: center; gap: 0.75rem; }
        .logo-icon {
            width: 48px; height: 48px; background-color: #7c3aed; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1.5rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .logo-text h1 { font-size: 1.5rem; font-weight: 900; color: #111827; margin: 0; }
        .logo-text p { font-size: 0.75rem; font-weight: 700; color: #7c3aed; margin: 0; }

        /* روابط سطح المكتب */
        .desktop-nav { display: none; gap: 1rem; align-items: center; }
        .desktop-nav a.nav-link {
            color: #374151; font-weight: 600; text-decoration: none;
            font-size: 0.875rem; white-space: nowrap;
        }
        .desktop-nav a.nav-link:hover { color: #7c3aed; }
        .btn-elevated {
            background-color: #7c3aed; color: white; padding: 0.5rem 1rem;
            border-radius: 12px; font-weight: 700; font-size: 0.875rem;
            text-decoration: none; white-space: nowrap;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); display: inline-flex; align-items: center; gap: 0.25rem;
        }
        .btn-elevated:hover { background-color: #6d28d9; }
        .btn-outlined {
            border: 2px solid #7c3aed; color: #7c3aed; padding: 0.5rem 1rem;
            border-radius: 12px; font-weight: 700; font-size: 0.875rem;
            text-decoration: none; white-space: nowrap; display: inline-flex; align-items: center; gap: 0.25rem;
        }
        .btn-outlined:hover { background-color: #7c3aed; color: white; }
        .btn-text {
            color: #7c3aed; font-weight: 600; font-size: 0.875rem;
            text-decoration: none; white-space: nowrap; display: inline-flex; align-items: center; gap: 0.25rem;
        }
        .btn-text:hover { text-decoration: underline; }

        /* زر الهامبرغر */
        .hamburger {
            display: flex; align-items: center; justify-content: center;
            padding: 0.5rem; border-radius: 8px; background: none; border: none;
            cursor: pointer; color: #374151; font-size: 1.5rem;
        }
        .hamburger:hover { background-color: #f3f4f6; }

        /* القائمة المنسدلة للموبايل */
        .mobile-menu {
            display: none; background-color: white; border-top: 1px solid #e5e7eb;
            width: 100%; padding: 1rem; box-shadow: 0 10px 15px rgba(0,0,0,0.1);
            position: absolute; top: 80px; left: 0; right: 0;
        }
        .mobile-menu a {
            display: block; padding: 0.75rem 1rem; border-radius: 8px;
            font-weight: 600; color: #374151; text-decoration: none; margin-bottom: 0.25rem;
        }
        .mobile-menu a:hover { background-color: #f5f3ff; color: #7c3aed; }

        /* استجابة للشاشات الكبيرة */
        @media (min-width: 1024px) {
            .desktop-nav { display: flex; }
            .hamburger { display: none; }
            .mobile-menu { display: none !important; }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <!-- الشعار -->
        <div class="logo">
            <div class="logo-icon"><i class="fas fa-hands-helping"></i></div>
            <div class="logo-text">
                <h1>صندوق الأسرة</h1>
                <p>للتكافل والاستدامة</p>
            </div>
        </div>

        <!-- روابط سطح المكتب -->
        <div class="desktop-nav">
            <a href="/family_fund/views/indexHome.php" class="nav-link">الرئيسية</a>
            <a href="#about" class="nav-link">من نحن</a>
            <a href="#services" class="nav-link">الخدمات</a>
            <a href="#scfs" class="nav-link">نظام SCFS</a>
            <a href="#contact" class="nav-link">اتصل بنا</a>
            <a href="/family_fund/views/register_form.php" class="btn-elevated"><i class="fas fa-user-plus"></i> تسجيل عضوية</a>
            <a href="/family_fund/views/users/login_view.php" class="btn-outlined"><i class="fas fa-sign-in-alt"></i> تسجيل دخول</a>
            <a href="/family_fund/views/track_application.php" class="btn-text"><i class="fas fa-search"></i> متابعة الطلب</a>
        </div>

        <!-- زر الهامبرغر -->
        <button class="hamburger" id="mobile-menu-btn" aria-label="فتح القائمة">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <!-- القائمة المنسدلة -->
    <div class="mobile-menu" id="mobile-menu">
        <a href="/family_fund/views/indexHome.php"><i class="fas fa-home ml-2"></i>الرئيسية</a>
        <a href="#about"><i class="fas fa-info-circle ml-2"></i>من نحن</a>
        <a href="#services"><i class="fas fa-concierge-bell ml-2"></i>الخدمات</a>
        <a href="#scfs"><i class="fas fa-laptop-code ml-2"></i>نظام SCFS</a>
        <a href="#contact"><i class="fas fa-phone-alt ml-2"></i>اتصل بنا</a>
        <hr style="margin: 1rem 0; border-color: #e5e7eb;">
        <a href="/family_fund/views/register_form.php" style="background-color:#7c3aed; color:white; text-align:center; border-radius:12px;"><i class="fas fa-user-plus ml-1"></i> تسجيل عضوية</a>
        <a href="/family_fund/views/users/login_view.php" style="border:2px solid #7c3aed; color:#7c3aed; text-align:center; border-radius:12px;"><i class="fas fa-sign-in-alt ml-1"></i> تسجيل دخول</a>
        <a href="/family_fund/views/track_application.php" style="color:#7c3aed; text-align:center;"><i class="fas fa-search ml-1"></i> متابعة الطلب</a>
    </div>
</nav>

<script>
    document.getElementById('mobile-menu-btn').addEventListener('click', function() {
        var menu = document.getElementById('mobile-menu');
        menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
    });
</script>

<main style="min-height: 80vh;"> <!-- بدلاً من min-h-screen --> 