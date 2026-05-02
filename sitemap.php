<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

header('Content-Type: application/xml; charset=utf-8');

$projects = site_indexing_enabled()
    ? array_values(array_filter(fetch_projects(true), static fn (array $project): bool => should_include_project_in_sitemap($project)))
    : [];

echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <?php if (site_indexing_enabled()): ?>
        <url>
            <loc><?= esc(full_url('/')); ?></loc>
            <changefreq>weekly</changefreq>
            <priority>1.0</priority>
        </url>
        <url>
            <loc><?= esc(full_url('projects')); ?></loc>
            <changefreq>weekly</changefreq>
            <priority>0.9</priority>
        </url>
        <?php foreach ($projects as $project): ?>
            <url>
                <loc><?= esc(full_url('project/' . $project['slug'])); ?></loc>
                <changefreq>monthly</changefreq>
                <priority>0.8</priority>
            </url>
        <?php endforeach; ?>
    <?php endif; ?>
</urlset>
