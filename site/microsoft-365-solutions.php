<?php
$pageTitle = 'Agni Systems PLC - Microsoft 365 Solutions';
$pageDescription = 'Microsoft 365 Solutions through Agni for business email, Exchange Online, cloud apps, storage, and team productivity.';
$currentPage = '';
$bodyClass = 'email-detail-page';
$footerIntro = 'Agni supports Microsoft 365 planning for business email, users, domains, mailboxes, cloud apps, and related service needs.';
$footerTagline = 'Microsoft 365 guidance for practical business productivity.';
require_once __DIR__ . '/partials/cloud-services-data.php';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
?>

    <main>

      <?php
      $pageKicker = agni_config('company_name_with_period', 'Agni Systems PLC.');
      $pageHeadingBlack = 'Microsoft 365';
      $pageHeadingBlue = 'Solutions';
      include __DIR__ . '/partials/page-title.php';
      ?>

      <section class="section-pad bg-white email-detail-hero">
        <div class="container">
          <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
              <span class="section-kicker">Cloud Productivity</span>
              <h2 class="section-title display-6">
                <span class="title-muted">Microsoft 365</span>
                <span class="title-accent">for business teams</span>
              </h2>
              <p class="section-lead">
                Bring business email, Outlook, cloud storage, and Microsoft
                productivity tools into a familiar workplace setup.
              </p>
              <div class="email-detail-info-panel">
                <h3 class="h5">What this page is for</h3>
                <p class="text-muted-strong mb-0">
                  Prepare your domain, user count, mailbox needs, and app
                  requirements. Agni can help you choose the right license path.
                </p>
              </div>
              <ul class="feature-list">
                <li>Business email and mailbox planning</li>
                <li>Cloud app and storage options</li>
                <li>User setup guidance through Agni support</li>
              </ul>
              <a class="btn btn-agni mt-4" href="contact.php#contact-form"
                >Request Microsoft 365 Info</a
              >
            </div>
            <div class="col-lg-6 reveal">
              <div class="email-detail-image-placeholder">
                <i class="bi bi-image" aria-hidden="true"></i>
                <strong>Microsoft 365 setup</strong>
                <span>Business email, cloud storage, apps, and user planning</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section-pad bg-soft email-detail-packages">
        <div class="container">
          <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8 reveal">
              <span class="section-kicker">Package Information</span>
              <h2 class="section-title display-6">
                <span class="title-muted">Microsoft 365</span>
                <span class="title-accent">Licenses and Services</span>
              </h2>
              <p class="section-lead mx-auto mb-0">
                Compare monthly options for mailbox size, storage, apps, and
                user requirements.
              </p>
            </div>
          </div>
          <div class="row g-4 justify-content-center email-pricing-row">
            <?php foreach ($microsoft365Packages as $package): ?>
              <?php
              $badgeLabel = $package['plan'];
              $badgeLabel = str_replace('Exchange Online Kiosk', 'Exchange<br />Online Kiosk', $badgeLabel);
              $badgeLabel = str_replace('Microsoft 365 Business Basic', 'Microsoft 365<br />Business Basic', $badgeLabel);
              $badgeLabel = str_replace('Microsoft 365 Business Standard', 'Microsoft 365<br />Business<br />Standard', $badgeLabel);
              ?>
              <div class="col-lg-4 col-md-6 reveal">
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
