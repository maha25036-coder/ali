<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if (public_waiting_mode_enabled()) {
    set_flash('error', t('lead_waiting_mode_error'));
    redirect('/');
}

if (!is_post()) {
    redirect('/');
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('error', t('lead_csrf_error'));
    redirect($_POST['return_to'] ?? '/');
}

if (!empty($_POST['website'])) {
    set_flash('success', t('lead_honeypot_success'));
    redirect($_POST['return_to'] ?? '/');
}

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$company = trim((string) ($_POST['company'] ?? ''));
$projectType = trim((string) ($_POST['project_type'] ?? ''));
$budgetRange = trim((string) ($_POST['budget_range'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));
$pageUrl = trim((string) ($_POST['page_url'] ?? current_url()));
$returnTo = trim((string) ($_POST['return_to'] ?? '/'));
$projectId = (int) ($_POST['project_id'] ?? 0);

if ($name === '' || $email === '' || $phone === '' || $message === '') {
    set_flash('error', t('lead_required_error'));
    redirect($returnTo);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('error', t('lead_email_error'));
    redirect($returnTo);
}

$saved = save_lead([
    'project_id' => $projectId,
    'name' => mb_substr($name, 0, 120),
    'email' => mb_substr($email, 0, 180),
    'phone' => mb_substr($phone, 0, 40),
    'company' => mb_substr($company, 0, 150),
    'project_type' => mb_substr($projectType, 0, 120),
    'budget_range' => mb_substr($budgetRange, 0, 120),
    'message' => mb_substr($message, 0, 2000),
    'page_url' => mb_substr($pageUrl, 0, 255),
    'ip_address' => get_client_ip(),
    'user_agent' => mb_substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
    'referrer' => mb_substr((string) ($_SERVER['HTTP_REFERER'] ?? ''), 0, 255),
]);

if ($saved) {
    set_flash('success', t('lead_success'));
} else {
    set_flash('error', t('lead_save_error'));
}

redirect($returnTo);
