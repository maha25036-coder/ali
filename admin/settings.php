<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$settings = site_settings();

if (is_post()) {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'رمز الحماية غير صالح.');
        redirect('admin/settings.php');
    }

    $settings = [
        'site_name' => trim((string) ($_POST['site_name'] ?? '')),
        'site_name_en' => trim((string) ($_POST['site_name_en'] ?? '')),
        'site_tagline' => trim((string) ($_POST['site_tagline'] ?? '')),
        'site_tagline_en' => trim((string) ($_POST['site_tagline_en'] ?? '')),
        'site_description' => trim((string) ($_POST['site_description'] ?? '')),
        'site_description_en' => trim((string) ($_POST['site_description_en'] ?? '')),
        'google_indexing_enabled' => isset($_POST['google_indexing_enabled']) ? '1' : '0',
        'google_verification_code' => trim((string) ($_POST['google_verification_code'] ?? '')),
        'home_seo_title' => trim((string) ($_POST['home_seo_title'] ?? '')),
        'home_seo_title_en' => trim((string) ($_POST['home_seo_title_en'] ?? '')),
        'home_seo_description' => trim((string) ($_POST['home_seo_description'] ?? '')),
        'home_seo_description_en' => trim((string) ($_POST['home_seo_description_en'] ?? '')),
        'projects_seo_title' => trim((string) ($_POST['projects_seo_title'] ?? '')),
        'projects_seo_title_en' => trim((string) ($_POST['projects_seo_title_en'] ?? '')),
        'projects_seo_description' => trim((string) ($_POST['projects_seo_description'] ?? '')),
        'projects_seo_description_en' => trim((string) ($_POST['projects_seo_description_en'] ?? '')),
        'hero_badge' => trim((string) ($_POST['hero_badge'] ?? '')),
        'hero_badge_en' => trim((string) ($_POST['hero_badge_en'] ?? '')),
        'hero_title_line_1' => trim((string) ($_POST['hero_title_line_1'] ?? '')),
        'hero_title_line_1_en' => trim((string) ($_POST['hero_title_line_1_en'] ?? '')),
        'hero_title_line_2' => trim((string) ($_POST['hero_title_line_2'] ?? '')),
        'hero_title_line_2_en' => trim((string) ($_POST['hero_title_line_2_en'] ?? '')),
        'hero_title_line_3' => trim((string) ($_POST['hero_title_line_3'] ?? '')),
        'hero_title_line_3_en' => trim((string) ($_POST['hero_title_line_3_en'] ?? '')),
        'hero_description' => trim((string) ($_POST['hero_description'] ?? '')),
        'hero_description_en' => trim((string) ($_POST['hero_description_en'] ?? '')),
        'waiting_mode_enabled' => isset($_POST['waiting_mode_enabled']) ? '1' : '0',
        'waiting_page_badge' => trim((string) ($_POST['waiting_page_badge'] ?? '')),
        'waiting_page_badge_en' => trim((string) ($_POST['waiting_page_badge_en'] ?? '')),
        'waiting_page_title' => trim((string) ($_POST['waiting_page_title'] ?? '')),
        'waiting_page_title_en' => trim((string) ($_POST['waiting_page_title_en'] ?? '')),
        'waiting_page_description' => trim((string) ($_POST['waiting_page_description'] ?? '')),
        'waiting_page_description_en' => trim((string) ($_POST['waiting_page_description_en'] ?? '')),
        'waiting_page_features' => trim((string) ($_POST['waiting_page_features'] ?? '')),
        'waiting_page_features_en' => trim((string) ($_POST['waiting_page_features_en'] ?? '')),
        'contact_email' => trim((string) ($_POST['contact_email'] ?? '')),
        'contact_phone' => trim((string) ($_POST['contact_phone'] ?? '')),
        'location' => trim((string) ($_POST['location'] ?? '')),
        'location_en' => trim((string) ($_POST['location_en'] ?? '')),
        'whatsapp_link' => trim((string) ($_POST['whatsapp_link'] ?? '')),
        'github_link' => trim((string) ($_POST['github_link'] ?? '')),
        'linkedin_link' => trim((string) ($_POST['linkedin_link'] ?? '')),
        'seo_keywords' => trim((string) ($_POST['seo_keywords'] ?? '')),
        'currency_symbol' => trim((string) ($_POST['currency_symbol'] ?? 'ج.م')),
        'site_logo' => $settings['site_logo'] ?? '',
    ];

    if (!empty($_POST['remove_site_logo'])) {
        delete_uploaded_file($settings['site_logo'] ?? '');
        $settings['site_logo'] = '';
    }

    if (isset($_FILES['site_logo']) && (int) ($_FILES['site_logo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $upload = upload_site_logo($_FILES['site_logo']);

        if (!$upload['ok']) {
            set_flash('error', (string) ($upload['message'] ?? 'تعذر رفع الشعار.'));
            redirect('admin/settings.php');
        }

        if (!empty($upload['path'])) {
            delete_uploaded_file($settings['site_logo'] ?? '');
            $settings['site_logo'] = (string) $upload['path'];
        }
    }

    $done = save_settings_array($settings);
    set_flash($done ? 'success' : 'error', $done ? 'تم تحديث الإعدادات.' : 'تعذر حفظ الإعدادات.');
    redirect('admin/settings.php');
}

$adminPageTitle = 'إعدادات الموقع';
$settings = site_settings();

require_once __DIR__ . '/admin_header.php';
?>

<section class="admin-panel">
    <form method="post" class="admin-form" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()); ?>">

        <div class="form-grid two-col">
            <label>
                <span>اسم الموقع</span>
                <input type="text" name="site_name" value="<?= esc($settings['site_name']); ?>">
            </label>

            <label>
                <span>الشعار النصي</span>
                <input type="text" name="site_tagline" value="<?= esc($settings['site_tagline']); ?>">
            </label>

            <label class="full-span">
                <span>وصف الموقع</span>
                <textarea name="site_description" rows="4"><?= esc($settings['site_description']); ?></textarea>
            </label>

            <label class="check-row full-span">
                <input type="checkbox" name="google_indexing_enabled" value="1" <?= setting_enabled('google_indexing_enabled', true) ? 'checked' : ''; ?>>
                <span>السماح لمحركات البحث مثل جوجل بفهرسة الموقع</span>
            </label>

            <div class="form-hint full-span">
                عند إلغاء هذا الخيار سيصبح الموقع كله `noindex` ولن يظهر في `sitemap.xml` أو `robots.txt` على أنه مسموح للأرشفة.
            </div>

            <label class="full-span">
                <span>Google Site Verification</span>
                <input type="text" name="google_verification_code" value="<?= esc($settings['google_verification_code'] ?? ''); ?>" placeholder="انسخ كود التحقق من Google Search Console">
            </label>

            <div class="form-hint full-span">
                ضع هنا كود التحقق من Google Search Console فقط بدون تعديل، ليتم إضافته تلقائيًا داخل رأس الموقع.
            </div>

            <label>
                <span>SEO Title للصفحة الرئيسية</span>
                <input type="text" name="home_seo_title" value="<?= esc($settings['home_seo_title'] ?? ''); ?>" placeholder="عنوان الصفحة الرئيسية في نتائج جوجل">
            </label>

            <label>
                <span>SEO Title لصفحة المشاريع</span>
                <input type="text" name="projects_seo_title" value="<?= esc($settings['projects_seo_title'] ?? ''); ?>" placeholder="عنوان صفحة المشاريع في جوجل">
            </label>

            <label class="full-span">
                <span>SEO Description للصفحة الرئيسية</span>
                <textarea name="home_seo_description" rows="3"><?= esc($settings['home_seo_description'] ?? ''); ?></textarea>
            </label>

            <label class="full-span">
                <span>SEO Description لصفحة المشاريع</span>
                <textarea name="projects_seo_description" rows="3"><?= esc($settings['projects_seo_description'] ?? ''); ?></textarea>
            </label>

            <div class="form-hint full-span">
                هذه الحقول تتحكم في النصوص التي يقرأها جوجل للصفحة الرئيسية وصفحة المشاريع، أما نصوص المحتوى الظاهرة داخل الصفحة فتجدها في قسم "المحتوى".
            </div>

            <label class="full-span">
                <span>شريط الهيرو العلوي</span>
                <input type="text" name="hero_badge" value="<?= esc($settings['hero_badge'] ?? ''); ?>">
            </label>

            <label>
                <span>العنوان الرئيسي - السطر الأول</span>
                <input type="text" name="hero_title_line_1" value="<?= esc($settings['hero_title_line_1'] ?? ''); ?>">
            </label>

            <label>
                <span>العنوان الرئيسي - السطر الثاني</span>
                <input type="text" name="hero_title_line_2" value="<?= esc($settings['hero_title_line_2'] ?? ''); ?>">
            </label>

            <label class="full-span">
                <span>العنوان الرئيسي - السطر الثالث</span>
                <input type="text" name="hero_title_line_3" value="<?= esc($settings['hero_title_line_3'] ?? ''); ?>">
            </label>

            <label class="full-span">
                <span>وصف الهيرو</span>
                <textarea name="hero_description" rows="4"><?= esc($settings['hero_description'] ?? ''); ?></textarea>
            </label>

            <label class="check-row full-span">
                <input type="checkbox" name="waiting_mode_enabled" value="1" <?= setting_enabled('waiting_mode_enabled', false) ? 'checked' : ''; ?>>
                <span>تشغيل صفحة الانتظار بدل صفحات الموقع للزوار</span>
            </label>

            <label class="full-span">
                <span>شريط صفحة الانتظار</span>
                <input type="text" name="waiting_page_badge" value="<?= esc($settings['waiting_page_badge'] ?? ''); ?>">
            </label>

            <label class="full-span">
                <span>عنوان صفحة الانتظار</span>
                <input type="text" name="waiting_page_title" value="<?= esc($settings['waiting_page_title'] ?? ''); ?>">
            </label>

            <label class="full-span">
                <span>وصف صفحة الانتظار</span>
                <textarea name="waiting_page_description" rows="4"><?= esc($settings['waiting_page_description'] ?? ''); ?></textarea>
            </label>

            <label class="full-span">
                <span>مزايا صفحة الانتظار - كل سطر نقطة</span>
                <textarea name="waiting_page_features" rows="5"><?= esc($settings['waiting_page_features'] ?? ''); ?></textarea>
            </label>

            <div class="panel-head full-span">
                <div>
                    <h2>English Content</h2>
                    <p>Optional English copy used when the visitor switches the website language to English.</p>
                </div>
            </div>

            <label>
                <span>Site Name EN</span>
                <input type="text" name="site_name_en" value="<?= esc($settings['site_name_en'] ?? ''); ?>">
            </label>

            <label>
                <span>Tagline EN</span>
                <input type="text" name="site_tagline_en" value="<?= esc($settings['site_tagline_en'] ?? ''); ?>">
            </label>

            <label class="full-span">
                <span>Site Description EN</span>
                <textarea name="site_description_en" rows="4"><?= esc($settings['site_description_en'] ?? ''); ?></textarea>
            </label>

            <label>
                <span>Home SEO Title EN</span>
                <input type="text" name="home_seo_title_en" value="<?= esc($settings['home_seo_title_en'] ?? ''); ?>">
            </label>

            <label>
                <span>Projects SEO Title EN</span>
                <input type="text" name="projects_seo_title_en" value="<?= esc($settings['projects_seo_title_en'] ?? ''); ?>">
            </label>

            <label class="full-span">
                <span>Home SEO Description EN</span>
                <textarea name="home_seo_description_en" rows="3"><?= esc($settings['home_seo_description_en'] ?? ''); ?></textarea>
            </label>

            <label class="full-span">
                <span>Projects SEO Description EN</span>
                <textarea name="projects_seo_description_en" rows="3"><?= esc($settings['projects_seo_description_en'] ?? ''); ?></textarea>
            </label>

            <label class="full-span">
                <span>Hero Badge EN</span>
                <input type="text" name="hero_badge_en" value="<?= esc($settings['hero_badge_en'] ?? ''); ?>">
            </label>

            <label>
                <span>Hero Title Line 1 EN</span>
                <input type="text" name="hero_title_line_1_en" value="<?= esc($settings['hero_title_line_1_en'] ?? ''); ?>">
            </label>

            <label>
                <span>Hero Title Line 2 EN</span>
                <input type="text" name="hero_title_line_2_en" value="<?= esc($settings['hero_title_line_2_en'] ?? ''); ?>">
            </label>

            <label class="full-span">
                <span>Hero Title Line 3 EN</span>
                <input type="text" name="hero_title_line_3_en" value="<?= esc($settings['hero_title_line_3_en'] ?? ''); ?>">
            </label>

            <label class="full-span">
                <span>Hero Description EN</span>
                <textarea name="hero_description_en" rows="4"><?= esc($settings['hero_description_en'] ?? ''); ?></textarea>
            </label>

            <label class="full-span">
                <span>Waiting Badge EN</span>
                <input type="text" name="waiting_page_badge_en" value="<?= esc($settings['waiting_page_badge_en'] ?? ''); ?>">
            </label>

            <label class="full-span">
                <span>Waiting Title EN</span>
                <input type="text" name="waiting_page_title_en" value="<?= esc($settings['waiting_page_title_en'] ?? ''); ?>">
            </label>

            <label class="full-span">
                <span>Waiting Description EN</span>
                <textarea name="waiting_page_description_en" rows="4"><?= esc($settings['waiting_page_description_en'] ?? ''); ?></textarea>
            </label>

            <label class="full-span">
                <span>Waiting Features EN</span>
                <textarea name="waiting_page_features_en" rows="5"><?= esc($settings['waiting_page_features_en'] ?? ''); ?></textarea>
            </label>

            <label>
                <span>البريد الإلكتروني</span>
                <input type="email" name="contact_email" value="<?= esc($settings['contact_email']); ?>">
            </label>

            <label>
                <span>رقم الهاتف</span>
                <input type="text" name="contact_phone" value="<?= esc($settings['contact_phone']); ?>">
            </label>

            <label>
                <span>الموقع / المدينة</span>
                <input type="text" name="location" value="<?= esc($settings['location']); ?>">
            </label>

            <label>
                <span>Location EN</span>
                <input type="text" name="location_en" value="<?= esc($settings['location_en'] ?? ''); ?>">
            </label>

            <label>
                <span>رابط واتساب</span>
                <input type="url" name="whatsapp_link" value="<?= esc($settings['whatsapp_link']); ?>">
            </label>

            <label>
                <span>رمز العملة</span>
                <input type="text" name="currency_symbol" value="<?= esc($settings['currency_symbol']); ?>">
            </label>

            <label>
                <span>رابط GitHub</span>
                <input type="url" name="github_link" value="<?= esc($settings['github_link']); ?>">
            </label>

            <label>
                <span>رابط LinkedIn</span>
                <input type="url" name="linkedin_link" value="<?= esc($settings['linkedin_link']); ?>">
            </label>

            <label class="full-span">
                <span>SEO Keywords</span>
                <input type="text" name="seo_keywords" value="<?= esc($settings['seo_keywords']); ?>">
            </label>

            <div class="full-span logo-settings">
                <span class="field-label">شعار الموقع</span>
                <div class="logo-settings-grid">
                    <div class="logo-preview-card">
                        <div class="logo-preview-frame">
                            <?php if ($logo = site_logo()): ?>
                                <img class="logo-preview-image" src="<?= esc(url($logo)); ?>" alt="<?= esc($settings['site_name']); ?>">
                            <?php else: ?>
                                <span class="brand-mark large"><?= esc(brand_initial()); ?></span>
                            <?php endif; ?>
                        </div>
                        <p>الشعار الحالي سيظهر في الواجهة، صفحة دخول الأدمن، وشريط لوحة التحكم.</p>
                    </div>

                    <div class="logo-upload-card">
                        <label>
                            <span>رفع شعار جديد</span>
                            <input type="file" name="site_logo" accept=".png,.jpg,.jpeg,.webp,.gif,.svg,image/*">
                        </label>

                        <?php if (site_logo() !== ''): ?>
                            <label class="check-row">
                                <input type="checkbox" name="remove_site_logo" value="1">
                                <span>حذف الشعار الحالي والرجوع إلى الحرف الافتراضي</span>
                            </label>
                        <?php endif; ?>

                        <div class="form-hint">
                            يدعم PNG وJPG وWEBP وSVG وGIF حتى 4MB.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button class="admin-btn primary" type="submit">حفظ الإعدادات</button>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
