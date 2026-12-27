<?php
require_once __DIR__ . '/site.php';

// Footer edit point:
// Pages can override $footerIntro and $footerTagline before including this file.
$footerIntro = $footerIntro ?? 'Agni Systems PLC provides internet, data connectivity, cloud, VPS, email, telephony, domain, hosting, billing, and support services in Bangladesh.';
$footerTagline = $footerTagline ?? 'Reliable connectivity for homes, teams, and growing businesses.';
$companyNameWithPeriod = agni_config('company_name_with_period', 'Agni Systems PLC.');
$address = agni_config('address');
$phoneDisplay = agni_config('phone_display');
$customerCareEmail = agni_config('customer_care_email');
$loginUrl = agni_config('login_url');
$hotline = agni_config('hotline');
$hotlineHref = agni_config('hotline_href');
?>
    <!-- Footer Start: company, services, customer care, policy, and global scripts. -->
    <footer class="footer pt-5" id="footer">
      <div class="container">
        <div class="row g-4 pb-4">
          <div class="col-lg-4">
            <h3 class="h4"><?= agni_escape($companyNameWithPeriod); ?></h3>
            <p><?= htmlspecialchars($footerIntro, ENT_QUOTES, 'UTF-8'); ?></p>
            <p class="mb-1">
              Address: <?= agni_escape($address); ?>
            </p>
            <p class="mb-1">Phone: <?= agni_escape($phoneDisplay); ?></p>
            <p class="mb-0">Email: <?= agni_escape($customerCareEmail); ?></p>
          </div>
          <div class="col-sm-6 col-lg-2">
            <h4 class="h6">Company</h4>
            <ul>
              <li><a href="about.php">About Us</a></li>
              <li><a href="contact.php">Contact Us</a></li>
              <li><a href="investors.php">Investors</a></li>
              <li><a aria-disabled="true" title="Unavailable in demo">Careers</a></li>
            </ul>
          </div>
          <div class="col-sm-6 col-lg-3">
            <h4 class="h6">Service &amp; Products</h4>
            <ul>
              <li><a href="corporate-internet.php">Corporate Internet</a></li>
              <li><a href="data-connectivity.php">Data Connectivity</a></li>
              <li><a href="home-internet.php">Home Internet</a></li>
              <li><a href="cloud-services.php">Cloud Services</a></li>
              <li><a href="vps.php">VPS</a></li>
              <li><a href="telephony.php">Telephony</a></li>
              <li><a href="domain.php">Domain</a></li>
              <li><a href="web-development.php">Web Development</a></li>
            </ul>
          </div>
          <div class="col-sm-6 col-lg-2">
            <h4 class="h6">Customer Care</h4>
            <ul>
              <li><a href="billing.php">Billing</a></li>
              <li><a href="contact.php#contact-form">Support Form</a></li>
              <li>
                <a
                  href="<?= agni_escape($loginUrl); ?>"
                  >Customer Login</a
                >
              </li>
              <li><a href="<?= agni_escape($hotlineHref); ?>">Hotline <?= agni_escape($hotline); ?></a></li>
            </ul>
          </div>
          <div class="col-sm-6 col-lg-1">
            <h4 class="h6">Policy</h4>
            <ul>
              <li><a aria-disabled="true" title="Unavailable in demo">Privacy</a></li>
              <li><a aria-disabled="true" title="Unavailable in demo">Refund</a></li>
              <li><a aria-disabled="true" title="Unavailable in demo">Terms</a></li>
            </ul>
          </div>
        </div>
        <div
          class="footer-bottom py-3 d-flex flex-wrap justify-content-between gap-2"
        >
          <span>&copy; <span data-current-year></span> <?= agni_escape($companyNameWithPeriod); ?></span>
          <span><?= htmlspecialchars($footerTagline, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
      </div>
    </footer>

    <!-- Global scripts: Bootstrap first, then custom site behavior. -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js?v=<?= agni_escape(agni_asset_version('assets/js/main.js')); ?>"></script>
    <!-- Footer End -->
  </body>
</html>
