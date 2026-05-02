<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$projectFilter = (int) ($_GET['project_id'] ?? 0);
$leads = get_all_leads($projectFilter > 0 ? $projectFilter : null);

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="leads-export.csv"');

$output = fopen('php://output', 'wb');
fwrite($output, "\xEF\xBB\xBF");
fputcsv($output, ['Name', 'Email', 'Phone', 'Company', 'Project', 'Budget', 'Message', 'Page', 'Date']);

foreach ($leads as $lead) {
    fputcsv($output, [
        $lead['name'],
        $lead['email'],
        $lead['phone'],
        $lead['company'],
        $lead['project_title'] ?: $lead['project_type'],
        $lead['budget_range'],
        $lead['message'],
        $lead['page_url'],
        $lead['created_at'],
    ]);
}

fclose($output);
exit;
