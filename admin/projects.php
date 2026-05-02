<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

if (is_post()) {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'رمز الحماية غير صالح.');
        redirect('admin/projects.php');
    }

    $action = (string) ($_POST['action'] ?? '');
    $projectId = (int) ($_POST['project_id'] ?? 0);

    if ($projectId > 0 && $action === 'delete') {
        $done = delete_project($projectId);
        set_flash($done ? 'success' : 'error', $done ? 'تم حذف المشروع.' : 'تعذر حذف المشروع.');
    }

    if ($projectId > 0 && $action === 'toggle') {
        $done = toggle_project_visibility($projectId);
        set_flash($done ? 'success' : 'error', $done ? 'تم تحديث حالة ظهور المشروع.' : 'تعذر تحديث حالة المشروع.');
    }

    redirect('admin/projects.php');
}

$adminPageTitle = 'إدارة المشاريع';
$projects = fetch_projects(false);

require_once __DIR__ . '/admin_header.php';
?>

<section class="admin-panel">
    <div class="panel-head">
        <div>
            <h2>كل المشاريع</h2>
            <p>إضافة وتعديل وحذف وإظهار وإخفاء المشاريع من مكان واحد.</p>
        </div>
        <a class="admin-btn primary" href="<?= esc(url('admin/project_form.php')); ?>">إضافة مشروع جديد</a>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>العنوان</th>
                    <th>التصنيف</th>
                    <th>سعر البداية</th>
                    <th>الحالة</th>
                    <th>مميز</th>
                    <th>جوجل</th>
                    <th>إجراءات</th>
                    <th>الديمو</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($projects as $project): ?>
                    <?php $liveDemoUrl = project_live_demo_url($project); ?>
                    <tr>
                        <td>
                            <strong><?= esc($project['title']); ?></strong>
                            <div class="table-sub"><?= esc($project['slug']); ?></div>
                        </td>
                        <td><?= esc($project['category']); ?></td>
                        <td><?= esc(format_currency($project['starting_price'])); ?></td>
                        <td>
                            <span class="status <?= $project['is_visible'] ? 'success' : 'muted'; ?>">
                                <?= $project['is_visible'] ? 'ظاهر' : 'مخفي'; ?>
                            </span>
                        </td>
                        <td><?= $project['is_featured'] ? 'نعم' : 'لا'; ?></td>
                        <td>
                            <span class="status <?= ((int) ($project['google_index_enabled'] ?? 1) === 1) ? 'success' : 'muted'; ?>">
                                <?= ((int) ($project['google_index_enabled'] ?? 1) === 1) ? 'مفهرس' : 'ممنوع'; ?>
                            </span>
                        </td>
                        <td>
                            <div class="actions-row">
                                <?php if ($liveDemoUrl !== ''): ?>
                                    <a class="admin-btn secondary small" href="<?= esc($liveDemoUrl); ?>" target="_blank" rel="noopener noreferrer">Live</a>
                                <?php endif; ?>
                                <a class="admin-btn secondary small" href="<?= esc(url('admin/project_form.php?id=' . $project['id'])); ?>">تعديل</a>

                                <form method="post" onsubmit="return confirm('تأكيد تغيير حالة ظهور المشروع؟');">
                                    <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()); ?>">
                                    <input type="hidden" name="action" value="toggle">
                                    <input type="hidden" name="project_id" value="<?= esc((string) $project['id']); ?>">
                                    <button class="admin-btn warning small" type="submit"><?= $project['is_visible'] ? 'إخفاء' : 'إظهار'; ?></button>
                                </form>

                                <form method="post" onsubmit="return confirm('تأكيد حذف المشروع؟ سيتم حذف بنود الميزانية أيضًا.');">
                                    <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()); ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="project_id" value="<?= esc((string) $project['id']); ?>">
                                    <button class="admin-btn danger small" type="submit">حذف</button>
                                </form>
                            </div>
                        </td>
                        <td>
                            <span class="status <?= $liveDemoUrl !== '' ? 'success' : 'muted'; ?>" style="font-size: 0;">
                                <span style="font-size: 0.82rem;"><?= $liveDemoUrl !== '' ? 'Live' : 'Off'; ?></span>
                                <?= $liveDemoUrl !== '' ? 'Ù…ÙØ¹Ù„' : 'ØºÙŠØ± Ù…ÙØ¹Ù„'; ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (count($projects) === 0): ?>
                    <tr><td colspan="8">لا توجد مشاريع بعد.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
