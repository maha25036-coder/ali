<?php
declare(strict_types=1);

if (!function_exists('header_sent')) {
    if (!headers_sent()) {
        header('Content-Type: text/html; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
    }
}

require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$site = site_settings();
$adminPageTitle = $adminPageTitle ?? 'لوحة التحكم';
$flash = pull_flash();
$currentScript = basename($_SERVER['PHP_SELF'] ?? '');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="color-scheme" content="dark">
    <title><?= esc($adminPageTitle); ?> | <?= esc($site['site_name']); ?></title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" as="style">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= esc(url('assets/css/admin.css')); ?>">
</head>
<body class="admin-body">
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <a class="admin-brand" href="<?= esc(url('admin/index.php')); ?>">
                <span class="brand-media">
                    <?php if ($logo = site_logo()): ?>
                        <img class="brand-logo" src="<?= esc(url($logo)); ?>" alt="<?= esc($site['site_name']); ?>">
                    <?php else: ?>
                        <span class="brand-mark"><?= esc(brand_initial()); ?></span>
                    <?php endif; ?>
                </span>
                <div>
                    <strong><?= esc($site['site_name']); ?></strong>
                    <small>لوحة التحكم</small>
                </div>
            </a>

            <nav class="admin-nav">
                <a class="<?= $currentScript === 'index.php' ? 'active' : ''; ?>" href="<?= esc(url('admin/index.php')); ?>">
                    <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    <span>الرئيسية</span>
                </a>
                <a class="<?= $currentScript === 'projects.php' || $currentScript === 'project_form.php' ? 'active' : ''; ?>" href="<?= esc(url('admin/projects.php')); ?>">
                    <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                    <span>المشاريع</span>
                </a>
                <a class="<?= $currentScript === 'content_sections.php' ? 'active' : ''; ?>" href="<?= esc(url('admin/content_sections.php')); ?>">
                    <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    <span>المحتوى</span>
                </a>
                <a class="<?= $currentScript === 'leads.php' || $currentScript === 'export_leads.php' ? 'active' : ''; ?>" href="<?= esc(url('admin/leads.php')); ?>">
                    <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                    <span>العملاء</span>
                </a>
                <a class="<?= $currentScript === 'visits.php' ? 'active' : ''; ?>" href="<?= esc(url('admin/visits.php')); ?>">
                    <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    <span>الزيارات</span>
                </a>
                <a class="<?= $currentScript === 'settings.php' ? 'active' : ''; ?>" href="<?= esc(url('admin/settings.php')); ?>">
                    <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
                    <span>الإعدادات</span>
                </a>
                <div class="nav-divider"></div>
                <a href="<?= esc(url('/')); ?>" target="_blank" rel="noopener">
                    <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    <span>عرض الموقع</span>
                </a>
                <a class="logout-link" href="<?= esc(url('admin/logout.php')); ?>">
                    <svg class="nav-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    <span>تسجيل الخروج</span>
                </a>
            </nav>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div class="admin-topbar-start">
                    <button class="admin-menu-toggle" type="button" aria-label="Toggle sidebar" onclick="document.querySelector('.admin-sidebar').classList.toggle('sidebar-open')">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                    </button>
                    <div>
                        <h1><?= esc($adminPageTitle); ?></h1>
                        <p>مرحبًا <?= esc($_SESSION['admin_name'] ?? 'Admin'); ?> — يمكنك إدارة كل شيء من هنا.</p>
                    </div>
                </div>
                <a class="admin-btn secondary" href="<?= esc(url('/')); ?>" target="_blank" rel="noopener">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    فتح الواجهة
                </a>
            </header>

            <?php if ($flash): ?>
                <div class="admin-flash <?= esc($flash['type']); ?>">
                    <?= esc($flash['message']); ?>
                </div>
            <?php endif; ?>
