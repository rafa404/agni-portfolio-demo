<?php
$pageTitle = 'Agni Systems PLC - Data Connectivity';
$pageDescription = 'Agni Data Connectivity supports private WAN, MPLS IP VPN, VPLS, Optical VPN, branch connectivity, data center links, and cloud application access.';
$currentPage = 'data-connectivity';
$bodyClass = '';
$footerIntro = 'Agni Data Connectivity helps organizations connect offices, data centers, cloud applications, and business systems through private network services.';
$footerTagline = 'Private connectivity for offices, branches, and enterprise workloads.';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
?>

    <main>

      <?php
      $pageKicker = agni_config('company_name_with_period', 'Agni Systems PLC.');
      $pageHeadingBlack = 'Data';
      $pageHeadingBlue = 'Connectivity';
      include __DIR__ . '/partials/page-title.php';
      ?>

      <section class="page-hero">
        <div class="container">
          <span class="breadcrumb-lite"><a href="index.php">Home</a> / Data Connectivity</span>
          <div class="row align-items-center g-5">
            <div class="col-lg-8 reveal" data-animate="fade-left">
              <span class="section-kicker">Private WAN Services</span>
              <h2 class="section-title mb-4">Connect offices, systems, and cloud workloads securely</h2>
              <p class="hero-copy mb-4">
                Agni data connectivity is built for organizations that need
                private links between branches, head offices, data centers,
                cloud platforms, storage, and critical business applications.
              </p>
              <div class="d-flex flex-wrap gap-3">
                <a class="btn btn-agni btn-lg" href="contact.php#contact-form">Request Network Review</a>
                <a class="btn btn-light-glass btn-lg" href="corporate-internet.php">Corporate Internet</a>
              </div>
            </div>
            <div class="col-lg-4 reveal" data-animate="fade-right" data-animate-delay="2">
              <div class="glass-card p-4">
                <h2 class="h4">Use cases</h2>
                <ul class="feature-list dark-list">
                  <li>Branch office connectivity</li>
                  <li>Data center access</li>
                  <li>Cloud application links</li>
                  <li>Industrial and security networks</li>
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
              <span class="section-kicker">Connectivity Options</span>
              <h2 class="section-title display-6">Choose the right private network model</h2>
              <p class="section-lead mb-0">
                Start with the business requirement: routing, Layer-2 extension,
                optical transport, bandwidth, site count, uptime target, and
                last-mile feasibility.
              </p>
            </div>
          </div>
          <div class="row g-4 service-card-grid">
            <div class="col-lg-3 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon"><i class="bi bi-diagram-3" aria-hidden="true"></i></span>
                <h3 class="h5">MPLS IP VPN</h3>
                <p class="mb-0 text-muted-strong">Layer-3 private routing for multi-site business networks.</p>
              </article>
            </div>
            <div class="col-lg-3 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon icon-cyan"><i class="bi bi-hdd-network" aria-hidden="true"></i></span>
                <h3 class="h5">VPLS</h3>
                <p class="mb-0 text-muted-strong">Layer-2 connectivity for offices and systems that need shared network behavior.</p>
              </article>
            </div>
            <div class="col-lg-3 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon icon-gold"><i class="bi bi-bezier2" aria-hidden="true"></i></span>
                <h3 class="h5">Optical VPN</h3>
                <p class="mb-0 text-muted-strong">High-capacity optical connectivity for demanding enterprise requirements.</p>
              </article>
            </div>
            <div class="col-lg-3 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon"><i class="bi bi-broadcast-pin" aria-hidden="true"></i></span>
                <h3 class="h5">Last Mile</h3>
                <p class="mb-0 text-muted-strong">Fiber or radio access planning based on location and service feasibility.</p>
              </article>
            </div>
          </div>
        </div>
      </section>

      <section class="section-pad bg-soft">
        <div class="container">
          <div class="row g-5 align-items-start">
            <div class="col-lg-5 reveal">
              <span class="section-kicker">Plan Your Link</span>
              <h2 class="section-title display-6">Share your network requirement</h2>
              <p class="section-lead">
                A useful request should include locations, bandwidth target,
                application type, redundancy needs, and expected activation
                timeline.
              </p>
            </div>
            <div class="col-lg-7 reveal">
              <div class="soft-card">
                <ul class="feature-list mb-0">
                  <li>Office and branch addresses</li>
                  <li>Data center, cloud, or application destination</li>
                  <li>Required bandwidth and uptime expectation</li>
                  <li>Static routing, VLAN, or IP plan if already defined</li>
                  <li>Primary and backup link requirements</li>
                </ul>
                <a class="btn btn-agni mt-4" href="contact.php#contact-form">Request Data Connectivity</a>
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
