<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
logout_admin();
session_start();
set_flash('success', 'تم تسجيل الخروج بنجاح.');
redirect('admin/login.php');
