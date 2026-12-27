<?php
$pageTitle = 'Agni Systems PLC - VPS Hosting';
$pageDescription = 'Agni VPS hosting provides virtual server resources for websites, applications, storage, business tools, and custom hosting requirements.';
$currentPage = 'vps';
$bodyClass = 'vps-page';
$footerIntro = 'Agni VPS hosting supports virtual server resources for websites, applications, storage, business tools, and custom hosting requirements.';
$footerTagline = 'Flexible virtual server resources for practical business workloads.';

$vpsPackages = [
  [
    'name' => 'Package 1',
    'price' => 2900,
    'summary' => '2 Core vCPU, 2 GB RAM, 150 GB SSD',
    'features' => [
      '2 Core vCPU',
      '2 GB RAM',
      '150 GB SSD',
      '1 Dedicated IP',
      '100 MB BDIX/NIX',
      '10 MB Shared Bandwidth with unlimited Data transfer',
      '99.99% Uptime',
    ],
  ],
  [
    'name' => 'Package 2',
    'price' => 4000,
    'summary' => '2 Core vCPU, 4 GB RAM, 200 GB SSD',
    'features' => [
      '2 Core vCPU',
      '4 GB RAM',
      '200 GB SSD',
      '1 Dedicated IP',
      '100 MB BDIX/NIX',
      '10 MB Shared Bandwidth with unlimited Data transfer',
      '99.99% Uptime',
    ],
  ],
  [
    'name' => 'Package 3',
    'price' => 9200,
    'summary' => '4 Core vCPU, 8 GB RAM, 400 GB SSD',
    'features' => [
      '4 Core vCPU',
      '8 GB RAM',
      '400 GB SSD',
      '1 Dedicated IP',
      '200 MB BDIX/NIX',
      '20 MB Shared Bandwidth with unlimited Data transfer',
      '99.99% Uptime',
    ],
  ],
  [
    'name' => 'Package 4',
    'price' => 10200,
    'summary' => '4 Core vCPU, 8 GB RAM, 500 GB SSD',
    'features' => [
      '4 Core vCPU',
      '8 GB RAM',
      '500 GB SSD',
      '1 Dedicated IP',
      '200 MB BDIX/NIX',
      '20 MB Shared Bandwidth with unlimited Data transfer',
      '99.99% Uptime',
    ],
  ],
  [
    'name' => 'Package 5',
    'price' => 14000,
    'summary' => '8 Core vCPU, 16 GB RAM, 500 GB SSD',
    'features' => [
      '8 Core vCPU',
      '16 GB RAM',
      '500 GB SSD',
      '1 Dedicated IP',
      '500 MB BDIX/NIX',
      '20 MB Shared Bandwidth with unlimited Data transfer',
      '99.99% Uptime',
    ],
  ],
  [
    'name' => 'Package 6',
    'price' => 16000,
    'summary' => '10 Core vCPU, 16 GB RAM, 1000 GB SSD',
    'features' => [
      '10 Core vCPU',
      '16 GB RAM',
      '1000 GB SSD',
      '1 Dedicated IP',
      '1 GB BDIX/NIX',
      '20 MB Shared Bandwidth with unlimited Data transfer',
      '99.99% Uptime',
    ],
  ],
];

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';

$hotlineHref = agni_config('hotline_href');
?>

    <main>

      <?php
      $pageKicker = agni_config('company_name_with_period', 'Agni Systems PLC.');
      $pageHeadingBlack = 'VPS';
      $pageHeadingBlue = 'Hosting';
      include __DIR__ . '/partials/page-title.php';
      ?>

      <!-- VPS hero: refreshed introduction without affecting shared header/footer. -->
      <section class="page-hero vps-hero">
        <div class="container">
          <span class="breadcrumb-lite"><a href="index.php">Home</a> / VPS Hosting</span>
          <div class="row align-items-center g-5">
            <div class="col-lg-7 reveal" data-animate="fade-left">
              <span class="section-kicker">Virtual Private Server</span>
              <h2 class="section-title mb-4">Premium VPS resources designed around real business workloads</h2>
              <p class="hero-copy mb-4">
                Agni VPS gives businesses a more controlled hosting environment
                than shared hosting, with configurable CPU, RAM, storage, IP,
                and bandwidth requirements.
              </p>
              <div class="vps-hero-actions d-flex flex-wrap gap-3">
                <a class="btn btn-agni btn-lg" href="#vps-packages">View Monthly Plans</a>
                <a class="btn btn-outline-agni btn-lg" href="#vps-calculator">Build a Custom VPS</a>
              </div>
              <div class="vps-hero-points">
                <span class="vps-inline-pill"><i class="bi bi-cpu" aria-hidden="true"></i> Configurable vCPU and RAM</span>
                <span class="vps-inline-pill"><i class="bi bi-device-ssd" aria-hidden="true"></i> SSD, SATA, and optional SAS storage</span>
                <span class="vps-inline-pill"><i class="bi bi-hdd-network" aria-hidden="true"></i> Dedicated IP and bandwidth planning</span>
              </div>
            </div>
            <div class="col-lg-5 reveal" data-animate="fade-right" data-animate-delay="2">
              <div class="vps-hero-stack">
                <figure class="vps-hero-visual-card">
                  <img
                    class="vps-hero-visual-image"
                    src="assets/images/services/vps.png"
                    alt="Agni VPS server illustration"
                    width="752"
                    height="1024"
                    fetchpriority="high"
                  />
                </figure>
                <article class="vps-highlight-card">
                  <span class="vps-card-kicker">Storage Volume Planning</span>
                  <h3 class="h4">Flexible space management for growing workloads</h3>
                  <ul class="feature-list vps-hero-list">
                    <li>High-performance storage volumes for your VPS</li>
                    <li>Get a volume starting from 10 GB to 500 GB</li>
                    <li>Add multiple volumes to a server for better space management</li>
                  </ul>
                </article>
                <div class="row g-3">
                  <div class="col-sm-4">
                    <div class="vps-mini-stat">
                      <strong>10 GB</strong>
                      <span>Starting volume</span>
                    </div>
                  </div>
                  <div class="col-sm-4">
                    <div class="vps-mini-stat">
                      <strong>500 GB</strong>
                      <span>Planning range</span>
                    </div>
                  </div>
                  <div class="col-sm-4">
                    <div class="vps-mini-stat">
                      <strong>Multi-volume</strong>
                      <span>Better space management</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- VPS overview: existing explanation and use cases, reorganized for easier scanning. -->
      <section class="section-pad bg-white vps-overview-section" id="vps-intro">
        <div class="container">
          <div class="row g-4 align-items-stretch">
            <div class="col-lg-7 reveal">
              <div class="vps-overview-panel">
                <span class="section-kicker">Why VPS</span>
                <h2 class="section-title display-6">A cleaner hosting path for websites, applications, storage, and business systems</h2>
                <p class="section-lead">
                  VPS is useful when a website, application, or business system
                  needs more control, isolation, and resource planning than basic
                  shared hosting.
                </p>
                <div class="row g-3 vps-use-grid">
                  <div class="col-md-6">
                    <article class="vps-use-card">
                      <span class="solution-icon"><i class="bi bi-window-stack" aria-hidden="true"></i></span>
                      <h3 class="h5">Websites</h3>
                      <p class="mb-0 text-muted-strong">Host business sites, portals, or campaign properties with room to grow.</p>
                    </article>
                  </div>
                  <div class="col-md-6">
                    <article class="vps-use-card">
                      <span class="solution-icon icon-cyan"><i class="bi bi-app-indicator" aria-hidden="true"></i></span>
                      <h3 class="h5">Applications</h3>
                      <p class="mb-0 text-muted-strong">Run internal tools, lightweight apps, dashboards, and admin systems.</p>
                    </article>
                  </div>
                  <div class="col-md-6">
                    <article class="vps-use-card">
                      <span class="solution-icon icon-gold"><i class="bi bi-database" aria-hidden="true"></i></span>
                      <h3 class="h5">Storage</h3>
                      <p class="mb-0 text-muted-strong">Plan storage volumes and server space around your workload.</p>
                    </article>
                  </div>
                  <div class="col-md-6">
                    <article class="vps-use-card">
                      <span class="solution-icon"><i class="bi bi-shield-lock" aria-hidden="true"></i></span>
                      <h3 class="h5">Control</h3>
                      <p class="mb-0 text-muted-strong">Use a dedicated virtual environment with clearer responsibility and access control.</p>
                    </article>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-5 reveal">
              <aside class="vps-overview-aside">
                <span class="vps-card-kicker">Configuration Notes</span>
                <h3 class="h4">Plan around the resources your team actually needs</h3>
                <p class="text-muted-strong">
                  Start with the monthly plans for quick comparison, then use the
                  calculator and custom requirement form when the workload needs a
                  more precise mix of compute, storage, bandwidth, and IP planning.
                </p>
                <div class="vps-note-grid">
                  <div class="vps-note-item">
                    <strong>Compute</strong>
                    <span>vCPU and RAM sizing for apps and services</span>
                  </div>
                  <div class="vps-note-item">
                    <strong>Storage</strong>
                    <span>SSD, SATA, and optional SAS extensions</span>
                  </div>
                  <div class="vps-note-item">
                    <strong>Network</strong>
                    <span>Dedicated IP and bandwidth discussion</span>
                  </div>
                  <div class="vps-note-item">
                    <strong>Access</strong>
                    <span>Operating system and admin requirements</span>
                  </div>
                </div>
              </aside>
            </div>
          </div>
        </div>
      </section>

      <!-- VPS package cards: same package data, new premium card layout. -->
      <section class="section-pad bg-soft vps-package-section" id="vps-packages">
        <div class="container">
          <div class="row align-items-end g-4 mb-5">
            <div class="col-lg-8 reveal">
              <span class="section-kicker">VPS Monthly Plans</span>
              <h2 class="section-title display-6">Published package details in a cleaner, easier-to-compare format</h2>
              <p class="section-lead mb-0">
                Review Agni VPS package information first, then move to the
                custom calculator below when you need a more tailored resource mix.
              </p>
            </div>
            <div class="col-lg-4 reveal">
              <div class="vps-alert-note">
                Agni notes that generic firewall measures are provided, while
                VM-level security remains the client's responsibility.
              </div>
            </div>
          </div>
          <div class="row g-4 pricing-grid">
            <?php foreach ($vpsPackages as $packageIndex => $package): ?>
              <?php
              $quickSpecs = array_slice($package['features'], 0, 3);
              $serviceFeatures = array_slice($package['features'], 3);
              $specIcons = ['bi bi-cpu', 'bi bi-memory', 'bi bi-device-ssd'];
              $isFeaturedPlan = $packageIndex === 2;
              ?>
              <div class="col-xl-4 col-md-6 reveal">
                <article class="vps-plan-card<?= $isFeaturedPlan ? ' is-featured' : ''; ?>">
                  <div class="vps-plan-head">
                    <div>
                      <span class="vps-plan-index">Agni VPS</span>
                      <h3 class="h4 vps-plan-title"><?= htmlspecialchars($package['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                      <p class="vps-plan-summary mb-0"><?= htmlspecialchars($package['summary'], ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                    <span class="badge-soft vps-plan-cycle">Monthly</span>
                  </div>

                  <div class="vps-plan-price">
                    <span class="vps-plan-currency">BDT</span>
                    <strong><?= number_format($package['price']); ?></strong>
                    <small>per month</small>
                  </div>

                  <div class="vps-plan-spec-grid">
                    <?php foreach ($quickSpecs as $specIndex => $spec): ?>
                      <div class="vps-plan-spec-item">
                        <i class="<?= $specIcons[$specIndex] ?? 'bi bi-check-circle'; ?>" aria-hidden="true"></i>
                        <span><?= htmlspecialchars($spec, ENT_QUOTES, 'UTF-8'); ?></span>
                      </div>
                    <?php endforeach; ?>
                  </div>

                  <ul class="vps-plan-features">
                    <?php foreach ($serviceFeatures as $feature): ?>
                      <li><?= htmlspecialchars($feature, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                  </ul>

                  <div class="vps-plan-footer">
                    <a
                      class="btn btn-agni w-100"
                      href="#vps-custom-form"
                      data-vps-package-select="<?= htmlspecialchars($package['name'], ENT_QUOTES, 'UTF-8'); ?>"
                    >Request <?= htmlspecialchars($package['name'], ENT_QUOTES, 'UTF-8'); ?></a>
                  </div>
                </article>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- VPS cost calculator: isolated, custom UI that preserves the recovered pricing formula. -->
      <section class="section-pad bg-white vps-calculator-section" id="vps-calculator">
        <div class="container">
          <div class="row align-items-end g-4 mb-5">
            <div class="col-lg-8 reveal">
              <span class="section-kicker">Agni VPS Cost Calculator</span>
              <h2 class="section-title display-6">Build a custom VPS estimate with a cleaner configuration workflow</h2>
              <p class="section-lead mb-0">
                This custom calculator keeps the existing resource pricing
                behavior while making the configuration panel and live summary
                easier to read on desktop, tablet, and mobile.
              </p>
            </div>
            <div class="col-lg-4 reveal">
              <div class="vps-calculator-note">
                Use this section for custom configuration planning. For the
                published bundled plans, use the monthly package cards above.
              </div>
            </div>
          </div>

          <div class="vps-calc-shell reveal">
            <div class="row g-4 align-items-start">
              <div class="col-xl-7">
                <div class="vps-calc-panel" data-vps-calculator>
                  <div class="vps-calc-panel-head">
                    <div>
                      <span class="vps-panel-label">Configuration Controls</span>
                      <h3 class="h4 mb-2">Set resource values and see the monthly estimate update instantly</h3>
                      <p class="text-muted-strong mb-0">Keep the sliders aligned with your workload target, then review the total on the live summary panel.</p>
                    </div>
                    <button class="btn btn-outline-agni" type="button" data-vps-reset>Reset</button>
                  </div>

                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="vps-range-card">
                        <div class="vps-range-head">
                          <div class="vps-range-title-wrap">
                            <label class="vps-range-title" for="vpsCpuRange">
                              <i class="bi bi-cpu" aria-hidden="true"></i>
                              <span>vCPU Core</span>
                            </label>
                            <small class="vps-range-unit-price">BDT 450 per Core</small>
                          </div>
                          <div class="vps-range-input-wrap">
                            <label class="vps-range-number-label" for="vpsCpuInput">Type</label>
                            <input
                              class="form-control vps-range-number"
                              id="vpsCpuInput"
                              type="number"
                              inputmode="numeric"
                              pattern="[0-9]*"
                              min="1"
                              max="10"
                              step="1"
                              value="1"
                              data-vps-number-field="vcpu"
                              aria-label="vCPU Core input"
                            />
                          </div>
                        </div>
                        <strong class="vps-range-value" data-vps-output="vcpu">1 Core</strong>
                        <input
                          class="form-range vps-range"
                          id="vpsCpuRange"
                          type="range"
                          min="1"
                          max="10"
                          step="1"
                          value="1"
                          data-vps-field="vcpu"
                          data-vps-unit-price="450"
                          data-vps-unit-label="Core"
                        />
                        <div class="vps-range-meta">
                          <span>Min 1 Core</span>
                          <span>Max 10 Core</span>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="vps-range-card">
                        <div class="vps-range-head">
                          <div class="vps-range-title-wrap">
                            <label class="vps-range-title" for="vpsRamRange">
                              <i class="bi bi-memory" aria-hidden="true"></i>
                              <span>RAM (GB)</span>
                            </label>
                            <small class="vps-range-unit-price">BDT 450 per GB</small>
                          </div>
                          <div class="vps-range-input-wrap">
                            <label class="vps-range-number-label" for="vpsRamInput">Type</label>
                            <input
                              class="form-control vps-range-number"
                              id="vpsRamInput"
                              type="number"
                              inputmode="numeric"
                              pattern="[0-9]*"
                              min="2"
                              max="32"
                              step="2"
                              value="2"
                              data-vps-number-field="ram"
                              aria-label="RAM input in GB"
                            />
                          </div>
                        </div>
                        <strong class="vps-range-value" data-vps-output="ram">2 GB</strong>
                        <input
                          class="form-range vps-range"
                          id="vpsRamRange"
                          type="range"
                          min="2"
                          max="32"
                          step="2"
                          value="2"
                          data-vps-field="ram"
                          data-vps-unit-price="450"
                          data-vps-unit-label="GB"
                        />
                        <div class="vps-range-meta">
                          <span>Min 2 GB</span>
                          <span>Max 32 GB</span>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="vps-range-card">
                        <div class="vps-range-head">
                          <div class="vps-range-title-wrap">
                            <label class="vps-range-title" for="vpsSsdRange">
                              <i class="bi bi-device-ssd" aria-hidden="true"></i>
                              <span>SSD Storage (GB)</span>
                            </label>
                            <small class="vps-range-unit-price">BDT 10 per GB</small>
                          </div>
                          <div class="vps-range-input-wrap">
                            <label class="vps-range-number-label" for="vpsSsdInput">Type</label>
                            <input
                              class="form-control vps-range-number"
                              id="vpsSsdInput"
                              type="number"
                              inputmode="numeric"
                              pattern="[0-9]*"
                              min="50"
                              max="1000"
                              step="50"
                              value="50"
                              data-vps-number-field="ssd"
                              aria-label="SSD Storage input in GB"
                            />
                          </div>
                        </div>
                        <strong class="vps-range-value" data-vps-output="ssd">50 GB</strong>
                        <input
                          class="form-range vps-range"
                          id="vpsSsdRange"
                          type="range"
                          min="50"
                          max="1000"
                          step="50"
                          value="50"
                          data-vps-field="ssd"
                          data-vps-unit-price="10"
                          data-vps-unit-label="GB"
                        />
                        <div class="vps-range-meta">
                          <span>Min 50 GB</span>
                          <span>Max 1000 GB</span>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="vps-range-card">
                        <div class="vps-range-head">
                          <div class="vps-range-title-wrap">
                            <label class="vps-range-title" for="vpsSataRange">
                              <i class="bi bi-hdd" aria-hidden="true"></i>
                              <span>SATA Storage (GB)</span>
                            </label>
                            <small class="vps-range-unit-price">BDT 5 per GB</small>
                          </div>
                          <div class="vps-range-input-wrap">
                            <label class="vps-range-number-label" for="vpsSataInput">Type</label>
                            <input
                              class="form-control vps-range-number"
                              id="vpsSataInput"
                              type="number"
                              inputmode="numeric"
                              pattern="[0-9]*"
                              min="0"
                              max="1000"
                              step="1"
                              value="0"
                              data-vps-number-field="sata"
                              aria-label="SATA Storage input in GB"
                            />
                          </div>
                        </div>
                        <strong class="vps-range-value" data-vps-output="sata">0 GB</strong>
                        <input
                          class="form-range vps-range"
                          id="vpsSataRange"
                          type="range"
                          min="0"
                          max="1000"
                          step="1"
                          value="0"
                          data-vps-field="sata"
                          data-vps-unit-price="5"
                          data-vps-unit-label="GB"
                        />
                        <div class="vps-range-meta">
                          <span>Min 0 GB</span>
                          <span>Max 1000 GB</span>
                        </div>
                      </div>
                    </div>

                    <div class="col-12">
                      <div class="vps-advanced-panel">
                        <div class="vps-advanced-head">
                          <div>
                            <span class="vps-panel-label">Optional Extensions</span>
                            <h3 class="h5 mb-1">Advanced storage and dedicated IP planning</h3>
                            <p class="text-muted-strong mb-0">Add these only when the workload needs archive storage or a dedicated IP.</p>
                          </div>
                        </div>
                        <div class="row g-4">
                          <div class="col-lg-7">
                            <div class="vps-range-card vps-range-card-alt">
                              <div class="vps-range-head">
                                <div class="vps-range-title-wrap">
                                  <label class="vps-range-title" for="vpsSasRange">
                                    <i class="bi bi-database" aria-hidden="true"></i>
                                    <span>SAS Storage (GB)</span>
                                  </label>
                                  <small class="vps-range-unit-price">BDT 6 per GB</small>
                                </div>
                                <strong class="vps-range-value" data-vps-output="sas">0 GB</strong>
                              </div>
                              <input
                                class="form-range vps-range"
                                id="vpsSasRange"
                                type="range"
                                min="0"
                                max="1000"
                                step="1"
                                value="0"
                                data-vps-field="sas"
                                data-vps-unit-price="6"
                                data-vps-unit-label="GB"
                              />
                              <div class="vps-range-meta">
                                <span>Min 0 GB</span>
                                <span>Max 1000 GB</span>
                              </div>
                            </div>
                          </div>
                          <div class="col-lg-5">
                            <div class="vps-addon-switch">
                              <div class="vps-addon-copy">
                                <span class="vps-addon-title">Dedicated IP</span>
                                <small>Add one dedicated IP when the service needs direct reachability.</small>
                              </div>
                              <div class="form-check form-switch">
                                <input
                                  class="form-check-input"
                                  id="vpsDedicatedIp"
                                  type="checkbox"
                                  role="switch"
                                  data-vps-field="ips"
                                  data-vps-unit-price="400"
                                />
                                <label class="form-check-label" for="vpsDedicatedIp">BDT 400 / month</label>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-xl-5">
                <aside class="vps-summary-card reveal" data-animate="fade-left">
                  <div class="vps-summary-head">
                    <span class="section-kicker">Live Summary</span>
                    <span class="vps-summary-live"><i class="bi bi-activity" aria-hidden="true"></i> Auto update</span>
                  </div>
                  <h3 class="h3">Custom monthly estimate</h3>
                  <p class="text-muted-strong">
                    The summary below follows the current Agni VPS calculator
                    logic recovered from the existing page.
                  </p>

                  <div class="vps-summary-list">
                    <div class="vps-summary-row" data-vps-summary-row="vcpu">
                      <span data-vps-summary-label="vcpu">vCPU Core</span>
                      <strong data-vps-summary-value="vcpu">BDT 450</strong>
                    </div>
                    <div class="vps-summary-row" data-vps-summary-row="ram">
                      <span data-vps-summary-label="ram">RAM (GB)</span>
                      <strong data-vps-summary-value="ram">BDT 900</strong>
                    </div>
                    <div class="vps-summary-row" data-vps-summary-row="ssd">
                      <span data-vps-summary-label="ssd">SSD Storage (GB)</span>
                      <strong data-vps-summary-value="ssd">BDT 500</strong>
                    </div>
                    <div class="vps-summary-row is-hidden" data-vps-summary-row="sata">
                      <span data-vps-summary-label="sata">SATA Storage (GB)</span>
                      <strong data-vps-summary-value="sata">BDT 0</strong>
                    </div>
                    <div class="vps-summary-row is-hidden" data-vps-summary-row="sas">
                      <span data-vps-summary-label="sas">SAS Storage (GB)</span>
                      <strong data-vps-summary-value="sas">BDT 0</strong>
                    </div>
                    <div class="vps-summary-row is-hidden" data-vps-summary-row="ips">
                      <span data-vps-summary-label="ips">Dedicated IP</span>
                      <strong data-vps-summary-value="ips">BDT 0</strong>
                    </div>
                  </div>

                  <div class="vps-total-card">
                    <span>Estimated monthly total</span>
                    <strong data-vps-total aria-live="polite">BDT 1,850</strong>
                    <small>BDT pricing follows the current calculator factors for vCPU, RAM, storage, and optional IP.</small>
                  </div>

                  <div class="vps-summary-actions">
                    <button class="btn btn-agni" type="button" data-vps-copy-to-form>Use This Configuration</button>
                    <a class="btn btn-outline-agni" href="#vps-custom-form">Request Custom VPS</a>
                    <a class="btn vps-expert-btn" href="<?= agni_escape($hotlineHref); ?>"><i class="bi bi-telephone-outbound" aria-hidden="true"></i>Talk with a VPS Expert</a>
                  </div>
                </aside>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- VPS custom requirement form: same field set, cleaner layout and clearer submission area. -->
      <section class="section-pad bg-soft vps-form-section" id="vps-custom-form">
        <div class="container">
          <div class="row g-5 align-items-start">
            <div class="col-lg-5 reveal">
              <span class="section-kicker">VPS Custom Requirement</span>
              <h2 class="section-title display-6">Share the exact environment you need</h2>
              <p class="section-lead">
                Keep the request focused on operating system, compute, storage,
                IP, and bandwidth so Agni can recommend a suitable VPS configuration.
              </p>
              <div class="vps-form-side-card">
                <ul class="feature-list mb-0">
                  <li>Website or application type</li>
                  <li>Expected storage and traffic level</li>
                  <li>Operating system and control panel needs</li>
                  <li>Backup, security, and access requirements</li>
                </ul>
              </div>
            </div>
            <div class="col-lg-7 reveal">

              <p class="alert alert-info mb-3">Use fictional details only. This sample form sends and saves nothing.</p>
              <form method="post" autocomplete="off" class="vps-form-card" data-vps-custom-form novalidate>
                <div class="vps-request-indicator is-hidden" data-vps-request-indicator>
                  <i class="bi bi-stars" aria-hidden="true"></i>
                  <span data-vps-request-text></span>
                </div>
                <input id="vpsSelectedPackage" type="hidden" name="selected_package" value="" />

                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label" for="vpsCompanyName">Company Name</label>
                    <input
                      class="form-control"
                      id="vpsCompanyName"
                      type="text"
                      name="company_name"
                      placeholder="Company Name"
                      required
                    />
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="vpsCompanyAddress">Company Address</label>
                    <input
                      class="form-control"
                      id="vpsCompanyAddress"
                      type="text"
                      name="company_address"
                      placeholder="Company Address"
                    />
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="vpsContactNumber">Contact Number</label>
                    <input
                      class="form-control"
                      id="vpsContactNumber"
                      type="tel"
                      inputmode="tel"
                      name="contact_number"
                      placeholder="Contact Number"
                      required
                    />
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="vpsEmailAddress">Email Address</label>
                    <input
                      class="form-control"
                      id="vpsEmailAddress"
                      type="email"
                      name="email_address"
                      placeholder="Email Address"
                      required
                    />
                  </div>
                  <div class="col-md-4">
                    <label class="form-label" for="vpsRamField">RAM (GB)</label>
                    <input
                      class="form-control"
                      id="vpsRamField"
                      type="text"
                      name="ram"
                      placeholder="RAM (GB)"
                      data-vps-form-field="ram"
                    />
                  </div>
                  <div class="col-md-4">
                    <label class="form-label" for="vpsCpuField">vCPU (Core)</label>
                    <input
                      class="form-control"
                      id="vpsCpuField"
                      type="text"
                      name="vcpu"
                      placeholder="vCPU (Core)"
                      data-vps-form-field="vcpu"
                    />
                  </div>
                  <div class="col-md-4">
                    <label class="form-label" for="vpsStorageField">Storage (GB)</label>
                    <input
                      class="form-control"
                      id="vpsStorageField"
                      type="text"
                      name="storage"
                      placeholder="Storage (GB)"
                      data-vps-form-field="storage"
                    />
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="vpsInternetBandwidth">Internet Bandwidth</label>
                    <input
                      class="form-control"
                      id="vpsInternetBandwidth"
                      type="text"
                      name="internet_bandwidth"
                      placeholder="Internet Bandwidth"
                    />
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="vpsBdxBandwidth">BDX Bandwidth</label>
                    <input
                      class="form-control"
                      id="vpsBdxBandwidth"
                      type="text"
                      name="bdx_bandwidth"
                      placeholder="BDX Bandwidth"
                    />
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="vpsOperatingSystems">Operating Systems</label>
                    <input
                      class="form-control"
                      id="vpsOperatingSystems"
                      type="text"
                      name="operating_systems"
                      placeholder="Operating Systems"
                    />
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="vpsIpAddress">IP Address</label>
                    <input
                      class="form-control"
                      id="vpsIpAddress"
                      type="text"
                      name="ip_address"
                      placeholder="IP Address"
                      data-vps-form-field="ip"
                    />
                  </div>
                </div>

                <div class="vps-form-submit">
                  <p class="vps-quote-note">
                    Use the calculator first if you want to prefill RAM, vCPU,
                    total storage, and IP planning into this form.
                  </p>
                  <button class="btn btn-agni" type="submit">Preview VPS request</button>
                  <div class="finder-result" data-form-message aria-live="polite"></div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </section>
    </main>

<?php
include __DIR__ . '/partials/support-cta.php';
include __DIR__ . '/partials/footer.php';
?>
