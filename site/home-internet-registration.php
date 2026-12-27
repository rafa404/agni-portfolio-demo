<?php
$pageTitle = 'Agni Systems PLC - হোম ইন্টারনেট রেজিস্ট্রেশন';
$pageDescription = 'আগ্নি হোম ইন্টারনেট প্যাকেজ রেজিস্ট্রেশন ফর্ম, ঠিকানা যাচাই, এবং নমুনা তথ্য যাচাই।';
$currentPage = 'home-internet';
$bodyClass = 'home-registration-page';
$footerIntro = 'হোম ইন্টারনেট রেজিস্ট্রেশনের জন্য আগ্নি প্যাকেজ নির্বাচন, ঠিকানা যাচাই এবং সাপোর্ট সহায়তা প্রদান করে।';
$footerTagline = 'দ্রুত প্যাকেজ নির্বাচন, সহজ রেজিস্ট্রেশন।';

include_once __DIR__ . '/partials/home-package-data.php';

$homeRegSummaryKickerBn = $homeInternetContent['registration_summary_kicker_bn'] ?? 'সিলেক্টেড প্যাকেজ';
$homeRegSummaryTitleBn = $homeInternetContent['registration_summary_title_bn'] ?? 'প্যাকেজ সামারি';
$homeRegSelectedPackageLabelBn = $homeInternetContent['registration_selected_package_label_bn'] ?? 'নির্বাচিত প্যাকেজ';
$homeRegPackageSelectorLabelBn = $homeInternetContent['registration_package_selector_label_bn'] ?? 'প্যাকেজ ও ঠিকানা থেকে আপনার প্যাকেজ নির্বাচন করুন';

include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';

$hotlineHref = agni_config('hotline_href');
?>

    <main data-home-registration-page>

      <?php
      $pageKicker = agni_config('company_name_with_period', 'Agni Systems PLC.');
      $pageHeadingBlack = 'হোম ইন্টারনেট';
      $pageHeadingBlue = 'রেজিস্ট্রেশন';
      include __DIR__ . '/partials/page-title.php';
      ?>

      <section class="section-pad bg-white home-reg-hero">
        <div class="container">
          <span class="breadcrumb-lite"><a href="index.php">হোম</a> / হোম ইন্টারনেট রেজিস্ট্রেশন</span>
          <div class="row g-4 align-items-center">
            <div class="col-lg-8">
              <span class="section-kicker">অফলাইন ডেমো</span>
              <h2 class="section-title display-6">হোম ইন্টারনেট নিবন্ধনের ধাপগুলো দেখুন</h2>
              <p class="section-lead mb-0">
                প্যাকেজ বেছে নিয়ে নমুনা তথ্য দিয়ে নিবন্ধনের ধাপগুলো দেখুন।
              </p>
            </div>
            <div class="col-lg-4">
              <a class="btn btn-outline-agni w-100" href="home-internet.php#packages">প্যাকেজ তালিকায় ফিরে যান</a>
            </div>
          </div>
        </div>
      </section>

      <section class="section-pad bg-soft home-registration-section">
        <div class="container">

          <p class="alert alert-info mb-3">শুধু কাল্পনিক তথ্য ব্যবহার করুন। এই ডেমোতে কোনো আবেদন পাঠানো বা সংরক্ষণ করা হয় না।</p>
          <form method="post" autocomplete="off" class="home-reg-layout" data-home-registration-form novalidate>
            <div class="home-reg-side">
              <div class="home-reg-side-card">
                <span class="section-kicker"><?= htmlspecialchars($homeRegSummaryKickerBn, ENT_QUOTES, 'UTF-8'); ?></span>
                <h3 class="h5 mb-3"><?= htmlspecialchars($homeRegSummaryTitleBn, ENT_QUOTES, 'UTF-8'); ?></h3>

                <label class="form-label" for="homeRegPackageSideDisplay"><?= htmlspecialchars($homeRegSelectedPackageLabelBn, ENT_QUOTES, 'UTF-8'); ?></label>
                <div class="home-reg-display-box" id="homeRegPackageSideDisplay" data-home-package-side-display>--</div>

                <div class="home-reg-summary-list">
                  <div class="home-reg-summary-row">
                    <span>প্যাকেজ</span>
                    <strong data-home-summary-package>--</strong>
                  </div>
                  <div class="home-reg-summary-row">
                    <span>গ্রুপ</span>
                    <strong data-home-summary-group>--</strong>
                  </div>
                  <div class="home-reg-summary-row">
                    <span>গতি</span>
                    <strong data-home-summary-speed>--</strong>
                  </div>
                  <div class="home-reg-summary-row">
                    <span>মাসিক মূল্য</span>
                    <strong data-home-summary-price>--</strong>
                  </div>
                </div>

                <a class="btn btn-agni w-100" href="<?= agni_escape($hotlineHref); ?>"><i class="bi bi-telephone-outbound" aria-hidden="true"></i>হোম ইন্টারনেট সহায়তা</a>
                <small class="home-reg-side-note">এই ডেমোতে কল করা যাবে না।</small>
              </div>
            </div>

            <div class="home-reg-main">
              <div class="home-reg-main-card">
                <ol class="home-reg-steps" aria-label="রেজিস্ট্রেশন ধাপ">
                  <li class="is-active" data-home-step-marker="1">১. ঠিকানা ও প্যাকেজ তথ্য</li>
                  <li data-home-step-marker="2">২. ব্যক্তিগত তথ্য</li>
                  <li data-home-step-marker="3">৩. তথ্য যাচাই</li>
                </ol>

                <input type="hidden" name="selected_package" data-home-selected-package value="" />

                <section class="home-reg-step is-active" data-home-reg-step="1">
                  <h3 class="h4 mb-3">প্যাকেজ ও ঠিকানার তথ্য</h3>

                  <div class="row g-3">
                    <div class="col-12">
                      <label class="form-label" for="homeRegPackageStep"><?= htmlspecialchars($homeRegPackageSelectorLabelBn, ENT_QUOTES, 'UTF-8'); ?></label>
                      <div class="home-reg-select-wrap">
                        <select class="form-select home-reg-select" id="homeRegPackageStep" data-home-package-select="step" required>
                          <?php foreach ($homeRegistrationPackageGroups as $group): ?>
                            <optgroup label="<?= htmlspecialchars($group['label_bn'], ENT_QUOTES, 'UTF-8'); ?>">
                              <?php foreach ($group['packages'] as $package): ?>
                                <option
                                  value="<?= htmlspecialchars($package['id'], ENT_QUOTES, 'UTF-8'); ?>"
                                  data-package-name="<?= htmlspecialchars($package['name_bn'], ENT_QUOTES, 'UTF-8'); ?>"
                                  data-package-group="<?= htmlspecialchars($package['group_bn'], ENT_QUOTES, 'UTF-8'); ?>"
                                  data-package-speed="<?= htmlspecialchars($package['speed_bn'], ENT_QUOTES, 'UTF-8'); ?>"
                                  data-package-price="<?= htmlspecialchars($package['price_bn'], ENT_QUOTES, 'UTF-8'); ?>"
                                >
                                  <?= htmlspecialchars($package['name_with_price_bn'], ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                              <?php endforeach; ?>
                            </optgroup>
                          <?php endforeach; ?>
                        </select>
                        <span class="home-reg-select-indicator" aria-hidden="true"><i class="bi bi-chevron-down"></i></span>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <label class="form-label" for="homeRegCity">জেলা নির্বাচন করুন <span class="required-mark">*</span></label>
                      <div class="home-reg-select-wrap">
                        <select class="form-select home-reg-select" id="homeRegCity" data-home-location-city required>
                          <option value="">জেলা নির্বাচন করুন</option>
                          <?php foreach ($homeRegistrationDistricts as $district): ?>
                            <option value="<?= htmlspecialchars($district['district_en'], ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($district['district_bn'], ENT_QUOTES, 'UTF-8'); ?></option>
                          <?php endforeach; ?>
                        </select>
                        <span class="home-reg-select-indicator" aria-hidden="true"><i class="bi bi-chevron-down"></i></span>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <label class="form-label" for="homeRegAreaSelect">এলাকা নির্বাচন করুন <span class="required-mark">*</span></label>
                      <div class="home-reg-select-wrap">
                        <select class="form-select home-reg-select" id="homeRegAreaSelect" data-home-location-area required disabled>
                          <option value="">প্রথমে জেলা নির্বাচন করুন</option>
                        </select>
                        <span class="home-reg-select-indicator" aria-hidden="true"><i class="bi bi-chevron-down"></i></span>
                      </div>
                      <small class="home-reg-helper-text" data-home-area-helper>প্রথমে জেলা নির্বাচন করলে সংশ্লিষ্ট বাস্তব সেবা-এলাকা তালিকা এখানে দেখা যাবে।</small>
                    </div>

                    <div class="col-md-6">
                      <label class="form-label" for="homeRegFlat">ফ্ল্যাট / অ্যাপার্টমেন্ট নং <span class="required-mark">*</span></label>
                      <input class="form-control home-reg-input" id="homeRegFlat" name="flat_no" type="text" maxlength="60" required />
                    </div>

                    <div class="col-md-6">
                      <label class="form-label" for="homeRegHouse">বাড়ি নং</label>
                      <input class="form-control home-reg-input home-reg-input-emphasis" id="homeRegHouse" name="house_no" type="text" maxlength="60" />
                    </div>

                    <div class="col-md-6">
                      <label class="form-label" for="homeRegRoad">রোড নং <span class="required-mark">*</span></label>
                      <input class="form-control home-reg-input home-reg-input-emphasis" id="homeRegRoad" name="road_no" type="text" maxlength="60" required />
                    </div>

                    <div class="col-12">
                      <label class="form-label" for="homeRegLandmark">Landmark/Other info regarding your location: আপনার অবস্থান সম্পর্কিত ল্যান্ডমার্ক / অন্যান্য তথ্য</label>
                      <textarea class="form-control home-reg-input home-reg-textarea home-reg-input-emphasis" id="homeRegLandmark" name="landmark_info" rows="3" maxlength="350"></textarea>
                    </div>
                  </div>

                  <div class="home-reg-actions">
                    <button class="btn btn-agni" type="button" data-home-next-step="1">পরবর্তী</button>
                  </div>
                </section>

                <section class="home-reg-step" data-home-reg-step="2">
                  <h3 class="h4 mb-3">ব্যক্তিগত তথ্য</h3>

                  <div class="row g-3">
                    <div class="col-md-6">
                      <label class="form-label" for="homeRegName">পূর্ণ নাম <span class="required-mark">*</span></label>
                      <input class="form-control home-reg-input" id="homeRegName" name="full_name" type="text" required maxlength="120" />
                    </div>

                    <div class="col-md-6">
                      <label class="form-label" for="homeRegEmail">ইমেইল</label>
                      <input class="form-control home-reg-input" id="homeRegEmail" name="email" type="email" inputmode="email" maxlength="120" />
                    </div>

                    <div class="col-md-6">
                      <label class="form-label" for="homeRegMobile">মোবাইল নম্বর <span class="required-mark">*</span></label>
                      <input
                        class="form-control home-reg-input"
                        id="homeRegMobile"
                        name="mobile"
                        type="tel"
                        inputmode="tel"
                        autocomplete="off"
                        placeholder="01XXXXXXXXX বা +8801XXXXXXXXX"
                        required
                      />
                    </div>

                  </div>

                  <div class="home-reg-actions">
                    <button class="btn btn-outline-agni" type="button" data-home-prev-step="1">পূর্ববর্তী</button>
                    <button class="btn btn-agni" type="button" data-home-next-step="2">পরবর্তী</button>
                  </div>
                </section>

                <section class="home-reg-step" data-home-reg-step="3">
                  <h3 class="h4 mb-3">তথ্য যাচাই</h3>
                  <p class="text-muted-strong mb-3">
                    নিচের নমুনা তথ্য যাচাই করুন।
                  </p>

                  <div class="home-reg-confirm-grid">
                    <div class="home-reg-confirm-item">
                      <span>নির্বাচিত প্যাকেজ</span>
                      <strong data-home-confirm-package>--</strong>
                    </div>
                    <div class="home-reg-confirm-item">
                      <span>জেলা</span>
                      <strong data-home-confirm-location>--</strong>
                    </div>
                    <div class="home-reg-confirm-item">
                      <span>এলাকা</span>
                      <strong data-home-confirm-area>--</strong>
                    </div>
                    <div class="home-reg-confirm-item">
                      <span>মোবাইল</span>
                      <strong data-home-confirm-mobile>--</strong>
                    </div>
                  </div>

                  <div class="home-reg-actions">
                    <button class="btn btn-outline-agni" type="button" data-home-prev-step="2">পূর্ববর্তী</button>
                    <button class="btn btn-agni" type="submit">ডেমো শেষ করুন</button>
                  </div>
                </section>

                <div class="home-reg-feedback is-hidden" data-home-reg-feedback aria-live="polite"></div>
              </div>
            </div>
          </form>
        </div>
      </section>

      <script id="homeRegLocationData" type="application/json"><?= agni_json_encode($homeRegistrationAreasByDistrict); ?></script>
      <script id="homeRegLegacyPackageMap" type="application/json"><?= agni_json_encode($homeLegacyPackageMap); ?></script>
    </main>

<?php
include __DIR__ . '/partials/support-cta.php';
include __DIR__ . '/partials/footer.php';
?>
