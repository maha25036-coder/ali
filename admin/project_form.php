<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$projectId = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$editingProject = $projectId > 0 ? get_project_by_id($projectId) : null;

if (is_post()) {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'رمز الحماية غير صالح.');
        redirect('admin/projects.php');
    }

    $title = trim((string) ($_POST['title'] ?? ''));
    $category = trim((string) ($_POST['category'] ?? ''));
    $slug = trim((string) ($_POST['slug'] ?? ''));
    $shortDescription = trim((string) ($_POST['short_description'] ?? ''));
    $fullDescription = trim((string) ($_POST['full_description'] ?? ''));
    $seoTitle = trim((string) ($_POST['seo_title'] ?? ''));
    $seoDescription = trim((string) ($_POST['seo_description'] ?? ''));
    $seoKeywords = trim((string) ($_POST['seo_keywords'] ?? ''));
    $imageUrl = trim((string) ($_POST['image_url'] ?? ''));
    $techStack = trim((string) ($_POST['tech_stack'] ?? ''));
    $features = trim((string) ($_POST['features'] ?? ''));
    $galleryUrls = trim((string) ($_POST['gallery_urls'] ?? ''));
    $liveDemoUrl = trim((string) ($_POST['live_demo_url'] ?? ''));
    $startingPrice = (float) ($_POST['starting_price'] ?? 0);
    $isVisible = isset($_POST['is_visible']) ? 1 : 0;
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $liveDemoEnabled = isset($_POST['live_demo_enabled']) ? 1 : 0;
    $googleIndexEnabled = isset($_POST['google_index_enabled']) ? 1 : 0;

    if ($title === '' || $category === '' || $shortDescription === '' || $fullDescription === '') {
        set_flash('error', 'يرجى تعبئة الحقول الأساسية.');
        redirect($projectId > 0 ? 'admin/project_form.php?id=' . $projectId : 'admin/project_form.php');
    }

    if ($liveDemoEnabled === 1 && $liveDemoUrl === '') {
        set_flash('error', 'أضف رابط الموقع الحي قبل تفعيل زر الديمو.');
        redirect($projectId > 0 ? 'admin/project_form.php?id=' . $projectId : 'admin/project_form.php');
    }

    $slug = unique_slug($slug !== '' ? $slug : $title, $projectId);

    try {
        $pdo = db();
        $pdo->beginTransaction();

        if ($projectId > 0) {
            $statement = $pdo->prepare('
                UPDATE projects
                SET title = ?, seo_title = ?, slug = ?, category = ?, short_description = ?, seo_description = ?, seo_keywords = ?, full_description = ?, image_url = ?, tech_stack = ?, features = ?, gallery_urls = ?, live_demo_url = ?, live_demo_enabled = ?, starting_price = ?, is_visible = ?, is_featured = ?, google_index_enabled = ?, updated_at = NOW()
                WHERE id = ?
            ');
            $statement->execute([
                $title,
                $seoTitle,
                $slug,
                $category,
                $shortDescription,
                $seoDescription,
                $seoKeywords,
                $fullDescription,
                $imageUrl,
                $techStack,
                $features,
                $galleryUrls,
                $liveDemoUrl,
                $liveDemoEnabled,
                $startingPrice,
                $isVisible,
                $isFeatured,
                $googleIndexEnabled,
                $projectId,
            ]);
        } else {
            $statement = $pdo->prepare('
                INSERT INTO projects (
                    title, seo_title, slug, category, short_description, seo_description, seo_keywords, full_description, image_url, tech_stack, features, gallery_urls, live_demo_url, live_demo_enabled, starting_price, is_visible, is_featured, google_index_enabled, created_at, updated_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
            ');
            $statement->execute([
                $title,
                $seoTitle,
                $slug,
                $category,
                $shortDescription,
                $seoDescription,
                $seoKeywords,
                $fullDescription,
                $imageUrl,
                $techStack,
                $features,
                $galleryUrls,
                $liveDemoUrl,
                $liveDemoEnabled,
                $startingPrice,
                $isVisible,
                $isFeatured,
                $googleIndexEnabled,
            ]);
            $projectId = (int) $pdo->lastInsertId();
        }

        $deleteBudgetStmt = $pdo->prepare('DELETE FROM project_budgets WHERE project_id = ?');
        $deleteBudgetStmt->execute([$projectId]);

        $itemNames = $_POST['budget_item_name'] ?? [];
        $itemDescriptions = $_POST['budget_item_desc'] ?? [];
        $itemAmounts = $_POST['budget_item_amount'] ?? [];
        $itemSorts = $_POST['budget_sort'] ?? [];

        $insertBudgetStmt = $pdo->prepare('
            INSERT INTO project_budgets (project_id, item_name, item_description, amount, sort_order)
            VALUES (?, ?, ?, ?, ?)
        ');

        for ($i = 0; $i < count($itemNames); $i++) {
            $name = trim((string) ($itemNames[$i] ?? ''));
            $description = trim((string) ($itemDescriptions[$i] ?? ''));
            $amount = (float) ($itemAmounts[$i] ?? 0);
            $sortOrder = (int) ($itemSorts[$i] ?? $i + 1);

            if ($name === '' || $amount <= 0) {
                continue;
            }

            $insertBudgetStmt->execute([
                $projectId,
                $name,
                $description,
                $amount,
                $sortOrder,
            ]);
        }

        $pdo->commit();
        set_flash('success', $editingProject ? 'تم تحديث المشروع بنجاح.' : 'تم إضافة المشروع بنجاح.');
        redirect('admin/projects.php');
    } catch (Throwable $throwable) {
        if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
            $pdo->rollBack();
        }

        set_flash('error', 'تعذر حفظ المشروع. تأكد من إعداد قاعدة البيانات.');
        redirect($projectId > 0 ? 'admin/project_form.php?id=' . $projectId : 'admin/project_form.php');
    }
}

$project = $editingProject ?: [
    'id' => 0,
    'title' => '',
    'seo_title' => '',
    'slug' => '',
    'category' => '',
    'short_description' => '',
    'seo_description' => '',
    'seo_keywords' => '',
    'full_description' => '',
    'image_url' => '',
    'tech_stack' => '',
    'features' => '',
    'gallery_urls' => '',
    'live_demo_url' => '',
    'live_demo_enabled' => 0,
    'starting_price' => '',
    'is_visible' => 1,
    'is_featured' => 1,
    'google_index_enabled' => 1,
];

$budgetRows = $projectId > 0 ? get_project_budgets($projectId) : [];
if (count($budgetRows) === 0) {
    $budgetRows = [
        ['item_name' => 'تحليل المتطلبات', 'item_description' => 'اجتماعات وتجهيز الهيكل', 'amount' => 2500, 'sort_order' => 1],
        ['item_name' => 'التصميم والتطوير', 'item_description' => 'الواجهة والخلفية ولوحة التحكم', 'amount' => 10000, 'sort_order' => 2],
    ];
}

$adminPageTitle = $projectId > 0 ? 'تعديل مشروع' : 'إضافة مشروع';
require_once __DIR__ . '/admin_header.php';
?>

<section class="admin-panel">
    <form method="post" class="admin-form">
        <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()); ?>">
        <input type="hidden" name="id" value="<?= esc((string) $projectId); ?>">

        <div class="form-grid two-col">
            <label>
                <span>عنوان المشروع</span>
                <input type="text" name="title" required value="<?= esc($project['title']); ?>" placeholder="منصة إدارة عيادات">
            </label>

            <label>
                <span>Slug للرابط</span>
                <input type="text" name="slug" value="<?= esc($project['slug']); ?>" placeholder="clinic-management-platform">
            </label>

            <label>
                <span>التصنيف</span>
                <input type="text" name="category" required value="<?= esc($project['category']); ?>" placeholder="SaaS / Dashboard / Ecommerce">
            </label>

            <label>
                <span>سعر البداية</span>
                <input type="number" step="0.01" name="starting_price" value="<?= esc((string) $project['starting_price']); ?>" placeholder="25000">
            </label>

            <label class="full-span">
                <span>وصف مختصر</span>
                <textarea name="short_description" rows="3" required><?= esc($project['short_description']); ?></textarea>
            </label>

            <label class="full-span">
                <span>الوصف الكامل</span>
                <textarea name="full_description" rows="6" required><?= esc($project['full_description']); ?></textarea>
            </label>

            <label class="full-span">
                <span>SEO Title للمشروع</span>
                <input type="text" name="seo_title" value="<?= esc($project['seo_title'] ?? ''); ?>" placeholder="عنوان يظهر في نتائج جوجل لهذا المشروع">
            </label>

            <label class="full-span">
                <span>SEO Description للمشروع</span>
                <textarea name="seo_description" rows="3" placeholder="الوصف الذي تريد ظهوره في جوجل لهذا المشروع"><?= esc($project['seo_description'] ?? ''); ?></textarea>
            </label>

            <label class="full-span">
                <span>SEO Keywords للمشروع</span>
                <input type="text" name="seo_keywords" value="<?= esc($project['seo_keywords'] ?? ''); ?>" placeholder="برمجة متجر إلكتروني, لوحة تحكم, SaaS">
            </label>

            <div class="form-hint full-span">
                عنوان ووصف وكلمات هذا الجزء مخصصة لنتائج جوجل الخاصة بصفحة المشروع نفسها، ويمكنك أيضًا منع المشروع من الأرشفة من الخيار التالي.
            </div>

            <label class="full-span">
                <span>رابط الصورة الرئيسية</span>
                <input type="url" name="image_url" value="<?= esc($project['image_url']); ?>" placeholder="https://...">
            </label>

            <label class="full-span">
                <span>التقنيات المستخدمة (مفصولة بفواصل)</span>
                <input type="text" name="tech_stack" value="<?= esc($project['tech_stack']); ?>" placeholder="PHP, MySQL, JavaScript, HTML, CSS">
            </label>

            <label class="full-span">
                <span>مزايا المشروع (كل ميزة في سطر)</span>
                <textarea name="features" rows="6"><?= esc($project['features']); ?></textarea>
            </label>

            <label class="full-span">
                <span>روابط صور المعرض (كل رابط في سطر)</span>
                <textarea name="gallery_urls" rows="5"><?= esc($project['gallery_urls']); ?></textarea>
            </label>

            <label class="full-span">
                <span>رابط الموقع الحي / الديمو</span>
                <input type="text" name="live_demo_url" value="<?= esc($project['live_demo_url'] ?? ''); ?>" placeholder="https://demo.example.com أو http://localhost/demo">
            </label>

            <label class="check-row">
                <input type="checkbox" name="is_visible" <?= (int) $project['is_visible'] === 1 ? 'checked' : ''; ?>>
                <span>إظهار المشروع في الموقع</span>
            </label>

            <label class="check-row">
                <input type="checkbox" name="is_featured" <?= (int) $project['is_featured'] === 1 ? 'checked' : ''; ?>>
                <span>تمييز المشروع في الصفحة الرئيسية</span>
            </label>

            <label class="check-row">
                <input type="checkbox" name="live_demo_enabled" <?= (int) ($project['live_demo_enabled'] ?? 0) === 1 ? 'checked' : ''; ?>>
                <span>إظهار زر "مشاهدة الموقع لايف والتجربة" داخل صفحة المشروع</span>
            </label>

            <label class="check-row">
                <input type="checkbox" name="google_index_enabled" <?= (int) ($project['google_index_enabled'] ?? 1) === 1 ? 'checked' : ''; ?>>
                <span>السماح بظهور هذا المشروع في جوجل ومحركات البحث</span>
            </label>
        </div>

        <div class="panel-head budget-head">
            <div>
                <h2>تفاصيل الميزانية</h2>
                <p>أضف البنود التي ستظهر داخل صفحة المشروع.</p>
            </div>
            <button type="button" class="admin-btn secondary" id="addBudgetRow">إضافة بند</button>
        </div>

        <div class="table-wrap">
            <table class="admin-table" id="budgetTable">
                <thead>
                    <tr>
                        <th>البند</th>
                        <th>الوصف</th>
                        <th>التكلفة</th>
                        <th>الترتيب</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($budgetRows as $row): ?>
                        <tr>
                            <td><input type="text" name="budget_item_name[]" value="<?= esc($row['item_name']); ?>"></td>
                            <td><input type="text" name="budget_item_desc[]" value="<?= esc($row['item_description']); ?>"></td>
                            <td><input type="number" step="0.01" name="budget_item_amount[]" value="<?= esc((string) $row['amount']); ?>"></td>
                            <td><input type="number" name="budget_sort[]" value="<?= esc((string) $row['sort_order']); ?>"></td>
                            <td><button class="admin-btn danger small remove-row" type="button">حذف</button></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <template id="budgetRowTemplate">
            <tr>
                <td><input type="text" name="budget_item_name[]" placeholder="مثال: API Integration"></td>
                <td><input type="text" name="budget_item_desc[]" placeholder="تفاصيل هذا البند"></td>
                <td><input type="number" step="0.01" name="budget_item_amount[]" placeholder="0"></td>
                <td><input type="number" name="budget_sort[]" value="1"></td>
                <td><button class="admin-btn danger small remove-row" type="button">حذف</button></td>
            </tr>
        </template>

        <div class="form-actions">
            <button class="admin-btn primary" type="submit"><?= $projectId > 0 ? 'حفظ التعديلات' : 'إضافة المشروع'; ?></button>
            <a class="admin-btn secondary" href="<?= esc(url('admin/projects.php')); ?>">رجوع</a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
