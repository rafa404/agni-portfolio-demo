<?php
$pageTitle = 'Agni Systems PLC - Google Business Email';
$pageDescription = 'Google Business Email and Google Workspace plans through Agni for company-domain email, storage, meetings, and business collaboration.';
$currentPage = '';
$bodyClass = 'email-detail-page google-business-email-page';
$footerIntro = 'Agni supports Google Business Email setup for company-domain mailboxes, user planning, activation, and related internet or hosting needs.';
$footerTagline = 'Professional email setup for teams that use Google Workspace.';

require_once __DIR__ . '/partials/cloud-services-data.php';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
?>

    <main>

      <?php
      $pageKicker = agni_config('company_name_with_period', 'Agni Systems PLC.');
      $pageHeadingBlack = 'Google Business';
      $pageHeadingBlue = 'Email';
      include __DIR__ . '/partials/page-title.php';
      ?>

      <!-- Google Business Email hero: clearer value proposition and cleaner setup summary. -->
      <section class="section-pad bg-white google-email-hero">
        <div class="container">
          <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
              <span class="section-kicker"><?php echo htmlspecialchars($googleBusinessEmailHero['kicker']); ?></span>
              <h2 class="section-title display-5 google-email-hero-title">
                <span class="title-muted"><?php echo htmlspecialchars($googleBusinessEmailHero['title_black']); ?></span>
                <span class="title-accent"><?php echo htmlspecialchars($googleBusinessEmailHero['title_blue']); ?></span>
              </h2>
              <p class="section-lead mb-4">
                <?php echo htmlspecialchars($googleBusinessEmailHero['description']); ?>
              </p>

              <ul class="cloud-hero-points">
                <?php foreach ($googleBusinessEmailHero['points'] as $point): ?>
                  <li><?php echo htmlspecialchars($point); ?></li>
                <?php endforeach; ?>
              </ul>

              <div class="cloud-hero-actions">
                <a class="btn btn-agni" href="<?php echo htmlspecialchars($googleBusinessEmailHero['primary_cta']['href']); ?>">
                  <?php echo htmlspecialchars($googleBusinessEmailHero['primary_cta']['label']); ?>
                </a>
                <a class="btn btn-outline-agni" href="<?php echo htmlspecialchars($googleBusinessEmailHero['secondary_cta']['href']); ?>">
                  <?php echo htmlspecialchars($googleBusinessEmailHero['secondary_cta']['label']); ?>
                </a>
              </div>
            </div>

            <div class="col-lg-6 reveal">
              <div class="google-email-hero-panel">
                <span class="google-email-hero-label"><?php echo htmlspecialchars($googleBusinessEmailHero['info_title']); ?></span>
                <h3>Business teams that want familiar tools and cleaner communication</h3>
                <p><?php echo htmlspecialchars($googleBusinessEmailHero['info_text']); ?></p>
                <ul class="google-email-hero-list">
                  <li>Company-domain Gmail with trusted usability</li>
                  <li>Meetings, chat, files, and collaboration in one workspace</li>
                  <li>Flexible plans for growing teams and departments</li>
                </ul>
                <a class="btn btn-agni" href="#google-business-email-packages">View Packages</a>
              </div>
            </div>
          </div>
        </div>
      </section>


      <section class="section-pad bg-soft google-email-story-section">
        <div class="container">
          <div class="row justify-content-center text-center mb-5">
            <div class="col-xl-8 reveal">
              <span class="section-kicker">Workspace In Action</span>
              <h2 class="section-title display-6">
                <span class="title-muted">How Google Business Mail supports</span>
                <span class="title-accent">faster communication and teamwork</span>
              </h2>
              <p class="section-lead mx-auto mb-0">
                These examples show why many organizations choose Google Workspace for communication, collaboration, and day-to-day coordination.
              </p>
            </div>
          </div>

          <div class="google-story-stack">
            <?php foreach ($googleBusinessEmailStories as $storyIndex => $story): ?>
              <?php $isReversed = $storyIndex % 2 === 1; ?>
              <article class="google-story-row reveal" id="<?php echo htmlspecialchars($story['id']); ?>">
                <div class="row align-items-center g-4">
                  <div class="col-lg-6 <?php echo $isReversed ? 'order-lg-2' : ''; ?>">
                    <div class="google-story-copy">
                      <span class="google-story-eyebrow"><?php echo htmlspecialchars($story['eyebrow']); ?></span>
                      <h3><?php echo htmlspecialchars($story['title']); ?></h3>
                      <p><?php echo htmlspecialchars($story['description']); ?></p>
                      <ul class="google-story-benefits">
                        <?php foreach ($story['bullets'] as $bullet): ?>
                          <li><?php echo htmlspecialchars($bullet); ?></li>
                        <?php endforeach; ?>
                      </ul>
                      <?php if (!empty($story['cta_label'])): ?>
                        <a class="btn btn-agni" href="<?php echo htmlspecialchars($story['cta_href']); ?>">
                          <?php echo htmlspecialchars($story['cta_label']); ?>
                        </a>
                      <?php endif; ?>
                    </div>
                  </div>

                  <div class="col-lg-6 <?php echo $isReversed ? 'order-lg-1' : ''; ?>">
                    <div class="google-story-media-shell">
                      <img
                        class="google-story-media"
                        src="<?php echo htmlspecialchars($story['media_src']); ?>"
                        alt="<?php echo htmlspecialchars($story['media_alt']); ?>"
                        loading="lazy"
                        decoding="async"
                      />
                    </div>
                  </div>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- Google Business Email packages: kept as clear plan comparison cards. -->
      <section class="section-pad bg-white email-detail-packages" id="google-business-email-packages">
        <div class="container">
          <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8 reveal">
              <span class="section-kicker">Package Information</span>
              <h2 class="section-title display-6">
                <span class="title-muted">Google Business Mail</span>
                <span class="title-accent">Packages</span>
              </h2>
              <p class="section-lead mx-auto mb-0">
                Choose the package that matches your users, meetings, storage, and business communication priorities.
              </p>
            </div>
          </div>
          <div class="row g-4 email-pricing-row">
            <?php foreach ($googleBusinessMailPackages as $package): ?>
              <?php
              $badgeLabel = $package['plan'];
              $badgeLabel = str_replace('Business Plus', 'Business<br />Plus', $badgeLabel);
              $badgeLabel = str_replace('@agni.com Individual', '@agni.com<br />Individual', $badgeLabel);
              ?>
              <div class="col-xl-3 col-md-6 reveal">
                <article class="email-price-card">
                  <div class="email-price-top">
                    <span class="email-plan-badge"><?php echo $badgeLabel; ?></span>
                  </div>
                  <div class="email-price-body">
                    <p class="email-price">
                      <strong><?php echo htmlspecialchars($package['price_display']); ?></strong>
                      <span>/ <?php echo htmlspecialchars(strtolower(str_replace('Per user / ', '', $package['billing_basis']))); ?></span>
                    </p>
                    <p class="email-price-user"><?php echo htmlspecialchars(strtok($package['billing_basis'], '/')); ?></p>
                    <ul class="email-price-features">
                      <?php foreach ($package['features'] as $feature): ?>
                        <li><?php echo htmlspecialchars($feature); ?></li>
                      <?php endforeach; ?>
                    </ul>
                    <a class="btn btn-email-package" href="<?php echo htmlspecialchars($package['cta_href']); ?>">
                      <?php echo htmlspecialchars($package['cta_label']); ?>
                    </a>
                  </div>
                </article>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
    </main>

<?php
include __DIR__ . '/partials/support-cta.php';
include __DIR__ . '/partials/footer.php';
?>
