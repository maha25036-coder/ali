<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

if (is_post()) {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('error', 'رمز الحماية غير صالح.');
        redirect('admin/leads.php');
    }

    $leadId = (int) ($_POST['lead_id'] ?? 0);
    if ($leadId > 0) {
        $done = delete_lead($leadId);
        set_flash($done ? 'success' : 'error', $done ? 'تم حذف العميل.' : 'تعذر حذف العميل.');
    }

    redirect('admin/leads.php');
}

$projectFilter = (int) ($_GET['project_id'] ?? 0);
$projects = get_projects_for_select();
$leads = get_all_leads($projectFilter > 0 ? $projectFilter : null);

$adminPageTitle = 'بيانات العملاء';
require_once __DIR__ . '/admin_header.php';
?>

<section class="admin-panel">
    <div class="panel-head wrap">
        <div>
            <h2>طلبات العملاء</h2>
            <p>الطلبات القادمة من الصفحة الرئيسية أو من داخل صفحة مشروع معين.</p>
        </div>
        <div class="inline-tools">
            <form method="get" class="inline-form">
                <select name="project_id">
                    <option value="0">كل المشاريع</option>
                    <?php foreach ($projects as $project): ?>
                        <option value="<?= esc((string) $project['id']); ?>" <?= $projectFilter === (int) $project['id'] ? 'selected' : ''; ?>>
                            <?= esc($project['title']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button class="admin-btn secondary small" type="submit">تصفية</button>
            </form>
            <a class="admin-btn primary small" href="<?= esc(url('admin/export_leads.php' . ($projectFilter > 0 ? '?project_id=' . $projectFilter : ''))); ?>">تصدير CSV</a>
        </div>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>التواصل</th>
                    <th>المشروع</th>
                    <th>الميزانية</th>
                    <th>الرسالة</th>
                    <th>المصدر</th>
                    <th>الإجراء</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($leads as $lead): ?>
                    <tr>
                        <td>
                            <strong><?= esc($lead['name']); ?></strong>
                            <div class="table-sub"><?= esc($lead['company']); ?></div>
                        </td>
                        <td>
                            <a href="mailto:<?= esc($lead['email']); ?>"><?= esc($lead['email']); ?></a>
                            <div class="table-sub"><?= esc($lead['phone']); ?></div>
                        </td>
                        <td><?= esc($lead['project_title'] ?: $lead['project_type']); ?></td>
                        <td><?= esc($lead['budget_range']); ?></td>
                        <td class="message-cell"><?= esc($lead['message']); ?></td>
                        <td>
                            <div class="table-sub"><?= esc($lead['page_url']); ?></div>
                            <div class="table-sub"><?= esc($lead['created_at']); ?></div>
                        </td>
                        <td>
                            <form method="post" onsubmit="return confirm('حذف هذا السجل؟');">
                                <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()); ?>">
                                <input type="hidden" name="lead_id" value="<?= esc((string) $lead['id']); ?>">
                                <button class="admin-btn danger small" type="submit">حذف</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (count($leads) === 0): ?>
                    <tr><td colspan="7">لا توجد بيانات عملاء حتى الآن.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
