<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

if (is_post()) {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'رمز الحماية غير صالح.');
        redirect('admin/visits.php');
    }

    $visitId = (int) ($_POST['visit_id'] ?? 0);
    if ($visitId > 0) {
        $done = delete_visit($visitId);
        set_flash($done ? 'success' : 'error', $done ? 'تم حذف سجل الزيارة.' : 'تعذر حذف سجل الزيارة.');
    }

    redirect('admin/visits.php');
}

$projectFilter = (int) ($_GET['project_id'] ?? 0);
$sourceFilter = trim((string) ($_GET['source'] ?? 'all'));
$dateFrom = trim((string) ($_GET['date_from'] ?? ''));
$dateTo = trim((string) ($_GET['date_to'] ?? ''));
$search = trim((string) ($_GET['q'] ?? ''));
$projects = get_projects_for_select();
$filters = [
    'project_id' => $projectFilter > 0 ? $projectFilter : 0,
    'source' => $sourceFilter,
    'date_from' => $dateFrom,
    'date_to' => $dateTo,
    'q' => $search,
];
$visits = get_visits($filters);
$analytics = get_visit_analytics($filters);

$adminPageTitle = 'زيارات الموقع';
require_once __DIR__ . '/admin_header.php';
?>

<section class="admin-insights-grid admin-insights-grid-wide">
    <article class="insight-card">
        <span>إجمالي الزيارات</span>
        <strong><?= esc((string) $analytics['total']); ?></strong>
        <small>اليوم: <?= esc((string) $analytics['today']); ?></small>
    </article>
    <article class="insight-card">
        <span>زيارات مباشرة</span>
        <strong><?= esc((string) $analytics['direct']); ?></strong>
        <small>من مصادر خارجية: <?= esc((string) $analytics['external']); ?></small>
    </article>
    <article class="insight-card">
        <span>زوار فريدون</span>
        <strong><?= esc((string) $analytics['unique_ips']); ?></strong>
        <small>آخر 7 أيام: <?= esc((string) $analytics['last_7_days']); ?></small>
    </article>
</section>

<section class="admin-panel">
    <div class="panel-head wrap">
        <div>
            <h2>الزيارات المسجلة</h2>
            <p>تحليل زيارات الصفحة الرئيسية وصفحات المشاريع مع فلاتر بالتاريخ والمصدر وكلمة البحث.</p>
        </div>
        <div class="inline-tools">
            <form method="get" class="admin-filter-grid">
                <select name="project_id">
                    <option value="0">كل الصفحات</option>
                    <?php foreach ($projects as $project): ?>
                        <option value="<?= esc((string) $project['id']); ?>" <?= $projectFilter === (int) $project['id'] ? 'selected' : ''; ?>>
                            <?= esc($project['title']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="source">
                    <option value="all" <?= $sourceFilter === 'all' ? 'selected' : ''; ?>>كل المصادر</option>
                    <option value="direct" <?= $sourceFilter === 'direct' ? 'selected' : ''; ?>>Direct</option>
                    <option value="external" <?= $sourceFilter === 'external' ? 'selected' : ''; ?>>External</option>
                </select>

                <input type="date" name="date_from" value="<?= esc($dateFrom); ?>">
                <input type="date" name="date_to" value="<?= esc($dateTo); ?>">
                <input type="text" name="q" value="<?= esc($search); ?>" placeholder="بحث في الصفحة أو المصدر أو IP">
                <button class="admin-btn secondary small" type="submit">تطبيق الفلاتر</button>
                <a class="admin-btn warning small" href="<?= esc(url('admin/visits.php')); ?>">إعادة ضبط</a>
            </form>
        </div>
    </div>

    <div class="admin-grid admin-analytics-blocks">
        <article class="admin-subpanel">
            <div class="panel-head">
                <h2>أكثر الصفحات زيارة</h2>
            </div>
            <div class="list-stack">
                <?php foreach ($analytics['top_pages'] as $page => $count): ?>
                    <div class="metric-row">
                        <span><?= esc($page); ?></span>
                        <strong><?= esc((string) $count); ?></strong>
                    </div>
                <?php endforeach; ?>
                <?php if (count($analytics['top_pages']) === 0): ?>
                    <p class="empty-note">لا توجد بيانات كافية بعد.</p>
                <?php endif; ?>
            </div>
        </article>

        <article class="admin-subpanel">
            <div class="panel-head">
                <h2>أهم مصادر الزيارة</h2>
            </div>
            <div class="list-stack">
                <?php foreach ($analytics['top_sources'] as $source => $count): ?>
                    <div class="metric-row">
                        <span><?= esc($source); ?></span>
                        <strong><?= esc((string) $count); ?></strong>
                    </div>
                <?php endforeach; ?>
                <?php if (count($analytics['top_sources']) === 0): ?>
                    <p class="empty-note">لا توجد مصادر مسجلة بعد.</p>
                <?php endif; ?>
            </div>
        </article>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>الصفحة / المشروع</th>
                    <th>المصدر</th>
                    <th>IP</th>
                    <th>User Agent</th>
                    <th>التاريخ</th>
                    <th>الإجراء</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($visits as $visit): ?>
                    <tr>
                        <td>
                            <strong><?= esc($visit['project_title'] ?: 'زيارة عامة'); ?></strong>
                            <div class="table-sub"><?= esc($visit['page_url']); ?></div>
                        </td>
                        <td><?= esc($visit['referrer'] ?: 'Direct'); ?></td>
                        <td><?= esc($visit['ip_address']); ?></td>
                        <td class="message-cell"><?= esc($visit['user_agent']); ?></td>
                        <td><?= esc($visit['visited_at']); ?></td>
                        <td>
                            <form method="post" onsubmit="return confirm('حذف سجل الزيارة؟');">
                                <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()); ?>">
                                <input type="hidden" name="visit_id" value="<?= esc((string) $visit['id']); ?>">
                                <button class="admin-btn danger small" type="submit">حذف</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (count($visits) === 0): ?>
                    <tr><td colspan="6">لا توجد زيارات مسجلة حتى الآن.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
