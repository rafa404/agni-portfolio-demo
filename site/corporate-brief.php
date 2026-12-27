<?php
$pageTitle = 'Agni Systems PLC - Corporate Brief';
$pageDescription = 'Corporate brief for Agni Systems PLC with company profile, history, board of directors, corporate facts, shareholding composition, and investor contact information.';
$currentPage = 'investors';
$bodyClass = 'investor-page corporate-brief-page';
$footerIntro = 'Agni Systems PLC corporate brief content demonstrates the layout of a company profile and governance summary.';
$footerTagline = 'Corporate facts organized for investor-facing review.';
require_once __DIR__ . '/partials/investor-data.php';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';

if (!function_exists('agni_investor_initials')) {
  function agni_investor_initials(string $name): string
  {
    $parts = preg_split('/\s+/', trim(preg_replace('/^(Mr\.|Ms\.|Mrs\.|Mohammad|Muhammad)\s+/i', '', $name)));
    $letters = '';

    foreach ($parts as $part) {
      if ($part === '') continue;
      $letters .= strtoupper(substr($part, 0, 1));
      if (strlen($letters) >= 2) break;
    }

    return $letters !== '' ? $letters : 'AG';
  }
}

$contactEmail = agni_config('customer_care_email');
$contactMailto = agni_config('customer_care_mailto');
?>

    <main>
      <p class="container alert alert-info mt-3">Sample directory for a design demonstration. Figures, archive dates and board entries are fictional. No official documents or investment information are provided.</p>

      <?php
      $pageKicker = agni_config('company_name_with_period', 'Agni Systems PLC.');
      $pageHeadingBlack = 'Corporate';
      $pageHeadingBlue = 'Brief';
      include __DIR__ . '/partials/page-title.php';
      ?>

      <!-- Corporate Profile Hero: separate page for the Corporate Brief card. -->
      <section class="corporate-brief-hero">
        <div class="container">
          <span class="breadcrumb-lite"><a href="index.php">Home</a> / <a href="investors.php">Investors</a> / Corporate Brief</span>
          <div class="row align-items-center g-5">
            <div class="col-lg-8 reveal" data-animate="fade-left">
              <span class="section-kicker">Corporate Profile</span>
              <h2 class="section-title display-5 mb-3"><?= agni_escape(agni_config('company_name_with_period', 'Agni Systems PLC.')); ?></h2>
              <p class="corporate-brief-subtitle">Corporate Brief</p>
              <p class="corporate-brief-lead mb-4">
                Providing Internet Access Since 1995. Agni Systems PLC. is a
                listed Bangladesh internet service provider with Dhaka and
                Chittagong offices, public-company reporting obligations, and
                a connectivity portfolio for home and business customers.
              </p>
              <div class="investor-hero-actions">
                <a class="btn btn-agni btn-lg" href="investors.php#investor-document-center">Investor Relations</a>
                <a class="btn btn-light-glass btn-lg" href="contact.php#contact-form">Contact Us</a>
              </div>
            </div>
            <div class="col-lg-4 reveal" data-animate="fade-right" data-animate-delay="2">
              <aside class="corporate-profile-card" aria-label="Agni corporate brief summary">
                <span class="corporate-profile-mark">AG</span>
                <h3>Providing Internet Access Since 1995</h3>
                <p>
                  Corporate facts, governance details, capital information, and
                  investor contact paths are structured below for quick review.
                </p>
              </aside>
            </div>
          </div>
        </div>
      </section>

      <!-- Quick Stats: values taken from the corporate brief source. -->
      <section class="corporate-stat-band" aria-label="Corporate quick stats">
        <div class="container">
          <div class="corporate-stat-grid">
            <?php foreach ($corporateStats as $stat): ?>
              <article class="corporate-stat-card reveal">
                <span><?= htmlspecialchars($stat['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                <strong><?= htmlspecialchars($stat['value'], ENT_QUOTES, 'UTF-8'); ?></strong>
                <small><?= htmlspecialchars($stat['note'], ENT_QUOTES, 'UTF-8'); ?></small>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- Company Overview: concise profile plus key operating highlights. -->
      <section class="section-pad bg-white">
        <div class="container">
          <div class="row align-items-start g-5">
            <div class="col-lg-7 reveal" data-animate="fade-left">
              <span class="section-kicker">Company Overview</span>
              <h2 class="section-title display-6">A pioneering listed ISP in Bangladesh</h2>
              <p class="section-lead">
                Agni Systems PLC. started service in 1995 and grew from dial-up
                internet into FTTP, wireless, data communication, and other
                connectivity services. The company is listed on Dhaka and
                Chittagong Stock Exchange PLC. under the trade code AGNISYSL.
              </p>
              <p class="text-muted-strong mb-0">
                The corporate brief notes one main office in Dhaka, a branch
                office in Chittagong, and well over twenty POPs across the
                country.
              </p>
            </div>
            <div class="col-lg-5 reveal" data-animate="fade-right">
              <div class="corporate-highlight-grid">
                <article>
                  <i class="bi bi-router" aria-hidden="true"></i>
                  <strong>Internet Access</strong>
                  <span>Serving customers since 1995.</span>
                </article>
                <article>
                  <i class="bi bi-buildings" aria-hidden="true"></i>
                  <strong>Public Company</strong>
                  <span>Converted into Public Limited Company in 2002.</span>
                </article>
                <article>
                  <i class="bi bi-geo-alt" aria-hidden="true"></i>
                  <strong>Office Footprint</strong>
                  <span>Main office in Dhaka and branch office in Chittagong.</span>
                </article>
                <article>
                  <i class="bi bi-graph-up" aria-hidden="true"></i>
                  <strong>Trade Code</strong>
                  <span>AGNISYSL.</span>
                </article>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- History Timeline: existing corporate milestones as a clean timeline. -->
      <section class="section-pad bg-soft">
        <div class="container">
          <div class="investor-section-head reveal">
            <div>
              <span class="section-kicker">History</span>
              <h2 class="section-title display-6 mb-0">Corporate timeline</h2>
            </div>
            <p class="section-lead mb-0">
              The key dates below are drawn from the corporate brief source.
            </p>
          </div>
          <div class="corporate-timeline">
            <?php foreach ($corporateTimeline as $event): ?>
              <article class="corporate-timeline-item reveal">
                <span class="corporate-timeline-date"><?= htmlspecialchars($event['date'], ENT_QUOTES, 'UTF-8'); ?></span>
                <div>
                  <h3><?= htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                  <p><?= htmlspecialchars($event['text'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- Board Cards: no fake photos, just initials placeholders. -->
      <section class="section-pad bg-white">
        <div class="container">
          <div class="investor-section-head reveal">
            <div>
              <span class="section-kicker">Governance</span>
              <h2 class="section-title display-6 mb-0">Board of Directors</h2>
            </div>
            <p class="section-lead mb-0">
              The preview uses fictional board members. All figures in this example are fictional.
            </p>
          </div>
          <div class="corporate-board-grid">
            <?php foreach ($corporateDirectors as $director): ?>
              <article class="corporate-director-card reveal">
                <span class="director-avatar"><?= agni_escape(agni_investor_initials($director['name'])); ?></span>
                <div>
                  <h3><?= htmlspecialchars($director['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                  <strong><?= htmlspecialchars($director['title'], ENT_QUOTES, 'UTF-8'); ?></strong>
                  <?php if (!empty($director['meta'])): ?>
                    <p><?= htmlspecialchars($director['meta'], ENT_QUOTES, 'UTF-8'); ?></p>
                  <?php endif; ?>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- Corporate Facts and Shareholding: compact cards plus CSS bars. -->
      <section class="section-pad bg-soft">
        <div class="container">
          <div class="row g-5 align-items-start">
            <div class="col-lg-7 reveal" data-animate="fade-left">
              <span class="section-kicker">Corporate Facts</span>
              <h2 class="section-title display-6">Company and capital snapshot</h2>
              <div class="corporate-fact-grid">
                <?php foreach ($corporateFacts as $fact): ?>
                  <article class="corporate-fact-card">
                    <span><?= htmlspecialchars($fact['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <strong><?= htmlspecialchars($fact['value'], ENT_QUOTES, 'UTF-8'); ?></strong>
                  </article>
                <?php endforeach; ?>
              </div>
            </div>
            <div class="col-lg-5 reveal" data-animate="fade-right">
              <aside class="shareholding-panel" aria-label="Shareholding composition">
                <span class="section-kicker">Shareholding Composition</span>
                <h2 class="h3">Composition by percentage</h2>
                <div class="shareholding-list">
                  <?php foreach ($shareholdingComposition as $slice): ?>
                    <?php $barWidth = max(0, min(100, (float) $slice['value'])); ?>
                    <div class="shareholding-row">
                      <div class="shareholding-row-head">
                        <span><?= htmlspecialchars($slice['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <strong><?= htmlspecialchars(number_format((float) $slice['value'], 2), ENT_QUOTES, 'UTF-8'); ?>%</strong>
                      </div>
                      <div class="shareholding-bar" aria-hidden="true">
                        <span style="width: <?= htmlspecialchars((string) $barWidth, ENT_QUOTES, 'UTF-8'); ?>%"></span>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </aside>
            </div>
          </div>
        </div>
      </section>

      <!-- Investor Relations Contact: existing contact details only. -->
      <section class="section-pad bg-white" id="corporate-brief-contact">
        <div class="container">
          <div class="row g-5 align-items-center">
            <div class="col-lg-5 reveal" data-animate="fade-left">
              <span class="section-kicker">Investor Relations</span>
              <h2 class="section-title display-6">Contact and registered office</h2>
              <p class="section-lead mb-0">
                Use the corporate office, phone, fax, and customer care email
                paths for investor or corporate information requests.
              </p>
            </div>
            <div class="col-lg-7 reveal" data-animate="fade-right">
              <div class="corporate-contact-card">
                <?php foreach ($investorContacts as $contact): ?>
                  <div>
                    <span><?= htmlspecialchars($contact['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <strong><?= htmlspecialchars($contact['value'], ENT_QUOTES, 'UTF-8'); ?></strong>
                  </div>
                <?php endforeach; ?>
                <div>
                  <span>Customer Care Email</span>
                  <strong><a href="<?= agni_escape($contactMailto); ?>"><?= agni_escape($contactEmail); ?></a></strong>
                </div>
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
