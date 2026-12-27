<?php
$pageTitle = 'Agni Systems PLC - Domain and Hosting';
$pageDescription = 'Agni Domain and Hosting services support domain registration, shared hosting, SSL, DNS, email, and website hosting requirements.';
$currentPage = 'domain';
$bodyClass = '';
$footerIntro = 'Agni Domain and Hosting services support domain registration, shared hosting, SSL, DNS, email, and website hosting requirements.';
$footerTagline = 'A practical online foundation for businesses and organizations.';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
?>

    <main>

      <?php
      $pageKicker = agni_config('company_name_with_period', 'Agni Systems PLC.');
      $pageHeadingBlack = 'Domain';
      $pageHeadingBlue = 'Hosting';
      include __DIR__ . '/partials/page-title.php';
      ?>

      <section class="page-hero">
        <div class="container">
          <span class="breadcrumb-lite"><a href="index.php">Home</a> / Domain and Hosting</span>
          <div class="row align-items-center g-5">
            <div class="col-lg-8 reveal" data-animate="fade-left">
              <span class="section-kicker">Domain, Hosting &amp; Email</span>
              <h2 class="section-title mb-4">Build a reliable online home for your business</h2>
              <p class="hero-copy mb-4">
                Register a domain, host your website, manage business email,
                add SSL, and keep essential web services under one support path.
              </p>
              <div class="d-flex flex-wrap gap-3">
                <a class="btn btn-agni btn-lg" href="contact.php#contact-form">Request Hosting Support</a>
                <a class="btn btn-light-glass btn-lg" href="cloud-services.php">Email Solutions</a>
              </div>
            </div>
            <div class="col-lg-4 reveal" data-animate="fade-right" data-animate-delay="2">
              <div class="glass-card p-4">
                <h2 class="h4">Start with</h2>
                <ul class="feature-list dark-list">
                  <li>Domain name</li>
                  <li>Website hosting</li>
                  <li>Business email</li>
                  <li>SSL and DNS support</li>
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
              <span class="section-kicker">Service Areas</span>
              <h2 class="section-title display-6">Everything a business website needs to get online</h2>
              <p class="section-lead mb-0">
                Keep the foundation simple: choose a domain, select hosting,
                connect email, secure the site, and prepare room for future
                growth.
              </p>
            </div>
          </div>
          <div class="row g-4 service-card-grid">
            <div class="col-lg-3 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon"><i class="bi bi-globe" aria-hidden="true"></i></span>
                <h3 class="h5">Domain Registration</h3>
                <p class="mb-0 text-muted-strong">Register and manage the web address customers use to find you.</p>
              </article>
            </div>
            <div class="col-lg-3 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon icon-cyan"><i class="bi bi-server" aria-hidden="true"></i></span>
                <h3 class="h5">Shared Hosting</h3>
                <p class="mb-0 text-muted-strong">Host business websites with practical storage, bandwidth, and database options.</p>
              </article>
            </div>
            <div class="col-lg-3 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon icon-gold"><i class="bi bi-envelope-at" aria-hidden="true"></i></span>
                <h3 class="h5">Business Email</h3>
                <p class="mb-0 text-muted-strong">Use a company-domain email address for a more professional customer experience.</p>
              </article>
            </div>
            <div class="col-lg-3 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon"><i class="bi bi-lock" aria-hidden="true"></i></span>
                <h3 class="h5">SSL &amp; DNS</h3>
                <p class="mb-0 text-muted-strong">Secure the site and route web, email, and service records correctly.</p>
              </article>
            </div>
          </div>
        </div>
      </section>

      <section class="section-pad bg-soft">
        <div class="container">
          <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
              <span class="section-kicker">Good Fit</span>
              <h2 class="section-title display-6">For small businesses, organizations, and growing websites</h2>
              <p class="section-lead">
                Shared hosting is a practical starting point for websites that
                do not need a dedicated server yet. Businesses with heavier
                traffic or application needs can move toward VPS.
              </p>
            </div>
            <div class="col-lg-6 reveal">
              <div class="soft-card">
                <ul class="feature-list mb-0">
                  <li>Company portfolio and service websites</li>
                  <li>Domain-associated email addresses</li>
                  <li>SSL for safer browsing and better trust</li>
                  <li>Upgrade path to VPS when resources need to grow</li>
                </ul>
                <a class="btn btn-agni mt-4" href="contact.php#contact-form">Discuss Domain &amp; Hosting</a>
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
