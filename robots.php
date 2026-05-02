<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

header('Content-Type: text/plain; charset=utf-8');

if (!site_indexing_enabled()) {
    echo "User-agent: *\n";
    echo "Disallow: /\n";
    exit;
}

echo "User-agent: *\n";
echo "Allow: /\n\n";
echo 'Sitemap: ' . full_url('sitemap.xml') . "\n";
