<?php
$pageTitle = 'Agni Systems PLC - Cloud Services';
$pageDescription = 'Agni Cloud Services include Google Workspace, Microsoft 365, business mail, BD email, and Barracuda email filtering for modern business communication.';
$currentPage = 'cloud-services';
$bodyClass = 'cloud-services-page';
$footerIntro = 'Agni Cloud Services bring business email, collaboration, hosted mail, and inbox protection into one clear service path for modern organizations.';
$footerTagline = 'Secure communication and cloud services for growing teams.';

require_once __DIR__ . '/partials/cloud-services-data.php';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
?>

    <main>

      <?php
      $pageKicker = agni_config('company_name_with_period', 'Agni Systems PLC.');
      $pageHeadingBlack = 'Cloud';
      $pageHeadingBlue = 'Services';
      include __DIR__ . '/partials/page-title.php';
      ?>

      <!-- Cloud Services hero: premium intro with shared PNG overview visual. -->
      <section class="section-pad bg-white cloud-services-hero">
        <div class="container">
          <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
              <span class="section-kicker"><?php echo htmlspecialchars($cloudServicesHero['kicker']); ?></span>
              <h2 class="section-title display-5 cloud-hero-title">
                <span class="title-muted"><?php echo htmlspecialchars($cloudServicesHero['title_black']); ?></span>
                <span class="title-accent"><?php echo htmlspecialchars($cloudServicesHero['title_blue']); ?></span>
              </h2>
              <p class="section-lead mb-4">
                <?php echo htmlspecialchars($cloudServicesHero['description']); ?>
              </p>

              <ul class="cloud-hero-points">
                <?php foreach ($cloudServicesHero['points'] as $point): ?>
                  <li><?php echo htmlspecialchars($point); ?></li>
                <?php endforeach; ?>
              </ul>

              <div class="cloud-hero-actions">
                <a class="btn btn-agni" href="<?php echo htmlspecialchars($cloudServicesHero['primary_cta']['href']); ?>">
                  <?php echo htmlspecialchars($cloudServicesHero['primary_cta']['label']); ?>
                </a>
                <a class="btn btn-outline-agni" href="<?php echo htmlspecialchars($cloudServicesHero['secondary_cta']['href']); ?>">
                  <?php echo htmlspecialchars($cloudServicesHero['secondary_cta']['label']); ?>
                </a>
                <a class="cloud-inline-link" href="<?php echo htmlspecialchars($cloudServicesHero['support_cta']['href']); ?>">
                  <?php echo htmlspecialchars($cloudServicesHero['support_cta']['label']); ?>
                </a>
              </div>
            </div>

            <div class="col-lg-6 reveal">
              <div class="cloud-overview-stage">
                <div class="cloud-overview-badge">Cloud admin and migration overview</div>
                <img
                  class="cloud-overview-image"
                  src="<?php echo htmlspecialchars($cloudServicesHero['visual_src']); ?>"
                  alt="<?php echo htmlspecialchars($cloudServicesHero['visual_alt']); ?>"
                  width="1800"
                  height="1335"
                  fetchpriority="high"
                />
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Cloud overview: short explanation and clean capability cards. -->
      <section class="section-pad bg-soft cloud-services-intro">
        <div class="container">
          <div class="cloud-intro-shell">
            <div class="cloud-intro-head reveal">
              <div>
                <span class="section-kicker">Business Communication Essentials</span>
                <h2 class="section-title display-6">
                  <span class="title-muted">Everything your team needs for</span>
                  <span class="title-accent">business email and secure collaboration</span>
                </h2>
              </div>
              <p class="section-lead mb-0">
                Agni helps organizations choose the right platform, launch mailboxes with confidence, and support communication workflows that stay practical as the business grows.
              </p>
            </div>

            <div class="row g-4">
              <?php foreach ($cloudServicesIntroCards as $introCard): ?>
                <div class="col-lg-3 col-sm-6 reveal">
                  <article class="cloud-intro-card">
                    <span class="cloud-intro-icon">
                      <i class="bi <?php echo htmlspecialchars($introCard['icon']); ?>" aria-hidden="true"></i>
                    </span>
                    <h3><?php echo htmlspecialchars($introCard['title']); ?></h3>
                    <p class="mb-0"><?php echo htmlspecialchars($introCard['text']); ?></p>
                  </article>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </section>

      <!-- Service presentation: focused cloud and email categories in cleaner business-friendly cards. -->
      <section class="section-pad bg-white cloud-services-grid-section">
        <div class="container">
          <div class="row justify-content-center text-center mb-5">
            <div class="col-xl-8 reveal">
              <span class="section-kicker">Featured Services</span>
              <h2 class="section-title display-6">
                <span class="title-muted">Choose the service that fits your</span>
                <span class="title-accent">users, workflow, and security needs</span>
              </h2>
              <p class="section-lead mx-auto mb-0">
                From global collaboration suites to local hosted email and filtering support, these are the core cloud services Agni can help you plan and launch.
              </p>
            </div>
          </div>

          <div class="row g-4">
            <?php foreach ($cloudServiceBlocks as $blockIndex => $serviceBlock): ?>
              <?php $columnClass = $blockIndex < 3 ? 'col-xl-4 col-md-6' : 'col-lg-6'; ?>
              <div class="<?php echo $columnClass; ?> reveal">
                <article class="cloud-service-grid-card" id="<?php echo htmlspecialchars($serviceBlock['id']); ?>">
                  <div class="cloud-service-grid-top">
                    <span class="cloud-service-grid-icon">
                      <i class="bi <?php echo htmlspecialchars($serviceBlock['icon']); ?>" aria-hidden="true"></i>
                    </span>
                    <span class="cloud-solution-kicker"><?php echo htmlspecialchars($serviceBlock['kicker']); ?></span>
                    <h3><?php echo htmlspecialchars($serviceBlock['title']); ?></h3>
                    <p><?php echo htmlspecialchars($serviceBlock['description']); ?></p>
                  </div>

                  <ul class="cloud-service-grid-benefits">
                    <?php foreach ($serviceBlock['bullets'] as $benefit): ?>
                      <li><?php echo htmlspecialchars($benefit); ?></li>
                    <?php endforeach; ?>
                  </ul>

                  <div class="cloud-service-grid-callout">
                    <strong><?php echo htmlspecialchars($serviceBlock['panel_title']); ?></strong>
                    <p><?php echo htmlspecialchars($serviceBlock['panel_text']); ?></p>
                  </div>

                  <a class="btn btn-agni mt-auto" href="<?php echo htmlspecialchars($serviceBlock['cta_href']); ?>">
                    <?php echo htmlspecialchars($serviceBlock['cta_label']); ?>
                  </a>
                </article>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- Pricing section: grouped cloud plans in a cleaner compare flow. -->
      <section class="section-pad bg-soft cloud-pricing-section">
        <div class="container">
          <div class="cloud-pricing-shell">
            <div class="cloud-pricing-head reveal">
              <div>
                <span class="section-kicker">Package Snapshot</span>
                <h2 class="section-title display-6">Published plans for fast comparison</h2>
                <p class="section-lead mb-0">
                  Use these plan references to shortlist the right fit, then talk to Agni for user planning, migration scope, and deployment support.
                </p>
              </div>
              <span class="vat-badge cloud-pricing-note"><?php echo htmlspecialchars($cloudServicesPricingNote); ?></span>
            </div>

            <?php foreach ($cloudServicesPricingGroups as $pricingGroup): ?>
              <section class="cloud-pricing-group reveal" id="<?php echo htmlspecialchars($pricingGroup['id']); ?>">
                <div class="cloud-pricing-group-head">
                  <h3 class="h4 mb-1"><?php echo htmlspecialchars($pricingGroup['label']); ?></h3>
                  <p class="mb-0"><?php echo htmlspecialchars($pricingGroup['note']); ?></p>
                </div>

                <div class="cloud-pricing-card-wrap">
                  <?php foreach ($pricingGroup['packages'] as $pricingPackage): ?>
                    <article class="cloud-package-card">
                      <div class="cloud-package-topline">
                        <h3><?php echo htmlspecialchars($pricingPackage['plan']); ?></h3>
                        <span class="cloud-package-badge"><?php echo htmlspecialchars($pricingPackage['suite']); ?></span>
                      </div>

                      <p class="cloud-package-price">
                        <span><?php echo htmlspecialchars($pricingPackage['price_display']); ?></span>
                        <small><?php echo htmlspecialchars($pricingPackage['billing_basis']); ?></small>
                      </p>

                      <ul class="cloud-package-features">
                        <?php foreach ($pricingPackage['features'] as $packageFeature): ?>
                          <li><?php echo htmlspecialchars($packageFeature); ?></li>
                        <?php endforeach; ?>
                      </ul>

                      <a class="btn btn-agni w-100 mt-auto" href="<?php echo htmlspecialchars($pricingPackage['cta_href']); ?>">
                        <?php echo htmlspecialchars($pricingPackage['cta_label']); ?>
                      </a>
                    </article>
                  <?php endforeach; ?>
                </div>
              </section>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- Cloud CTA: focused close with clear next steps. -->
      <section class="section-pad bg-white cloud-bottom-cta-section">
        <div class="container">
          <div class="cloud-bottom-cta reveal">
            <div>
              <span class="section-kicker">Need Guidance?</span>
              <h2 class="section-title display-6 mb-3"><?php echo htmlspecialchars($cloudServicesBottomCta['title']); ?></h2>
              <p class="section-lead mb-0"><?php echo htmlspecialchars($cloudServicesBottomCta['description']); ?></p>
            </div>

            <div class="cloud-bottom-cta-actions">
              <?php foreach ($cloudServicesBottomCta['actions'] as $action): ?>
                <a
                  class="btn <?php echo $action['style'] === 'primary' ? 'btn-agni' : 'btn-outline-agni'; ?>"
                  href="<?php echo htmlspecialchars($action['href']); ?>"
                >
                  <?php echo htmlspecialchars($action['label']); ?>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </section>
    </main>

<?php
include __DIR__ . '/partials/support-cta.php';
include __DIR__ . '/partials/footer.php';
?>
