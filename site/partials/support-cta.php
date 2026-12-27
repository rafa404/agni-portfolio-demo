<?php
require_once __DIR__ . '/site.php';

// Support CTA edit point:
// Update hotline, email, and map/contact URLs in config.php.
if (!defined('AGNI_LOTTIE_SCRIPT_INCLUDED')) {
  define('AGNI_LOTTIE_SCRIPT_INCLUDED', true);
  echo '<script src="assets/vendor/lottie/lottie.min.js"></script>' . PHP_EOL;
}

$hotline = agni_config('hotline');
$hotlineHref = agni_config('hotline_href');
$customerCareEmail = agni_config('customer_care_email');
$customerCareMailto = agni_config('customer_care_mailto');
$contactMapUrl = agni_config('contact_map_url', 'contact.php#contact-map');
?>
<!-- Support CTA Start: shared support action cards used near the bottom of pages. -->
<section class="section-pad-sm bg-soft home-support-cta" aria-label="Agni support options">
  <div class="container">
    <div class="home-support-panel reveal">
      <div class="text-center mx-auto mb-5" style="max-width: 820px">
        <span class="section-kicker">Support &amp; Guidance</span>
        <h2 class="section-title display-6 mb-3">
          <span class="title-muted">Need support or help choosing</span>
          <span class="title-accent">the right service?</span>
        </h2>
        <p class="section-lead home-support-lead mx-auto mb-0">
          Talk to Agni for coverage, billing, cloud, hosting, or business connectivity support.
        </p>
      </div>

      <div class="row g-4 justify-content-center home-support-grid">
        <div class="col-lg-4 col-md-4">
          <a class="home-support-card" href="<?= agni_escape($hotlineHref); ?>">
            <span
              class="home-support-lottie"
              data-lottie-logo="<?= agni_preview_logo('talkagent.json'); ?>"
              data-lottie-speed="1.1"
              aria-hidden="true"
            ></span>
            <strong>Call Support</strong>
            <span>Calls disabled in this demo</span>
          </a>
        </div>

        <div class="col-lg-4 col-md-4">
          <a class="home-support-card" href="<?= agni_escape($customerCareMailto); ?>">
            <span
              class="home-support-lottie"
              data-lottie-logo="<?= agni_preview_logo('chatagent.json'); ?>"
              data-lottie-speed="1.1"
              aria-hidden="true"
            ></span>
            <strong>Email Customer Care</strong>
            <span><?= agni_escape($customerCareEmail); ?></span>
          </a>
        </div>

        <div class="col-lg-4 col-md-4">
          <a class="home-support-card" href="<?= agni_escape($contactMapUrl); ?>">
            <span
              class="home-support-lottie"
              data-lottie-logo="<?= agni_preview_logo('visitus.json'); ?>"
              data-lottie-speed="1.1"
              aria-hidden="true"
            ></span>
            <strong>Visit The Office</strong>
            <span>Preview the office section</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Support CTA End -->
