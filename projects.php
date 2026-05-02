<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

enforce_public_waiting_mode();

log_visit();

$site = localized_site_settings();
$projects = array_map('localized_project', fetch_projects(true));

$pageTitle = trim((string) ($site['projects_seo_title'] ?? '')) !== ''
    ? trim((string) $site['projects_seo_title'])
    : t('projects_title_fallback', ['site_name' => $site['site_name']]);
$metaDescription = trim((string) ($site['projects_seo_description'] ?? '')) !== ''
    ? trim((string) $site['projects_seo_description'])
    : t('projects_description_fallback');
$metaKeywords = $site['seo_keywords'] ?? '';
$canonical = current_url();

$categories = [];
foreach ($projects as $project) {
    if (!in_array($project['category'], $categories, true)) {
        $categories[] = $project['category'];
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main>
    <section class="section page-hero">
        <div class="container">
            <div class="section-head reveal">
                <span class="eyebrow"><?= esc(t('projects_page_eyebrow')); ?></span>
                <h1><?= esc(t('projects_page_title')); ?></h1>
                <p><?= esc(t('projects_page_text')); ?></p>
            </div>

            <div class="filters reveal">
                <button class="filter-btn active" type="button" data-filter="all"><?= esc(t('filter_all')); ?></button>
                <?php foreach ($categories as $category): ?>
                    <button class="filter-btn" type="button" data-filter="<?= esc($category); ?>"><?= esc($category); ?></button>
                <?php endforeach; ?>
            </div>

            <div class="project-grid">
                <?php foreach ($projects as $project): ?>
                    <?php $techItems = parse_csv_values($project['tech_stack']); ?>
                    <?php $liveDemoUrl = project_live_demo_url($project); ?>
                    <article class="project-card reveal filter-card" data-category="<?= esc($project['category']); ?>">
                        <div class="project-image" style="background-image: linear-gradient(180deg, rgba(10,16,32,.1), rgba(10,16,32,.92)), url('<?= esc($project['image_url']); ?>');"></div>
                        <div class="project-body">
                            <div class="project-meta">
                                <span class="badge"><?= esc($project['category']); ?></span>
                                <span class="price-label"><?= esc(t('price_from', ['price' => format_currency($project['starting_price'])])); ?></span>
                            </div>
                            <h3><?= esc($project['title']); ?></h3>
                            <p><?= esc($project['short_description']); ?></p>
                            <div class="chip-row">
                                <?php foreach (array_slice($techItems, 0, 5) as $tech): ?>
                                    <span class="chip"><?= esc($tech); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <div class="card-actions">
                                <?php if ($liveDemoUrl !== ''): ?>
                                    <a class="btn btn-secondary btn-small btn-live-chip" href="<?= esc($liveDemoUrl); ?>" target="_blank" rel="noopener noreferrer"><?= esc(t('live_demo_short')); ?></a>
                                <?php endif; ?>
                                <a class="btn btn-primary btn-small" href="<?= esc(url('project/' . $project['slug'])); ?>"><?= esc(t('open_details')); ?></a>
                                <span class="text-soft"><?= esc(t('project_page_meta')); ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>

                <?php if (count($projects) === 0): ?>
                    <div class="empty-state reveal">
                        <h3><?= esc(t('empty_published_projects_title')); ?></h3>
                        <p><?= esc(t('empty_published_projects_text')); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
