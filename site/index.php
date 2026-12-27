<?php
$pageTitle = 'Agni Systems PLC - Internet Service Provider';
$pageDescription = 'Agni Systems PLC provides home broadband, corporate internet, data connectivity, cloud, VPS, email, hosting, and IP telephony services in Bangladesh.';
$currentPage = 'home';
$bodyClass = 'home-page';
$footerIntro = 'Agni Systems PLC provides internet, data, voice, cloud, VPS, email, hosting, domain, billing, and support services for homes and organizations in Bangladesh.';
$footerTagline = 'Connectivity, communication, and hosting services under one trusted Agni brand.';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
?>

    <main>

      <!-- Homepage Hero Slider Start: shared slide markup lives in partials/hero-slider.php. -->
      <?php include __DIR__ . '/partials/hero-slider.php'; ?>
      <!-- Homepage Hero Slider End -->

      <!-- Homepage Intro Start: short opening copy and primary CTAs. -->
      <section class="hero-section text-center">
        <div class="container hero-content">
          <div class="hero-centered mx-auto">
            <h2
              class="hero-title mb-4"
              data-animate="fade-up"
              data-animate-delay="1"
            >
              <span class="title-muted">Agni</span>
              <span class="title-accent">Systems PLC.</span>
            </h2>

            <p
              class="hero-copy mb-4 mx-auto"
              data-animate="fade-in"
              data-animate-delay="2"
            >
              Internet, data, cloud, and voice services for modern Bangladesh.
            </p>

            <p
              class="section-lead mb-4 mx-auto"
              data-animate="fade-up"
              data-animate-delay="3"
            >
              Agni helps households, offices, and growing organizations stay
              connected with reliable broadband, dedicated business internet,
              private data links, email, hosting, and IP telephony.
            </p>

            <div
              class="d-flex flex-wrap justify-content-center gap-3"
              data-animate="fade-up"
              data-animate-delay="4"
            >
              <a
                class="btn btn-outline-agni hero-cta-button btn-lg"
                href="home-internet.php"
              >
                View Home Plans
              </a>

              <a
                class="btn btn-outline-agni hero-cta-button btn-lg"
                href="corporate-internet.php"
              >
                Business Internet
              </a>

              <a
                class="btn btn-outline-agni hero-cta-button btn-lg"
                href="billing.php"
              >
                Billing demo
              </a>
            </div>
          </div>
        </div>
      </section>
      <!-- Homepage Intro End -->

      <!-- Service Grid Start: edit core service cards in partials/service-grid.php. -->
      <?php include __DIR__ . '/partials/service-grid.php'; ?>
      <!-- Service Grid End -->

      <!-- Explore Possibilities Start: three Lottie cards for Connectivity, Cloud, and Telephony. -->
      <section class="section-pad bg-soft possibilities-section" id="possibilities">
        <div class="container">
          <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8 reveal">
              <span class="section-kicker">Explore Services</span>
              <h2 class="section-title display-6">Explore The Unlimited Possibilities</h2>
              <p class="section-lead mx-auto mb-0">
                Choose the service path that fits your home, office, or digital
                business requirements.
              </p>
            </div>
          </div>

          <div class="row g-4 justify-content-center service-card-grid possibilities-grid">
            <div class="col-lg-4 col-md-6 reveal">
              <article class="service-tile possibility-card">
                <span
                  class="possibility-lottie"
                  data-possibility-lottie="connectivity"
                  data-lottie-logo="<?= agni_preview_logo('connectivity.json'); ?>"
                  data-lottie-speed="1"
                  aria-hidden="true"
                ></span>
                <h3>Connectivity</h3>
                <p class="text-muted-strong">
                  Reliable internet access and private links for homes, offices,
                  branches, and always-on operations.
                </p>
                <a class="btn btn-outline-agni mt-auto" href="data-connectivity.php"
                  >Explore Connectivity</a
                >
              </article>
            </div>

            <div class="col-lg-4 col-md-6 reveal">
              <article class="service-tile possibility-card">
                <span
                  class="possibility-lottie"
                  data-possibility-lottie="cloud"
                  data-lottie-logo="<?= agni_preview_logo('cloud.json'); ?>"
                  data-lottie-speed="1"
                  aria-hidden="true"
                ></span>
                <h3>Cloud</h3>
                <p class="text-muted-strong">
                  Cloud, VPS, hosting, domain, and email services for websites,
                  apps, and business communication.
                </p>
                <a class="btn btn-outline-agni mt-auto" href="cloud-services.php"
                  >Explore Cloud</a
                >
              </article>
            </div>

            <div class="col-lg-4 col-md-6 reveal">
              <article class="service-tile possibility-card">
                <span
                  class="possibility-lottie"
                  data-possibility-lottie="telephony"
                  data-lottie-logo="<?= agni_preview_logo('telephony.json'); ?>"
                  data-lottie-speed="1.1"
                  aria-hidden="true"
                ></span>
                <h3>Telephony</h3>
                <p class="text-muted-strong">
                  AgniTalk, IP phone, SIP trunk, and PBX options for clear
                  internet-based voice communication.
                </p>
                <a class="btn btn-outline-agni mt-auto" href="telephony.php"
                  >Explore Telephony</a
                >
              </article>
            </div>
          </div>
        </div>
      </section>
      <!-- Explore Possibilities End -->

      <!-- About Teaser Start. -->
      <section class="section-pad bg-white" id="about">
        <div class="container">
          <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
              <span class="section-kicker">About Agni</span>
              <h2 class="section-title display-6">
                <span class="title-muted">A trusted connectivity</span>
                <span class="title-accent">partner since 1995</span>
              </h2>
              <p class="section-lead">
                Agni Systems PLC supports homes and organizations with internet,
                data connectivity, email, cloud, hosting, and voice services.
              </p>
              <a class="btn btn-agni mt-2" href="about.php">Learn About Agni</a>
            </div>
            <div class="col-lg-6 reveal">
              <div class="stat-strip">
                <div class="stat-item">
                  <strong>1Gbps</strong><span>Bandwidth options up to 1Gbps</span>
                </div>
                <div class="stat-item">
                  <strong>1995</strong><span>Serving internet customers since 1995</span>
                </div>
                <div class="stat-item">
                  <strong>PLC</strong><span>Publicly listed service provider</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- About Teaser End -->

      <!-- Corporate Internet Start. -->
      <section class="section-pad bg-soft" id="corporate">
        <div class="container">
          <div class="row align-items-center g-5">
            <div class="col-lg-6 order-lg-2 reveal">
              <div class="image-panel d-flex align-items-center justify-content-center p-4">
                <img
                  src="assets/images/slide/Corporate-Internet.png"
                  alt="Agni Corporate Internet"
                  class="img-fluid"
                  width="1672"
                  height="941"
                  loading="lazy"
                  decoding="async"
                  style="max-height: 420px; object-fit: contain"
                />
              </div>
            </div>
            <div class="col-lg-6 order-lg-1 reveal">
              <span class="section-kicker">Corporate Internet</span>
              <h2 class="section-title display-6">
                <span class="title-muted">Agni</span>
                <span class="title-accent">Corporate Internet</span>
              </h2>
              <p class="section-lead">
                Dedicated business connectivity for offices, applications,
                customers, suppliers, remote users, and cloud workloads.
              </p>
              <ul class="feature-list">
                <li>Fiber/Ethernet access options</li>
                <li>Bandwidth from 1 Mbps to 1 Gbps</li>
                <li>SLA discussion available on request</li>
                <li>Redundancy and diverse routing options</li>
                <li>Static IP support for business use</li>
              </ul>
              <a class="btn btn-agni mt-4" href="corporate-internet.php"
                >Explore Business Internet</a
              >
            </div>
          </div>
        </div>
      </section>
      <!-- Corporate Internet End -->

      <!-- Home Internet Teaser Start. -->
      <section class="section-pad bg-white" id="home-internet">
        <div class="container">
          <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
              <div class="image-panel d-flex align-items-center justify-content-center p-4">
                <img
                  src="assets/images/slide/Home-Internet_img-1024x742.png"
                  alt="Agni Home Internet"
                  class="img-fluid"
                  width="1024"
                  height="742"
                  loading="lazy"
                  decoding="async"
                  style="max-height: 420px; object-fit: contain"
                />
              </div>
            </div>
            <div class="col-lg-6 reveal">
              <span class="section-kicker">Home Broadband</span>
              <h2 class="section-title display-6">
                <span class="title-muted">Agni</span>
                <span class="title-accent">Home Internet</span>
              </h2>
              <p class="section-lead">
                Home broadband plans for streaming, online classes, work calls,
                gaming, and everyday family browsing.
              </p>
              <ul class="feature-list">
                <li>Plans from 15 Mbps to 100 Mbps</li>
                <li>Unlimited usage package options</li>
                <li>Online monthly bill payment</li>
                <li>Coverage check before installation</li>
              </ul>
              <a class="btn btn-agni mt-4" href="home-internet.php"
                >Compare Home Packages</a
              >
            </div>
          </div>
        </div>
      </section>
      <!-- Home Internet Teaser End -->

      <!-- AgniTalk App Start. -->
      <section class="section-pad bg-white" id="agnitalk">
        <div class="container">
          <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
              <span class="section-kicker">AgniTalk APP</span>
              <h2 class="section-title display-6">
                <span class="title-muted">Voice, chat, and</span>
                <span class="title-accent">IP telephony services</span>
              </h2>
              <p class="section-lead">
                AgniTalk lets users call, message, and stay connected over the
                internet. For businesses, Agni also supports IP phone, SIP trunk,
                and PBX communication needs.
              </p>
              <div class="d-flex flex-wrap gap-3 mt-4">
                <span class="btn btn-light-glass">Play Store</span>
                <span class="btn btn-light-glass">App Store</span>
                <a class="btn btn-agni" href="telephony.php">Explore Telephony</a>
              </div>
            </div>
            <div class="col-lg-6 reveal">
  <div class="image-panel d-flex align-items-center justify-content-center p-4">
    <img
      src="assets/images/services/Mobile-img(agni-talk).png"
      alt="AgniTalk mobile app"
      class="img-fluid"
      width="728"
      height="809"
      loading="lazy"
      decoding="async"
      style="max-height: 420px; object-fit: contain"
    />
  </div>
</div>
            </div>
          </div>
        </div>
      </section>
      <!-- AgniTalk App End -->

      <!-- VPS Teaser Start. -->
      <section class="section-pad bg-white" id="vps">
        <div class="container">
          <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
              <div class="image-panel">
                <div class="screen" aria-hidden="true"></div>
              </div>
            </div>
            <div class="col-lg-6 reveal">
              <span class="section-kicker">VPS</span>
              <h2 class="section-title display-6">
                <span class="title-accent">VPS</span>
              </h2>
              <p class="section-lead">
                Virtual server resources for websites, business applications,
                storage, and controlled hosting environments.
              </p>
              <ul class="feature-list">
                <li>vCPU, RAM, storage, and dedicated IP options</li>
                <li>Storage volume planning from 10 GB to 500 GB</li>
                <li>Custom requirement discussion available</li>
              </ul>
              <a class="btn btn-agni mt-4" href="vps.php">Explore VPS</a>
            </div>
          </div>
        </div>
      </section>
      <!-- VPS Teaser End -->

      <!-- E-Mail Business Solutions Start: Lottie cards for email service paths. -->
      <section class="section-pad bg-white email-solutions-section" id="email">
        <div class="container">
          <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8 reveal">
              <span class="section-kicker">E-Mail Business Solutions</span>
              <h2 class="section-title display-6">
                <span class="title-accent">E-Mail Business Solutions</span>
              </h2>
              <p class="section-lead mx-auto mb-0">
                Professional email and filtering services for safer business communication.
              </p>
            </div>
          </div>
          <div class="row g-4 service-card-grid email-solutions-grid">
            <div class="col-lg-4 col-md-6 reveal">
              <article class="service-tile email-service-card">
                <a
                  class="email-card-click-layer"
                  href="google-business-email.php"
                  aria-hidden="true"
                  tabindex="-1"
                ></a>
                <a
                  class="email-card-main-link"
                  href="google-business-email.php"
                  aria-label="Read more about Google Business Mail"
                >
                  <span
                    class="email-lottie-logo"
                    data-email-logo="gmail"
                    data-lottie-logo="<?= agni_preview_logo('gmail-logo.json'); ?>"
                    aria-hidden="true"
                  ></span>
                  <h3>Google Business Mail</h3>
                </a>
                <p class="text-muted-strong mb-4">
                  Google Workspace email for your company domain, users, and
                  collaboration needs.
                </p>
                <a class="btn btn-email-readmore mt-auto" href="google-business-email.php"
                  >View Plans</a
                >
              </article>
            </div>
            <div class="col-lg-4 col-md-6 reveal">
              <article class="service-tile email-service-card">
                <a
                  class="email-card-click-layer"
                  href="microsoft-365-solutions.php"
                  aria-hidden="true"
                  tabindex="-1"
                ></a>
                <a
                  class="email-card-main-link"
                  href="microsoft-365-solutions.php"
                  aria-label="Read more about Microsoft 365"
                >
                  <span
                    class="email-lottie-logo"
                    data-email-logo="microsoft"
                    data-lottie-logo="<?= agni_preview_logo('microsoft.json'); ?>"
                    aria-hidden="true"
                  ></span>
                  <h3>Microsoft 365</h3>
                </a>
                <p class="text-muted-strong mb-4">
                  Microsoft business email and productivity tools for office
                  teams.
                </p>
                <a class="btn btn-email-readmore mt-auto" href="microsoft-365-solutions.php"
                  >View Plans</a
                >
              </article>
            </div>
            <div class="col-lg-4 col-md-6 reveal">
              <article class="service-tile email-service-card">
                <a
                  class="email-card-click-layer"
                  href="cloud-services.php"
                  aria-hidden="true"
                  tabindex="-1"
                ></a>
                <a
                  class="email-card-main-link"
                  href="cloud-services.php"
                  aria-label="Read more about Barracuda Email Filtering Service"
                >
                  <span
                    class="email-lottie-logo"
                    data-email-logo="barracuda"
                    data-lottie-logo="<?= agni_preview_logo('barracuda.json'); ?>"
                    data-lottie-speed="2.4"
                    aria-hidden="true"
                  ></span>
                  <h3>Barracuda Email Filtering Service</h3>
                </a>
                <p class="text-muted-strong mb-4">
                  Email filtering to reduce spam, malware, phishing, and other
                  inbox threats.
                </p>
                <a class="btn btn-email-readmore mt-auto" href="cloud-services.php"
                  >Learn More</a
                >
              </article>
            </div>
          </div>
        </div>
      </section>
      <!-- E-Mail Business Solutions End -->

      <!-- Partner Slider Start: logo files are read from assets/images/partners. -->
      <?php include __DIR__ . '/partials/partner-slider.php'; ?>
      <!-- Partner Slider End -->

    </main>

<?php
// Shared support CTA and footer are included on the homepage after main content.
include __DIR__ . '/partials/support-cta.php';
include __DIR__ . '/partials/footer.php';
?>
