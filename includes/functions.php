<?php
declare(strict_types=1);

$GLOBALS['site_settings_cache'] = null;

function esc(string|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function supported_locales(): array
{
    return ['ar', 'en'];
}

function normalize_locale(string|null $locale): string
{
    $locale = strtolower(trim((string) $locale));

    return in_array($locale, supported_locales(), true) ? $locale : 'ar';
}

function bootstrap_locale_from_request(): void
{
    if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
        return;
    }

    if (!isset($_GET['lang'])) {
        return;
    }

    $locale = normalize_locale((string) $_GET['lang']);
    $_SESSION['site_locale'] = $locale;

    $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
    $parts = parse_url($requestUri);
    $path = $parts['path'] ?? '/';
    $query = [];

    if (!empty($parts['query'])) {
        parse_str((string) $parts['query'], $query);
        unset($query['lang']);
    }

    $target = $path;

    if ($query !== []) {
        $target .= '?' . http_build_query($query);
    }

    if (!headers_sent()) {
        header('Location: ' . $target);
        exit;
    }
}

function current_locale(): string
{
    return normalize_locale($_SESSION['site_locale'] ?? 'ar');
}

function is_english_locale(): bool
{
    return current_locale() === 'en';
}

function current_text_direction(): string
{
    return is_english_locale() ? 'ltr' : 'rtl';
}

function locale_label(string $locale): string
{
    return $locale === 'en' ? 'English' : 'العربية';
}

function switch_locale_target(): string
{
    return current_locale() === 'ar' ? 'en' : 'ar';
}

function locale_switch_url(string|null $locale = null): string
{
    $targetLocale = normalize_locale($locale ?? switch_locale_target());
    $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
    $parts = parse_url($requestUri);
    $path = $parts['path'] ?? '/';
    $query = [];

    if (!empty($parts['query'])) {
        parse_str((string) $parts['query'], $query);
    }

    $query['lang'] = $targetLocale;

    return $path . '?' . http_build_query($query);
}

function ui_translations(): array
{
    static $translations = null;

    if (is_array($translations)) {
        return $translations;
    }

    $translations = [
        'ar' => [
            'theme_light' => 'فاتح',
            'theme_dark' => 'داكن',
            'theme_switch' => 'تبديل الوضع',
            'theme_to_light' => 'تفعيل الوضع الفاتح',
            'theme_to_dark' => 'تفعيل الوضع الداكن',
            'switch_language' => 'تغيير اللغة',
            'nav_services' => 'الخدمات',
            'nav_projects' => 'المشاريع',
            'nav_all_works' => 'كل الأعمال',
            'nav_pricing' => 'الأسعار',
            'nav_contact' => 'تواصل',
            'cta_order_project' => 'اطلب مشروعك',
            'cta_customize_now' => 'ابدأ التخصيص الآن',
            'cta_view_projects' => 'شاهد المشاريع',
            'hero_highlight_detailed_pages' => 'صفحات مشاريع مفصلة',
            'hero_highlight_dashboard' => 'لوحة تحكم بالعربي',
            'hero_highlight_leads' => 'استقبال طلبات العملاء',
            'stats_published_projects' => 'مشروع منشور',
            'stats_saved_leads' => 'طلب عميل محفوظ',
            'stats_basic_seo' => 'تهيئة فنية أساسية لجوجل',
            'services_benefits' => 'الخدمات والمزايا',
            'services_benefits_title' => 'كل ما تحتاجه لعرض أعمالك وبيع خدماتك بشكل مقنع',
            'services_benefits_text' => 'واجهة أمامية قوية + إدارة داخلية عملية + قاعدة بيانات منظمة + حماية وتقنيات أداء وتجهيزات أساسية للظهور في جوجل.',
            'feature_1_title' => 'واجهة عرض مشاريع راقية',
            'feature_1_text' => 'قسم رئيسي جذاب، بطاقات مشاريع متحركة، تأثيرات سكرول، أقسام للأسعار ونتائج الأعمال السابقة.',
            'feature_2_title' => 'لوحة أدمن كاملة',
            'feature_2_text' => 'إضافة وتعديل وحذف وإظهار/إخفاء المشاريع مع إدارة تفاصيل المشروع والميزانية من داخل لوحة واحدة.',
            'feature_3_title' => 'سحب بيانات العملاء والزوار',
            'feature_3_text' => 'تخزين طلبات العملاء من الصفحة الرئيسية أو من داخل مشروع معين، مع تسجيل الزيارات وعرضها داخل الأدمن.',
            'feature_4_title' => 'حماية وتجهيزات SEO',
            'feature_4_text' => 'روابط نظيفة، Sitemap، Robots، Structured Data، حماية أساسية للرؤوس والجلسات والنماذج وقاعدة البيانات.',
            'featured_projects' => 'مشاريع مميزة',
            'featured_projects_title' => 'نماذج جاهزة للعرض مع سعر بداية وتفاصيل كاملة',
            'featured_projects_text' => 'كل مشروع له صفحة مستقلة تحتوي على وصف، مزايا، تقنيات مستخدمة، صور، وجدول ميزانية تفصيلي.',
            'price_from' => 'من :price',
            'live_demo_short' => 'مشاهدة لايف',
            'project_details' => 'تفاصيل المشروع',
            'project_card_meta' => 'ميزانية + Features + طلب مباشر',
            'empty_projects_title' => 'لا توجد مشاريع بعد',
            'empty_projects_text' => 'أضف أول مشروع من لوحة الأدمن ليظهر هنا بشكل احترافي.',
            'view_all_projects' => 'عرض جميع المشاريع',
            'request_project_now' => 'اطلب مشروعك الآن',
            'contact_title' => 'خلّي موقعك يبيع خبرتك بدل ما يكون مجرد معرض صور.',
            'contact_text' => 'املأ البيانات وسنحفظها مباشرة داخل قاعدة البيانات مع اسم الصفحة أو المشروع الذي أتى منه العميل. يمكنك مشاهدة كل ذلك من لوحة الأدمن.',
            'label_email' => 'البريد',
            'label_phone' => 'الهاتف',
            'label_location' => 'الموقع',
            'form_name' => 'الاسم',
            'form_email' => 'البريد الإلكتروني',
            'form_phone' => 'الهاتف',
            'form_company' => 'الشركة',
            'form_project_type' => 'نوع المشروع',
            'form_expected_budget' => 'الميزانية المتوقعة',
            'form_request_details' => 'تفاصيل الطلب',
            'form_additional_details' => 'تفاصيل إضافية',
            'form_name_placeholder' => 'اسم العميل',
            'form_company_placeholder' => 'اسم الشركة',
            'form_request_placeholder' => 'اكتب المطلوب، المزايا، الموعد، أو أي تفاصيل إضافية...',
            'form_project_placeholder' => 'اذكر المطلوب أو التطويرات التي تريدها في المشروع.',
            'form_send' => 'إرسال الطلب',
            'form_submitting' => 'جارٍ الإرسال...',
            'project_type_company' => 'موقع شركة',
            'project_type_portfolio' => 'منصة عرض أعمال',
            'project_type_dashboard' => 'لوحة تحكم',
            'project_type_store' => 'متجر إلكتروني',
            'project_type_custom' => 'مشروع مخصص',
            'budget_under_10' => 'أقل من 10,000',
            'budget_10_25' => '10,000 - 25,000',
            'budget_25_50' => '25,000 - 50,000',
            'budget_50_plus' => '50,000+',
            'projects_page_eyebrow' => 'قائمة المشاريع',
            'projects_page_title' => 'معرض مشاريع احترافي بتصفية سريعة وتصميم متحرك',
            'projects_page_text' => 'كل مشروع يحتوي على صفحة داخلية منفصلة لعرض التفاصيل الكاملة والميزانية وطلب التنفيذ.',
            'filter_all' => 'الكل',
            'open_details' => 'فتح التفاصيل',
            'project_page_meta' => 'صفحة مستقلة + ميزانية تفصيلية',
            'empty_published_projects_title' => 'لا توجد مشاريع منشورة حاليًا',
            'empty_published_projects_text' => 'يمكنك نشر المشاريع من لوحة الأدمن لتظهر هنا مباشرة.',
            'project_not_found_title' => 'المشروع غير موجود',
            'project_not_found_text' => 'قد يكون تم إخفاؤه أو حذفه من لوحة الأدمن.',
            'back_to_projects' => 'العودة إلى المشاريع',
            'live_demo_full' => 'مشاهدة الموقع لايف والتجربة',
            'request_similar_project' => 'اطلب مشروع مشابه',
            'starting_price' => 'سعر البداية',
            'total_budget_label' => 'إجمالي الميزانية المعروضة',
            'overview' => 'نظرة عامة',
            'project_details_section' => 'تفاصيل المشروع',
            'project_contains' => 'ما الذي يتضمنه المشروع',
            'core_features' => 'المزايا الأساسية',
            'screenshots' => 'صور توضيحية',
            'project_gallery' => 'معرض المشروع',
            'budget' => 'الميزانية',
            'budget_breakdown' => 'تفصيل الميزانية',
            'budget_item' => 'البند',
            'budget_details' => 'التفاصيل',
            'budget_cost' => 'التكلفة',
            'budget_empty' => 'لم يتم إضافة بنود ميزانية بعد.',
            'budget_total' => 'الإجمالي التقريبي',
            'quick_request' => 'طلب سريع',
            'want_similar_project' => 'هل تريد مشروعًا مشابهًا؟',
            'footer_quick_links' => 'روابط سريعة',
            'footer_direct_contact' => 'تواصل مباشر',
            'footer_request_quote' => 'طلب عرض سعر',
            'footer_whatsapp' => 'واتساب',
            'footer_built_with' => 'تم بناء المنصة بـ PHP + MySQL + JS + HTML + CSS.',
            'waiting_badge_fallback' => 'موقع برمجي قيد الإطلاق',
            'waiting_whatsapp' => 'تواصل واتساب',
            'waiting_email_now' => 'راسلنا الآن',
            'waiting_software_badge' => 'هذا موقع برمجة',
            'waiting_software_title' => 'نطوّر مواقع وأنظمة ولوحات تحكم مخصصة تظهر خبرتك وتساعدك على الظهور على جوجل.',
            'home_title_fallback' => ':site_name | موقع برمجة وتطوير مواقع ولوحات تحكم احترافية',
            'projects_title_fallback' => 'كل المشاريع البرمجية | :site_name',
            'projects_description_fallback' => 'استعرض جميع المشاريع البرمجية المعروضة مع صفحات تفاصيل وميزانيات وأسعار بداية.',
            'project_missing_title_fallback' => 'المشروع غير موجود | :site_name',
            'project_missing_description_fallback' => 'المشروع المطلوب غير متوفر.',
            'waiting_title_fallback' => 'موقع برمجة قيد الإطلاق | :site_name',
            'waiting_description_fallback' => 'نقوم حاليًا بتجهيز موقع برمجي احترافي لعرض خدمات تطوير المواقع ولوحات التحكم والأنظمة المخصصة.',
            'lead_waiting_mode_error' => 'الموقع حاليًا في وضع الانتظار. تواصل معنا مباشرة من صفحة الانتظار.',
            'lead_csrf_error' => 'رمز الحماية غير صالح. حاول مرة أخرى.',
            'lead_success' => 'تم إرسال طلبك بنجاح وحفظه داخل لوحة الأدمن.',
            'lead_honeypot_success' => 'تم استلام طلبك بنجاح.',
            'lead_required_error' => 'يرجى تعبئة الحقول المطلوبة.',
            'lead_email_error' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'lead_save_error' => 'تعذر حفظ الطلب حاليًا. تأكد من إعداد قاعدة البيانات.',
        ],
        'en' => [
            'theme_light' => 'Light',
            'theme_dark' => 'Dark',
            'theme_switch' => 'Toggle theme',
            'theme_to_light' => 'Enable light mode',
            'theme_to_dark' => 'Enable dark mode',
            'switch_language' => 'Switch language',
            'nav_services' => 'Services',
            'nav_projects' => 'Projects',
            'nav_all_works' => 'All Work',
            'nav_pricing' => 'Pricing',
            'nav_contact' => 'Contact',
            'cta_order_project' => 'Request Project',
            'cta_customize_now' => 'Start Customizing',
            'cta_view_projects' => 'View Projects',
            'hero_highlight_detailed_pages' => 'Detailed project pages',
            'hero_highlight_dashboard' => 'Arabic-ready dashboard',
            'hero_highlight_leads' => 'Lead capture built in',
            'stats_published_projects' => 'Published project',
            'stats_saved_leads' => 'Saved lead',
            'stats_basic_seo' => 'Core SEO setup',
            'services_benefits' => 'Services & Benefits',
            'services_benefits_title' => 'Everything you need to present your work and sell your services clearly',
            'services_benefits_text' => 'A strong frontend, practical admin area, organized data layer, protection, performance, and core Google visibility setup.',
            'feature_1_title' => 'Premium project showcase',
            'feature_1_text' => 'A compelling hero, animated project cards, scroll effects, pricing sections, and proof-driven past work.',
            'feature_2_title' => 'Complete admin dashboard',
            'feature_2_text' => 'Create, edit, delete, publish, or hide projects while managing full project details and budget items in one place.',
            'feature_3_title' => 'Lead and visitor capture',
            'feature_3_text' => 'Store inquiries from the homepage or a specific project page, while logging visits and showing them in admin.',
            'feature_4_title' => 'Protection and SEO basics',
            'feature_4_text' => 'Clean URLs, sitemap, robots, structured data, and core protection for headers, sessions, forms, and database flow.',
            'featured_projects' => 'Featured Projects',
            'featured_projects_title' => 'Ready-to-show project examples with starting price and full details',
            'featured_projects_text' => 'Each project has its own page with description, features, stack, screenshots, and a detailed budget table.',
            'price_from' => 'From :price',
            'live_demo_short' => 'Live Demo',
            'project_details' => 'Project Details',
            'project_card_meta' => 'Budget + Features + Direct inquiry',
            'empty_projects_title' => 'No projects yet',
            'empty_projects_text' => 'Add your first project from the admin dashboard and it will appear here.',
            'view_all_projects' => 'View All Projects',
            'request_project_now' => 'Request Your Project',
            'contact_title' => 'Let your website sell your expertise instead of acting like a simple gallery.',
            'contact_text' => 'Fill in the form and we will save it directly in the database with the source page or project, ready to review from admin.',
            'label_email' => 'Email',
            'label_phone' => 'Phone',
            'label_location' => 'Location',
            'form_name' => 'Name',
            'form_email' => 'Email',
            'form_phone' => 'Phone',
            'form_company' => 'Company',
            'form_project_type' => 'Project Type',
            'form_expected_budget' => 'Expected Budget',
            'form_request_details' => 'Project Details',
            'form_additional_details' => 'Additional Details',
            'form_name_placeholder' => 'Client name',
            'form_company_placeholder' => 'Company name',
            'form_request_placeholder' => 'Tell us about the scope, features, deadline, or any extra details...',
            'form_project_placeholder' => 'Mention the scope or changes you want in the project.',
            'form_send' => 'Send Request',
            'form_submitting' => 'Sending...',
            'project_type_company' => 'Company Website',
            'project_type_portfolio' => 'Portfolio Platform',
            'project_type_dashboard' => 'Dashboard',
            'project_type_store' => 'Ecommerce Store',
            'project_type_custom' => 'Custom Build',
            'budget_under_10' => 'Under 10,000',
            'budget_10_25' => '10,000 - 25,000',
            'budget_25_50' => '25,000 - 50,000',
            'budget_50_plus' => '50,000+',
            'projects_page_eyebrow' => 'Project Directory',
            'projects_page_title' => 'A polished project gallery with fast filters and motion',
            'projects_page_text' => 'Every project has a dedicated page for full details, budget breakdown, and direct inquiry.',
            'filter_all' => 'All',
            'open_details' => 'Open Details',
            'project_page_meta' => 'Dedicated page + detailed budget',
            'empty_published_projects_title' => 'No published projects right now',
            'empty_published_projects_text' => 'Publish projects from the admin dashboard and they will show here.',
            'project_not_found_title' => 'Project not found',
            'project_not_found_text' => 'It may have been hidden or removed from the admin dashboard.',
            'back_to_projects' => 'Back to Projects',
            'live_demo_full' => 'View Live Site',
            'request_similar_project' => 'Request Similar Project',
            'starting_price' => 'Starting Price',
            'total_budget_label' => 'Displayed total budget',
            'overview' => 'Overview',
            'project_details_section' => 'Project Details',
            'project_contains' => 'What is included',
            'core_features' => 'Core Features',
            'screenshots' => 'Screenshots',
            'project_gallery' => 'Project Gallery',
            'budget' => 'Budget',
            'budget_breakdown' => 'Budget Breakdown',
            'budget_item' => 'Item',
            'budget_details' => 'Details',
            'budget_cost' => 'Cost',
            'budget_empty' => 'No budget items have been added yet.',
            'budget_total' => 'Estimated Total',
            'quick_request' => 'Quick Request',
            'want_similar_project' => 'Want a similar project?',
            'footer_quick_links' => 'Quick Links',
            'footer_direct_contact' => 'Direct Contact',
            'footer_request_quote' => 'Request a Quote',
            'footer_whatsapp' => 'WhatsApp',
            'footer_built_with' => 'Built with PHP + MySQL + JS + HTML + CSS.',
            'waiting_badge_fallback' => 'Software website coming soon',
            'waiting_whatsapp' => 'WhatsApp Us',
            'waiting_email_now' => 'Email Us',
            'waiting_software_badge' => 'Software Website',
            'waiting_software_title' => 'We build tailored websites, systems, and dashboards that show your expertise and help you rank on Google.',
            'home_title_fallback' => ':site_name | Software websites and dashboards built professionally',
            'projects_title_fallback' => 'All Software Projects | :site_name',
            'projects_description_fallback' => 'Browse all published software projects with detail pages, budget breakdowns, and starting prices.',
            'project_missing_title_fallback' => 'Project Not Found | :site_name',
            'project_missing_description_fallback' => 'The requested project is not available.',
            'waiting_title_fallback' => 'Software Website Coming Soon | :site_name',
            'waiting_description_fallback' => 'We are currently preparing a professional software website to present web development services, dashboards, and tailored systems.',
            'lead_waiting_mode_error' => 'The website is currently in waiting mode. Please contact us directly from the waiting page.',
            'lead_csrf_error' => 'Security token is invalid. Please try again.',
            'lead_success' => 'Your request was sent successfully and saved in the admin dashboard.',
            'lead_honeypot_success' => 'Your request was received successfully.',
            'lead_required_error' => 'Please fill in the required fields.',
            'lead_email_error' => 'Please enter a valid email address.',
            'lead_save_error' => 'Unable to save your request right now. Please check the database configuration.',
        ],
    ];

    return $translations;
}

function t(string $key, array $replace = []): string
{
    $translations = ui_translations();
    $locale = current_locale();
    $text = $translations[$locale][$key] ?? $translations['ar'][$key] ?? $key;

    foreach ($replace as $name => $value) {
        $text = str_replace(':' . $name, (string) $value, $text);
    }

    return $text;
}

function localized_array_value(array $data, string $key, string $fallback = ''): string
{
    if (is_english_locale()) {
        $englishValue = trim((string) ($data[$key . '_en'] ?? ''));
        if ($englishValue !== '') {
            return $englishValue;
        }
    }

    $baseValue = trim((string) ($data[$key] ?? ''));

    return $baseValue !== '' ? $baseValue : $fallback;
}

function localized_site_settings(): array
{
    $settings = site_settings();
    $localizableKeys = [
        'site_name',
        'site_tagline',
        'site_description',
        'home_seo_title',
        'home_seo_description',
        'projects_seo_title',
        'projects_seo_description',
        'location',
        'currency_symbol',
        'hero_badge',
        'hero_title_line_1',
        'hero_title_line_2',
        'hero_title_line_3',
        'hero_description',
        'waiting_page_badge',
        'waiting_page_title',
        'waiting_page_description',
        'waiting_page_features',
        'software_section_eyebrow',
        'software_section_title',
        'software_section_description',
        'software_section_points',
        'pricing_section_eyebrow',
        'pricing_section_title',
        'pricing_section_description',
        'results_section_eyebrow',
        'results_section_title',
        'results_section_description',
    ];

    foreach ($localizableKeys as $key) {
        $settings[$key] = localized_array_value($settings, $key, (string) ($settings[$key] ?? ''));
    }

    return $settings;
}

function localized_project(array $project): array
{
    foreach ([
        'title',
        'seo_title',
        'category',
        'short_description',
        'seo_description',
        'seo_keywords',
        'full_description',
        'tech_stack',
        'features',
    ] as $key) {
        $project[$key] = localized_array_value($project, $key, (string) ($project[$key] ?? ''));
    }

    return $project;
}

function localized_budget_rows(array $rows): array
{
    foreach ($rows as $index => $row) {
        $rows[$index]['item_name'] = localized_array_value($row, 'item_name', (string) ($row['item_name'] ?? ''));
        $rows[$index]['item_description'] = localized_array_value($row, 'item_description', (string) ($row['item_description'] ?? ''));
    }

    return $rows;
}

function localized_pricing_packages(array $rows): array
{
    foreach ($rows as $index => $row) {
        foreach (['badge', 'title', 'price_text', 'features'] as $key) {
            $rows[$index][$key] = localized_array_value($row, $key, (string) ($row[$key] ?? ''));
        }
    }

    return $rows;
}

function localized_result_items(array $rows): array
{
    foreach ($rows as $index => $row) {
        foreach (['title', 'description'] as $key) {
            $rows[$index][$key] = localized_array_value($row, $key, (string) ($row[$key] ?? ''));
        }
    }

    return $rows;
}

function public_path(string $path = ''): string
{
    return rtrim(BASE_PATH, DIRECTORY_SEPARATOR) . ($path !== '' ? DIRECTORY_SEPARATOR . ltrim($path, '/\\') : '');
}

function url(string $path = ''): string
{
    $base = APP_PATH;

    if ($path === '' || $path === '/') {
        return ($base !== '' ? $base : '') . '/';
    }

    if (str_starts_with($path, '#')) {
        return ($base !== '' ? $base : '') . '/' . $path;
    }

    return ($base !== '' ? $base : '') . '/' . ltrim($path, '/');
}

function full_url(string $path = ''): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    return rtrim($scheme . '://' . $host, '/') . url($path);
}

function current_url(): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $requestUri = $_SERVER['REQUEST_URI'] ?? url('/');

    return $scheme . '://' . $host . $requestUri;
}

function current_path(): string
{
    return $_SERVER['REQUEST_URI'] ?? url('/');
}

function normalize_optional_url(string|null $value): string
{
    $value = trim((string) $value);

    if ($value === '') {
        return '';
    }

    if (preg_match('~^[a-z][a-z0-9+.-]*://~i', $value) === 1) {
        return $value;
    }

    if (str_starts_with($value, '//')) {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https:' : 'http:';

        return $scheme . $value;
    }

    if (str_starts_with($value, '/')) {
        return url($value);
    }

    if (preg_match('~^(localhost|127(?:\.\d{1,3}){3})(?::\d+)?(?:[/?#].*)?$~i', $value) === 1) {
        return 'http://' . $value;
    }

    if (preg_match('~^[^/\s]+\.[^/\s]+(?:[/?#].*)?$~', $value) === 1) {
        return 'https://' . $value;
    }

    return url($value);
}

function project_live_demo_url(array $project): string
{
    if ((int) ($project['live_demo_enabled'] ?? 0) !== 1) {
        return '';
    }

    return normalize_optional_url($project['live_demo_url'] ?? '');
}

function normalize_relative_path(string $path): string
{
    return ltrim(str_replace('\\', '/', $path), '/');
}

function is_internal_upload(string|null $path): bool
{
    if (!is_string($path) || trim($path) === '') {
        return false;
    }

    return str_starts_with(normalize_relative_path($path), 'uploads/');
}

function ensure_directory(string $path): bool
{
    if (is_dir($path)) {
        return true;
    }

    return mkdir($path, 0775, true) || is_dir($path);
}

function delete_uploaded_file(string|null $path): void
{
    if (!is_internal_upload($path)) {
        return;
    }

    $absolutePath = public_path(normalize_relative_path((string) $path));

    if (is_file($absolutePath)) {
        @unlink($absolutePath);
    }
}

function redirect(string $path): never
{
    if (preg_match('~^https?://~i', $path) === 1 || str_starts_with($path, '/')) {
        header('Location: ' . $path);
        exit;
    }

    header('Location: ' . url($path));
    exit;
}

function is_post(): bool
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf(string|null $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function pull_flash(): array|null
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $flash;
}

function first_character(string $value, string $fallback = 'A'): string
{
    $value = trim($value);

    if ($value === '') {
        return $fallback;
    }

    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, 1, 'UTF-8');
    }

    return substr($value, 0, 1) ?: $fallback;
}

function brand_initial(): string
{
    return first_character(get_setting('site_name', 'A'), 'A');
}

function text_looks_broken(string|null $value): bool
{
    $value = trim((string) $value);

    if ($value === '') {
        return false;
    }

    if (preg_match('/(?:Ø|Ù|Ã|Â|Ð|Ñ)/u', $value) === 1) {
        return true;
    }

    if (preg_match('/\?{2,}/', $value) === 1) {
        return true;
    }

    return false;
}

function uploaded_image_error_message(int $errorCode): string
{
    return match ($errorCode) {
        UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'حجم ملف الشعار أكبر من المسموح.',
        UPLOAD_ERR_PARTIAL => 'تم رفع ملف الشعار بشكل غير مكتمل.',
        UPLOAD_ERR_NO_TMP_DIR => 'مجلد الملفات المؤقتة غير متاح على الخادم.',
        UPLOAD_ERR_CANT_WRITE => 'تعذر حفظ ملف الشعار على الخادم.',
        UPLOAD_ERR_EXTENSION => 'تم إيقاف رفع ملف الشعار بواسطة إضافة على الخادم.',
        default => 'تعذر رفع ملف الشعار.',
    };
}

function upload_site_logo(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'path' => null];
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'message' => uploaded_image_error_message((int) $file['error'])];
    }

    $tmpName = (string) ($file['tmp_name'] ?? '');
    $originalName = (string) ($file['name'] ?? '');

    if ($tmpName === '' || !is_uploaded_file($tmpName)) {
        return ['ok' => false, 'message' => 'ملف الشعار المرفوع غير صالح.'];
    }

    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowedExtensions = ['png', 'jpg', 'jpeg', 'webp', 'gif', 'svg'];

    if (!in_array($extension, $allowedExtensions, true)) {
        return ['ok' => false, 'message' => 'صيغة الشعار غير مدعومة. استخدم PNG أو JPG أو WEBP أو SVG أو GIF.'];
    }

    if ((int) ($file['size'] ?? 0) > 4 * 1024 * 1024) {
        return ['ok' => false, 'message' => 'حجم ملف الشعار يجب ألا يتجاوز 4 ميجابايت.'];
    }

    $uploadDir = public_path('uploads/settings');

    if (!ensure_directory($uploadDir)) {
        return ['ok' => false, 'message' => 'تعذر تجهيز مجلد رفع الشعار.'];
    }

    $fileName = 'site-logo-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $extension;
    $relativePath = 'uploads/settings/' . $fileName;
    $destination = public_path($relativePath);

    if (!move_uploaded_file($tmpName, $destination)) {
        return ['ok' => false, 'message' => 'تعذر نقل ملف الشعار بعد الرفع.'];
    }

    return ['ok' => true, 'path' => $relativePath];
}

function slugify(string $text): string
{
    $text = trim($text);

    if ($text === '') {
        return 'project-' . substr(bin2hex(random_bytes(4)), 0, 8);
    }

    $converted = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);

    if ($converted !== false) {
        $text = $converted;
    }

    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/i', '-', $text) ?? '';
    $text = trim($text, '-');

    if ($text === '') {
        return 'project-' . substr(md5((string) microtime(true)), 0, 8);
    }

    return $text;
}

function unique_slug(string $slug, int $ignoreId = 0): string
{
    $slug = slugify($slug);
    $baseSlug = $slug;
    $counter = 1;

    try {
        $pdo = db();

        while (true) {
            $sql = 'SELECT COUNT(*) FROM projects WHERE slug = ?';
            $params = [$slug];

            if ($ignoreId > 0) {
                $sql .= ' AND id != ?';
                $params[] = $ignoreId;
            }

            $statement = $pdo->prepare($sql);
            $statement->execute($params);
            $exists = (int) $statement->fetchColumn() > 0;

            if (!$exists) {
                break;
            }

            $counter++;
            $slug = $baseSlug . '-' . $counter;
        }
    } catch (Throwable $throwable) {
        // ignore if DB isn't ready yet
    }

    return $slug;
}

function admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

function login_allowed(): bool
{
    $attempts = $_SESSION['login_attempts'] ?? [];
    $attempts = array_values(array_filter(
        $attempts,
        static fn ($timestamp): bool => is_int($timestamp) && $timestamp >= time() - 900
    ));
    $_SESSION['login_attempts'] = $attempts;

    return count($attempts) < 5;
}

function register_login_failure(): void
{
    $_SESSION['login_attempts'] ??= [];
    $_SESSION['login_attempts'][] = time();
}

function clear_login_failures(): void
{
    $_SESSION['login_attempts'] = [];
}

function login_admin(string $email, string $password): bool
{
    try {
        $statement = db()->prepare('SELECT * FROM admins WHERE email = ? LIMIT 1');
        $statement->execute([$email]);
        $admin = $statement->fetch();

        if (!$admin || !password_verify($password, (string) $admin['password_hash'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        $_SESSION['admin_email'] = $admin['email'];
        clear_login_failures();

        return true;
    } catch (Throwable $throwable) {
        return false;
    }
}

function require_admin(): void
{
    if (!admin_logged_in()) {
        set_flash('error', 'يجب تسجيل الدخول أولًا للوصول إلى لوحة التحكم.');
        redirect('admin/login.php');
    }
}

function logout_admin(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'] ?? '/', $params['domain'] ?? '', (bool) ($params['secure'] ?? false), (bool) ($params['httponly'] ?? true));
    }
    session_destroy();
}

function get_client_ip(): string
{
    $keys = ['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];

    foreach ($keys as $key) {
        if (!empty($_SERVER[$key])) {
            $value = explode(',', (string) $_SERVER[$key])[0];
            return trim($value);
        }
    }

    return '0.0.0.0';
}

function site_settings(): array
{
    if (is_array($GLOBALS['site_settings_cache'])) {
        return $GLOBALS['site_settings_cache'];
    }

    $defaults = [
        'site_name' => 'Apex Code Studio',
        'site_tagline' => 'حلول برمجية احترافية تعرض أعمالك وتجذب العملاء',
        'site_description' => 'منصة أعمال برمجية احترافية لعرض المشاريع والخدمات والأسعار واستقبال طلبات العملاء مع لوحة تحكم أدمن وحماية وتهيئة SEO أساسية.',
        'google_indexing_enabled' => '1',
        'google_verification_code' => '',
        'home_seo_title' => '',
        'home_seo_description' => '',
        'projects_seo_title' => '',
        'projects_seo_description' => '',
        'contact_email' => 'hello@example.com',
        'contact_phone' => '+20 100 000 0000',
        'location' => 'القاهرة - مصر',
        'whatsapp_link' => 'https://wa.me/201000000000',
        'github_link' => 'https://github.com/',
        'linkedin_link' => 'https://linkedin.com/',
        'seo_keywords' => 'برمجة مواقع, لوحات تحكم, php mysql, portfolio, software house',
        'currency_symbol' => 'ج.م',
        'site_logo' => '',
        'hero_badge' => 'منصة أعمال برمجية بتصميم فاخر وتجربة حديثة',
        'hero_title_line_1' => 'اعرض مشاريعك البرمجية',
        'hero_title_line_2' => 'بشكل احترافي',
        'hero_title_line_3' => 'واجذب عملاء أعلى جودة.',
        'hero_description' => 'منصة جاهزة لعرض خدماتك ومشاريعك السابقة وصفحات التفاصيل وطلبات العملاء من خلال واجهة راقية ولوحة تحكم سهلة وسريعة.',
        'waiting_mode_enabled' => '0',
        'waiting_page_badge' => 'موقع برمجي قيد الإطلاق',
        'waiting_page_title' => 'نطوّر موقعًا برمجيًا احترافيًا يلفت الانتباه من أول زيارة',
        'waiting_page_description' => 'قريبًا ستشاهد منصة تركّز على تطوير المواقع ولوحات التحكم والأنظمة المخصصة، مع عرض أعمال وخدمات وتجهيز قوي للظهور على جوجل.',
        'waiting_page_features' => "تطوير مواقع أعمال وشركات\nلوحات تحكم وأنظمة إدارية\nمتاجر إلكترونية وتجارب بيع\nSEO تقني وتجهيز للظهور على جوجل",
        'software_section_eyebrow' => 'نطوّر حلولًا برمجية حقيقية',
        'software_section_title' => 'هذا موقع برمجة مخصص لعرض خدمات التطوير والأنظمة الرقمية بشكل احترافي',
        'software_section_description' => 'نحن لا نقدّم مجرد تصميم واجهة فقط، بل ننفذ مواقع مخصصة، لوحات تحكم، متاجر إلكترونية، وربط أنظمة وخدمات تساعد نشاطك أن يعمل ويتوسع ويظهر على جوجل.',
        'software_section_points' => "تطوير مواقع شركات وصفحات خدمات مهيأة لمحركات البحث\nبناء لوحات تحكم داخلية لإدارة الطلبات والعملاء والعمليات\nإنشاء متاجر إلكترونية سريعة وتجارب شراء واضحة\nربط API وخدمات خارجية وأنظمة دفع وإشعارات\nتحسين بنية المحتوى لتوضيح أن النشاط برمجي وتقني",
        'pricing_section_eyebrow' => 'هيكلة أسعار مقترحة',
        'pricing_section_title' => 'اعرض الباقات بسرعة أو خصّص سعر كل مشروع من لوحة التحكم',
        'pricing_section_description' => 'يمكنك تعديل هذه الباقات كنصوص تسويقية، بينما الأسعار الفعلية للمشاريع تظهر داخل كل مشروع مع تفاصيل الميزانية.',
        'results_section_eyebrow' => 'أعمالنا السابقة',
        'results_section_title' => 'طريقة عرض تجعل كل مشروع يبدو كأنه Case Study حقيقي',
        'results_section_description' => 'كل صفحة مشروع مصممة لإبراز القيمة، النتيجة، الميزانية، ودعوة العميل لاتخاذ قرار سريع.',
        'site_name_en' => 'Apex Code Studio',
        'site_tagline_en' => 'Professional software solutions that present your work and attract better clients',
        'site_description_en' => 'A professional software portfolio platform to present projects, services, pricing, and client inquiries with an admin dashboard and core SEO setup.',
        'location_en' => 'Cairo - Egypt',
        'hero_badge_en' => 'A premium software showcase with a modern experience',
        'hero_title_line_1_en' => 'Showcase your software projects',
        'hero_title_line_2_en' => 'with a polished presence',
        'hero_title_line_3_en' => 'and attract higher-quality clients.',
        'hero_description_en' => 'A ready-made platform to present your services, previous projects, detail pages, and client inquiries through a refined frontend and a fast admin dashboard.',
        'waiting_page_badge_en' => 'Software website coming soon',
        'waiting_page_title_en' => 'We are building a professional software website that stands out from the first visit',
        'waiting_page_description_en' => 'Soon you will see a platform focused on websites, dashboards, and tailored systems, with strong presentation and Google-ready technical setup.',
        'waiting_page_features_en' => "Company websites and service pages\nDashboards and internal systems\nEcommerce builds and sales-focused journeys\nTechnical SEO and Google-ready structure",
        'software_section_eyebrow_en' => 'We build real software solutions',
        'software_section_title_en' => 'This is a software-focused website built to present development services and digital systems professionally',
        'software_section_description_en' => 'We do more than surface-level design. We build tailored websites, dashboards, ecommerce systems, and integrations that help your business operate, scale, and rank on Google.',
        'software_section_points_en' => "Company websites and service pages built for search\nInternal dashboards to manage orders, clients, and operations\nFast ecommerce experiences with clear purchasing flows\nAPI integrations, payments, and external services\nContent structure that makes the business clearly technical",
        'pricing_section_eyebrow_en' => 'Suggested pricing structure',
        'pricing_section_title_en' => 'Present service packages quickly or customize the price of each project from admin',
        'pricing_section_description_en' => 'You can edit these packages as marketing content, while each project still shows its own real budget details.',
        'results_section_eyebrow_en' => 'Past work',
        'results_section_title_en' => 'A presentation style that makes every project feel like a real case study',
        'results_section_description_en' => 'Each project page is designed to highlight value, outcome, budget, and a clear next step for the client.',
    ];

    try {
        $statement = db()->query('SELECT setting_key, setting_value FROM settings');
        $rows = $statement->fetchAll();

        foreach ($rows as $row) {
            $key = (string) $row['setting_key'];
            $value = (string) ($row['setting_value'] ?? '');

            if (array_key_exists($key, $defaults) && text_looks_broken($value)) {
                continue;
            }

            $defaults[$key] = $value;
        }
    } catch (Throwable $throwable) {
        // defaults only
    }

    $GLOBALS['site_settings_cache'] = $defaults;

    return $defaults;
}

function refresh_settings_cache(): void
{
    $GLOBALS['site_settings_cache'] = null;
    site_settings();
}

function database_column_exists(PDO $pdo, string $table, string $column): bool
{
    try {
        $statement = $pdo->prepare('
            SELECT COUNT(*)
            FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = ?
              AND TABLE_NAME = ?
              AND COLUMN_NAME = ?
        ');
        $statement->execute([DB_NAME, $table, $column]);

        return (int) $statement->fetchColumn() > 0;
    } catch (Throwable $throwable) {
        return false;
    }
}

function ensure_runtime_schema(): void
{
    static $done = false;

    if ($done) {
        return;
    }

    $done = true;

    try {
        $pdo = db();
        $projectColumns = [
            'title_en' => 'ALTER TABLE projects ADD COLUMN title_en VARCHAR(180) NULL AFTER title',
            'seo_title' => 'ALTER TABLE projects ADD COLUMN seo_title VARCHAR(180) NULL AFTER title',
            'seo_title_en' => 'ALTER TABLE projects ADD COLUMN seo_title_en VARCHAR(180) NULL AFTER seo_title',
            'category_en' => 'ALTER TABLE projects ADD COLUMN category_en VARCHAR(120) NULL AFTER category',
            'short_description_en' => 'ALTER TABLE projects ADD COLUMN short_description_en TEXT NULL AFTER short_description',
            'seo_description' => 'ALTER TABLE projects ADD COLUMN seo_description TEXT NULL AFTER short_description',
            'seo_description_en' => 'ALTER TABLE projects ADD COLUMN seo_description_en TEXT NULL AFTER seo_description',
            'seo_keywords' => 'ALTER TABLE projects ADD COLUMN seo_keywords TEXT NULL AFTER seo_description',
            'seo_keywords_en' => 'ALTER TABLE projects ADD COLUMN seo_keywords_en TEXT NULL AFTER seo_keywords',
            'full_description_en' => 'ALTER TABLE projects ADD COLUMN full_description_en LONGTEXT NULL AFTER full_description',
            'tech_stack_en' => 'ALTER TABLE projects ADD COLUMN tech_stack_en TEXT NULL AFTER tech_stack',
            'features_en' => 'ALTER TABLE projects ADD COLUMN features_en LONGTEXT NULL AFTER features',
            'live_demo_url' => 'ALTER TABLE projects ADD COLUMN live_demo_url TEXT NULL AFTER gallery_urls',
            'live_demo_enabled' => 'ALTER TABLE projects ADD COLUMN live_demo_enabled TINYINT(1) NOT NULL DEFAULT 0 AFTER live_demo_url',
            'google_index_enabled' => 'ALTER TABLE projects ADD COLUMN google_index_enabled TINYINT(1) NOT NULL DEFAULT 1 AFTER is_featured',
        ];

        foreach ($projectColumns as $column => $sql) {
            if (!database_column_exists($pdo, 'projects', $column)) {
                $pdo->exec($sql);
            }
        }

        $budgetColumns = [
            'item_name_en' => 'ALTER TABLE project_budgets ADD COLUMN item_name_en VARCHAR(190) NULL AFTER item_name',
            'item_description_en' => 'ALTER TABLE project_budgets ADD COLUMN item_description_en TEXT NULL AFTER item_description',
        ];

        foreach ($budgetColumns as $column => $sql) {
            if (!database_column_exists($pdo, 'project_budgets', $column)) {
                $pdo->exec($sql);
            }
        }
    } catch (Throwable $throwable) {
        // ignore in runtime, the app will continue using fallback behaviour
    }
}

function get_setting(string $key, string $default = ''): string
{
    $settings = site_settings();

    return (string) ($settings[$key] ?? $default);
}

function setting_enabled(string $key, bool $default = false): bool
{
    $fallback = $default ? '1' : '0';
    $value = strtolower(trim(get_setting($key, $fallback)));

    if ($value === '') {
        return $default;
    }

    return in_array($value, ['1', 'true', 'yes', 'on'], true);
}

function save_settings_array(array $settings): bool
{
    try {
        $pdo = db();
        $pdo->beginTransaction();
        $statement = $pdo->prepare('
            INSERT INTO settings (setting_key, setting_value)
            VALUES (?, ?)
            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
        ');

        foreach ($settings as $key => $value) {
            $statement->execute([(string) $key, trim((string) $value)]);
        }

        $pdo->commit();
        refresh_settings_cache();

        return true;
    } catch (Throwable $throwable) {
        if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
            $pdo->rollBack();
        }

        return false;
    }
}

function site_logo(): string
{
    $path = normalize_relative_path(get_setting('site_logo', ''));

    return is_internal_upload($path) ? $path : '';
}

function site_indexing_enabled(): bool
{
    return setting_enabled('google_indexing_enabled', true);
}

function project_indexing_enabled(array $project): bool
{
    return (int) ($project['google_index_enabled'] ?? 1) === 1;
}

function robots_meta_content(array|null $project = null): string
{
    $allowIndex = site_indexing_enabled();

    if ($project !== null) {
        $allowIndex = $allowIndex && project_indexing_enabled($project);
    }

    return $allowIndex
        ? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'
        : 'noindex, nofollow, max-image-preview:none, max-snippet:-1, max-video-preview:-1';
}

function should_include_project_in_sitemap(array $project): bool
{
    return (int) ($project['is_visible'] ?? 0) === 1 && project_indexing_enabled($project);
}

function public_waiting_mode_enabled(): bool
{
    return setting_enabled('waiting_mode_enabled', false) && !admin_logged_in();
}

function waiting_page_title(array $site): string
{
    $custom = trim((string) ($site['waiting_page_title'] ?? ''));

    if ($custom !== '') {
        return $custom;
    }

    return t('waiting_title_fallback', ['site_name' => $site['site_name'] ?? 'Portfolio Platform']);
}

function waiting_page_description(array $site): string
{
    $custom = trim((string) ($site['waiting_page_description'] ?? ''));

    if ($custom !== '') {
        return $custom;
    }

    return t('waiting_description_fallback');
}

function render_waiting_page(): never
{
    $site = localized_site_settings();
    $pageTitle = waiting_page_title($site);
    $metaDescription = waiting_page_description($site);
    $metaKeywords = trim((string) ($site['seo_keywords'] ?? ''));
    $metaRobots = robots_meta_content();
    $canonical = current_url();
    $bodyClass = 'waiting-page';
    $minimalHeader = true;
    $skipFooter = true;
    $waitingFeatureItems = parse_lines((string) ($site['waiting_page_features'] ?? ''));

    if (count($waitingFeatureItems) === 0) {
        $waitingFeatureItems = [
            'تطوير مواقع مخصصة للشركات والأفراد',
            'لوحات تحكم وأنظمة داخلية لإدارة العمليات',
            'متاجر إلكترونية وتجارب استخدام تركز على البيع',
            'تحسين الظهور على جوجل وتجهيز تقني لمحركات البحث',
        ];

        if (is_english_locale()) {
            $waitingFeatureItems = [
                'Tailored websites for companies and personal brands',
                'Dashboards and internal systems to manage operations',
                'Ecommerce builds with sales-focused user journeys',
                'Technical SEO and Google-ready search structure',
            ];
        }
    }

    require public_path('includes/header.php');
    require public_path('includes/waiting_view.php');
    require public_path('includes/footer.php');
    exit;
}

function enforce_public_waiting_mode(): void
{
    if (public_waiting_mode_enabled()) {
        render_waiting_page();
    }
}

function format_currency(float|int|string|null $amount): string
{
    $symbol = localized_array_value(site_settings(), 'currency_symbol', get_setting('currency_symbol', 'ج.م'));
    return number_format((float) $amount, 0) . ' ' . $symbol;
}

function parse_lines(string|null $text): array
{
    if ($text === null || trim($text) === '') {
        return [];
    }

    return array_values(array_filter(array_map('trim', preg_split('/\R+/', $text) ?: [])));
}

function parse_csv_values(string|null $text): array
{
    if ($text === null || trim($text) === '') {
        return [];
    }

    return array_values(array_filter(array_map('trim', explode(',', $text))));
}

function fetch_projects(bool $visibleOnly = true, int|null $limit = null, bool|null $featuredOnly = null): array
{
    try {
        $sql = 'SELECT * FROM projects WHERE 1=1';
        $params = [];

        if ($visibleOnly) {
            $sql .= ' AND is_visible = 1';
        }

        if ($featuredOnly !== null) {
            $sql .= ' AND is_featured = ?';
            $params[] = $featuredOnly ? 1 : 0;
        }

        $sql .= ' ORDER BY is_featured DESC, created_at DESC';

        if ($limit !== null) {
            $sql .= ' LIMIT ' . max(1, $limit);
        }

        $statement = db()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    } catch (Throwable $throwable) {
        return [];
    }
}

function get_project_by_slug(string $slug, bool $visibleOnly = true): array|null
{
    try {
        $sql = 'SELECT * FROM projects WHERE slug = ?';
        $params = [$slug];

        if ($visibleOnly) {
            $sql .= ' AND is_visible = 1';
        }

        $sql .= ' LIMIT 1';

        $statement = db()->prepare($sql);
        $statement->execute($params);
        $project = $statement->fetch();

        return $project ?: null;
    } catch (Throwable $throwable) {
        return null;
    }
}

function get_project_by_id(int $id): array|null
{
    try {
        $statement = db()->prepare('SELECT * FROM projects WHERE id = ? LIMIT 1');
        $statement->execute([$id]);
        $project = $statement->fetch();

        return $project ?: null;
    } catch (Throwable $throwable) {
        return null;
    }
}

function get_project_budgets(int $projectId): array
{
    try {
        $statement = db()->prepare('SELECT * FROM project_budgets WHERE project_id = ? ORDER BY sort_order ASC, id ASC');
        $statement->execute([$projectId]);

        return $statement->fetchAll();
    } catch (Throwable $throwable) {
        return [];
    }
}

function project_total_budget(int $projectId): float
{
    $rows = get_project_budgets($projectId);
    $total = 0.0;

    foreach ($rows as $row) {
        $total += (float) $row['amount'];
    }

    return $total;
}

function get_projects_for_select(): array
{
    try {
        $statement = db()->query('SELECT id, title FROM projects ORDER BY created_at DESC');

        return $statement->fetchAll();
    } catch (Throwable $throwable) {
        return [];
    }
}

function get_stats(): array
{
    $stats = [
        'projects_total' => 0,
        'projects_visible' => 0,
        'leads_total' => 0,
        'visits_total' => 0,
    ];

    try {
        $stats['projects_total'] = (int) db()->query('SELECT COUNT(*) FROM projects')->fetchColumn();
        $stats['projects_visible'] = (int) db()->query('SELECT COUNT(*) FROM projects WHERE is_visible = 1')->fetchColumn();
        $stats['leads_total'] = (int) db()->query('SELECT COUNT(*) FROM leads')->fetchColumn();
        $stats['visits_total'] = (int) db()->query('SELECT COUNT(*) FROM site_visits')->fetchColumn();
    } catch (Throwable $throwable) {
        // defaults only
    }

    return $stats;
}

function get_latest_leads(int $limit = 10, int|null $projectId = null): array
{
    try {
        $sql = '
            SELECT leads.*, projects.title AS project_title
            FROM leads
            LEFT JOIN projects ON leads.project_id = projects.id
            WHERE 1=1
        ';
        $params = [];

        if ($projectId !== null && $projectId > 0) {
            $sql .= ' AND leads.project_id = ?';
            $params[] = $projectId;
        }

        $sql .= ' ORDER BY leads.created_at DESC LIMIT ' . max(1, $limit);

        $statement = db()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    } catch (Throwable $throwable) {
        return [];
    }
}

function get_all_leads(int|null $projectId = null): array
{
    try {
        $sql = '
            SELECT leads.*, projects.title AS project_title
            FROM leads
            LEFT JOIN projects ON leads.project_id = projects.id
            WHERE 1=1
        ';
        $params = [];

        if ($projectId !== null && $projectId > 0) {
            $sql .= ' AND leads.project_id = ?';
            $params[] = $projectId;
        }

        $sql .= ' ORDER BY leads.created_at DESC';

        $statement = db()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    } catch (Throwable $throwable) {
        return [];
    }
}

function get_all_visits(int|null $projectId = null): array
{
    if ($projectId === null) {
        return get_visits();
    }

    return get_visits(['project_id' => $projectId]);
}

function referrer_host(string|null $referrer): string
{
    $referrer = trim((string) $referrer);

    if ($referrer === '') {
        return 'Direct';
    }

    $host = parse_url($referrer, PHP_URL_HOST);

    if (!is_string($host) || $host === '') {
        return 'Direct';
    }

    return preg_replace('/^www\./i', '', strtolower($host)) ?? strtolower($host);
}

function visit_source_type(array $visit): string
{
    return trim((string) ($visit['referrer'] ?? '')) === '' ? 'direct' : 'external';
}

function normalize_date_filter(string|null $value, bool $endOfDay = false): string|null
{
    $value = trim((string) $value);

    if ($value === '') {
        return null;
    }

    $timestamp = strtotime($value . ($endOfDay ? ' 23:59:59' : ' 00:00:00'));

    if ($timestamp === false) {
        return null;
    }

    return date('Y-m-d H:i:s', $timestamp);
}

function get_visits(array $filters = []): array
{
    try {
        $sql = '
            SELECT site_visits.*, projects.title AS project_title
            FROM site_visits
            LEFT JOIN projects ON site_visits.project_id = projects.id
            WHERE 1=1
        ';
        $params = [];

        $projectId = (int) ($filters['project_id'] ?? 0);
        $search = trim((string) ($filters['q'] ?? ''));
        $dateFrom = normalize_date_filter($filters['date_from'] ?? null);
        $dateTo = normalize_date_filter($filters['date_to'] ?? null, true);
        $source = trim((string) ($filters['source'] ?? 'all'));

        if ($projectId > 0) {
            $sql .= ' AND site_visits.project_id = ?';
            $params[] = $projectId;
        }

        if ($dateFrom !== null) {
            $sql .= ' AND site_visits.visited_at >= ?';
            $params[] = $dateFrom;
        }

        if ($dateTo !== null) {
            $sql .= ' AND site_visits.visited_at <= ?';
            $params[] = $dateTo;
        }

        if ($source === 'direct') {
            $sql .= ' AND (site_visits.referrer IS NULL OR site_visits.referrer = "")';
        } elseif ($source === 'external') {
            $sql .= ' AND (site_visits.referrer IS NOT NULL AND site_visits.referrer != "")';
        }

        if ($search !== '') {
            $sql .= ' AND (
                site_visits.page_url LIKE ?
                OR site_visits.referrer LIKE ?
                OR site_visits.ip_address LIKE ?
                OR site_visits.user_agent LIKE ?
                OR projects.title LIKE ?
            )';
            $like = '%' . $search . '%';
            array_push($params, $like, $like, $like, $like, $like);
        }

        $sql .= ' ORDER BY site_visits.visited_at DESC';

        $statement = db()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    } catch (Throwable $throwable) {
        return [];
    }
}

function get_visit_analytics(array $filters = []): array
{
    $visits = get_visits($filters);
    $today = date('Y-m-d');
    $last7Days = strtotime('-6 days');

    $analytics = [
        'total' => count($visits),
        'today' => 0,
        'direct' => 0,
        'external' => 0,
        'unique_ips' => 0,
        'last_7_days' => 0,
        'top_pages' => [],
        'top_sources' => [],
        'daily_series' => [],
    ];

    $ips = [];
    $pages = [];
    $sources = [];
    $days = [];

    foreach ($visits as $visit) {
        $visitedAt = (string) ($visit['visited_at'] ?? '');
        $visitDate = substr($visitedAt, 0, 10);
        $pageKey = (string) ($visit['project_title'] ?: $visit['page_url'] ?: 'زيارة عامة');
        $sourceKey = referrer_host((string) ($visit['referrer'] ?? ''));

        if ($visitDate === $today) {
            $analytics['today']++;
        }

        if (strtotime($visitedAt) !== false && strtotime($visitedAt) >= $last7Days) {
            $analytics['last_7_days']++;
        }

        if (visit_source_type($visit) === 'direct') {
            $analytics['direct']++;
        } else {
            $analytics['external']++;
        }

        $ip = trim((string) ($visit['ip_address'] ?? ''));
        if ($ip !== '') {
            $ips[$ip] = true;
        }

        $pages[$pageKey] = ($pages[$pageKey] ?? 0) + 1;
        $sources[$sourceKey] = ($sources[$sourceKey] ?? 0) + 1;
        $days[$visitDate] = ($days[$visitDate] ?? 0) + 1;
    }

    arsort($pages);
    arsort($sources);
    ksort($days);

    $analytics['unique_ips'] = count($ips);
    $analytics['top_pages'] = array_slice($pages, 0, 5, true);
    $analytics['top_sources'] = array_slice($sources, 0, 5, true);
    $analytics['daily_series'] = $days;

    return $analytics;
}

function get_dashboard_insights(): array
{
    $stats = get_stats();
    $visitAnalytics = get_visit_analytics();
    $latestLeads = get_latest_leads(20);
    $conversionRate = $stats['visits_total'] > 0 ? round(($stats['leads_total'] / $stats['visits_total']) * 100, 1) : 0.0;

    $projectVisits = [];
    foreach (get_visits() as $visit) {
        $label = (string) ($visit['project_title'] ?: 'زيارة عامة');
        $projectVisits[$label] = ($projectVisits[$label] ?? 0) + 1;
    }
    arsort($projectVisits);

    return [
        'visits_today' => $visitAnalytics['today'],
        'visits_last_7_days' => $visitAnalytics['last_7_days'],
        'unique_ips' => $visitAnalytics['unique_ips'],
        'direct_share' => $visitAnalytics['total'] > 0 ? round(($visitAnalytics['direct'] / $visitAnalytics['total']) * 100, 1) : 0.0,
        'conversion_rate' => $conversionRate,
        'top_page' => array_key_first($projectVisits) ?: 'لا توجد بيانات',
        'top_source' => array_key_first($visitAnalytics['top_sources']) ?: 'Direct',
        'leads_today' => count(array_filter($latestLeads, static fn (array $lead): bool => str_starts_with((string) ($lead['created_at'] ?? ''), date('Y-m-d')))),
    ];
}

function delete_project(int $id): bool
{
    try {
        $pdo = db();
        $pdo->beginTransaction();

        $budgetStmt = $pdo->prepare('DELETE FROM project_budgets WHERE project_id = ?');
        $budgetStmt->execute([$id]);

        $projectStmt = $pdo->prepare('DELETE FROM projects WHERE id = ?');
        $projectStmt->execute([$id]);

        $pdo->commit();
        return true;
    } catch (Throwable $throwable) {
        if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return false;
    }
}

function toggle_project_visibility(int $id): bool
{
    try {
        $statement = db()->prepare('UPDATE projects SET is_visible = IF(is_visible = 1, 0, 1) WHERE id = ?');
        return $statement->execute([$id]);
    } catch (Throwable $throwable) {
        return false;
    }
}

function delete_lead(int $id): bool
{
    try {
        $statement = db()->prepare('DELETE FROM leads WHERE id = ?');
        return $statement->execute([$id]);
    } catch (Throwable $throwable) {
        return false;
    }
}

function delete_visit(int $id): bool
{
    try {
        $statement = db()->prepare('DELETE FROM site_visits WHERE id = ?');
        return $statement->execute([$id]);
    } catch (Throwable $throwable) {
        return false;
    }
}

function save_lead(array $data): bool
{
    try {
        $statement = db()->prepare('
            INSERT INTO leads (
                project_id,
                name,
                email,
                phone,
                company,
                project_type,
                budget_range,
                message,
                page_url,
                ip_address,
                user_agent,
                referrer
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ');

        return $statement->execute([
            $data['project_id'] ?: null,
            $data['name'],
            $data['email'],
            $data['phone'],
            $data['company'],
            $data['project_type'],
            $data['budget_range'],
            $data['message'],
            $data['page_url'],
            $data['ip_address'],
            $data['user_agent'],
            $data['referrer'],
        ]);
    } catch (Throwable $throwable) {
        return false;
    }
}

function log_visit(int|null $projectId = null): void
{
    $pageUrl = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';
    $key = 'visit_' . md5($pageUrl . '|' . (string) $projectId);
    $lastVisit = (int) ($_SESSION[$key] ?? 0);

    if ($lastVisit >= time() - 900) {
        return;
    }

    $_SESSION[$key] = time();

    try {
        $statement = db()->prepare('
            INSERT INTO site_visits (
                project_id,
                page_url,
                referrer,
                ip_address,
                user_agent
            ) VALUES (?, ?, ?, ?, ?)
        ');

        $statement->execute([
            $projectId ?: null,
            $pageUrl,
            $_SERVER['HTTP_REFERER'] ?? '',
            get_client_ip(),
            substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
        ]);
    } catch (Throwable $throwable) {
        // logging is best effort
    }
}

function ensure_marketing_tables(): void
{
    static $ready = false;

    if ($ready) {
        return;
    }

    try {
        db()->exec('
            CREATE TABLE IF NOT EXISTS pricing_packages (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                badge VARCHAR(120) NOT NULL,
                badge_en VARCHAR(120) NULL,
                title VARCHAR(180) NOT NULL,
                title_en VARCHAR(180) NULL,
                price_text VARCHAR(180) NOT NULL,
                price_text_en VARCHAR(180) NULL,
                features LONGTEXT NULL,
                features_en LONGTEXT NULL,
                is_highlight TINYINT(1) NOT NULL DEFAULT 0,
                is_visible TINYINT(1) NOT NULL DEFAULT 1,
                sort_order INT NOT NULL DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ');

        db()->exec('
            CREATE TABLE IF NOT EXISTS result_items (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(180) NOT NULL,
                title_en VARCHAR(180) NULL,
                description TEXT NOT NULL,
                description_en TEXT NULL,
                is_visible TINYINT(1) NOT NULL DEFAULT 1,
                sort_order INT NOT NULL DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ');

        $pdo = db();

        foreach ([
            'badge_en' => 'ALTER TABLE pricing_packages ADD COLUMN badge_en VARCHAR(120) NULL AFTER badge',
            'title_en' => 'ALTER TABLE pricing_packages ADD COLUMN title_en VARCHAR(180) NULL AFTER title',
            'price_text_en' => 'ALTER TABLE pricing_packages ADD COLUMN price_text_en VARCHAR(180) NULL AFTER price_text',
            'features_en' => 'ALTER TABLE pricing_packages ADD COLUMN features_en LONGTEXT NULL AFTER features',
        ] as $column => $sql) {
            if (!database_column_exists($pdo, 'pricing_packages', $column)) {
                $pdo->exec($sql);
            }
        }

        foreach ([
            'title_en' => 'ALTER TABLE result_items ADD COLUMN title_en VARCHAR(180) NULL AFTER title',
            'description_en' => 'ALTER TABLE result_items ADD COLUMN description_en TEXT NULL AFTER description',
        ] as $column => $sql) {
            if (!database_column_exists($pdo, 'result_items', $column)) {
                $pdo->exec($sql);
            }
        }

        $ready = true;
    } catch (Throwable $throwable) {
        // best effort
    }
}

function seed_marketing_defaults_if_empty(): void
{
    static $seeded = false;

    if ($seeded) {
        return;
    }

    ensure_marketing_tables();

    try {
        $pdo = db();

        if ((int) $pdo->query('SELECT COUNT(*) FROM pricing_packages')->fetchColumn() === 0) {
            $statement = $pdo->prepare('
                INSERT INTO pricing_packages (badge, badge_en, title, title_en, price_text, price_text_en, features, features_en, is_highlight, is_visible, sort_order)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ');

            $defaults = [
                ['Starter', 'Starter', 'Landing / Portfolio', 'Landing / Portfolio', 'من ' . format_currency(12000), 'From ' . format_currency(12000), "صفحة رئيسية مبهرة\nعرض خدمات ومشاريع\nنموذج تواصل وحفظ العملاء\nSEO فني أساسي", "Premium homepage\nServices and projects showcase\nLead capture form\nCore SEO setup", 0, 1, 1],
                ['Business', 'Business', 'Business Platform', 'Business Platform', 'من ' . format_currency(25000), 'From ' . format_currency(25000), "لوحة تحكم أدمن كاملة\nإدارة مشاريع وميزانيات\nتجميع بيانات العملاء والزوار\nحماية وتحسينات أداء", "Complete admin dashboard\nProject and budget management\nLead and visitor capture\nProtection and performance improvements", 1, 1, 2],
                ['Custom', 'Custom', 'Custom SaaS / Portal', 'Custom SaaS / Portal', 'حسب النطاق', 'Scope-based pricing', "تطوير خاص حسب متطلباتك\nصلاحيات متعددة\nربط API وخدمات خارجية\nتقارير متقدمة", "Tailored build based on your scope\nMultiple permission levels\nAPI and external service integrations\nAdvanced reporting", 0, 1, 3],
            ];

            foreach ($defaults as $row) {
                $statement->execute($row);
            }
        }

        if ((int) $pdo->query('SELECT COUNT(*) FROM result_items')->fetchColumn() === 0) {
            $statement = $pdo->prepare('
                INSERT INTO result_items (title, title_en, description, description_en, is_visible, sort_order)
                VALUES (?, ?, ?, ?, ?, ?)
            ');

            $defaults = [
                ['Project Storytelling', 'Project Storytelling', 'تحويل المشروع من مجرد صور إلى عرض احترافي يشرح الهدف، الحل، التقنيات، والميزانية.', 'Turn every project from a few screenshots into a clear presentation of goal, solution, stack, and budget.', 1, 1],
                ['Sales-Oriented Design', 'Sales-Oriented Design', 'أزرار CTA واضحة، هيكل محتوى مقنع، وتجربة استخدام حديثة ترفع احتمالية التواصل.', 'Clear CTAs, stronger structure, and a modern experience that improves inquiry conversion.', 1, 2],
                ['Admin Efficiency', 'Admin Efficiency', 'إدارة سريعة للمحتوى من دون لمس الكود في كل مرة تريد فيها نشر أو إخفاء مشروع.', 'Fast content management without touching code every time you want to publish or hide a project.', 1, 3],
            ];

            foreach ($defaults as $row) {
                $statement->execute($row);
            }
        }

        $seeded = true;
    } catch (Throwable $throwable) {
        // best effort
    }
}

function get_pricing_packages(bool $visibleOnly = true): array
{
    ensure_marketing_tables();
    seed_marketing_defaults_if_empty();

    try {
        $sql = 'SELECT * FROM pricing_packages';

        if ($visibleOnly) {
            $sql .= ' WHERE is_visible = 1';
        }

        $sql .= ' ORDER BY sort_order ASC, id ASC';

        return db()->query($sql)->fetchAll();
    } catch (Throwable $throwable) {
        return [];
    }
}

function get_pricing_package_by_id(int $id): array|null
{
    ensure_marketing_tables();

    try {
        $statement = db()->prepare('SELECT * FROM pricing_packages WHERE id = ? LIMIT 1');
        $statement->execute([$id]);
        $row = $statement->fetch();

        return $row ?: null;
    } catch (Throwable $throwable) {
        return null;
    }
}

function save_pricing_package(array $data, int $id = 0): bool
{
    ensure_marketing_tables();

    try {
        $statement = $id > 0
            ? db()->prepare('
                UPDATE pricing_packages
                SET badge = ?, badge_en = ?, title = ?, title_en = ?, price_text = ?, price_text_en = ?, features = ?, features_en = ?, is_highlight = ?, is_visible = ?, sort_order = ?, updated_at = NOW()
                WHERE id = ?
            ')
            : db()->prepare('
                INSERT INTO pricing_packages (badge, badge_en, title, title_en, price_text, price_text_en, features, features_en, is_highlight, is_visible, sort_order)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ');

        $params = [
            $data['badge'],
            $data['badge_en'],
            $data['title'],
            $data['title_en'],
            $data['price_text'],
            $data['price_text_en'],
            $data['features'],
            $data['features_en'],
            $data['is_highlight'],
            $data['is_visible'],
            $data['sort_order'],
        ];

        if ($id > 0) {
            $params[] = $id;
        }

        return $statement->execute($params);
    } catch (Throwable $throwable) {
        return false;
    }
}

function delete_pricing_package(int $id): bool
{
    ensure_marketing_tables();

    try {
        $statement = db()->prepare('DELETE FROM pricing_packages WHERE id = ?');
        return $statement->execute([$id]);
    } catch (Throwable $throwable) {
        return false;
    }
}

function toggle_pricing_package_visibility(int $id): bool
{
    ensure_marketing_tables();

    try {
        $statement = db()->prepare('UPDATE pricing_packages SET is_visible = IF(is_visible = 1, 0, 1) WHERE id = ?');
        return $statement->execute([$id]);
    } catch (Throwable $throwable) {
        return false;
    }
}

function get_result_items(bool $visibleOnly = true): array
{
    ensure_marketing_tables();
    seed_marketing_defaults_if_empty();

    try {
        $sql = 'SELECT * FROM result_items';

        if ($visibleOnly) {
            $sql .= ' WHERE is_visible = 1';
        }

        $sql .= ' ORDER BY sort_order ASC, id ASC';

        return db()->query($sql)->fetchAll();
    } catch (Throwable $throwable) {
        return [];
    }
}

function get_result_item_by_id(int $id): array|null
{
    ensure_marketing_tables();

    try {
        $statement = db()->prepare('SELECT * FROM result_items WHERE id = ? LIMIT 1');
        $statement->execute([$id]);
        $row = $statement->fetch();

        return $row ?: null;
    } catch (Throwable $throwable) {
        return null;
    }
}

function save_result_item(array $data, int $id = 0): bool
{
    ensure_marketing_tables();

    try {
        $statement = $id > 0
            ? db()->prepare('
                UPDATE result_items
                SET title = ?, title_en = ?, description = ?, description_en = ?, is_visible = ?, sort_order = ?, updated_at = NOW()
                WHERE id = ?
            ')
            : db()->prepare('
                INSERT INTO result_items (title, title_en, description, description_en, is_visible, sort_order)
                VALUES (?, ?, ?, ?, ?, ?)
            ');

        $params = [
            $data['title'],
            $data['title_en'],
            $data['description'],
            $data['description_en'],
            $data['is_visible'],
            $data['sort_order'],
        ];

        if ($id > 0) {
            $params[] = $id;
        }

        return $statement->execute($params);
    } catch (Throwable $throwable) {
        return false;
    }
}

function delete_result_item(int $id): bool
{
    ensure_marketing_tables();

    try {
        $statement = db()->prepare('DELETE FROM result_items WHERE id = ?');
        return $statement->execute([$id]);
    } catch (Throwable $throwable) {
        return false;
    }
}

function toggle_result_item_visibility(int $id): bool
{
    ensure_marketing_tables();

    try {
        $statement = db()->prepare('UPDATE result_items SET is_visible = IF(is_visible = 1, 0, 1) WHERE id = ?');
        return $statement->execute([$id]);
    } catch (Throwable $throwable) {
        return false;
    }
}
