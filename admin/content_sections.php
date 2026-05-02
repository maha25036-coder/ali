<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$action = (string) ($_POST['action'] ?? '');

if (is_post()) {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'رمز الحماية غير صالح.');
        redirect('admin/content_sections.php');
    }

    if ($action === 'save_section_settings') {
        $done = save_settings_array([
            'software_section_eyebrow' => trim((string) ($_POST['software_section_eyebrow'] ?? '')),
            'software_section_eyebrow_en' => trim((string) ($_POST['software_section_eyebrow_en'] ?? '')),
            'software_section_title' => trim((string) ($_POST['software_section_title'] ?? '')),
            'software_section_title_en' => trim((string) ($_POST['software_section_title_en'] ?? '')),
            'software_section_description' => trim((string) ($_POST['software_section_description'] ?? '')),
            'software_section_description_en' => trim((string) ($_POST['software_section_description_en'] ?? '')),
            'software_section_points' => trim((string) ($_POST['software_section_points'] ?? '')),
            'software_section_points_en' => trim((string) ($_POST['software_section_points_en'] ?? '')),
            'pricing_section_eyebrow' => trim((string) ($_POST['pricing_section_eyebrow'] ?? '')),
            'pricing_section_eyebrow_en' => trim((string) ($_POST['pricing_section_eyebrow_en'] ?? '')),
            'pricing_section_title' => trim((string) ($_POST['pricing_section_title'] ?? '')),
            'pricing_section_title_en' => trim((string) ($_POST['pricing_section_title_en'] ?? '')),
            'pricing_section_description' => trim((string) ($_POST['pricing_section_description'] ?? '')),
            'pricing_section_description_en' => trim((string) ($_POST['pricing_section_description_en'] ?? '')),
            'results_section_eyebrow' => trim((string) ($_POST['results_section_eyebrow'] ?? '')),
            'results_section_eyebrow_en' => trim((string) ($_POST['results_section_eyebrow_en'] ?? '')),
            'results_section_title' => trim((string) ($_POST['results_section_title'] ?? '')),
            'results_section_title_en' => trim((string) ($_POST['results_section_title_en'] ?? '')),
            'results_section_description' => trim((string) ($_POST['results_section_description'] ?? '')),
            'results_section_description_en' => trim((string) ($_POST['results_section_description_en'] ?? '')),
        ]);

        set_flash($done ? 'success' : 'error', $done ? 'تم تحديث نصوص الأقسام.' : 'تعذر حفظ نصوص الأقسام.');
        redirect('admin/content_sections.php');
    }

    if ($action === 'save_pricing_package') {
        $packageId = (int) ($_POST['package_id'] ?? 0);
        $payload = [
            'badge' => trim((string) ($_POST['badge'] ?? '')),
            'badge_en' => trim((string) ($_POST['badge_en'] ?? '')),
            'title' => trim((string) ($_POST['title'] ?? '')),
            'title_en' => trim((string) ($_POST['title_en'] ?? '')),
            'price_text' => trim((string) ($_POST['price_text'] ?? '')),
            'price_text_en' => trim((string) ($_POST['price_text_en'] ?? '')),
            'features' => trim((string) ($_POST['features'] ?? '')),
            'features_en' => trim((string) ($_POST['features_en'] ?? '')),
            'is_highlight' => isset($_POST['is_highlight']) ? 1 : 0,
            'is_visible' => isset($_POST['is_visible']) ? 1 : 0,
            'sort_order' => max(1, (int) ($_POST['sort_order'] ?? 1)),
        ];

        if ($payload['badge'] === '' || $payload['title'] === '' || $payload['price_text'] === '') {
            set_flash('error', 'يرجى تعبئة بيانات الباقة الأساسية.');
        } else {
            $done = save_pricing_package($payload, $packageId);
            set_flash($done ? 'success' : 'error', $done ? 'تم حفظ الباقة بنجاح.' : 'تعذر حفظ الباقة.');
        }

        redirect('admin/content_sections.php');
    }

    if ($action === 'delete_pricing_package') {
        $done = delete_pricing_package((int) ($_POST['package_id'] ?? 0));
        set_flash($done ? 'success' : 'error', $done ? 'تم حذف الباقة.' : 'تعذر حذف الباقة.');
        redirect('admin/content_sections.php');
    }

    if ($action === 'toggle_pricing_package') {
        $done = toggle_pricing_package_visibility((int) ($_POST['package_id'] ?? 0));
        set_flash($done ? 'success' : 'error', $done ? 'تم تحديث حالة ظهور الباقة.' : 'تعذر تحديث حالة الباقة.');
        redirect('admin/content_sections.php');
    }

    if ($action === 'save_result_item') {
        $resultId = (int) ($_POST['result_id'] ?? 0);
        $payload = [
            'title' => trim((string) ($_POST['title'] ?? '')),
            'title_en' => trim((string) ($_POST['title_en'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'description_en' => trim((string) ($_POST['description_en'] ?? '')),
            'is_visible' => isset($_POST['is_visible']) ? 1 : 0,
            'sort_order' => max(1, (int) ($_POST['sort_order'] ?? 1)),
        ];

        if ($payload['title'] === '' || $payload['description'] === '') {
            set_flash('error', 'يرجى تعبئة عنوان ووصف البطاقة.');
        } else {
            $done = save_result_item($payload, $resultId);
            set_flash($done ? 'success' : 'error', $done ? 'تم حفظ بطاقة النتائج.' : 'تعذر حفظ بطاقة النتائج.');
        }

        redirect('admin/content_sections.php');
    }

    if ($action === 'delete_result_item') {
        $done = delete_result_item((int) ($_POST['result_id'] ?? 0));
        set_flash($done ? 'success' : 'error', $done ? 'تم حذف البطاقة.' : 'تعذر حذف البطاقة.');
        redirect('admin/content_sections.php');
    }

    if ($action === 'toggle_result_item') {
        $done = toggle_result_item_visibility((int) ($_POST['result_id'] ?? 0));
        set_flash($done ? 'success' : 'error', $done ? 'تم تحديث حالة ظهور البطاقة.' : 'تعذر تحديث حالة البطاقة.');
        redirect('admin/content_sections.php');
    }
}

$settings = site_settings();
$packages = get_pricing_packages(false);
$resultItems = get_result_items(false);
$editingPackage = get_pricing_package_by_id((int) ($_GET['edit_package'] ?? 0)) ?: [
    'id' => 0,
    'badge' => '',
    'badge_en' => '',
    'title' => '',
    'title_en' => '',
    'price_text' => '',
    'price_text_en' => '',
    'features' => '',
    'features_en' => '',
    'is_highlight' => 0,
    'is_visible' => 1,
    'sort_order' => count($packages) + 1,
];
$editingResult = get_result_item_by_id((int) ($_GET['edit_result'] ?? 0)) ?: [
    'id' => 0,
    'title' => '',
    'title_en' => '',
    'description' => '',
    'description_en' => '',
    'is_visible' => 1,
    'sort_order' => count($resultItems) + 1,
];

$adminPageTitle = 'إدارة المحتوى التسويقي';
require_once __DIR__ . '/admin_header.php';
?>

<section class="admin-panel">
        <div class="panel-head">
            <div>
                <h2>نصوص أقسام الصفحة الرئيسية</h2>
                <p>عدّل النصوص الظاهرة للزائر وجوجل في الصفحة الرئيسية، بما فيها جزء يوضح أن نشاط الموقع برمجي.</p>
            </div>
        </div>

        <div class="form-hint">
            كل عنوان أو وصف هنا يظهر فعليًا داخل الصفحة الرئيسية، لذلك يساعد الزائر ويدعم فهم جوجل أن الموقع متخصص في البرمجة والتطوير.
        </div>

        <form method="post" class="admin-form">
        <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()); ?>">
        <input type="hidden" name="action" value="save_section_settings">

        <div class="form-grid two-col">
            <label>
                <span>Eyebrow قسم البرمجة</span>
                <input type="text" name="software_section_eyebrow" value="<?= esc($settings['software_section_eyebrow'] ?? ''); ?>">
            </label>

            <label>
                <span>عنوان قسم البرمجة</span>
                <input type="text" name="software_section_title" value="<?= esc($settings['software_section_title'] ?? ''); ?>">
            </label>

            <label class="full-span">
                <span>وصف قسم البرمجة</span>
                <textarea name="software_section_description" rows="4"><?= esc($settings['software_section_description'] ?? ''); ?></textarea>
            </label>

            <label class="full-span">
                <span>نقاط قسم البرمجة - كل نقطة في سطر</span>
                <textarea name="software_section_points" rows="5"><?= esc($settings['software_section_points'] ?? ''); ?></textarea>
            </label>

            <label>
                <span>Eyebrow الأسعار</span>
                <input type="text" name="pricing_section_eyebrow" value="<?= esc($settings['pricing_section_eyebrow'] ?? ''); ?>">
            </label>

            <label>
                <span>عنوان قسم الأسعار</span>
                <input type="text" name="pricing_section_title" value="<?= esc($settings['pricing_section_title'] ?? ''); ?>">
            </label>

            <label class="full-span">
                <span>وصف قسم الأسعار</span>
                <textarea name="pricing_section_description" rows="3"><?= esc($settings['pricing_section_description'] ?? ''); ?></textarea>
            </label>

            <label>
                <span>Eyebrow النتائج</span>
                <input type="text" name="results_section_eyebrow" value="<?= esc($settings['results_section_eyebrow'] ?? ''); ?>">
            </label>

            <label>
                <span>عنوان قسم النتائج</span>
                <input type="text" name="results_section_title" value="<?= esc($settings['results_section_title'] ?? ''); ?>">
            </label>

            <label class="full-span">
                <span>وصف قسم النتائج</span>
                <textarea name="results_section_description" rows="3"><?= esc($settings['results_section_description'] ?? ''); ?></textarea>
            </label>
        </div>

        <div class="form-actions">
            <button class="admin-btn primary" type="submit">حفظ نصوص الأقسام</button>
        </div>
    </form>
</section>

<section class="admin-grid">
    <article class="admin-panel">
        <div class="panel-head wrap">
            <div>
                <h2><?= (int) $editingPackage['id'] > 0 ? 'تعديل باقة' : 'إضافة باقة'; ?></h2>
                <p>يمكنك إنشاء باقات جديدة أو تعديل الحالية أو إخفاء أي باقة من الصفحة الرئيسية.</p>
            </div>
        </div>

        <form method="post" class="admin-form">
            <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()); ?>">
            <input type="hidden" name="action" value="save_pricing_package">
            <input type="hidden" name="package_id" value="<?= esc((string) $editingPackage['id']); ?>">

            <div class="form-grid">
                <label>
                    <span>Badge</span>
                    <input type="text" name="badge" value="<?= esc($editingPackage['badge']); ?>" placeholder="Starter">
                </label>

                <label>
                    <span>اسم الباقة</span>
                    <input type="text" name="title" value="<?= esc($editingPackage['title']); ?>" placeholder="Landing / Portfolio">
                </label>

                <label>
                    <span>سطر السعر</span>
                    <input type="text" name="price_text" value="<?= esc($editingPackage['price_text']); ?>" placeholder="من 12,000 ج.م">
                </label>

                <label>
                    <span>الترتيب</span>
                    <input type="number" name="sort_order" value="<?= esc((string) $editingPackage['sort_order']); ?>" min="1">
                </label>

                <label class="full-span">
                    <span>مزايا الباقة - كل ميزة في سطر</span>
                    <textarea name="features" rows="6"><?= esc($editingPackage['features']); ?></textarea>
                </label>

                <label class="check-row">
                    <input type="checkbox" name="is_highlight" <?= (int) $editingPackage['is_highlight'] === 1 ? 'checked' : ''; ?>>
                    <span>تمييز الباقة بصريًا</span>
                </label>

                <label class="check-row">
                    <input type="checkbox" name="is_visible" <?= (int) $editingPackage['is_visible'] === 1 ? 'checked' : ''; ?>>
                    <span>إظهار الباقة في الموقع</span>
                </label>
            </div>

            <div class="form-actions">
                <button class="admin-btn primary" type="submit"><?= (int) $editingPackage['id'] > 0 ? 'حفظ التعديلات' : 'إضافة الباقة'; ?></button>
                <?php if ((int) $editingPackage['id'] > 0): ?>
                    <a class="admin-btn secondary" href="<?= esc(url('admin/content_sections.php')); ?>">إلغاء التعديل</a>
                <?php endif; ?>
            </div>
        </form>
    </article>

    <article class="admin-panel">
        <div class="panel-head">
            <div>
                <h2>الباقات الحالية</h2>
                <p>تعديل، حذف، أو إخفاء أي باقة بشكل مباشر.</p>
            </div>
        </div>

        <div class="list-stack">
            <?php foreach ($packages as $package): ?>
                <div class="stack-item">
                    <div>
                        <strong><?= esc($package['badge']); ?> — <?= esc($package['title']); ?></strong>
                        <p><?= esc($package['price_text']); ?> — <?= (int) $package['is_visible'] === 1 ? 'ظاهر' : 'مخفي'; ?><?= (int) $package['is_highlight'] === 1 ? ' — مميز' : ''; ?></p>
                    </div>
                    <div class="actions-row">
                        <a class="admin-btn secondary small" href="<?= esc(url('admin/content_sections.php?edit_package=' . $package['id'])); ?>">تعديل</a>
                        <form method="post">
                            <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()); ?>">
                            <input type="hidden" name="action" value="toggle_pricing_package">
                            <input type="hidden" name="package_id" value="<?= esc((string) $package['id']); ?>">
                            <button class="admin-btn warning small" type="submit"><?= (int) $package['is_visible'] === 1 ? 'إخفاء' : 'إظهار'; ?></button>
                        </form>
                        <form method="post" onsubmit="return confirm('تأكيد حذف هذه الباقة؟');">
                            <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()); ?>">
                            <input type="hidden" name="action" value="delete_pricing_package">
                            <input type="hidden" name="package_id" value="<?= esc((string) $package['id']); ?>">
                            <button class="admin-btn danger small" type="submit">حذف</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </article>
</section>

<section class="admin-grid">
    <article class="admin-panel">
        <div class="panel-head wrap">
            <div>
                <h2><?= (int) $editingResult['id'] > 0 ? 'تعديل بطاقة نتائج' : 'إضافة بطاقة نتائج'; ?></h2>
                <p>هذه البطاقات تظهر في قسم "أعمالنا السابقة" داخل الصفحة الرئيسية.</p>
            </div>
        </div>

        <form method="post" class="admin-form">
            <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()); ?>">
            <input type="hidden" name="action" value="save_result_item">
            <input type="hidden" name="result_id" value="<?= esc((string) $editingResult['id']); ?>">

            <div class="form-grid">
                <label>
                    <span>عنوان البطاقة</span>
                    <input type="text" name="title" value="<?= esc($editingResult['title']); ?>" placeholder="Project Storytelling">
                </label>

                <label>
                    <span>الترتيب</span>
                    <input type="number" name="sort_order" value="<?= esc((string) $editingResult['sort_order']); ?>" min="1">
                </label>

                <label class="full-span">
                    <span>الوصف</span>
                    <textarea name="description" rows="5"><?= esc($editingResult['description']); ?></textarea>
                </label>

                <label class="check-row">
                    <input type="checkbox" name="is_visible" <?= (int) $editingResult['is_visible'] === 1 ? 'checked' : ''; ?>>
                    <span>إظهار البطاقة في الموقع</span>
                </label>
            </div>

            <div class="form-actions">
                <button class="admin-btn primary" type="submit"><?= (int) $editingResult['id'] > 0 ? 'حفظ التعديلات' : 'إضافة البطاقة'; ?></button>
                <?php if ((int) $editingResult['id'] > 0): ?>
                    <a class="admin-btn secondary" href="<?= esc(url('admin/content_sections.php')); ?>">إلغاء التعديل</a>
                <?php endif; ?>
            </div>
        </form>
    </article>

    <article class="admin-panel">
        <div class="panel-head">
            <div>
                <h2>بطاقات النتائج الحالية</h2>
                <p>إدارة بطاقات قسم النتائج من مكان واحد.</p>
            </div>
        </div>

        <div class="list-stack">
            <?php foreach ($resultItems as $item): ?>
                <div class="stack-item">
                    <div>
                        <strong><?= esc($item['title']); ?></strong>
                        <p><?= (int) $item['is_visible'] === 1 ? 'ظاهر' : 'مخفي'; ?> — ترتيب <?= esc((string) $item['sort_order']); ?></p>
                    </div>
                    <div class="actions-row">
                        <a class="admin-btn secondary small" href="<?= esc(url('admin/content_sections.php?edit_result=' . $item['id'])); ?>">تعديل</a>
                        <form method="post">
                            <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()); ?>">
                            <input type="hidden" name="action" value="toggle_result_item">
                            <input type="hidden" name="result_id" value="<?= esc((string) $item['id']); ?>">
                            <button class="admin-btn warning small" type="submit"><?= (int) $item['is_visible'] === 1 ? 'إخفاء' : 'إظهار'; ?></button>
                        </form>
                        <form method="post" onsubmit="return confirm('تأكيد حذف هذه البطاقة؟');">
                            <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()); ?>">
                            <input type="hidden" name="action" value="delete_result_item">
                            <input type="hidden" name="result_id" value="<?= esc((string) $item['id']); ?>">
                            <button class="admin-btn danger small" type="submit">حذف</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </article>
</section>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
