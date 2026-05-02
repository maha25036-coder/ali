<?php
declare(strict_types=1);

if (!headers_sent()) {
    header('Content-Type: text/html; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
}

require_once __DIR__ . '/../includes/bootstrap.php';

if (admin_logged_in()) {
    redirect('admin/index.php');
}

$error = '';

if (is_post()) {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'رمز الحماية غير صالح.';
    } elseif (!login_allowed()) {
        $error = 'تم تجاوز عدد محاولات الدخول. حاول مجددًا بعد 15 دقيقة.';
    } else {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if (login_admin($email, $password)) {
            set_flash('success', 'تم تسجيل الدخول بنجاح.');
            redirect('admin/index.php');
        }

        register_login_failure();
        $error = 'بيانات الدخول غير صحيحة أو قاعدة البيانات غير جاهزة.';
    }
}

$site = site_settings();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="color-scheme" content="dark">
    <title>تسجيل دخول الأدمن | <?= esc($site['site_name']); ?></title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" as="style">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= esc(url('assets/css/admin.css')); ?>">
</head>
<body class="login-body">
    <div class="login-shell">
        <div class="login-card">
            <div class="login-brand">
                <span class="brand-media">
                    <?php if ($logo = site_logo()): ?>
                        <img class="brand-logo" src="<?= esc(url($logo)); ?>" alt="<?= esc($site['site_name']); ?>">
                    <?php else: ?>
                        <span class="brand-mark"><?= esc(brand_initial()); ?></span>
                    <?php endif; ?>
                </span>
                <div>
                    <strong><?= esc($site['site_name']); ?></strong>
                    <small>لوحة تحكم الإدارة</small>
                </div>
            </div>

            <h1>دخول الأدمن</h1>
            <p>استخدم البريد وكلمة المرور الافتراضية بعد استيراد قاعدة البيانات ثم قم بتغييرها لاحقًا.</p>

            <div class="login-security-badge">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                <span>اتصال آمن ومشفر</span>
            </div>

            <?php if ($error !== ''): ?>
                <div class="admin-flash error"><?= esc($error); ?></div>
            <?php endif; ?>

            <?php if ($flash = pull_flash()): ?>
                <div class="admin-flash <?= esc($flash['type']); ?>"><?= esc($flash['message']); ?></div>
            <?php endif; ?>

            <form method="post" class="admin-form">
                <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()); ?>">

                <label>
                    <span>البريد الإلكتروني</span>
                    <input type="email" name="email" required value="admin@example.com">
                </label>

                <label>
                    <span>كلمة المرور</span>
                    <input type="password" name="password" required value="Admin@123">
                </label>

                <button class="admin-btn primary wide" type="submit">تسجيل الدخول</button>
            </form>

            <div class="login-note">
                <strong>الحساب الافتراضي</strong>
                <p>admin@example.com / Admin@123</p>
            </div>
        </div>
    </div>
</body>
</html>
