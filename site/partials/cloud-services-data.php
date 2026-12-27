<?php
// Shared Cloud Services page data.
// Keep page copy, media references, service blocks, and package cards centralized here.
require_once __DIR__ . '/site.php';

$agniContactUrl = agni_config('contact_url', 'contact.php');
$agniContactFormUrl = agni_config('contact_form_url', 'contact.php#contact-form');
$agniHotlineHref = agni_config('hotline_href');

if (!function_exists('agni_cloud_asset_url')) {
  function agni_cloud_asset_url(string $filename): string
  {
    return 'assets/images/services/' . rawurlencode($filename);
  }
}

if (!function_exists('agni_cloud_pick_packages')) {
  function agni_cloud_pick_packages(array $catalog, array $ids): array
  {
    $indexed = [];
    foreach ($catalog as $package) {
      if (!isset($package['id'])) {
        continue;
      }

      $indexed[$package['id']] = $package;
    }

    $selected = [];
    foreach ($ids as $id) {
      if (isset($indexed[$id])) {
        $selected[] = $indexed[$id];
      }
    }

    return $selected;
  }
}

$cloudServicesHero = [
  'kicker' => 'Cloud Services',
  'title_black' => 'Business cloud',
  'title_blue' => 'for smarter teams',
  'description' => 'Agni helps businesses launch professional email, collaboration suites, hosted mail, and inbox protection through one clear service path.',
  'points' => [
    'Google Workspace and Microsoft 365 rollout support',
    'Hosted business mail and Bangladesh-focused email options',
    'Barracuda filtering for stronger inbox protection',
  ],
  'primary_cta' => [
    'label' => 'Get Started',
    'href' => $agniContactFormUrl,
  ],
  'secondary_cta' => [
    'label' => 'Talk to an Expert',
    'href' => $agniHotlineHref,
  ],
  'support_cta' => [
    'label' => 'Contact Us',
    'href' => $agniContactUrl,
  ],
  'visual_src' => 'assets/images/services/vps.png',
      'visual_alt' => 'Illustration of cloud infrastructure',
];

$cloudServicesIntroCards = [
  [
    'icon' => 'bi-envelope-at',
    'title' => 'Branded mailboxes',
    'text' => 'Launch company-domain email for leadership, sales, operations, and customer service with a more professional brand presence.',
  ],
  [
    'icon' => 'bi-people',
    'title' => 'Team collaboration',
    'text' => 'Connect email, meetings, file sharing, and day-to-day communication in a workflow that is easier for teams to adopt.',
  ],
  [
    'icon' => 'bi-shield-check',
    'title' => 'Inbox security',
    'text' => 'Reduce spam, phishing, and risky mail exposure with filtering, policy support, and a cleaner security layer.',
  ],
  [
    'icon' => 'bi-hdd-network',
    'title' => 'Hosted options',
    'text' => 'Choose global suites or locally managed email depending on your users, support preference, and operating model.',
  ],
];

$googleBusinessEmailHero = [
  'kicker' => 'Google Workspace',
  'title_black' => 'Professional Gmail',
  'title_blue' => 'for your business',
  'description' => 'Give your team company-domain email, collaboration, and storage in a Google-powered workplace that is easy to use and easy to scale.',
  'points' => [
    'Business Gmail on your own domain',
    'Meet, Chat, Drive, and shared productivity tools',
    'Agni support for plan selection and setup guidance',
  ],
  'info_title' => 'A practical fit for',
  'info_text' => 'Organizations that want a familiar cloud workspace for communication, meetings, documents, and day-to-day team coordination.',
  'primary_cta' => [
    'label' => 'Request Email Setup',
    'href' => $agniContactFormUrl,
  ],
  'secondary_cta' => [
    'label' => 'Talk to an Expert',
    'href' => $agniHotlineHref,
  ],
];

$googleBusinessEmailStories = [
  [
    'id' => 'workspace-chat',
    'eyebrow' => 'Team Coordination',
    'title' => 'Keep conversations closer to the work',
    'description' => 'Google Chat helps teams move from email updates to project coordination without switching between disconnected tools all day.',
    'bullets' => [
      'Shared spaces for project, department, and client coordination',
      'Cleaner follow-up around files, messages, and team updates',
      'Useful for distributed, hybrid, and office-based teams',
    ],
    'cta_label' => 'Talk to Agni',
    'cta_href' => $agniContactFormUrl,
    'media_src' => 'assets/images/services/vps.png',
      'media_alt' => 'Cloud hosting illustration',
  ],
  [
    'id' => 'gmail-search',
    'eyebrow' => 'Faster Mail Search',
    'title' => 'Help users reach the right message sooner',
    'description' => 'A smarter mailbox experience helps users pull up important conversations, shared files, and key follow-ups with less wasted time.',
    'bullets' => [
      'Improve response speed for client-facing and internal teams',
      'Reduce time spent searching old threads and attachments',
      'Make day-to-day inbox management more efficient',
    ],
    'cta_label' => 'Compare Plans',
    'cta_href' => '#google-business-email-packages',
    'media_src' => 'assets/images/services/Mobile-img(agni-talk).png',
      'media_alt' => 'Mobile communication illustration',
  ],
  [
    'id' => 'email-sharing',
    'eyebrow' => 'Connected Workflow',
    'title' => 'Turn key emails into visible team action',
    'description' => 'Share important messages into team conversations so the right people can review, align, and respond without fragmented handoffs.',
    'bullets' => [
      'Move critical mail into the right team discussion quickly',
      'Keep stakeholders aligned around one source message',
      'Support cleaner decision-making across departments',
    ],
    'cta_label' => 'Request Setup',
    'cta_href' => $agniContactFormUrl,
    'media_src' => 'assets/images/services/vps.png',
      'media_alt' => 'Virtual server illustration',
  ],
];

$cloudServiceBlocks = [
  [
    'id' => 'google-business-mail',
    'kicker' => 'Google Workspace',
    'title' => 'Google Business Mail / Google Workspace',
    'description' => 'Deploy professional Gmail on your company domain with the collaboration tools most teams already understand and adopt quickly.',
    'bullets' => [
      'Company-domain business email',
      'Meet, Chat, Drive, Docs, and shared collaboration tools',
      'User onboarding and rollout guidance through Agni',
      'Suitable for growing teams that need simple administration',
    ],
    'panel_title' => 'Best for',
    'panel_text' => 'Organizations that want a familiar, cloud-first workplace for email, meetings, shared documents, and distributed teamwork.',
    'panel_points' => [
      'Fast onboarding for new users',
      'Flexible plans for small and mid-sized teams',
      'Clean migration path from legacy mailboxes',
    ],
    'cta_label' => 'View Google Plans',
    'cta_href' => 'google-business-email.php',
    'icon' => 'bi-grid-3x3-gap',
  ],
  [
    'id' => 'microsoft-365',
    'kicker' => 'Microsoft 365',
    'title' => 'Microsoft 365 Solutions',
    'description' => 'Bring business email, cloud productivity, and Microsoft-based collaboration into a managed setup that supports office, hybrid, and remote teams.',
    'bullets' => [
      'Business email with Microsoft-based workflow support',
      'Cloud apps and shared storage options for teams',
      'License guidance for user count, mailbox, and collaboration needs',
      'A practical fit for Outlook and Microsoft-first workplaces',
    ],
    'panel_title' => 'Best for',
    'panel_text' => 'Businesses that rely on Microsoft productivity tools and want email, documents, and collaboration under one managed subscription path.',
    'panel_points' => [
      'Mailbox and user planning',
      'Flexible licensing for mixed teams',
      'Support for staged deployment and growth',
    ],
    'cta_label' => 'View Microsoft Plans',
    'cta_href' => 'microsoft-365-solutions.php',
    'icon' => 'bi-windows',
  ],
  [
    'id' => 'business-mail-solution',
    'kicker' => 'Hosted Mail',
    'title' => 'Business Mail Solution',
    'description' => 'Choose a focused mailbox solution when your organization needs branded email without adopting a full productivity suite from day one.',
    'bullets' => [
      'Custom domain mailbox setup',
      'Practical mail options for smaller teams and departments',
      'Mailbox planning based on usage, growth, and support needs',
      'Straightforward entry point for professional communication',
    ],
    'panel_title' => 'Best for',
    'panel_text' => 'Teams that want dependable business email first, with the freedom to expand into broader collaboration tools later.',
    'panel_points' => [
      'Clean branded mail identity',
      'Scalable mailbox planning',
      'Consultation-led setup with Agni',
    ],
    'cta_label' => 'Request Business Mail',
    'cta_href' => $agniContactFormUrl,
    'icon' => 'bi-envelope-check',
  ],
  [
    'id' => 'bd-email-solution',
    'kicker' => 'Local Hosting Option',
    'title' => 'BD Email Solution',
    'description' => 'Use a locally managed email hosting path when you need custom-domain mailboxes, practical control, and a Bangladesh-focused support conversation.',
    'bullets' => [
      'Linux and cPanel-based email hosting workflow',
      'Custom domain mailbox support',
      'Flexible planning for organizations that prefer hosted mail control',
      'Suitable for teams comparing local and global mail platforms',
    ],
    'panel_title' => 'Best for',
    'panel_text' => 'Businesses looking for a locally managed email option with practical mailbox administration and a direct support relationship.',
    'panel_points' => [
      'Custom domain setup assistance',
      'Hosted mailbox management support',
      'Editable plan scope based on organization size',
    ],
    'cta_label' => 'Request BD Email',
    'cta_href' => $agniContactFormUrl,
    'icon' => 'bi-globe2',
  ],
  [
    'id' => 'barracuda-email-filtering',
    'kicker' => 'Email Security',
    'title' => 'Barracuda Email Filtering Service',
    'description' => 'Add a stronger protection layer in front of your inboxes with email filtering that helps reduce spam, malware, phishing, and risky outbound activity.',
    'bullets' => [
      'Spam, phishing, and malware filtering',
      'Inbound and outbound email protection',
      'Policy-led security support for business mail environments',
      'Helpful for organizations that need stronger inbox hygiene',
    ],
    'panel_title' => 'Best for',
    'panel_text' => 'Businesses that want stronger inbox protection, cleaner mail flow, and a better first line of defense for user communication.',
    'panel_points' => [
      'Threat reduction before mail reaches users',
      'Security-minded continuity planning',
      'Support for controlled policy management',
    ],
    'cta_label' => 'Request Filtering Support',
    'cta_href' => $agniContactFormUrl,
    'icon' => 'bi-shield-lock',
  ],
];

$googleBusinessMailPackages = [
  [
    'id' => 'google-starter',
    'suite' => 'Google Workspace',
    'plan' => 'Starter',
    'price_display' => '$6 USD',
    'billing_basis' => 'Per user / month',
    'features' => [
      'Custom and secure business email',
      '100 participant video meetings',
      '30 GB cloud storage per user',
      'Security and management controls',
      'Standard support',
    ],
    'cta_label' => 'Request Setup',
    'cta_href' => $agniContactFormUrl,
  ],
  [
    'id' => 'google-standard',
    'suite' => 'Google Workspace',
    'plan' => 'Standard',
    'price_display' => '$12 USD',
    'billing_basis' => 'Per user / month',
    'features' => [
      'Custom and secure business email',
      '150 participant video meetings with recording',
      '2 TB cloud storage per user',
      'Security and management controls',
      'Enhanced support upgrade option',
    ],
    'cta_label' => 'Request Setup',
    'cta_href' => $agniContactFormUrl,
  ],
  [
    'id' => 'google-business-plus',
    'suite' => 'Google Workspace',
    'plan' => 'Business Plus',
    'price_display' => '$18 USD',
    'billing_basis' => 'Per user / month',
    'features' => [
      'Custom and secure business email',
      '250 participant meetings with recording and attendance tracking',
      '5 TB cloud storage per user',
      'Advanced security, retention, and endpoint controls',
      'Enhanced support upgrade option',
    ],
    'cta_label' => 'Request Setup',
    'cta_href' => $agniContactFormUrl,
  ],
  [
    'id' => 'google-individual',
    'suite' => 'Google Workspace',
    'plan' => '@agni.com Individual',
    'price_display' => 'BDT 7200',
    'billing_basis' => 'Per user / year',
    'features' => [
      'Custom and secure business email',
      '100 participant video meetings',
      '1 TB cloud storage per user',
    ],
    'cta_label' => 'Request Setup',
    'cta_href' => $agniContactFormUrl,
  ],
];

$microsoft365Packages = [
  [
    'id' => 'microsoft-kiosk',
    'suite' => 'Microsoft 365',
    'plan' => 'Exchange Online Kiosk',
    'price_display' => 'BDT 350',
    'billing_basis' => 'Per user / month',
    'features' => [
      '2 GB mailbox',
      'Lightweight business email access',
      'Practical entry option for basic mailbox needs',
    ],
    'cta_label' => 'Request Setup',
    'cta_href' => $agniContactFormUrl,
  ],
  [
    'id' => 'microsoft-business-basic',
    'suite' => 'Microsoft 365',
    'plan' => 'Business Basic',
    'price_display' => 'BDT 450',
    'billing_basis' => 'Per user / month',
    'features' => [
      '50 GB mailbox',
      '1 TB storage',
      'Business email and cloud collaboration workflow',
      'Suitable for growing teams with shared file needs',
    ],
    'cta_label' => 'Request Setup',
    'cta_href' => $agniContactFormUrl,
  ],
  [
    'id' => 'microsoft-business-standard',
    'suite' => 'Microsoft 365',
    'plan' => 'Business Standard',
    'price_display' => 'BDT 1200',
    'billing_basis' => 'Per user / month',
    'features' => [
      'Business email for Microsoft-based teams',
      'Broader productivity app workflow support',
      'Collaboration-ready licensing for active users',
      'Fit for organizations scaling beyond basic mail',
    ],
    'cta_label' => 'Request Setup',
    'cta_href' => $agniContactFormUrl,
  ],
];

$cloudServicePricingPackages = array_merge($googleBusinessMailPackages, $microsoft365Packages);
$cloudServicesPricingGroups = [
  [
    'id' => 'google-workspace',
    'label' => 'Google Workspace Plans',
    'note' => 'For businesses that want company-domain Gmail, collaboration, storage, and a familiar cloud workspace.',
    'packages' => agni_cloud_pick_packages(
      $cloudServicePricingPackages,
      ['google-starter', 'google-standard', 'google-business-plus']
    ),
  ],
  [
    'id' => 'microsoft-365',
    'label' => 'Microsoft 365 Plans',
    'note' => 'For teams that want Microsoft-based email, cloud productivity, and flexible licensing options.',
    'packages' => agni_cloud_pick_packages(
      $cloudServicePricingPackages,
      ['microsoft-kiosk', 'microsoft-business-basic', 'microsoft-business-standard']
    ),
  ],
];

$cloudServicesFeaturedPricing = agni_cloud_pick_packages(
  $cloudServicePricingPackages,
  [
    'google-starter',
    'google-standard',
    'google-business-plus',
    'microsoft-kiosk',
    'microsoft-business-basic',
    'microsoft-business-standard',
  ]
);

$cloudServicesPricingNote = 'Custom quotation is available for Business Mail Solution, BD Email Solution, and Barracuda filtering based on users, mailbox scope, policy, and support requirements.';

$cloudServicesBottomCta = [
  'title' => 'Need help choosing the right cloud solution?',
  'description' => 'Talk to the Agni team for a practical recommendation on business email, collaboration rollout, hosted mail, and email security.',
  'actions' => [
    ['label' => 'Get Started', 'href' => $agniContactFormUrl, 'style' => 'primary'],
    ['label' => 'Contact Us', 'href' => $agniContactUrl, 'style' => 'outline'],
    ['label' => 'Talk to an Expert', 'href' => $agniHotlineHref, 'style' => 'outline'],
  ],
];
