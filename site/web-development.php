<?php
$pageTitle = 'Agni Systems PLC - Web Development';
$pageDescription = 'Agni Web Development support for business websites, hosting-ready web presence, domain email, and practical online service setup.';
$currentPage = 'web-development';
$bodyClass = '';
$footerIntro = 'Agni Web Development support helps businesses plan websites, hosting, domains, email, and practical online service setup.';
$footerTagline = 'Website support connected with domain, hosting, and email services.';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
?>

    <main>
      <?php
      $pageKicker = agni_config('company_name_with_period', 'Agni Systems PLC.');
      $pageHeadingBlack = 'Web';
      $pageHeadingBlue = 'Development';
      include __DIR__ . '/partials/page-title.php';
      ?>

      <section class="page-hero">
        <div class="container">
          <span class="breadcrumb-lite"><a href="index.php">Home</a> / Web Development</span>
          <div class="row align-items-center g-5">
            <div class="col-lg-8 reveal" data-animate="fade-left">
              <span class="section-kicker">Website Support</span>
              <h2 class="section-title mb-4">Create a practical online presence for your business</h2>
              <p class="hero-copy mb-4">
                Agni can support businesses that need a website, domain,
                hosting, email, and a clearer way to present services online.
              </p>
              <div class="d-flex flex-wrap gap-3">
                <a class="btn btn-agni btn-lg" href="contact.php#contact-form">Request Website Support</a>
                <a class="btn btn-light-glass btn-lg" href="domain.php">Domain &amp; Hosting</a>
              </div>
            </div>
            <div class="col-lg-4 reveal" data-animate="fade-right" data-animate-delay="2">
              <div class="glass-card p-4">
                <h2 class="h4">Typical needs</h2>
                <ul class="feature-list dark-list">
                  <li>Business website</li>
                  <li>Domain and hosting</li>
                  <li>Company email</li>
                  <li>Content update support</li>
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
              <span class="section-kicker">Base Service Scope</span>
              <h2 class="section-title display-6">A simple website foundation customers can trust</h2>
              <p class="section-lead mb-0">
                This page is intentionally concise. It gives you a clean base to
                refine later with confirmed web development packages, timelines,
                and portfolio examples.
              </p>
            </div>
          </div>
          <div class="row g-4 service-card-grid">
            <div class="col-lg-4 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon"><i class="bi bi-window" aria-hidden="true"></i></span>
                <h3 class="h5">Business Website</h3>
                <p class="mb-0 text-muted-strong">Present your company, services, contact details, and customer actions clearly.</p>
              </article>
            </div>
            <div class="col-lg-4 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon icon-cyan"><i class="bi bi-hdd-network" aria-hidden="true"></i></span>
                <h3 class="h5">Hosting Ready</h3>
                <p class="mb-0 text-muted-strong">Connect the website with domain, hosting, SSL, and company email support.</p>
              </article>
            </div>
            <div class="col-lg-4 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon icon-gold"><i class="bi bi-pencil-square" aria-hidden="true"></i></span>
                <h3 class="h5">Editable Content</h3>
                <p class="mb-0 text-muted-strong">Keep copy, service sections, forms, and page structure easy to update later.</p>
              </article>
            </div>
          </div>
        </div>
      </section>
    </main>

<?php
include __DIR__ . '/partials/support-cta.php';
include __DIR__ . '/partials/footer.php';
?>
