<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$adminPageTitle = 'الرئيسية';
$stats = get_stats();
$insights = get_dashboard_insights();
$latestLeads = get_latest_leads(6);
$projects = fetch_projects(false, 5);

require_once __DIR__ . '/admin_header.php';
?>

<section class="admin-stats">
    <article class="admin-stat-card">
        <span>إجمالي المشاريع</span>
        <strong><?= esc((string) $stats['projects_total']); ?></strong>
    </article>
    <article class="admin-stat-card">
        <span>المشاريع المنشورة</span>
        <strong><?= esc((string) $stats['projects_visible']); ?></strong>
    </article>
    <article class="admin-stat-card">
        <span>طلبات العملاء</span>
        <strong><?= esc((string) $stats['leads_total']); ?></strong>
    </article>
    <article class="admin-stat-card">
        <span>الزيارات المسجلة</span>
        <strong><?= esc((string) $stats['visits_total']); ?></strong>
    </article>
</section>

<section class="admin-panel">
    <div class="panel-head">
        <div>
            <h2>تحليل سريع للموقع</h2>
            <p>لقطة تنفيذية توضح حركة الموقع، جودة التحويل، وأقوى مصدر جذب حاليًا.</p>
        </div>
        <a class="admin-btn secondary small" href="<?= esc(url('admin/visits.php')); ?>">تفاصيل الزيارات</a>
    </div>

    <div class="admin-insights-grid">
        <article class="insight-card">
            <span>زيارات اليوم</span>
            <strong><?= esc((string) $insights['visits_today']); ?></strong>
            <small>آخر 7 أيام: <?= esc((string) $insights['visits_last_7_days']); ?></small>
        </article>
        <article class="insight-card">
            <span>التحويل إلى عميل</span>
            <strong><?= esc((string) $insights['conversion_rate']); ?>%</strong>
            <small>طلبات اليوم: <?= esc((string) $insights['leads_today']); ?></small>
        </article>
        <article class="insight-card">
            <span>أفضل صفحة</span>
            <strong><?= esc($insights['top_page']); ?></strong>
            <small>المصدر الأقوى: <?= esc($insights['top_source']); ?></small>
        </article>
        <article class="insight-card">
            <span>زوار فعليون</span>
            <strong><?= esc((string) $insights['unique_ips']); ?></strong>
            <small>نسبة Direct: <?= esc((string) $insights['direct_share']); ?>%</small>
        </article>
    </div>
</section>

<section class="admin-grid">
    <article class="admin-panel">
        <div class="panel-head">
            <h2>أحدث العملاء</h2>
            <a class="admin-btn secondary small" href="<?= esc(url('admin/leads.php')); ?>">عرض الكل</a>
        </div>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>المشروع</th>
                        <th>الهاتف</th>
                        <th>التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($latestLeads as $lead): ?>
                        <tr>
                            <td><?= esc($lead['name']); ?></td>
                            <td><?= esc($lead['project_title'] ?: $lead['project_type']); ?></td>
                            <td><?= esc($lead['phone']); ?></td>
                            <td><?= esc($lead['created_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (count($latestLeads) === 0): ?>
                        <tr><td colspan="4">لا توجد بيانات عملاء حتى الآن.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </article>

    <article class="admin-panel">
        <div class="panel-head">
            <h2>المشاريع الأخيرة</h2>
            <a class="admin-btn primary small" href="<?= esc(url('admin/project_form.php')); ?>">إضافة مشروع</a>
        </div>

        <div class="list-stack">
            <?php foreach ($projects as $project): ?>
                <div class="stack-item">
                    <div>
                        <strong><?= esc($project['title']); ?></strong>
                        <p><?= esc($project['category']); ?> — <?= $project['is_visible'] ? 'منشور' : 'مخفي'; ?></p>
                    </div>
                    <a class="admin-btn secondary small" href="<?= esc(url('admin/project_form.php?id=' . $project['id'])); ?>">تعديل</a>
                </div>
            <?php endforeach; ?>

            <?php if (count($projects) === 0): ?>
                <p class="empty-note">أضف أول مشروع ليبدأ الموقع في العرض.</p>
            <?php endif; ?>
        </div>
    </article>
</section>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
