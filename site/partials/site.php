<?php
// Static examples. Keep all external services disabled.

if (!isset($agniConfig) || !is_array($agniConfig)) {
  $agniConfig = [
    'company_name' => 'Agni Systems PLC',
    'company_name_with_period' => 'Agni Systems PLC.',
    'site_name' => 'Agni Systems PLC',
    'base_url' => '',

    'default_title' => 'Agni Systems PLC - Internet Service Provider',
    'default_description' => 'Agni Systems PLC provides home broadband, corporate internet, data connectivity, cloud, VPS, email, hosting, and IP telephony services in Bangladesh.',
    'default_social_image' => 'assets/img/agni_logo.png',
    'favicon' => 'assets/images/logo/agni-favicon.png',
    'logo' => 'assets/img/agni_logo.png',

    'hotline' => 'Demo only',
    'hotline_bn' => 'অফলাইন',
    'phone_display' => 'Demo only',
    'phone_readable' => 'Demo only',
    'phone_href' => '#',
    'hotline_href' => '#',
    'customer_care_email' => 'support@example.invalid',
    'customer_care_mailto' => '#',
    'address' => 'Contact details are disabled in this demo',

    'login_url' => '#',
    'contact_url' => 'contact.php',
    'contact_form_url' => 'contact.php#contact-form',
    'contact_map_url' => 'contact.php#contact-map',
    'office_url' => 'contact.php#office',
  ];
}

if (!function_exists('agni_config')) {
  function agni_config(string $key, $default = null)
  {
    global $agniConfig;
    return $agniConfig[$key] ?? $default;
  }
}

if (!function_exists('agni_escape')) {
  function agni_escape($value): string
  {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
  }
}

if (!function_exists('agni_json_encode')) {
  function agni_json_encode($value): string
  {
    $json = json_encode(
      $value,
      JSON_UNESCAPED_SLASHES
      | JSON_UNESCAPED_UNICODE
      | JSON_HEX_TAG
      | JSON_HEX_AMP
      | JSON_HEX_APOS
      | JSON_HEX_QUOT
    );

    return $json === false ? 'null' : $json;
  }
}

if (!function_exists('agni_asset_version')) {
  function agni_asset_version(string $path): string
  {
    $assetPath = dirname(__DIR__) . '/' . ltrim($path, '/\\');

    return is_file($assetPath) ? substr(hash_file('sha256', $assetPath), 0, 10) : '1';
  }
}

if (!function_exists('agni_url')) {
  function agni_url(string $path = ''): string
  {
    if (preg_match('#^https?://#i', $path)) {
      return $path;
    }

    $baseUrl = rtrim((string) agni_config('base_url'), '/');
    $cleanPath = ltrim($path, '/');

    if ($baseUrl === '') {
      return $cleanPath;
    }

    return $cleanPath === '' ? $baseUrl . '/' : $baseUrl . '/' . $cleanPath;
  }
}

if (!function_exists('agni_current_canonical_url')) {
  function agni_current_canonical_url(): string
  {
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    if ($requestPath === '/' || preg_match('#(^|/)index\.php$#i', $requestPath)) {
      return agni_url('');
    }

    $requestPath = $requestPath === '/' ? '' : ltrim($requestPath, '/');

    return agni_url($requestPath);
  }
}


// Embed local artwork in its HTML attribute. The preview disallows network requests.
function agni_preview_logo(string $file): string
{
  if (!preg_match('/^[a-zA-Z0-9 -]+\.json$/D', $file)) {
    return '';
  }
  $path = dirname(__DIR__) . '/assets/images/logo/' . $file;
  return is_file($path) ? agni_escape(file_get_contents($path)) : '';
}
