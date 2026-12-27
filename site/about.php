<?php
$pageTitle = 'Agni Systems PLC - About Agni';
$pageDescription = 'Learn about Agni Systems PLC, a Bangladesh connectivity provider offering internet, data, cloud, VPS, email, hosting, and telephony services.';
$currentPage = 'about';
$bodyClass = '';
$footerIntro = 'Agni Systems PLC provides internet, data connectivity, cloud, VPS, email, hosting, and telephony services for homes and organizations.';
$footerTagline = 'Connectivity services built around reliability, clarity, and support.';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
?>

    <main>

      <?php
      $pageKicker = agni_config('company_name_with_period', 'Agni Systems PLC.');
      $pageHeadingBlack = 'About';
      $pageHeadingBlue = 'Agni';
      include __DIR__ . '/partials/page-title.php';
      ?>

      <section class="page-hero">
        <div class="container">
          <span class="breadcrumb-lite"><a href="index.php">Home</a> / About Agni</span>
          <div class="row align-items-center g-5">
            <div class="col-lg-8 reveal" data-animate="fade-left">
              <span class="section-kicker">Company Overview</span>
              <h2 class="section-title mb-4">Connectivity services for homes, teams, and organizations</h2>
              <p class="hero-copy mb-4">
                Agni Systems PLC has served Bangladesh since 1995 with internet,
                data, cloud, hosting, email, and voice communication services.
              </p>
              <div class="d-flex flex-wrap gap-3">
                <a class="btn btn-agni btn-lg" href="corporate-internet.php">Business Services</a>
                <a class="btn btn-light-glass btn-lg" href="contact.php#contact-form">Contact Agni</a>
              </div>
            </div>
            <div class="col-lg-4 reveal" data-animate="fade-right" data-animate-delay="2">
              <div class="glass-card p-4">
                <h2 class="h4">At a glance</h2>
                <ul class="feature-list dark-list">
                  <li>Established in 1995</li>
                  <li>Publicly listed company</li>
                  <li>Home, business, and enterprise services</li>
                  <li>Head office in Gulshan, Dhaka</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section-pad bg-white">
        <div class="container">
          <div class="row mb-5">
            <div class="col-lg-8 reveal">
              <span class="section-kicker">What Agni Provides</span>
              <h2 class="section-title display-6">Core services, clearly organized</h2>
              <p class="section-lead mb-0">
                Agni keeps essential connectivity and digital services in one
                practical portfolio that customers can refine later by need.
              </p>
            </div>
          </div>
          <div class="row g-4 service-card-grid">
            <div class="col-lg-3 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon"><i class="bi bi-wifi" aria-hidden="true"></i></span>
                <h3 class="h5">Home Internet</h3>
                <p class="mb-0 text-muted-strong">Broadband plans for streaming, study, work, and daily use.</p>
              </article>
            </div>
            <div class="col-lg-3 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon icon-cyan"><i class="bi bi-building-check" aria-hidden="true"></i></span>
                <h3 class="h5">Corporate Internet</h3>
                <p class="mb-0 text-muted-strong">Dedicated connectivity for offices, teams, and business systems.</p>
              </article>
            </div>
            <div class="col-lg-3 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon icon-gold"><i class="bi bi-diagram-3" aria-hidden="true"></i></span>
                <h3 class="h5">Data Connectivity</h3>
                <p class="mb-0 text-muted-strong">Private links for branches, data centers, and cloud applications.</p>
              </article>
            </div>
            <div class="col-lg-3 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon"><i class="bi bi-cloud-check" aria-hidden="true"></i></span>
                <h3 class="h5">Cloud &amp; Hosting</h3>
                <p class="mb-0 text-muted-strong">VPS, email, domain, hosting, and website support services.</p>
              </article>
            </div>
          </div>
        </div>
      </section>

      <section class="section-pad bg-soft">
        <div class="container">
          <div class="row align-items-center g-5">
            <div class="col-lg-5 reveal">
              <span class="section-kicker">Service Approach</span>
              <h2 class="section-title display-6">Simple service paths, practical support</h2>
              <p class="section-lead">
                The page stays concise so it is easy to edit later with approved
                company milestones, certifications, leadership notes, or service
                coverage details.
              </p>
            </div>
            <div class="col-lg-7 reveal">
              <div class="soft-card">
                <div class="row g-4">
                  <div class="col-md-4">
                    <h3 class="h5">Reliable access</h3>
                    <p class="mb-0 text-muted-strong">Home broadband, corporate internet, and private data links.</p>
                  </div>
                  <div class="col-md-4">
                    <h3 class="h5">Business tools</h3>
                    <p class="mb-0 text-muted-strong">Email, cloud, VPS, domain, hosting, and web support.</p>
                  </div>
                  <div class="col-md-4">
                    <h3 class="h5">Support focus</h3>
                    <p class="mb-0 text-muted-strong">Clear contact paths for billing, service, and technical requests.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>

<?php
include __DIR__ . '/partials/support-cta.php';
include __DIR__ . '/partials/footer.php';
?>
