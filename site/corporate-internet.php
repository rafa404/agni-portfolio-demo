<?php
$pageTitle = 'Agni Systems PLC - Corporate Internet';
$pageDescription = 'Agni Corporate Internet provides business connectivity, fiber access, static IP support, redundancy options, and SLA discussion on request.';
$currentPage = 'corporate-internet';
$bodyClass = 'corporate-page';
$footerIntro = 'Agni Corporate Internet supports offices, remote teams, applications, suppliers, customers, and secure business operations.';
$footerTagline = 'Business connectivity planned around reliability, speed, and support.';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
?>

    <main>

      <?php
      $pageKicker = agni_config('company_name_with_period', 'Agni Systems PLC.');
      $pageHeadingBlack = 'Corporate';
      $pageHeadingBlue = 'Internet';
      include __DIR__ . '/partials/page-title.php';
      ?><section class="page-hero">
        <div class="container">
          <span class="breadcrumb-lite"
            ><a href="index.php">Home</a> / Corporate Internet</span
          >
          <div class="row align-items-center g-5">
            <div class="col-lg-8 reveal" data-animate="fade-left">
              <span class="section-kicker">Corporate Internet</span>
              <h2 class="section-title mb-4">Dedicated internet for serious business operations</h2>
              <p class="hero-copy mb-4">
                Keep offices, remote users, servers, suppliers, customers, and
                cloud applications connected with business-grade internet built
                around fiber access, static IP support, and redundancy options.
              </p>
              <div class="d-flex flex-wrap gap-3">
                <a class="btn btn-agni btn-lg" href="#corporate-form"
                  >Request Consultation</a
                >
                <a class="btn btn-light-glass btn-lg" href="#data-services"
                  >View Data Connectivity</a
                >
              </div>
            </div>
            <div
              class="col-lg-4 reveal"
              data-animate="fade-right"
              data-animate-delay="2"
            >
              <div class="glass-card p-4">
                <h2 class="h4">Business-ready features</h2>
                <ul class="feature-list dark-list">
                  <li>1 Mbps to 1 Gbps bandwidth options</li>
                  <li>SLA available on request</li>
                  <li>Redundancy through second access or diverse routing</li>
                  <li>Static IP availability</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Corporate feature cards. -->
      <section class="section-pad bg-white">
        <div class="container">
          <div class="row mb-5">
            <div class="col-lg-8 reveal">
              <span class="section-kicker">Service Model</span>
              <h2 class="section-title display-6">
                Built for uptime-sensitive offices and teams
              </h2>
              <p class="section-lead mb-0">
                Clear connectivity options help IT, finance, and operations
                teams plan internet access without guessing.
              </p>
            </div>
          </div>
          <div class="row g-4">
            <div class="col-lg-4 col-md-6 reveal">
              <div class="soft-card hover-lift">
                <span class="card-icon"
                  ><i class="bi bi-router" aria-hidden="true"></i
                ></span>
                <h3 class="h5">Fiber/Ethernet Access</h3>
                <p class="mb-0 text-muted-strong">
                  Business-grade access over fiber/Ethernet where available.
                </p>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 reveal">
              <div class="soft-card hover-lift">
                <span class="card-icon icon-cyan"
                  ><i class="bi bi-hdd-network" aria-hidden="true"></i
                ></span>
                <h3 class="h5">Static IP Availability</h3>
                <p class="mb-0 text-muted-strong">
                  Useful for servers, VPN gateways, remote access, and secure
                  application hosting.
                </p>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 reveal">
              <div class="soft-card hover-lift">
                <span class="card-icon icon-gold"
                  ><i class="bi bi-file-earmark-check" aria-hidden="true"></i
                ></span>
                <h3 class="h5">SLA on Request</h3>
                <p class="mb-0 text-muted-strong">
                  Discuss service-level requirements before finalizing a plan.
                </p>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 reveal">
              <div class="soft-card hover-lift">
                <span class="card-icon"
                  ><i class="bi bi-signpost-split" aria-hidden="true"></i
                ></span>
                <h3 class="h5">Redundant Access</h3>
                <p class="mb-0 text-muted-strong">
                  Second access and diverse routing options for resilience
                  planning.
                </p>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 reveal">
              <div class="soft-card hover-lift">
                <span class="card-icon icon-cyan"
                  ><i class="bi bi-shield-lock" aria-hidden="true"></i
                ></span>
                <h3 class="h5">Secure Data Exchange</h3>
                <p class="mb-0 text-muted-strong">
                  Support secure exchange between offices, applications, and
                  business systems.
                </p>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 reveal">
              <div class="soft-card hover-lift">
                <span class="card-icon icon-gold"
                  ><i class="bi bi-headset" aria-hidden="true"></i
                ></span>
                <h3 class="h5">24x7 Support</h3>
                <p class="mb-0 text-muted-strong">
                  Dedicated support channels for business service requests.
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Data connectivity services. -->
      <section class="section-pad bg-ink" id="data-services">
        <div class="container">
          <div class="row align-items-end mb-5">
            <div class="col-lg-8 reveal">
              <span class="section-kicker">WAN / Data Connectivity</span>
              <h2 class="section-title display-6 text-white">
                MPLS, Layer-2, Layer-3, and Optical VPN
              </h2>
              <p class="text-soft mb-0">
                Private connectivity for offices, data centers, cloud
                applications, banks, NBFIs, enterprises, government teams, NGOs,
                and other multi-site organizations.
              </p>
            </div>
          </div>
          <div class="network-flow reveal">
            <div class="network-node">
              <strong>MPLS IP VPN</strong>
              <p class="mb-0 text-soft">Level-3 private routing</p>
            </div>
            <div class="network-node">
              <strong>VPLS</strong>
              <p class="mb-0 text-soft">Layer-2 connectivity</p>
            </div>
            <div class="network-node">
              <strong>Optical VPN</strong>
              <p class="mb-0 text-soft">Level-1 service</p>
            </div>
            <div class="network-node">
              <strong>Backbone</strong>
              <p class="mb-0 text-soft">Redundant secured network</p>
            </div>
          </div>
          <div class="row g-4 mt-4">
            <div class="col-md-4 reveal">
              <div class="dark-card hover-lift">
                <h3 class="h5">Last-mile options</h3>
                <p class="mb-0 text-soft">
                  Fiber and radio access options can support site-specific
                  requirements.
                </p>
              </div>
            </div>
            <div class="col-md-4 reveal">
              <div class="dark-card hover-lift">
                <h3 class="h5">Scalable bandwidth</h3>
                <p class="mb-0 text-soft">
                  Flexible bandwidth options help connect new branches and
                  workloads.
                </p>
              </div>
            </div>
            <div class="col-md-4 reveal">
              <div class="dark-card hover-lift">
                <h3 class="h5">Technical support</h3>
                <p class="mb-0 text-soft">
                  Technical support helps plan, activate, and maintain business
                  connectivity.
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Corporate request form. -->
      <section class="section-pad bg-soft" id="corporate-form">
        <div class="container">
          <div class="row g-5">
            <div class="col-lg-5 reveal">
              <span class="section-kicker">Get In Touch</span>
              <h2 class="section-title display-6">Request a corporate consultation</h2>
              <p class="section-lead">
                Share your site count, bandwidth target, static IP needs, and
                redundancy requirements. Agni can review the right service path.
              </p>
              <ul class="feature-list">
                <li>Bandwidth planning from 1 Mbps to 1 Gbps</li>
                <li>Redundancy and static IP review</li>
                <li>SLA discussion available on request</li>
              </ul>
            </div>
            <div class="col-lg-7 reveal">

              <p class="alert alert-info mb-3">Use fictional details only. This sample form sends and saves nothing.</p>
              <form method="post" autocomplete="off" class="soft-card" data-demo-form>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label" for="corpName">Name</label
                    ><input
                      class="form-control"
                      id="corpName"
                      type="text"
                      placeholder="Your name"
                    />
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="corpCompany">Company</label
                    ><input
                      class="form-control"
                      id="corpCompany"
                      type="text"
                      placeholder="Company name"
                    />
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="corpPhone">Phone</label
                    ><input
                      class="form-control"
                      id="corpPhone"
                      type="tel"
                      placeholder="+880"
                    />
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="corpBandwidth"
                      >Required Bandwidth</label
                    ><select class="form-select" id="corpBandwidth">
                      <option>10 Mbps to 50 Mbps</option>
                      <option>50 Mbps to 100 Mbps</option>
                      <option>100 Mbps to 1 Gbps</option>
                      <option>Custom requirement</option>
                    </select>
                  </div>
                  <div class="col-12">
                    <label class="form-label" for="corpMessage"
                      >Requirement</label
                    ><textarea
                      class="form-control"
                      id="corpMessage"
                      rows="5"
                      placeholder="Office locations, redundancy needs, static IP, SLA, or data connectivity requirement"
                    ></textarea>
                  </div>
                  <div class="col-12">
                    <button class="btn btn-agni" type="submit">
                      Preview request
                    </button>
                    <div class="finder-result" data-form-message aria-live="polite"></div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </section>

      <!-- FAQ with corrected, non-placeholder answers. -->
      <section class="section-pad bg-white">
        <div class="container">
          <div class="row mb-4">
            <div class="col-lg-8 reveal">
              <span class="section-kicker">FAQ</span>
              <h2 class="section-title display-6">
                Corporate internet questions
              </h2>
            </div>
          </div>
          <div class="row g-4">
            <div class="col-md-6 reveal">
              <div class="soft-card">
                <h3 class="h5">Is the connection uncapped?</h3>
                <p class="mb-0 text-muted-strong">
                  Corporate internet is designed for business use. Bandwidth,
                  contention, and service terms should be confirmed during the
                  consultation.
                </p>
              </div>
            </div>
            <div class="col-md-6 reveal">
              <div class="soft-card">
                <h3 class="h5">Can I host servers?</h3>
                <p class="mb-0 text-muted-strong">
                  Yes, static IP availability can support server, VPN, and
                  remote access use cases after technical review.
                </p>
              </div>
            </div>
            <div class="col-md-6 reveal">
              <div class="soft-card">
                <h3 class="h5">How long does installation take?</h3>
                <p class="mb-0 text-muted-strong">
                  Installation depends on site survey, access technology, and
                  redundancy needs.
                </p>
              </div>
            </div>
            <div class="col-md-6 reveal">
              <div class="soft-card">
                <h3 class="h5">What payment methods are available?</h3>
                <p class="mb-0 text-muted-strong">
                  Billing can be discussed during onboarding. Standard payment
                  support is also available from the Billing page.
                </p>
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
