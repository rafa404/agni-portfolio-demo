<?php
$pageTitle = 'Agni Systems PLC - Billing';
$pageDescription = 'Browser-only billing form with fictional examples.';
$currentPage = 'billing';
$bodyClass = '';


include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/header.php';
?>

    <main>

      <?php
      $pageKicker = agni_config('company_name_with_period', 'Agni Systems PLC.');
      $pageHeadingBlack = 'Billing';
      $pageHeadingBlue = 'Support';
      include __DIR__ . '/partials/page-title.php';
      ?>

  <section class="section-pad bg-soft">
    <div class="container">
      <span class="section-kicker">Training example</span>
      <h2 class="section-title display-6">Try a sample billing reference</h2>
      <p class="section-lead">Use a made-up customer ID and a fictional reference. This form cannot accept payments, check a balance or send a support request.</p>
    </div>
  </section>
      <!-- Billing Form Start: payment reference fields; validation is in assets/js/main.js. -->
      <section class="section-pad bg-white">
        <div class="container">
          <div class="row g-5 align-items-start">
            <div class="col-lg-5 reveal">
              <span class="section-kicker">Payment Support</span>
              <h2 class="section-title display-6">Check a sample payment reference</h2>
              <p class="section-lead">
                Use a made-up customer ID and transaction reference to try the form.
              </p>
            </div>
            <div class="col-lg-7 reveal">

              <p class="alert alert-info mb-3">Use fictional details only. This sample form sends and saves nothing.</p>
              <form method="post" autocomplete="off" class="contact-form-panel billing-support-form" data-billing-form novalidate>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label" for="billingName">Name *</label>
                    <input
                      class="form-control"
                      id="billingName"
                      type="text"
                      autocomplete="off"
                      placeholder="Customer name"
                      required
                    />
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="customerId">Customer ID *</label>
                    <input
                      class="form-control"
                      id="customerId"
                      type="text"
                      placeholder="Customer ID"
                      required
                    />
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="method">Payment Method *</label>
                    <select class="form-select" id="method" required>
                      <option value="" selected>Select payment method</option>
                      <option>bKash</option>
                      <option>Nagad</option>
                      <option>Card</option>
                      <option>Bank Transfer</option>
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="transactionId">Transaction ID *</label>
                    <input
                      class="form-control"
                      id="transactionId"
                      type="text"
                      placeholder="Reference number"
                      required
                    />
                  </div>
                  <div class="col-md-6">
                    <label class="form-label" for="paymentAmount">Amount *</label>
                    <input
                      class="form-control"
                      id="paymentAmount"
                      type="text"
                      inputmode="numeric"
                      pattern="[0-9]*"
                      autocomplete="off"
                      placeholder="Paid amount"
                      required
                    />
                  </div>
                  <div class="col-12">
                    <label class="form-label" for="billingNote">Note</label>
                    <textarea
                      class="form-control"
                      id="billingNote"
                      rows="4"
                      placeholder="Add payment date, amount, or issue details"
                    ></textarea>
                  </div>
                  <div class="col-12 text-center">
                    <button class="btn btn-agni" type="submit">
                      Check sample reference
                    </button>
                    <div class="finder-result" data-form-message aria-live="polite"></div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </section>
      <!-- Billing Form End -->
    </main>

<?php
include __DIR__ . '/partials/support-cta.php';
include __DIR__ . '/partials/footer.php';
?>
