<?php
require_once __DIR__ . '/site.php';

$pageTitle = $pageTitle ?? agni_config('default_title', 'Agni Systems PLC - Internet Service Provider');
$pageDescription = $pageDescription ?? agni_config('default_description', 'Agni Systems PLC internet, data, cloud, hosting, email, and telephony services in Bangladesh.');
$pageImage = $pageImage ?? agni_config('default_social_image', 'assets/img/agni_logo.png');
$pageType = $pageType ?? 'website';
$canonicalUrl = $canonicalUrl ?? agni_current_canonical_url();
$socialImageUrl = agni_url($pageImage);
$bodyClass = trim($bodyClass ?? '');
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Portfolio demo · <?= agni_escape($pageTitle); ?></title>
    <meta
      name="description"
      content="<?= agni_escape($pageDescription); ?>"
    />
    <meta property="og:title" content="<?= agni_escape($pageTitle); ?>" />
    <meta property="og:description" content="<?= agni_escape($pageDescription); ?>" />
    <meta property="og:image" content="<?= agni_escape($socialImageUrl); ?>" />
    <meta property="og:type" content="<?= agni_escape($pageType); ?>" />
    <meta property="og:site_name" content="<?= agni_escape(agni_config('site_name', 'Agni Systems PLC')); ?>" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?= agni_escape($pageTitle); ?>" />
    <meta name="twitter:description" content="<?= agni_escape($pageDescription); ?>" />
    <meta name="twitter:image" content="<?= agni_escape($socialImageUrl); ?>" />
    <link
      rel="icon"
      type="image/png"
      href="<?= agni_escape(agni_config('favicon', 'assets/images/logo/agni-favicon.png')); ?>"
    />
    <link
      rel="stylesheet"
      href="assets/vendor/bootstrap/css/bootstrap.min.css"
    />
    <link
      rel="stylesheet"
      href="assets/vendor/bootstrap-icons/font/bootstrap-icons.min.css"
    />
    <link rel="stylesheet" href="assets/vendor/animate/animate.min.css" />
    <link rel="stylesheet" href="assets/css/style.css?v=<?= agni_escape(agni_asset_version('assets/css/style.css')); ?>" />
    <meta name="robots" content="noindex, nofollow" />
  </head>
  <body<?= $bodyClass !== '' ? ' class="' . agni_escape($bodyClass) . '"' : ''; ?>>

<aside class="portfolio-notice" aria-label="Portfolio demo"><strong>Agni · Portfolio demo</strong> &nbsp; Sample details only. No requests, orders or payments are sent.</aside>
