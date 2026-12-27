<?php
$pageTitle = 'Agni Systems PLC - Home Internet';
$pageDescription = 'Agni Home Internet packages for reliable broadband, streaming, study, work, and everyday family connectivity in available service areas.';
$currentPage = 'home-internet';
$bodyClass = '';
$footerIntro = 'Agni Home Internet offers reliable broadband packages for homes in available service areas, with online billing and installation support.';
$footerTagline = 'Simple home broadband plans backed by Agni support.';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';

$phoneHref = agni_config('phone_href');
$phoneReadable = agni_config('phone_readable');
?>

    <main>

      <?php
      $pageKicker = agni_config('company_name_with_period', 'Agni Systems PLC.');
      $pageHeadingBlack = 'Home';
      $pageHeadingBlue = 'Internet';
      include __DIR__ . '/partials/page-title.php';
      ?>

      <!-- Home Internet hero with editable visual placeholder. -->
      <section class="page-hero home-internet-hero">
        <div class="container">
          <span class="breadcrumb-lite"
            ><a href="index.php">Home</a> / Agni Home Internet</span
          >
          <div class="row align-items-center g-5">
            <div class="col-lg-7">
              <span class="section-kicker">Residential Broadband</span>
              <h2 class="section-title mb-3">Reliable home broadband, made simple</h2>
              <p class="section-lead mb-4">
                Pick a speed for streaming, work calls, online classes, gaming,
                and everyday browsing. Agni will confirm coverage for your exact
                location before installation.
              </p>
              <div class="d-flex flex-wrap align-items-center gap-3">
                <a class="btn btn-agni btn-lg" href="<?= agni_escape($phoneHref); ?>"
                  >Call <?= agni_escape($phoneReadable); ?></a
                >
                <a class="btn btn-outline-agni btn-lg" href="#packages"
                  >Compare Packages</a
                >
              </div>
            </div>
            <div class="col-lg-5">
              <div class="home-hero-visual">
                <div class="home-hero-placeholder">
                  <i class="bi bi-wifi" aria-hidden="true"></i>
                  <span>Home broadband service visual</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Home Internet pricing section: grouped Bangla package cards for fast comparison. -->
      <section class="section-pad bg-white home-plan-section" id="packages">
        <div class="container">
          <?php
          $homePackagesContext = 'home-page';
          include __DIR__ . '/partials/home-packages.php';
          unset($homePackagesContext);
          ?>
        </div>
      </section>
      <!-- Home Internet benefits. -->
      <section class="section-pad bg-white" id="benefits">
        <div class="container">
          <div class="row mb-5">
            <div class="col-lg-8 reveal">
              <span class="section-kicker">Benefits</span>
              <h2 class="section-title display-6">
                Why choose Agni Home Internet
              </h2>
              <p class="section-lead mb-0">
                Choose Agni for clear package options, practical support, and a
                broadband experience built around everyday home use.
              </p>
            </div>
          </div>
          <div class="row g-4 service-card-grid">
            <div class="col-lg-3 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon"
                  ><i class="bi bi-wifi" aria-hidden="true"></i
                ></span>
                <h3 class="h5">Fast daily internet</h3>
                <p class="mb-0 text-muted-strong">
                  Speed options for browsing, streaming, online classes, and
                  work calls.
                </p>
              </article>
            </div>
            <div class="col-lg-3 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon icon-cyan"
                  ><i class="bi bi-sliders" aria-hidden="true"></i
                ></span>
                <h3 class="h5">Clear monthly plans</h3>
                <p class="mb-0 text-muted-strong">
                  Compare speeds and monthly pricing before requesting setup.
                </p>
              </article>
            </div>
            <div class="col-lg-3 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon icon-gold"
                  ><i class="bi bi-badge-4k" aria-hidden="true"></i
                ></span>
                <h3 class="h5">Entertainment ready</h3>
                <p class="mb-0 text-muted-strong">
                  Built for connected homes with phones, laptops, TVs, and smart
                  devices.
                </p>
              </article>
            </div>
            <div class="col-lg-3 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon"
                  ><i class="bi bi-headset" aria-hidden="true"></i
                ></span>
                <h3 class="h5">Support access</h3>
                <p class="mb-0 text-muted-strong">
                  Reach Agni through hotline, phone, email, and the support
                  request form.
                </p>
              </article>
            </div>
          </div>
        </div>
      </section>

      <!-- Terms and conditions. -->
      <section class="section-pad bg-soft home-terms-section" id="terms">
        <div class="container">
          <div class="row mb-5">
            <div class="col-lg-8 reveal">
              <span class="section-kicker">Terms &amp; Conditions</span>
              <h2 class="section-title display-6">
                Simple service terms for home internet
              </h2>
              <p class="section-lead mb-0">
                Keep these key terms visible before registration so customers
                know what to expect.
              </p>
            </div>
          </div>
          <div class="row g-4">
            <div class="col-lg-3 col-md-6 reveal">
              <article class="term-card home-term-card">
                <span class="solution-icon"
                  ><i class="bi bi-file-earmark-check" aria-hidden="true"></i
                ></span>
                <h3 class="h5">Contract period</h3>
                <p class="mb-0 text-muted-strong">Cancel any time</p>
              </article>
            </div>
            <div class="col-lg-3 col-md-6 reveal">
              <article class="term-card home-term-card">
                <span class="solution-icon"
                  ><i class="bi bi-diagram-3" aria-hidden="true"></i
                ></span>
                <h3 class="h5">Bandwidth</h3>
                <p class="mb-0 text-muted-strong">Shared bandwidth 1:8 ratio</p>
              </article>
            </div>
            <div class="col-lg-3 col-md-6 reveal">
              <article class="term-card home-term-card">
                <span class="solution-icon"
                  ><i class="bi bi-tools" aria-hidden="true"></i
                ></span>
                <h3 class="h5">Installation</h3>
                <p class="mb-0 text-muted-strong">
                  3-10 working days from order and payment
                </p>
              </article>
            </div>
            <div class="col-lg-3 col-md-6 reveal">
              <article class="term-card home-term-card">
                <span class="solution-icon"
                  ><i class="bi bi-calendar2-check" aria-hidden="true"></i
                ></span>
                <h3 class="h5">Payment</h3>
                <p class="mb-0 text-muted-strong">
                  Monthly recurring cost prepaid
                </p>
              </article>
            </div>
          </div>
        </div>
      </section>

      <!-- BTRC price list: responsive placeholder until a local PDF is supplied. -->
      <section class="section-pad bg-white" id="btrc-price-list">
        <div class="container">
          <div class="home-btrc-card reveal">
            <div>
              <span class="section-kicker">BTRC Price List</span>
              <h2 class="section-title display-6">
                Sample home internet prices
              </h2>
              <p class="section-lead mb-0">
                The official PDF will be available here once added. Customers
                can also use the visible package cards and contact Agni for
                confirmation.
              </p>
            </div>
            <div class="home-btrc-action">
              <button class="btn btn-agni" type="button" disabled>
                View Price List
              </button>
              <small>PDF will be added when available</small>
            </div>
          </div>
        </div>
      </section>

    </main>

<?php
include __DIR__ . '/partials/support-cta.php';
include __DIR__ . '/partials/footer.php';
?>
