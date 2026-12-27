<?php
// Partner Slider edit point:
// Drop approved logo files into assets/images/partners. This partial reads
// that folder automatically and builds the homepage logo marquee.
$partnerLogoDir = __DIR__ . '/../assets/images/partners';
$partnerLogoPath = 'assets/images/partners';
$partnerLogoExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
$partnerNameOverrides = [
  'blink' => 'Banglalink',
  'btcl' => 'BTCL',
  'global-voices' => 'Global Voices',
  'gp' => 'Grameenphone',
  'mir-telecom' => 'Mir Telecom',
  'novotel' => 'NovoTel',
  'robi' => 'Robi',
  'teletalk' => 'Teletalk',
];

if (!function_exists('agni_partner_name_from_filename')) {
  function agni_partner_name_from_filename(string $filename, array $overrides): string
  {
    $slug = strtolower(pathinfo($filename, PATHINFO_FILENAME));
    $slug = preg_replace('/\b(logo|partner|partners)\b/i', '', $slug);
    $slug = trim((string) preg_replace('/[-_\s.]+/', '-', $slug), '-');

    if (isset($overrides[$slug])) {
      return $overrides[$slug];
    }

    $words = array_filter(explode('-', $slug));
    $nameParts = array_map(static function (string $word): string {
      return strlen($word) <= 4 ? strtoupper($word) : ucfirst($word);
    }, $words);

    return $nameParts ? implode(' ', $nameParts) : 'Partner Logo';
  }
}

$partnerLogos = [];

if (is_dir($partnerLogoDir)) {
  foreach (scandir($partnerLogoDir) ?: [] as $filename) {
    $filePath = $partnerLogoDir . '/' . $filename;
    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    if (!is_file($filePath) || !in_array($extension, $partnerLogoExtensions, true)) {
      continue;
    }

    $partnerLogos[] = [
      'file' => $filename,
      'name' => agni_partner_name_from_filename($filename, $partnerNameOverrides),
      'src' => $partnerLogoPath . '/' . $filename,
    ];
  }
}
?>
<?php if ($partnerLogos): ?>
<!-- Partner Slider Start: folder-driven partner logo marquee. -->
      <section class="section-pad bg-white" id="partners">
        <div class="container">
          <div class="row align-items-end mb-5">
            <div class="col-lg-8 reveal">
              <span class="section-kicker">Trusted Network</span>
              <h2 class="section-title display-6">
                <span class="title-muted">Our</span>
                <span class="title-accent">Partners</span>
              </h2>
            </div>
          </div>
          <div
            class="partner-slider reveal"
            data-partner-marquee
            aria-label="Our Partners logo slider"
          >
            <div
              class="partner-slider-track"
              style="--partner-logo-count: <?= count($partnerLogos); ?>;"
            >
              <?php for ($copy = 0; $copy < 2; $copy++): ?>
                <div class="partner-slider-group" <?= $copy === 1 ? 'aria-hidden="true"' : ''; ?>>
                  <?php foreach ($partnerLogos as $logo): ?>
                    <figure
                      class="partner-logo"
                      title="<?= htmlspecialchars($logo['name'], ENT_QUOTES, 'UTF-8'); ?>"
                    >
                      <img
                        src="<?= htmlspecialchars($logo['src'], ENT_QUOTES, 'UTF-8'); ?>"
                        alt="<?= $copy === 0 ? htmlspecialchars($logo['name'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                        loading="lazy"
                        decoding="async"
                      />
                    </figure>
                  <?php endforeach; ?>
                </div>
              <?php endfor; ?>
            </div>
          </div>
        </div>
      </section>
<!-- Partner Slider End -->
<?php endif; ?>
