<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

enforce_public_waiting_mode();

$slug = trim((string) ($_GET['slug'] ?? ''));
$project = $slug !== '' ? get_project_by_slug($slug, true) : null;

if (!$project) {
    http_response_code(404);
    $site = localized_site_settings();
    $pageTitle = t('project_missing_title_fallback', ['site_name' => $site['site_name']]);
    $metaDescription = t('project_missing_description_fallback');
    $metaRobots = 'noindex, nofollow, max-image-preview:none, max-snippet:-1, max-video-preview:-1';
    require_once __DIR__ . '/includes/header.php';
    ?>
    <main>
        <section class="section page-hero">
            <div class="container empty-state reveal">
                <h1><?= esc(t('project_not_found_title')); ?></h1>
                <p><?= esc(t('project_not_found_text')); ?></p>
                <a class="btn btn-primary" href="<?= esc(url('projects')); ?>"><?= esc(t('back_to_projects')); ?></a>
            </div>
        </section>
    </main>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$project = localized_project($project);

log_visit((int) $project['id']);

$site = localized_site_settings();
$budgetRows = localized_budget_rows(get_project_budgets((int) $project['id']));
$totalBudget = project_total_budget((int) $project['id']);
$featureItems = parse_lines($project['features']);
$galleryItems = parse_lines($project['gallery_urls']);
$techItems = parse_csv_values($project['tech_stack']);
$liveDemoUrl = project_live_demo_url($project);

$pageTitle = trim((string) ($project['seo_title'] ?? '')) !== ''
    ? trim((string) $project['seo_title'])
    : $project['title'] . ' | ' . $site['site_name'];
$metaDescription = trim((string) ($project['seo_description'] ?? '')) !== ''
    ? trim((string) $project['seo_description'])
    : $project['short_description'];
$metaKeywords = trim((string) ($project['seo_keywords'] ?? '')) !== ''
    ? trim((string) $project['seo_keywords'])
    : ($site['seo_keywords'] ?? '');
$metaRobots = robots_meta_content($project);
$metaImage = $project['image_url'];
$canonical = current_url();

require_once __DIR__ . '/includes/header.php';
?>

<main>
    <section class="section project-hero">
        <div class="container project-hero-shell">
            <div class="reveal">
                <span class="eyebrow"><?= esc($project['category']); ?></span>
                <h1><?= esc($project['title']); ?></h1>
                <p class="hero-text"><?= esc($project['short_description']); ?></p>

                <div class="hero-actions project-hero-actions">
                    <?php if ($liveDemoUrl !== ''): ?>
                        <a class="btn btn-secondary btn-live-demo" href="<?= esc($liveDemoUrl); ?>" target="_blank" rel="noopener noreferrer"><?= esc(t('live_demo_full')); ?></a>
                    <?php endif; ?>
                    <a class="btn btn-primary" href="#project-inquiry"><?= esc(t('request_similar_project')); ?></a>
                    <a class="btn btn-ghost" href="<?= esc(url('projects')); ?>"><?= esc(t('back_to_projects')); ?></a>
                </div>

                <div class="chip-row mt-24">
                    <?php foreach ($techItems as $tech): ?>
                        <span class="chip"><?= esc($tech); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="project-cover reveal" style="background-image: linear-gradient(180deg, rgba(7,10,20,.15), rgba(7,10,20,.88)), url('<?= esc($project['image_url']); ?>');">
                <div class="project-cover-card">
                    <span class="text-soft"><?= esc(t('starting_price')); ?></span>
                    <strong><?= esc(format_currency($project['starting_price'])); ?></strong>
                    <span class="text-soft"><?= esc(t('total_budget_label')); ?></span>
                    <strong><?= esc(format_currency($totalBudget > 0 ? $totalBudget : (float) $project['starting_price'])); ?></strong>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container project-layout">
            <div class="project-main">
                <article class="glass panel reveal">
                    <div class="section-head align-right">
                        <span class="eyebrow"><?= esc(t('overview')); ?></span>
                        <h2><?= esc(t('project_details_section')); ?></h2>
                    </div>
                    <p class="rich-text"><?= nl2br(esc($project['full_description'])); ?></p>
                </article>

                <article class="glass panel reveal">
                    <div class="section-head align-right">
                        <span class="eyebrow"><?= esc(t('project_contains')); ?></span>
                        <h2><?= esc(t('core_features')); ?></h2>
                    </div>
                    <ul class="feature-list">
                        <?php foreach ($featureItems as $item): ?>
                            <li><?= esc($item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </article>

                <?php if (count($galleryItems) > 0): ?>
                    <article class="glass panel reveal">
                        <div class="section-head align-right">
                            <span class="eyebrow"><?= esc(t('screenshots')); ?></span>
                            <h2><?= esc(t('project_gallery')); ?></h2>
                        </div>

                        <div class="gallery-grid">
                            <?php foreach ($galleryItems as $image): ?>
                                <div class="gallery-card" style="background-image: linear-gradient(180deg, rgba(10,16,32,.1), rgba(10,16,32,.82)), url('<?= esc($image); ?>');"></div>
                            <?php endforeach; ?>
                        </div>
                    </article>
                <?php endif; ?>
            </div>

            <aside class="project-side">
                <article class="glass panel reveal">
                    <div class="section-head align-right">
                        <span class="eyebrow"><?= esc(t('budget')); ?></span>
                        <h2><?= esc(t('budget_breakdown')); ?></h2>
                    </div>

                    <div class="budget-table-wrap">
                        <table class="budget-table">
                            <thead>
                                <tr>
                                    <th><?= esc(t('budget_item')); ?></th>
                                    <th><?= esc(t('budget_details')); ?></th>
                                    <th><?= esc(t('budget_cost')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($budgetRows as $row): ?>
                                    <tr>
                                        <td><?= esc($row['item_name']); ?></td>
                                        <td><?= esc($row['item_description']); ?></td>
                                        <td><?= esc(format_currency($row['amount'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>

                                <?php if (count($budgetRows) === 0): ?>
                                    <tr>
                                        <td colspan="3"><?= esc(t('budget_empty')); ?></td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="2"><?= esc(t('budget_total')); ?></th>
                                    <th><?= esc(format_currency($totalBudget > 0 ? $totalBudget : (float) $project['starting_price'])); ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </article>

                <article class="glass panel reveal" id="project-inquiry">
                    <div class="section-head align-right">
                        <span class="eyebrow"><?= esc(t('quick_request')); ?></span>
                        <h2><?= esc(t('want_similar_project')); ?></h2>
                    </div>

                    <form class="lead-form compact-form" method="post" action="<?= esc(url('submit-lead')); ?>">
                        <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()); ?>">
                        <input type="hidden" name="project_id" value="<?= esc((string) $project['id']); ?>">
                        <input type="hidden" name="project_type" value="<?= esc($project['title']); ?>">
                        <input type="hidden" name="page_url" value="">
                        <input type="hidden" name="return_to" value="<?= esc(current_path() . '#project-inquiry'); ?>">
                        <input type="text" name="website" class="hp-field" autocomplete="off" tabindex="-1">

                        <label>
                            <span><?= esc(t('form_name')); ?></span>
                            <input type="text" name="name" required>
                        </label>

                        <label>
                            <span><?= esc(t('form_email')); ?></span>
                            <input type="email" name="email" required>
                        </label>

                        <label>
                            <span><?= esc(t('form_phone')); ?></span>
                            <input type="text" name="phone" required>
                        </label>

                        <label>
                            <span><?= esc(t('form_company')); ?></span>
                            <input type="text" name="company">
                        </label>

                        <label>
                            <span><?= esc(t('form_expected_budget')); ?></span>
                            <select name="budget_range">
                                <option value="<?= esc(t('budget_under_10')); ?>"><?= esc(t('budget_under_10')); ?></option>
                                <option value="<?= esc(t('budget_10_25')); ?>"><?= esc(t('budget_10_25')); ?></option>
                                <option value="<?= esc(t('budget_25_50')); ?>"><?= esc(t('budget_25_50')); ?></option>
                                <option value="<?= esc(t('budget_50_plus')); ?>"><?= esc(t('budget_50_plus')); ?></option>
                            </select>
                        </label>

                        <label>
                            <span><?= esc(t('form_additional_details')); ?></span>
                            <textarea name="message" rows="5" required placeholder="<?= esc(t('form_project_placeholder')); ?>"></textarea>
                        </label>

                        <button class="btn btn-primary btn-block" type="submit" data-loading-text="<?= esc(t('form_submitting')); ?>"><?= esc(t('form_send')); ?></button>
                    </form>
                </article>
            </aside>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
