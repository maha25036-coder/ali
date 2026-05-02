<?php
declare(strict_types=1);

$site = localized_site_settings();
$pageTitle = $pageTitle ?? $site['site_name'];
$metaDescription = $metaDescription ?? $site['site_description'];
$metaKeywords = $metaKeywords ?? ($site['seo_keywords'] ?? '');
$metaRobots = $metaRobots ?? robots_meta_content();
$metaImage = $metaImage ?? 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1200&q=80';
$canonical = $canonical ?? current_url();
$bodyClass = $bodyClass ?? '';
$minimalHeader = $minimalHeader ?? false;
$flash = pull_flash();
$stats = get_stats();
$locale = current_locale();
$direction = current_text_direction();
$switchLocale = switch_locale_target();
$switchLabel = strtoupper($switchLocale);
$siteLogo = site_logo();
?>
<!DOCTYPE html>
<html lang="<?= esc($locale); ?>" dir="<?= esc($direction); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#06111f" id="theme-color-meta">
    <meta name="color-scheme" content="dark light" id="color-scheme-meta">
    <script>
        (function () {
            var savedTheme = null;
            try {
                savedTheme = localStorage.getItem('site-theme');
            } catch (error) {
                savedTheme = null;
            }

            var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            var theme = savedTheme === 'light' || savedTheme === 'dark' ? savedTheme : (prefersDark ? 'dark' : 'light');
            var root = document.documentElement;
            root.setAttribute('data-theme', theme);

            var themeColorMeta = document.getElementById('theme-color-meta');
            if (themeColorMeta) {
                themeColorMeta.setAttribute('content', theme === 'light' ? '#f4fbff' : '#06111f');
            }
        }());
    </script>
    <title><?= esc($pageTitle); ?></title>
    <meta name="description" content="<?= esc($metaDescription); ?>">
    <meta name="keywords" content="<?= esc($metaKeywords); ?>">
    <meta name="robots" content="<?= esc($metaRobots); ?>">
    <?php if (!empty($site['google_verification_code'])): ?>
        <meta name="google-site-verification" content="<?= esc($site['google_verification_code']); ?>">
    <?php endif; ?>
    <meta name="author" content="<?= esc($site['site_name']); ?>">
    <meta name="creator" content="<?= esc($site['site_name']); ?>">

    <meta property="og:title" content="<?= esc($pageTitle); ?>">
    <meta property="og:description" content="<?= esc($metaDescription); ?>">
    <meta property="og:image" content="<?= esc($metaImage); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= esc($canonical); ?>">
    <meta property="og:site_name" content="<?= esc($site['site_name']); ?>">
    <meta property="og:locale" content="<?= esc($locale === 'en' ? 'en_US' : 'ar_AR'); ?>">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= esc($pageTitle); ?>">
    <meta name="twitter:description" content="<?= esc($metaDescription); ?>">
    <meta name="twitter:image" content="<?= esc($metaImage); ?>">

    <link rel="canonical" href="<?= esc($canonical); ?>">
    <?php if ($siteLogo !== ''): ?>
        <link rel="icon" type="image/*" href="<?= esc(url($siteLogo)); ?>">
    <?php else: ?>
        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 48 48'><defs><linearGradient id='g' x1='0' y1='0' x2='1' y2='1'><stop offset='0%' stop-color='%2306b6d4'/><stop offset='55%' stop-color='%232563eb'/><stop offset='100%' stop-color='%2334d399'/></linearGradient></defs><rect fill='%2306111f' width='48' height='48' rx='10'/><rect x='6' y='6' width='36' height='36' rx='8' fill='none' stroke='url(%23g)' stroke-width='2'/><text x='50%' y='50%' dominant-baseline='middle' text-anchor='middle' font-size='24' font-weight='bold' fill='white' font-family='system-ui' dy='.3em'><?= rawurlencode(brand_initial()); ?></text></svg>">
    <?php endif; ?>
    <link rel="dns-prefetch" href="//images.unsplash.com">
    <link rel="preconnect" href="//fonts.googleapis.com">
    <link rel="preconnect" href="//fonts.gstatic.com" crossorigin>
    <link rel="preload" href="<?= esc(url('assets/css/style.css')); ?>" as="style">
    <link rel="stylesheet" href="<?= esc(url('assets/css/style.css')); ?>">
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" as="style">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">

    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "ProfessionalService",
        "name": <?= json_encode($site['site_name'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
        "description": <?= json_encode($metaDescription, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
        "url": <?= json_encode($canonical, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
        "telephone": <?= json_encode($site['contact_phone'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
        "email": <?= json_encode($site['contact_email'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
        "image": <?= json_encode($metaImage, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>,
        "areaServed": "MENA",
        "sameAs": [
            <?= json_encode($site['github_link'], JSON_UNESCAPED_SLASHES); ?>,
            <?= json_encode($site['linkedin_link'], JSON_UNESCAPED_SLASHES); ?>
        ],
        "priceRange": "$$"
    }
    </script>

    <link rel="prefetch" href="<?= esc(url('projects')); ?>">
</head>
<body class="<?= esc(trim($bodyClass . ' locale-' . $locale)); ?>">
    <div class="site-bg site-bg-1"></div>
    <div class="site-bg site-bg-2"></div>

    <header class="site-header" id="top">
        <div class="container nav-shell">
            <a class="brand" href="<?= esc(url('/')); ?>">
                <span class="brand-media">
                    <?php if ($siteLogo !== ''): ?>
                        <img class="brand-logo" src="<?= esc(url($siteLogo)); ?>" alt="<?= esc($site['site_name']); ?>">
                    <?php else: ?>
                        <span class="brand-mark"><?= esc(brand_initial()); ?></span>
                    <?php endif; ?>
                </span>
                <span class="brand-copy">
                    <strong><?= esc($site['site_name']); ?></strong>
                    <small><?= esc($site['site_tagline']); ?></small>
                </span>
            </a>

            <?php if ($minimalHeader): ?>
                <div class="header-actions minimal">
                    <a class="lang-toggle" href="<?= esc(locale_switch_url()); ?>" hreflang="<?= esc($switchLocale); ?>" aria-label="<?= esc(t('switch_language')); ?>" title="<?= esc(t('switch_language')); ?>">
                        <span class="lang-toggle-icon" aria-hidden="true"></span>
                        <span class="lang-toggle-text"><?= esc($switchLabel); ?></span>
                    </a>
                    <button
                        class="theme-toggle"
                        type="button"
                        aria-label="<?= esc(t('theme_switch')); ?>"
                        data-theme-toggle
                        data-label-light="<?= esc(t('theme_light')); ?>"
                        data-label-dark="<?= esc(t('theme_dark')); ?>"
                        data-title-light="<?= esc(t('theme_to_light')); ?>"
                        data-title-dark="<?= esc(t('theme_to_dark')); ?>"
                    >
                        <span class="theme-toggle-icon" aria-hidden="true">&#9680;</span>
                        <span class="theme-toggle-text"><?= esc(t('theme_light')); ?></span>
                    </button>
                </div>
            <?php else: ?>
                <button class="menu-toggle" type="button" aria-label="<?= esc(t('nav_projects')); ?>">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <nav class="nav-links">
                    <a href="<?= esc(url('/#services')); ?>"><?= esc(t('nav_services')); ?></a>
                    <a href="<?= esc(url('/#projects')); ?>"><?= esc(t('nav_projects')); ?></a>
                    <a href="<?= esc(url('projects')); ?>"><?= esc(t('nav_all_works')); ?></a>
                    <a href="<?= esc(url('/#pricing')); ?>"><?= esc(t('nav_pricing')); ?></a>
                    <a href="<?= esc(url('/#contact')); ?>"><?= esc(t('nav_contact')); ?></a>
                </nav>

                <div class="header-actions">
                    <a class="lang-toggle" href="<?= esc(locale_switch_url()); ?>" hreflang="<?= esc($switchLocale); ?>" aria-label="<?= esc(t('switch_language')); ?>" title="<?= esc(t('switch_language')); ?>">
                        <span class="lang-toggle-icon" aria-hidden="true"></span>
                        <span class="lang-toggle-text"><?= esc($switchLabel); ?></span>
                    </a>
                    <button
                        class="theme-toggle"
                        type="button"
                        aria-label="<?= esc(t('theme_switch')); ?>"
                        data-theme-toggle
                        data-label-light="<?= esc(t('theme_light')); ?>"
                        data-label-dark="<?= esc(t('theme_dark')); ?>"
                        data-title-light="<?= esc(t('theme_to_light')); ?>"
                        data-title-dark="<?= esc(t('theme_to_dark')); ?>"
                    >
                        <span class="theme-toggle-icon" aria-hidden="true">&#9680;</span>
                        <span class="theme-toggle-text"><?= esc(t('theme_light')); ?></span>
                    </button>
                    <a class="btn btn-primary" href="<?= esc(url('/#contact')); ?>"><?= esc(t('cta_order_project')); ?></a>
                </div>
            <?php endif; ?>
        </div>
    </header>

    <?php if ($flash): ?>
        <div class="container">
            <div class="flash flash-<?= esc($flash['type']); ?>">
                <?= esc($flash['message']); ?>
            </div>
        </div>
    <?php endif; ?>
