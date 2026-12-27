<?php
$pageTitle = 'Agni Systems PLC - Contact Us';
$pageDescription = 'Contact Agni Systems PLC for home internet, corporate internet, data connectivity, billing, email, VPS, telephony, hosting, and support requests.';
$currentPage = 'contact';
$bodyClass = 'contact-page';
$footerIntro = 'Contact Agni Systems PLC for customer care, billing, network, email, web, VPS, telephony, and corporate service support.';
$footerTagline = 'Clear support paths for customers and business buyers.';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';

$companyName = agni_config('company_name', 'Agni Systems PLC');
$address = agni_config('address');
$phoneDisplay = agni_config('phone_display');
$phoneHref = agni_config('phone_href');
$hotline = agni_config('hotline');
$hotlineHref = agni_config('hotline_href');
$customerCareEmail = agni_config('customer_care_email');
$customerCareMailto = agni_config('customer_care_mailto');
?>

    <main>

      <?php
      $pageKicker = agni_config('company_name_with_period', 'Agni Systems PLC.');
      $pageHeadingBlack = 'Contact';
      $pageHeadingBlue = 'Us';
      include __DIR__ . '/partials/page-title.php';
      ?><section class="page-hero">
        <div class="container">
          <span class="breadcrumb-lite"
            ><a href="index.php">Home</a> / Contact Us</span
          >
          <div class="row align-items-center g-5">
            <div class="col-lg-7 reveal" data-animate="fade-left">
              <span class="section-kicker">Customer Care</span>
              <h2 class="section-title mb-4">Get the right Agni support faster</h2>
              <p class="hero-copy mb-4">
                Contact Agni for home broadband, corporate internet, data
                connectivity, billing, business email, VPS, hosting, telephony,
                and web service requests.
              </p>
              <div class="d-flex flex-wrap gap-3">
                <a class="btn btn-agni btn-lg" href="<?= agni_escape($hotlineHref); ?>"
                  >Call Hotline</a
                >
                <a class="btn btn-light-glass btn-lg" href="#contact-form"
                  >View support form</a
                >
                <a class="btn btn-light-glass btn-lg" href="#office"
                  >Office Location</a
                >
              </div>
            </div>
            <div
              class="col-lg-5 reveal"
              data-animate="fade-right"
              data-animate-delay="2"
            >
              <div class="contact-form-panel">
                <h2 class="h4 mb-3"><?= agni_escape($companyName); ?></h2>
                <p class="text-muted-strong mb-4">
                  <?= agni_escape($address); ?>
                </p>
                <div class="d-grid gap-2">
                  <a class="btn btn-outline-agni" href="<?= agni_escape($phoneHref); ?>"
                    ><?= agni_escape($phoneDisplay); ?></a
                  >
                  <a
                    class="btn btn-outline-agni"
                    href="<?= agni_escape($customerCareMailto); ?>"
                    ><?= agni_escape($customerCareEmail); ?></a
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="section-pad bg-white">
        <div class="container">
          <div class="row g-4">
            <div class="col-lg-3 col-md-6 reveal">
              <a class="contact-info-card contact-info-link" href="contact.php#contact-map">
                <span
                  class="contact-icon contact-lottie-icon contact-lottie-address"
                  data-lottie-logo="<?= agni_preview_logo('Adress.json'); ?>"
                  aria-hidden="true"
                ></span>
                <h2 class="h5">Office Map</h2>
                <p class="mb-0 text-muted-strong">
                  <?= agni_escape($address); ?>
                </p>
              </a>
            </div>
            <div class="col-lg-3 col-md-6 reveal">
              <a class="contact-info-card contact-info-link" href="<?= agni_escape($phoneHref); ?>">
                <span
                  class="contact-icon contact-lottie-icon contact-lottie-phone"
                  data-lottie-logo="<?= agni_preview_logo('Contact Us.json'); ?>"
                  aria-hidden="true"
                ></span>
                <h2 class="h5">Phone</h2>
                <p class="mb-0 text-muted-strong"><?= agni_escape($phoneDisplay); ?></p>
              </a>
            </div>
            <div class="col-lg-3 col-md-6 reveal">
              <a class="contact-info-card contact-info-link" href="<?= agni_escape($hotlineHref); ?>">
                <span
                  class="contact-icon contact-lottie-icon contact-lottie-hotline"
                  data-lottie-logo="<?= agni_preview_logo('Headphones Entertainment.json'); ?>"
                  aria-hidden="true"
                ></span>
                <h2 class="h5">Hotline</h2>
                <p class="mb-0 text-muted-strong"><?= agni_escape($hotline); ?></p>
              </a>
            </div>
            <div class="col-lg-3 col-md-6 reveal">
              <a class="contact-info-card contact-info-link" href="<?= agni_escape($customerCareMailto); ?>">
                <span
                  class="contact-icon contact-lottie-icon contact-lottie-email"
                  data-lottie-logo="<?= agni_preview_logo('New Mail.json'); ?>"
                  aria-hidden="true"
                ></span>
                <h2 class="h5">Email</h2>
                <p class="mb-0 text-muted-strong"><?= agni_escape($customerCareEmail); ?></p>
              </a>
            </div>
          </div>
        </div>
      </section>

      <!-- Contact Form Start: fields and labels live here; validation is in assets/js/main.js. -->
      <section class="section-pad bg-soft" id="contact-form">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-8 reveal" data-animate="fade-up">
              <div class="contact-form-heading text-center">
                <h2 class="section-title display-6">Get In Touch</h2>
              </div>

              <p class="alert alert-info mb-3">Use fictional details only. This sample form sends and saves nothing.</p>
              <form method="post" autocomplete="off" class="contact-form-panel" data-contact-form novalidate>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label" for="full-name">Name *</label>
                    <input
                      class="form-control"
                      id="full-name"
                      type="text"
                      autocomplete="off"
                      placeholder="Your full name"
                      required
                    />
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="email">Email</label>
                    <input
                      class="form-control"
                      id="email"
                      type="email"
                      autocomplete="off"
                      placeholder="sample@example.invalid"
                    />
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="phone">Number *</label>
                    <input
                      class="form-control"
                      id="phone"
                      type="tel"
                      inputmode="tel"
                      autocomplete="off"
                      placeholder="01XXXXXXXXX or +8801XXXXXXXXX"
                      required
                    />
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="service">Service Type *</label>
                    <select class="form-select" id="service" required>
                      <option value="" selected>Select service type</option>
                      <option>Corporate Internet</option>
                      <option>Home Internet</option>
                      <option>Email Solution</option>
                      <option>Domain and Hosting</option>
                      <option>VPS</option>
                      <option>Telephony</option>
                      <option>Web Development</option>
                      <option>Feedback</option>
                      <option>Others (Queries)</option>
                    </select>
                  </div>
                  <div class="col-12">
                    <label class="form-label" for="message">Message</label>
                    <textarea
                      class="form-control"
                      id="message"
                      rows="5"
                      data-autogrow-textarea
                      placeholder="Tell us your area, customer ID, issue, or service requirement"
                    ></textarea>
                  </div>
                  <div class="col-12 text-center">
                    <button class="btn btn-agni" type="submit">
                      Preview request
                    </button>
                    <div class="finder-result" data-form-message aria-live="polite"></div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </section>
      <!-- Contact Form End -->

    </main>

<?php if (!defined('AGNI_LOTTIE_SCRIPT_INCLUDED')): ?>
<?php define('AGNI_LOTTIE_SCRIPT_INCLUDED', true); ?>
<script src="assets/vendor/lottie/lottie.min.js"></script>
<?php endif; ?>
<?php // Contact map partial includes the office details and embedded map section. ?>
<?php include __DIR__ . '/partials/contact-map.php'; ?>
<?php include __DIR__ . '/partials/footer.php'; ?>
