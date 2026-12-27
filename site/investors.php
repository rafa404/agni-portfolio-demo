<?php
$pageTitle = 'Agni Systems PLC - Investors';
$pageDescription = 'Agni Systems PLC investor page with corporate information, financial reports, governance documents, shareholder notices, and investor updates.';
$currentPage = 'investors';
$bodyClass = 'investor-page investor-document-page';
$footerIntro = 'Agni Systems PLC investor relations content presents public company information, financial documents, notices, and shareholder updates.';
$footerTagline = 'Corporate information and investor documents organized for quick review.';
require_once __DIR__ . '/partials/investor-data.php';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';

$featuredDocumentNumbers = [1, 19, 8, 15, 16];
$featuredDescriptions = [];

$archivePreviewItems = ['Sample annual report', 'Sample notice', 'Sample financial statement'];

$documentsByNumber = [];
foreach ($investorDocuments as $document) {
  $documentsByNumber[(int) $document['number']] = $document;
}

$featuredDocuments = [];
foreach ($featuredDocumentNumbers as $number) {
  if (isset($documentsByNumber[$number])) {
    $featuredDocuments[] = $documentsByNumber[$number];
  }
}

$documentGroups = [
  'Corporate Information' => [
    'description' => 'Company profile, board references, reporting structure, and shareholding records.',
    'numbers' => [1, 2, 4, 14],
    'items' => [],
  ],
  'Reports and Financials' => [
    'description' => 'Annual archive, director reporting, financial highlights, and rating references.',
    'numbers' => [19, 3, 8, 9],
    'items' => [],
  ],
  'Governance and Disclosure' => [
    'description' => 'Committee terms, management discussion, governance compliance, and disclosure policy documents.',
    'numbers' => [5, 6, 7, 10, 20],
    'items' => [],
  ],
  'Dividend and Shareholder Notices' => [
    'description' => 'Dividend policy, unpaid or unclaimed notices, shareholder lists, and compliance references.',
    'numbers' => [15, 16, 17, 18],
    'items' => [],
  ],
  'Regulatory / Stock Exchange Links' => [
    'description' => 'Official regulator and stock exchange links for investor reference.',
    'numbers' => [11, 12, 13],
    'items' => [],
  ],
];

if (!function_exists('agni_investor_display_title')) {
  function agni_investor_display_title(array $item): string
  {
    return (string) ($item['title'] ?? '');
  }
}

if (!function_exists('agni_investor_summary')) {
  function agni_investor_summary(array $item): string
  {
    $summaryOverrides = [];

    $number = (int) ($item['number'] ?? 0);

    return $summaryOverrides[$number] ?? (string) ($item['summary'] ?? '');
  }
}

if (!function_exists('agni_investor_group_name')) {
  function agni_investor_group_name(array $item): string
  {
    $groupByNumber = [
      1 => 'Corporate Information',
      2 => 'Corporate Information',
      4 => 'Corporate Information',
      14 => 'Corporate Information',
      19 => 'Reports and Financials',
      8 => 'Reports and Financials',
      3 => 'Reports and Financials',
      9 => 'Reports and Financials',
      5 => 'Governance and Disclosure',
      6 => 'Governance and Disclosure',
      10 => 'Governance and Disclosure',
      7 => 'Governance and Disclosure',
      20 => 'Governance and Disclosure',
      15 => 'Dividend and Shareholder Notices',
      16 => 'Dividend and Shareholder Notices',
      17 => 'Dividend and Shareholder Notices',
      18 => 'Dividend and Shareholder Notices',
      11 => 'Regulatory / Stock Exchange Links',
      12 => 'Regulatory / Stock Exchange Links',
      13 => 'Regulatory / Stock Exchange Links',
    ];

    $number = (int) ($item['number'] ?? 0);

    return $groupByNumber[$number] ?? (string) ($item['category'] ?? 'Investor Documents');
  }
}

if (!function_exists('agni_investor_link_attrs')) {
  function agni_investor_link_attrs(array $item): array
  {
    $hasLink = !empty($item['href']);
    $external = !empty($item['external']);

    return [
      'href' => $hasLink ? ' href="' . agni_escape($item['href']) . '"' : '',
      'target' => $external ? ' target="_blank" rel="noopener noreferrer"' : '',
      'hasLink' => $hasLink,
      'external' => $external,
    ];
  }
}

foreach ($documentGroups as $groupName => &$group) {
  foreach ($group['numbers'] as $number) {
    if (isset($documentsByNumber[$number])) {
      $group['items'][] = $documentsByNumber[$number];
    }
  }
}
unset($group);

$phoneDisplay = agni_config('phone_readable', agni_config('phone_display'));
$phoneHref = agni_config('phone_href');
?>

    <main>
      <p class="container alert alert-info mt-3">Sample directory for a design demonstration. Figures, archive dates and board entries are fictional. No official documents or investment information are provided.</p>
      <section class="investor-document-hero">
        <div class="container">
          <div class="investor-document-hero-inner reveal" data-animate="fade-up">
            <span class="breadcrumb-lite"><a href="index.php">Home</a> / Investors</span>
            <p class="investor-document-kicker">Agni Systems PLC</p>
            <h1>Investors</h1>
            <p class="investor-document-subtitle">
              Corporate information, financial reports, governance documents, shareholder notices, and investor updates in one place.
            </p>
            <p class="investor-document-intro-note">
              This is a portfolio demonstration. Filings are listed for layout review only.
            </p>
            <div class="investor-contact-line" aria-label="Investor relations contact">
              <span>
                <i class="bi bi-person-lines-fill" aria-hidden="true"></i>
                Looking for Reports
              </span>
              <a href="<?= agni_escape($phoneHref); ?>">
                <i class="bi bi-telephone" aria-hidden="true"></i>
                Phone disabled in this demo
              </a>
            </div>
          </div>
        </div>
      </section>

      <section class="investor-important-section" aria-labelledby="importantInvestorDocuments">
        <div class="container">
          <div class="investor-document-section-head reveal" data-animate="fade-up">
            <div>
              <span class="section-kicker">Important Documents</span>
              <h2 class="section-title display-6 mb-0" id="importantInvestorDocuments">Key investor files</h2>
            </div>
            <p class="section-lead mb-0">
              Frequently requested corporate, financial, governance, and shareholder documents shown for reference.
            </p>
          </div>

          <div class="investor-important-grid">
            <?php foreach ($featuredDocuments as $item): ?>
              <?php $linkAttrs = agni_investor_link_attrs($item); ?>
              <article class="investor-important-card reveal" data-animate="fade-up">
                <div class="investor-card-label-row">
                  <span><?= agni_escape(agni_investor_group_name($item)); ?></span>
                  <i class="bi <?= agni_escape($item['icon']); ?>" aria-hidden="true"></i>
                </div>
                <h3><?= agni_escape(agni_investor_display_title($item)); ?></h3>
                <p><?= agni_escape($featuredDescriptions[(int) $item['number']] ?? agni_investor_summary($item)); ?></p>
                <?php if ($linkAttrs['hasLink']): ?>
                  <a class="investor-document-action"<?= $linkAttrs['href']; ?><?= $linkAttrs['target']; ?>>
                    Open
                    <i class="bi <?= $linkAttrs['external'] ? 'bi-box-arrow-up-right' : 'bi-arrow-right'; ?>" aria-hidden="true"></i>
                  </a>
                <?php else: ?>
                  <span class="investor-document-action is-disabled" aria-disabled="true">
                    <?= agni_escape($item['action']); ?>
                  </span>
                <?php endif; ?>
              </article>
            <?php endforeach; ?>
          </div>

          <?php if (isset($documentsByNumber[19])): ?>
            <?php
              $archiveDocument = $documentsByNumber[19];
              $archiveLinkAttrs = agni_investor_link_attrs($archiveDocument);
            ?>
            <aside class="investor-archive-note reveal" data-animate="fade-up" aria-labelledby="investorArchiveHeading">
              <div class="investor-archive-copy">
                <span class="section-kicker">Financial History Archive</span>
                <h3 id="investorArchiveHeading">Year-wise investor archive from 2012 to current</h3>
                <p>
                  The archive includes annual reports, AGM notices, proxy forms, financial statements, PSI, dividend notices, and shareholder notices.
                </p>
              </div>
              <div class="investor-archive-preview" aria-label="Latest investor archive examples">
                <?php foreach ($archivePreviewItems as $archivePreviewItem): ?>
                  <span><?= agni_escape($archivePreviewItem); ?></span>
                <?php endforeach; ?>
              </div>
              <?php if ($archiveLinkAttrs['hasLink']): ?>
                <a class="investor-document-action"<?= $archiveLinkAttrs['href']; ?><?= $archiveLinkAttrs['target']; ?>>
                  Open Archive
                  <i class="bi <?= $archiveLinkAttrs['external'] ? 'bi-box-arrow-up-right' : 'bi-arrow-right'; ?>" aria-hidden="true"></i>
                </a>
              <?php endif; ?>
            </aside>
          <?php endif; ?>
        </div>
      </section>

      <section class="investor-library-section" id="investor-document-center">
        <div class="container" data-investor-documents>
          <div class="investor-document-section-head reveal" data-animate="fade-up">
            <div>
              <span class="section-kicker">Investor Documents</span>
              <h2 class="section-title display-6 mb-0">Document center</h2>
            </div>
            <p class="section-lead mb-0">
              The full investor document library is grouped by purpose for faster review.
            </p>
          </div>

          <div class="investor-search-panel reveal" data-animate="fade-up">
            <label class="investor-search-label" for="investorDocumentSearch">Search Investor Documents</label>
            <div class="investor-search-wrap">
              <i class="bi bi-search" aria-hidden="true"></i>
              <input
                class="form-control investor-search-input"
                id="investorDocumentSearch"
                type="search"
                placeholder="Search investor documents..."
                data-investor-search
              />
            </div>
          </div>

          <div class="investor-document-groups">
            <?php foreach ($documentGroups as $groupName => $group): ?>
              <?php if (empty($group['items'])) continue; ?>
              <section class="investor-document-group reveal" data-animate="fade-up" data-investor-group>
                <div class="investor-document-group-head">
                  <div>
                    <h3><?= agni_escape($groupName); ?></h3>
                    <p><?= agni_escape($group['description']); ?></p>
                  </div>
                  <?php $groupCount = count($group['items']); ?>
                  <span><?= $groupCount; ?> document<?= $groupCount === 1 ? '' : 's'; ?></span>
                </div>

                <div class="investor-document-list">
                  <?php foreach ($group['items'] as $item): ?>
                    <?php $linkAttrs = agni_investor_link_attrs($item); ?>
                    <article
                      class="investor-document-card"
                      data-investor-card
                      data-investor-title="<?= agni_escape(agni_investor_display_title($item)); ?>"
                      data-investor-category="<?= agni_escape($groupName); ?>"
                    >
                      <span class="investor-document-icon">
                        <i class="bi <?= agni_escape($item['icon']); ?>" aria-hidden="true"></i>
                      </span>
                      <div class="investor-document-copy">
                        <span class="investor-document-category"><?= agni_escape($groupName); ?></span>
                        <h4><?= agni_escape(agni_investor_display_title($item)); ?></h4>
                        <p><?= agni_escape(agni_investor_summary($item)); ?></p>
                      </div>
                      <?php if ($linkAttrs['hasLink']): ?>
                        <a class="investor-document-action"<?= $linkAttrs['href']; ?><?= $linkAttrs['target']; ?>>
                          <?= agni_escape($item['action'] === 'Download' ? 'Open' : $item['action']); ?>
                          <i class="bi <?= $linkAttrs['external'] ? 'bi-box-arrow-up-right' : 'bi-arrow-right'; ?>" aria-hidden="true"></i>
                        </a>
                      <?php else: ?>
                        <span class="investor-document-action is-disabled" aria-disabled="true">
                          <?= agni_escape($item['action']); ?>
                        </span>
                      <?php endif; ?>
                    </article>
                  <?php endforeach; ?>
                </div>
              </section>
            <?php endforeach; ?>
          </div>

          <p class="investor-empty-state" data-investor-empty hidden>
            No investor documents match that search.
          </p>
        </div>
      </section>
    </main>

<?php
include __DIR__ . '/partials/support-cta.php';
include __DIR__ . '/partials/footer.php';
?>
