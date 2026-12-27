<?php
$pageTitle = 'Agni Systems PLC - Financial History';
$pageDescription = 'Year-wise Agni investor archive from 2012 to current, including annual reports, AGM notices, proxy forms, financial statements, PSI, dividend notices, and shareholder notices.';
$currentPage = 'investors';
$bodyClass = 'investor-page financial-history-page';
$footerIntro = 'Agni Systems PLC investor archive presents year-wise public company reports, notices, and financial disclosures.';
$footerTagline = 'Financial history organized for shareholder and investor review.';

$financialHistoryArchive = require __DIR__ . '/partials/financial-history-data.php';

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';

if (!function_exists('agni_financial_history_category')) {
  function agni_financial_history_category(string $title): string
  {
    $normalized = strtolower($title);

    if (strpos($normalized, 'annual report') !== false) {
      return 'Annual Report';
    }

    if (strpos($normalized, 'proxy') !== false) {
      return 'Proxy';
    }

    if (strpos($normalized, 'agm') !== false || strpos($normalized, 'annual general') !== false) {
      return 'AGM';
    }

    if (
      strpos($normalized, 'financial') !== false ||
      strpos($normalized, 'audited') !== false ||
      strpos($normalized, 'un-audited') !== false ||
      strpos($normalized, 'unaudited') !== false ||
      preg_match('/\bfs\b/', $normalized) ||
      strpos($normalized, 'quarter') !== false ||
      strpos($normalized, 'half yearly') !== false ||
      preg_match('/\bq[1-3]\b/', $normalized)
    ) {
      return 'Financial Statement';
    }

    if (strpos($normalized, 'psi') !== false || strpos($normalized, 'price sensitive') !== false) {
      return 'PSI';
    }

    if (strpos($normalized, 'dividend') !== false || strpos($normalized, 'disbursement') !== false) {
      return 'Dividend';
    }

    if (strpos($normalized, 'notice') !== false || strpos($normalized, 'notification') !== false) {
      return 'Notice';
    }

    return 'Other';
  }
}

if (!function_exists('agni_financial_history_count_label')) {
  function agni_financial_history_count_label(int $count): string
  {
    return $count . ' document' . ($count === 1 ? '' : 's');
  }
}

$archiveYears = array_keys($financialHistoryArchive);
$numericYears = array_map('intval', $archiveYears);
$minYear = min($numericYears);
$maxYear = max($numericYears);
$documentTotal = array_sum(array_map('count', $financialHistoryArchive));
$categoryOrder = ['Annual Report', 'AGM', 'Financial Statement', 'PSI', 'Dividend', 'Notice', 'Proxy', 'Other'];
$availableCategories = [];

foreach ($financialHistoryArchive as $documents) {
  foreach ($documents as $document) {
    $availableCategories[agni_financial_history_category((string) $document['title'])] = true;
  }
}

$categoryFilters = array_values(array_filter($categoryOrder, static function ($category) use ($availableCategories) {
  return isset($availableCategories[$category]);
}));
?>

    <main>
      <p class="container alert alert-info mt-3">Sample directory for a design demonstration. Figures, archive dates and board entries are fictional. No official documents or investment information are provided.</p>

      <?php
      $pageKicker = agni_config('company_name_with_period', 'Agni Systems PLC.');
      $pageHeadingBlack = 'Financial';
      $pageHeadingBlue = 'History';
      include __DIR__ . '/partials/page-title.php';
      ?>

      <section class="financial-archive-hero" aria-labelledby="financialArchiveTitle">
        <div class="container">
          <span class="breadcrumb-lite"><a href="index.php">Home</a> / <a href="investors.php">Investors</a> / Financial History</span>
          <div class="financial-archive-hero-grid">
            <div class="financial-archive-hero-copy reveal" data-animate="fade-left">
              <span class="section-kicker">Share and Financial Reports</span>
              <h2 class="section-title display-5 mb-3" id="financialArchiveTitle">Financial History</h2>
              <p class="section-lead mb-0">
                Year-wise investor archive from 2012 to current, including annual reports, AGM notices, proxy forms, financial statements, PSI, dividend notices, and shareholder notices.
              </p>
            </div>
            <div class="financial-archive-summary-grid reveal" data-animate="fade-right" aria-label="Archive summary">
              <article class="financial-archive-summary-card">
                <span>Years Covered</span>
                <strong><?= agni_escape((string) $minYear); ?>-<?= agni_escape((string) $maxYear); ?></strong>
              </article>
              <article class="financial-archive-summary-card">
                <span>Archive Type</span>
                <strong>Share and Financial Reports</strong>
              </article>
              <article class="financial-archive-summary-card">
                <span>Documents</span>
                <strong><?= agni_escape((string) $documentTotal); ?> records</strong>
              </article>
            </div>
          </div>
        </div>
      </section>

      <section class="financial-archive-section" aria-labelledby="archiveControlsTitle">
        <div class="container" data-financial-archive>
          <div class="financial-archive-controls reveal" data-animate="fade-up">
            <div>
              <span class="section-kicker">Archive Controls</span>
              <h2 class="h4 mb-0" id="archiveControlsTitle">Search and filter</h2>
            </div>
            <div class="financial-archive-control-grid">
              <label class="financial-archive-search-wrap" for="financialArchiveSearch">
                <span class="visually-hidden">Search by document title, year, or date</span>
                <i class="bi bi-search" aria-hidden="true"></i>
                <input
                  class="form-control investor-search-input"
                  id="financialArchiveSearch"
                  type="search"
                  placeholder="Search by document title, year, or date..."
                  data-financial-archive-search
                />
              </label>
              <label class="financial-archive-select-wrap" for="financialArchiveCategory">
                <span class="visually-hidden">Filter by document type</span>
                <select class="form-select" id="financialArchiveCategory" data-financial-category-filter>
                  <option value="all">All document types</option>
                  <?php foreach ($categoryFilters as $category): ?>
                    <option value="<?= agni_escape($category); ?>"><?= agni_escape($category); ?></option>
                  <?php endforeach; ?>
                </select>
              </label>
            </div>
            <div class="financial-archive-year-chips" aria-label="Filter by year">
              <button class="financial-archive-chip is-active" type="button" data-financial-year-chip="all">All</button>
              <?php foreach ($archiveYears as $year): ?>
                <button class="financial-archive-chip" type="button" data-financial-year-chip="<?= agni_escape($year); ?>"><?= agni_escape($year); ?></button>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="financial-archive-list" data-financial-archive-list>
            <?php foreach ($financialHistoryArchive as $year => $documents): ?>
              <section class="financial-year-section reveal" data-animate="fade-up" data-financial-year-section data-financial-year="<?= agni_escape($year); ?>">
                <div class="financial-year-head">
                  <div>
                    <span class="section-kicker">Archive Year</span>
                    <h3><?= agni_escape($year); ?></h3>
                  </div>
                  <span><?= agni_escape(agni_financial_history_count_label(count($documents))); ?></span>
                </div>

                <div class="financial-archive-rows">
                  <?php foreach ($documents as $document): ?>
                    <?php $category = agni_financial_history_category((string) $document['title']); ?>
                    <article
                      class="financial-archive-row"
                      data-financial-archive-item
                      data-financial-year="<?= agni_escape($year); ?>"
                      data-financial-category="<?= agni_escape($category); ?>"
                      data-financial-title="<?= agni_escape($document['title']); ?>"
                      data-financial-date="<?= agni_escape($document['date']); ?>"
                    >
                      <time class="financial-archive-date"><?= agni_escape($document['date']); ?></time>
                      <div class="financial-archive-row-copy">
                        <span class="financial-archive-badge"><?= agni_escape($category); ?></span>
                        <h4><?= agni_escape($document['title']); ?></h4>
                      </div>
                      <span class="investor-document-action is-disabled" aria-disabled="true">
                        Unavailable in demo
                      </span>
                    </article>
                  <?php endforeach; ?>
                </div>
              </section>
            <?php endforeach; ?>
          </div>

          <p class="financial-empty-state" data-financial-empty hidden>
            No financial history documents match those filters.
          </p>
        </div>
      </section>
    </main>

<?php
include __DIR__ . '/partials/support-cta.php';
include __DIR__ . '/partials/footer.php';
?>
