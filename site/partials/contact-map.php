<?php
require_once __DIR__ . '/site.php';

$address = agni_config('address');
$phoneDisplay = agni_config('phone_display');
$phoneHref = agni_config('phone_href');
$hotline = agni_config('hotline');
$hotlineHref = agni_config('hotline_href');
$customerCareEmail = agni_config('customer_care_email');
$customerCareMailto = agni_config('customer_care_mailto');
?>
    <!-- Contact Map Start: office details and offline map notice. -->
    <div class="section-anchor" id="contact-map" aria-hidden="true"></div>
    <div class="section-anchor" id="office" aria-hidden="true"></div>
    <section class="section-pad contact-map-section" aria-labelledby="contact-map-title">
      <div class="container">
        <div class="row g-4 align-items-stretch">
          <div class="col-lg-5 reveal" data-animate="fade-left">
            <article class="office-details-card">
              <span class="section-kicker">Office Location</span>
              <h2 class="section-title display-6" id="contact-map-title">Office location</h2>
              <p class="office-address">
                <?= agni_escape($address); ?>.
              </p>
              <ul class="office-contact-list">
                <li>
                  <span>Phone</span>
                  <a href="<?= agni_escape($phoneHref); ?>"><?= agni_escape($phoneDisplay); ?></a>
                </li>
                <li>
                  <span>Hotline</span>
                  <a href="<?= agni_escape($hotlineHref); ?>"><?= agni_escape($hotline); ?></a>
                </li>
                <li>
                  <span>Email</span>
                  <a href="<?= agni_escape($customerCareMailto); ?>"><?= agni_escape($customerCareEmail); ?></a>
                </li>
              </ul>
            </article>
          </div>
          <div class="col-lg-7 reveal" data-animate="fade-right">
            <div class="contact-map-card">
              <p class="d-flex align-items-center justify-content-center text-center p-4 h-100 mb-0">
                The map and directions are unavailable in this portfolio demo.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Contact Map End -->
