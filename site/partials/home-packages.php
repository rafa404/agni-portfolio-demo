<?php
$homePackagesContext = $homePackagesContext ?? 'home-page';
include_once __DIR__ . '/home-package-data.php';

$pricingKickerBn = $homeInternetContent['pricing_kicker_bn'] ?? 'হোম ব্রডব্যান্ড';
$pricingTitleBn = $homeInternetContent['pricing_title_bn'] ?? 'হোম ইন্টারনেট প্যাকেজসমূহ';
$pricingSubtitleBn = $homeInternetContent['pricing_subtitle_bn'] ?? 'মাত্র কয়েক সেকেন্ডে প্যাকেজের নাম, গতি, মাসিক মূল্য ও রেজিস্ট্রেশন অপশন';
$pricingVatNoteBn = $homeInternetContent['pricing_vat_note_bn'] ?? 'সকল প্যাকেজে ৫% ভ্যাট প্রযোজ্য';
?>

<?php if ($homePackagesContext === 'home-page'): ?>
              <!-- Home Internet pricing redesign: grouped Bangla-first cards for fast comparison. -->
              <div class="home-pricing-shell">
                <div class="home-pricing-head reveal">
                  <div>
                    <span class="section-kicker"><?= htmlspecialchars($pricingKickerBn, ENT_QUOTES, 'UTF-8'); ?></span>
                    <h2 class="section-title display-6"><?= htmlspecialchars($pricingTitleBn, ENT_QUOTES, 'UTF-8'); ?></h2>
                    <p class="section-lead mb-0"><?= htmlspecialchars($pricingSubtitleBn, ENT_QUOTES, 'UTF-8'); ?></p>
                  </div>
                  <span class="vat-badge home-vat-note"><?= htmlspecialchars($pricingVatNoteBn, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>

                <?php foreach ($homePackageGroups as $group): ?>
                  <section class="home-pricing-group reveal" aria-labelledby="group-<?= htmlspecialchars($group['key'], ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="home-pricing-group-head">
                      <h3 class="h4 mb-1" id="group-<?= htmlspecialchars($group['key'], ENT_QUOTES, 'UTF-8'); ?>">
                        <?= htmlspecialchars($group['label_bn'], ENT_QUOTES, 'UTF-8'); ?>
                      </h3>
                      <p class="mb-0"><?= htmlspecialchars($group['short_note_bn'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>

                    <div class="home-pricing-card-wrap">
                      <?php foreach ($group['packages'] as $package): ?>
                        <article class="home-pricing-card">
                          <div class="home-pricing-topline">
                            <h4 class="h6 mb-0"><?= htmlspecialchars($package['name_bn'], ENT_QUOTES, 'UTF-8'); ?></h4>
                            <span class="home-pricing-badge"><?= htmlspecialchars($package['badge_bn'], ENT_QUOTES, 'UTF-8'); ?></span>
                          </div>

                          <div class="home-pricing-speed">
                            <strong><?= htmlspecialchars($package['speed_bn'], ENT_QUOTES, 'UTF-8'); ?></strong>
                            <span>এমবিপিএস</span>
                          </div>

                          <p class="home-pricing-price">
                            <span><?= htmlspecialchars($package['price_bn'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <small>/ মাস</small>
                          </p>

                          <ul class="home-pricing-benefits">
                            <?php foreach ($package['benefits_bn'] as $benefit): ?>
                              <li><?= htmlspecialchars($benefit, ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                          </ul>

                          <a
                            class="btn btn-agni w-100 mt-auto"
                            href="home-internet-registration.php?pkg=<?= rawurlencode($package['id']); ?>"
                          >অনলাইন রেজিস্ট্রেশন</a>
                        </article>
                      <?php endforeach; ?>
                    </div>
                  </section>
                <?php endforeach; ?>
              </div>
<?php endif; ?>
