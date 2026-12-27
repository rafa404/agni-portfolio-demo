<?php
require_once __DIR__ . '/site.php';

// Page Title Strip edit point:
// Pages set these three variables before including this partial.
$pageKicker = $pageKicker ?? agni_config('company_name_with_period', 'Agni Systems PLC.');
$pageHeadingBlack = $pageHeadingBlack ?? '';
$pageHeadingBlue = $pageHeadingBlue ?? '';
?>
      <!-- Page Title Strip Start: shared inner-page H1/banner title. -->
      <section class="page-title-strip">
        <div class="container">
          <p class="page-company"><?= htmlspecialchars($pageKicker, ENT_QUOTES, 'UTF-8'); ?></p>
          <h1 class="page-title">
            <span class="title-black"><?= htmlspecialchars($pageHeadingBlack, ENT_QUOTES, 'UTF-8'); ?></span>
            <span class="title-blue"><?= htmlspecialchars($pageHeadingBlue, ENT_QUOTES, 'UTF-8'); ?></span>
          </h1>
        </div>
      </section>
      <!-- Page Title Strip End -->
