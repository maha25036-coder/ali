<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

enforce_public_waiting_mode();

log_visit();

$site = localized_site_settings();
$heroLogo = site_logo();
$featuredProjects = array_map('localized_project', fetch_projects(true, 6, null));
$stats = get_stats();
$pricingPackages = localized_pricing_packages(get_pricing_packages(true));
$resultItems = localized_result_items(get_result_items(true));
$softwareFocusPoints = parse_lines((string) ($site['software_section_points'] ?? ''));

$pageTitle = trim((string) ($site['home_seo_title'] ?? '')) !== ''
    ? trim((string) $site['home_seo_title'])
    : t('home_title_fallback', ['site_name' => $site['site_name']]);
$metaDescription = trim((string) ($site['home_seo_description'] ?? '')) !== ''
    ? trim((string) $site['home_seo_description'])
    : $site['site_description'];
$metaKeywords = $site['seo_keywords'] ?? '';
$canonical = current_url();

require_once __DIR__ . '/includes/header.php';
?>

<main>
    <section class="hero section hero-home">
        <div class="container hero-grid">
            <div class="hero-copy reveal reveal-1">
                <div class="hero-intro">
                    <div class="hero-logo-panel reveal reveal-2 <?= $heroLogo !== '' ? 'hero-logo-panel--plain' : ''; ?>">
                        <?php if ($heroLogo !== ''): ?>
                            <img class="hero-logo-image hero-logo-image--plain" src="<?= esc(url($heroLogo)); ?>" alt="<?= esc($site['site_name']); ?>">
                            <div class="hero-logo-copy">
                                <strong><?= esc($site['site_name']); ?></strong>
                                <?php if (!empty($site['site_tagline'])): ?>
                                    <span><?= esc($site['site_tagline']); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="hero-logo-card">
                                <div class="hero-logo-frame">
                                    <span class="hero-logo-fallback"><?= esc(brand_initial()); ?></span>
                                </div>

                                <div class="hero-logo-meta">
                                    <strong><?= esc($site['site_name']); ?></strong>
                                    <?php if (!empty($site['site_tagline'])): ?>
                                        <span><?= esc($site['site_tagline']); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="hero-intro-copy">
                        <span class="eyebrow hero-badge"><?= esc($site['hero_badge'] ?? ''); ?></span>
                        <h1 class="hero-title">
                            <?= esc($site['hero_title_line_1'] ?? ''); ?>
                            <span><?= esc($site['hero_title_line_2'] ?? ''); ?></span>
                            <?= esc($site['hero_title_line_3'] ?? ''); ?>
                        </h1>
                        <p class="hero-text">
                            <?= esc($site['hero_description'] ?? ''); ?>
                        </p>
                    </div>
                </div>

                <div class="hero-actions">
                    <a class="btn btn-primary" href="<?= esc(url('/#contact')); ?>"><?= esc(t('cta_customize_now')); ?></a>
                    <a class="btn btn-ghost" href="<?= esc(url('projects')); ?>"><?= esc(t('cta_view_projects')); ?></a>
                </div>

                <div class="hero-highlight-row">
                    <span><?= esc(t('hero_highlight_detailed_pages')); ?></span>
                    <span><?= esc(t('hero_highlight_dashboard')); ?></span>
                    <span><?= esc(t('hero_highlight_leads')); ?></span>
                </div>

                <div class="hero-mini-grid">
                    <article class="mini-card reveal">
                        <strong><?= esc((string) max(1, $stats['projects_visible'])); ?>+</strong>
                        <span><?= esc(t('stats_published_projects')); ?></span>
                    </article>
                    <article class="mini-card reveal">
                        <strong><?= esc((string) max(1, $stats['leads_total'])); ?>+</strong>
                        <span><?= esc(t('stats_saved_leads')); ?></span>
                    </article>
                    <article class="mini-card reveal">
                        <strong>SEO</strong>
                        <span><?= esc(t('stats_basic_seo')); ?></span>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="services">
        <div class="container">
            <div class="software-focus-grid">
                <div class="section-head align-right reveal">
                    <span class="eyebrow"><?= esc($site['software_section_eyebrow'] ?? ''); ?></span>
                    <h2><?= esc($site['software_section_title'] ?? ''); ?></h2>
                    <p><?= esc($site['software_section_description'] ?? ''); ?></p>
                </div>

                <article class="software-focus-card reveal">
                    <ul class="software-focus-list">
                        <?php foreach ($softwareFocusPoints as $point): ?>
                            <li><?= esc($point); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            </div>

            <div class="section-head reveal">
                <span class="eyebrow"><?= esc(t('services_benefits')); ?></span>
                <h2><?= esc(t('services_benefits_title')); ?></h2>
                <p><?= esc(t('services_benefits_text')); ?></p>
            </div>

            <div class="feature-grid">
                <article class="feature-card reveal">
                    <div class="feature-icon">01</div>
                    <h3><?= esc(t('feature_1_title')); ?></h3>
                    <p><?= esc(t('feature_1_text')); ?></p>
                </article>

                <article class="feature-card reveal">
                    <div class="feature-icon">02</div>
                    <h3><?= esc(t('feature_2_title')); ?></h3>
                    <p><?= esc(t('feature_2_text')); ?></p>
                </article>

                <article class="feature-card reveal">
                    <div class="feature-icon">03</div>
                    <h3><?= esc(t('feature_3_title')); ?></h3>
                    <p><?= esc(t('feature_3_text')); ?></p>
                </article>

                <article class="feature-card reveal">
                    <div class="feature-icon">04</div>
                    <h3><?= esc(t('feature_4_title')); ?></h3>
                    <p><?= esc(t('feature_4_text')); ?></p>
                </article>
            </div>
        </div>
    </section>

    <section class="section accent-section" id="projects">
        <div class="container">
            <div class="section-head reveal">
                <span class="eyebrow"><?= esc(t('featured_projects')); ?></span>
                <h2><?= esc(t('featured_projects_title')); ?></h2>
                <p><?= esc(t('featured_projects_text')); ?></p>
            </div>

            <div class="project-grid">
                <?php foreach ($featuredProjects as $project): ?>
                    <?php $techItems = parse_csv_values($project['tech_stack']); ?>
                    <?php $liveDemoUrl = project_live_demo_url($project); ?>
                    <article class="project-card reveal">
                        <div class="project-image" style="background-image: linear-gradient(180deg, rgba(10,16,32,.1), rgba(10,16,32,.9)), url('<?= esc($project['image_url']); ?>');"></div>
                        <div class="project-body">
                            <div class="project-meta">
                                <span class="badge"><?= esc($project['category']); ?></span>
                                <span class="price-label"><?= esc(t('price_from', ['price' => format_currency($project['starting_price'])])); ?></span>
                            </div>
                            <h3><?= esc($project['title']); ?></h3>
                            <p><?= esc($project['short_description']); ?></p>

                            <div class="chip-row">
                                <?php foreach (array_slice($techItems, 0, 4) as $tech): ?>
                                    <span class="chip"><?= esc($tech); ?></span>
                                <?php endforeach; ?>
                            </div>

                            <div class="card-actions">
                                <?php if ($liveDemoUrl !== ''): ?>
                                    <a class="btn btn-secondary btn-small btn-live-chip" href="<?= esc($liveDemoUrl); ?>" target="_blank" rel="noopener noreferrer"><?= esc(t('live_demo_short')); ?></a>
                                <?php endif; ?>
                                <a class="btn btn-primary btn-small" href="<?= esc(url('project/' . $project['slug'])); ?>"><?= esc(t('project_details')); ?></a>
                                <span class="text-soft"><?= esc(t('project_card_meta')); ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>

                <?php if (count($featuredProjects) === 0): ?>
                    <div class="empty-state reveal">
                        <h3><?= esc(t('empty_projects_title')); ?></h3>
                        <p><?= esc(t('empty_projects_text')); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="center mt-32 reveal">
                <a class="btn btn-secondary" href="<?= esc(url('projects')); ?>"><?= esc(t('view_all_projects')); ?></a>
            </div>
        </div>
    </section>

    <section class="section" id="pricing">
        <div class="container">
            <div class="section-head reveal">
                <span class="eyebrow"><?= esc($site['pricing_section_eyebrow'] ?? ''); ?></span>
                <h2><?= esc($site['pricing_section_title'] ?? ''); ?></h2>
                <p><?= esc($site['pricing_section_description'] ?? ''); ?></p>
            </div>

            <div class="pricing-grid">
                <?php foreach ($pricingPackages as $package): ?>
                    <article class="price-card <?= (int) $package['is_highlight'] === 1 ? 'highlight' : ''; ?> reveal">
                        <span class="price-badge"><?= esc($package['badge']); ?></span>
                        <h3><?= esc($package['title']); ?></h3>
                        <div class="price-value"><?= esc($package['price_text']); ?></div>
                        <ul>
                            <?php foreach (parse_lines((string) $package['features']) as $feature): ?>
                                <li><?= esc($feature); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section" id="results">
        <div class="container">
            <div class="section-head reveal">
                <span class="eyebrow"><?= esc($site['results_section_eyebrow'] ?? ''); ?></span>
                <h2><?= esc($site['results_section_title'] ?? ''); ?></h2>
                <p><?= esc($site['results_section_description'] ?? ''); ?></p>
            </div>

            <div class="results-grid">
                <?php foreach ($resultItems as $item): ?>
                    <article class="result-card reveal">
                        <strong><?= esc($item['title']); ?></strong>
                        <p><?= esc($item['description']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section contact-section" id="contact">
        <div class="container contact-grid">
            <div class="contact-copy reveal">
                <span class="eyebrow"><?= esc(t('request_project_now')); ?></span>
                <h2><?= esc(t('contact_title')); ?></h2>
                <p><?= esc(t('contact_text')); ?></p>

                <div class="contact-points">
                    <div>
                        <strong><?= esc(t('label_email')); ?></strong>
                        <a href="mailto:<?= esc($site['contact_email']); ?>"><?= esc($site['contact_email']); ?></a>
                    </div>
                    <div>
                        <strong><?= esc(t('label_phone')); ?></strong>
                        <a href="tel:<?= esc(preg_replace('/\s+/', '', $site['contact_phone'])); ?>"><?= esc($site['contact_phone']); ?></a>
                    </div>
                    <div>
                        <strong><?= esc(t('label_location')); ?></strong>
                        <span><?= esc($site['location']); ?></span>
                    </div>
                </div>
            </div>

            <div class="contact-card reveal">
                <form class="lead-form" method="post" action="<?= esc(url('submit-lead')); ?>">
                    <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()); ?>">
                    <input type="hidden" name="project_id" value="">
                    <input type="hidden" name="page_url" value="">
                    <input type="hidden" name="return_to" value="<?= esc(current_path() . '#contact'); ?>">
                    <input type="text" name="website" class="hp-field" autocomplete="off" tabindex="-1">

                    <div class="form-grid">
                        <label>
                            <span><?= esc(t('form_name')); ?></span>
                            <input type="text" name="name" required placeholder="<?= esc(t('form_name_placeholder')); ?>">
                        </label>

                        <label>
                            <span><?= esc(t('form_email')); ?></span>
                            <input type="email" name="email" required placeholder="email@example.com">
                        </label>

                        <label>
                            <span><?= esc(t('form_phone')); ?></span>
                            <input type="text" name="phone" required placeholder="+20 ...">
                        </label>

                        <label>
                            <span><?= esc(t('form_company')); ?></span>
                            <input type="text" name="company" placeholder="<?= esc(t('form_company_placeholder')); ?>">
                        </label>

                        <label>
                            <span><?= esc(t('form_project_type')); ?></span>
                            <select name="project_type">
                                <option value="<?= esc(t('project_type_company')); ?>"><?= esc(t('project_type_company')); ?></option>
                                <option value="<?= esc(t('project_type_portfolio')); ?>"><?= esc(t('project_type_portfolio')); ?></option>
                                <option value="<?= esc(t('project_type_dashboard')); ?>"><?= esc(t('project_type_dashboard')); ?></option>
                                <option value="<?= esc(t('project_type_store')); ?>"><?= esc(t('project_type_store')); ?></option>
                                <option value="<?= esc(t('project_type_custom')); ?>"><?= esc(t('project_type_custom')); ?></option>
                            </select>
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

                        <label class="full-span">
                            <span><?= esc(t('form_request_details')); ?></span>
                            <textarea name="message" rows="5" required placeholder="<?= esc(t('form_request_placeholder')); ?>"></textarea>
                        </label>
                    </div>

                    <button class="btn btn-primary btn-block" type="submit" data-loading-text="<?= esc(t('form_submitting')); ?>"><?= esc(t('form_send')); ?></button>
                </form>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
