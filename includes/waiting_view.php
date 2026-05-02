<main>
    <section class="section waiting-shell">
        <div class="container waiting-grid">
            <div class="waiting-copy reveal reveal-1">
                <span class="eyebrow"><?= esc($site['waiting_page_badge'] ?? t('waiting_badge_fallback')); ?></span>
                <h1 class="waiting-title"><?= esc($site['waiting_page_title'] ?? ''); ?></h1>
                <p class="waiting-text"><?= esc($site['waiting_page_description'] ?? ''); ?></p>

                <div class="hero-highlight-row waiting-tags">
                    <?php foreach (array_slice($waitingFeatureItems, 0, 4) as $feature): ?>
                        <span><?= esc($feature); ?></span>
                    <?php endforeach; ?>
                </div>

                <div class="hero-actions">
                    <?php if (!empty($site['whatsapp_link'])): ?>
                        <a class="btn btn-primary" href="<?= esc($site['whatsapp_link']); ?>" target="_blank" rel="noopener"><?= esc(t('waiting_whatsapp')); ?></a>
                    <?php endif; ?>
                    <?php if (!empty($site['contact_email'])): ?>
                        <a class="btn btn-ghost" href="mailto:<?= esc($site['contact_email']); ?>"><?= esc(t('waiting_email_now')); ?></a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="waiting-brand-panel reveal reveal-2">
                <div class="waiting-brand-card">
                    <div class="waiting-brand-logo">
                        <?php if ($logo = site_logo()): ?>
                            <img src="<?= esc(url($logo)); ?>" alt="<?= esc($site['site_name']); ?>">
                        <?php else: ?>
                            <span class="hero-logo-fallback"><?= esc(brand_initial()); ?></span>
                        <?php endif; ?>
                    </div>

                    <strong><?= esc($site['site_name']); ?></strong>
                    <p><?= esc($site['site_tagline']); ?></p>
                </div>

                <div class="waiting-programming-card">
                    <span class="eyebrow"><?= esc(t('waiting_software_badge')); ?></span>
                    <h2><?= esc(t('waiting_software_title')); ?></h2>
                    <ul class="waiting-feature-list">
                        <?php foreach ($waitingFeatureItems as $feature): ?>
                            <li><?= esc($feature); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</main>
