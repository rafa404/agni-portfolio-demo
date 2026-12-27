<?php
$pageTitle = 'Agni Systems PLC - Telephony and AgniTalk';
$pageDescription = 'Agni Telephony services include AgniTalk app, IP phone, SIP trunk, E1, IP PBX, hosted PBX, call center, short code, and toll free solutions.';
$currentPage = 'telephony';
$bodyClass = '';
$footerIntro = 'Agni Telephony supports AgniTalk, IP phone, SIP trunk, E1, IP PBX, hosted PBX, call center, short code, and toll free communication needs.';
$footerTagline = 'Voice communication services for individuals and organizations.';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';

$phoneHref = agni_config('phone_href');
$phoneReadable = agni_config('phone_readable');
?>

    <main>

      <?php
      $pageKicker = agni_config('company_name_with_period', 'Agni Systems PLC.');
      $pageHeadingBlack = 'Telephony';
      $pageHeadingBlue = 'Service';
      include __DIR__ . '/partials/page-title.php';
      ?>

      <section class="page-hero">
        <div class="container">
          <span class="breadcrumb-lite"><a href="index.php">Home</a> / Telephony</span>
          <div class="row align-items-center g-5">
            <div class="col-lg-7 reveal" data-animate="fade-left">
              <span class="section-kicker">AgniTalk &amp; IP Voice</span>
              <h2 class="section-title mb-4">Modern voice services for people and businesses</h2>
              <p class="hero-copy mb-4">
                Agni Telephony brings AgniTalk app communication, IP phone
                service, SIP trunk, E1, IP PBX, hosted PBX, and call center
                options into one practical voice portfolio.
              </p>
              <div class="d-flex flex-wrap gap-3">
                <a class="btn btn-agni btn-lg" href="contact.php#contact-form">Request Telephony Support</a>
                <a class="btn btn-light-glass btn-lg" href="<?= agni_escape($phoneHref); ?>">Call <?= agni_escape($phoneReadable); ?></a>
              </div>
            </div>
            <div class="col-lg-5 reveal" data-animate="fade-right" data-animate-delay="2">
              <div class="image-panel d-flex align-items-center justify-content-center p-4">
                <img
                  src="assets/images/services/Mobile-img(agni-talk).png"
                  alt="AgniTalk mobile app"
                  class="img-fluid"
                  width="728"
                  height="809"
                  fetchpriority="high"
                  style="max-height: 420px; object-fit: contain"
                />
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section-pad bg-white">
        <div class="container">
          <div class="row mb-5">
            <div class="col-lg-8 reveal">
              <span class="section-kicker">Core Services</span>
              <h2 class="section-title display-6">Choose the right voice setup</h2>
              <p class="section-lead mb-0">
                Whether you need an app-based calling experience or a business
                telephony backbone, Agni can support the right voice path.
              </p>
            </div>
          </div>
          <div class="row g-4 service-card-grid">
            <div class="col-lg-4 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon"><i class="bi bi-phone" aria-hidden="true"></i></span>
                <h3 class="h5">AgniTalk App</h3>
                <p class="mb-0 text-muted-strong">Voice, video, chat, file sharing, low data usage, and secure app-based communication.</p>
              </article>
            </div>
            <div class="col-lg-4 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon icon-cyan"><i class="bi bi-telephone-forward" aria-hidden="true"></i></span>
                <h3 class="h5">IP Phone Service</h3>
                <p class="mb-0 text-muted-strong">Business-class calling with voicemail, call divert, audio conference, IVR, and phonebook options.</p>
              </article>
            </div>
            <div class="col-lg-4 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon icon-gold"><i class="bi bi-pc-display-horizontal" aria-hidden="true"></i></span>
                <h3 class="h5">IP PBX</h3>
                <p class="mb-0 text-muted-strong">Connect multiple offices and extensions through a managed IP PBX or hosted PBX model.</p>
              </article>
            </div>
            <div class="col-lg-4 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon"><i class="bi bi-diagram-2" aria-hidden="true"></i></span>
                <h3 class="h5">SIP Trunk / E1</h3>
                <p class="mb-0 text-muted-strong">Connect a PBX to public networks for national and international calling.</p>
              </article>
            </div>
            <div class="col-lg-4 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon icon-cyan"><i class="bi bi-headset" aria-hidden="true"></i></span>
                <h3 class="h5">Call Center</h3>
                <p class="mb-0 text-muted-strong">Support inbound, outbound, campaign, agent, reporting, and recording requirements.</p>
              </article>
            </div>
            <div class="col-lg-4 col-md-6 reveal">
              <article class="solution-card">
                <span class="solution-icon icon-gold"><i class="bi bi-123" aria-hidden="true"></i></span>
                <h3 class="h5">Short Code &amp; Toll Free</h3>
                <p class="mb-0 text-muted-strong">Routing support for short code and toll free communication services.</p>
              </article>
            </div>
          </div>
        </div>
      </section>

      <section class="section-pad bg-soft">
        <div class="container">
          <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
              <span class="section-kicker">Business Value</span>
              <h2 class="section-title display-6">Keep communication simple, clear, and scalable</h2>
              <p class="section-lead">
                Start with the way your team communicates: mobile users, office
                extensions, customer support calls, call recording, IVR,
                conference needs, or branch-to-branch calling.
              </p>
            </div>
            <div class="col-lg-6 reveal">
              <div class="soft-card">
                <ul class="feature-list mb-0">
                  <li>Useful for offices, support teams, and multi-location organizations</li>
                  <li>Supports app-based and PBX-based communication paths</li>
                  <li>Can be paired with corporate internet and data connectivity</li>
                  <li>Editable base content ready for service-specific pricing or forms later</li>
                </ul>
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
