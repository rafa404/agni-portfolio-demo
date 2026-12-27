<?php
require_once __DIR__ . '/site.php';

$currentPage = $currentPage ?? '';
$companyName = agni_config('company_name', 'Agni Systems PLC');
$companyNameWithPeriod = agni_config('company_name_with_period', $companyName . '.');
$hotline = agni_config('hotline');
$hotlineHref = agni_config('hotline_href');
$loginUrl = agni_config('login_url');
$logoPath = agni_config('logo', 'assets/img/agni_logo.png');

// Header/Navbar edit point:
// Add, remove, reorder, or rename main menu links in this array.
// Each page sets $currentPage so the matching nav item can show active state.
$navItems = [
  ['key' => 'about', 'label' => 'About Us', 'href' => 'about.php'],
  ['key' => 'contact', 'label' => 'Contact Us', 'href' => 'contact.php'],
  ['key' => 'corporate-internet', 'label' => 'Corporate Internet', 'href' => 'corporate-internet.php'],
  ['key' => 'data-connectivity', 'label' => 'Data Connectivity', 'href' => 'data-connectivity.php'],
  ['key' => 'home-internet', 'label' => 'Home Internet', 'href' => 'home-internet.php'],
  ['key' => 'cloud-services', 'label' => 'Cloud Services', 'href' => 'cloud-services.php'],
  ['key' => 'vps', 'label' => 'VPS', 'href' => 'vps.php'],
  ['key' => 'telephony', 'label' => 'Telephony', 'href' => 'telephony.php'],
  ['key' => 'domain', 'label' => 'Domain', 'href' => 'domain.php'],
  ['key' => 'billing', 'label' => 'Billing demo', 'href' => 'billing.php', 'class' => 'nav-link-pay-bill'],
  ['key' => 'investors', 'label' => 'Investors', 'href' => 'investors.php'],
];
?>
    <!-- Header/Navbar Start -->

    <!-- Top Utility Bar: hotline, certification badges, and customer login. -->
    <div class="topbar py-2">
      <div class="container topbar-inner">
        <div class="topbar-welcome">
          <span>Welcome to <strong><?= agni_escape($companyNameWithPeriod); ?></strong></span>
        </div>
        <div class="topbar-center">
          <a
            class="topbar-phone"
            href="<?= agni_escape($hotlineHref); ?>"
            aria-label="Hotline disabled in this demo"
            ><i class="bi bi-telephone" aria-hidden="true"></i
            ><strong><?= agni_escape($hotline); ?></strong></a
          >
          <img
            class="topbar-badge-img"
            src="assets/img/30-Years-Logo_new-01.png"
            alt="30 years"
            width="80"
            height="79"
          />
          <img
            class="topbar-badge-img iso-badge"
            src="assets/img/ISO_9001-2015.png"
            alt="ISO 9001:2015"
            width="80"
            height="83"
          />
        </div>
        <div class="topbar-actions">
          <a
            class="topbar-login"
            href="<?= agni_escape($loginUrl); ?>"
            >Login</a
          >
        </div>
      </div>
    </div>

    <!-- Main Navbar: direct PHP page links generated from $navItems above. -->
    <nav
      class="navbar navbar-expand-xl site-navbar"
      aria-label="Primary navigation"
    >
      <div class="container">
        <a
          class="navbar-brand"
          href="index.php"
          aria-label="<?= agni_escape($companyName); ?> home"
        >
          <img
            class="brand-logo"
            src="<?= agni_escape($logoPath); ?>"
            alt="<?= agni_escape($companyName); ?>"
            width="189"
            height="104"
          />
        </a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#mainNavbar"
          aria-controls="mainNavbar"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
          <ul class="navbar-nav ms-auto align-items-xl-center agni-direct-nav">
            <?php foreach ($navItems as $item): ?>
              <?php $isActive = $currentPage === $item['key']; ?>
              <li class="nav-item">
                <a
                  class="nav-link<?= $isActive ? ' active' : ''; ?><?= !empty($item['class']) ? ' ' . htmlspecialchars($item['class'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                  href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8'); ?>"
                  <?= $isActive ? 'aria-current="page"' : ''; ?>
                  ><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></a
                >
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Header/Navbar End -->
