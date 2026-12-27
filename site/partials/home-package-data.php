<?php
// Shared Home Internet package/location data for pricing and registration.
// Keep this file as the single source for package-speed-price mapping.

if (!function_exists('agni_to_bn_digits')) {
  function agni_to_bn_digits(string $value): string
  {
    return strtr($value, [
      '0' => '০',
      '1' => '১',
      '2' => '২',
      '3' => '৩',
      '4' => '৪',
      '5' => '৫',
      '6' => '৬',
      '7' => '৭',
      '8' => '৮',
      '9' => '৯',
    ]);
  }
}

if (!function_exists('agni_format_bdt_bn')) {
  function agni_format_bdt_bn(int $amount): string
  {
    return '৳ ' . agni_to_bn_digits(number_format($amount));
  }
}

$homeInternetContent = [
  'pricing_kicker_bn' => 'হোম ব্রডব্যান্ড',
  'pricing_title_bn' => 'হোম ইন্টারনেট প্যাকেজসমূহ',
  'pricing_subtitle_bn' => 'মাত্র কয়েক সেকেন্ডে প্যাকেজের নাম, গতি, মাসিক মূল্য ও রেজিস্ট্রেশন অপশন',
  'pricing_vat_note_bn' => 'সকল প্যাকেজে ৫% ভ্যাট প্রযোজ্য',
  'registration_summary_kicker_bn' => 'সিলেক্টেড প্যাকেজ',
  'registration_summary_title_bn' => 'প্যাকেজ সামারি',
  'registration_selected_package_label_bn' => 'নির্বাচিত প্যাকেজ',
  'registration_package_selector_label_bn' => 'প্যাকেজ ও ঠিকানা থেকে আপনার প্যাকেজ নির্বাচন করুন',
];

$homePackageBase = [
  ['code' => 'Bina LIGHT', 'speed_mbps' => 10, 'price_bdt' => 350],
  ['code' => 'Shikha LIGHT', 'speed_mbps' => 20, 'price_bdt' => 450],
  ['code' => 'Rashmi LIGHT', 'speed_mbps' => 25, 'price_bdt' => 500],
  ['code' => 'Kiran LIGHT', 'speed_mbps' => 30, 'price_bdt' => 550],
  ['code' => 'Druti LIGHT', 'speed_mbps' => 35, 'price_bdt' => 600],
  ['code' => 'Bina PRO', 'speed_mbps' => 40, 'price_bdt' => 650],
  ['code' => 'Shikha PRO', 'speed_mbps' => 50, 'price_bdt' => 750],
  ['code' => 'Rashmi PRO', 'speed_mbps' => 60, 'price_bdt' => 850],
  ['code' => 'Kiran PRO', 'speed_mbps' => 70, 'price_bdt' => 950],
  ['code' => 'Druti PRO', 'speed_mbps' => 80, 'price_bdt' => 1050],
  ['code' => 'Bina MAX', 'speed_mbps' => 100, 'price_bdt' => 1200],
  ['code' => 'Shikha MAX', 'speed_mbps' => 125, 'price_bdt' => 1500],
  ['code' => 'Rashmi MAX', 'speed_mbps' => 150, 'price_bdt' => 1800],
];

$homePackageGroupSpecs = [
  [
    'key' => 'light',
    'label_bn' => 'লাইট',
    'short_note_bn' => 'হালকা ব্যবহার, স্টাডি ও দৈনন্দিন ব্রাউজিংয়ের জন্য।',
    'registration_order' => 1,
    'plans' => [
      ['slug' => 'bina', 'name_bn' => 'বীনা', 'base_index' => 0],
      ['slug' => 'shikha', 'name_bn' => 'শিখা', 'base_index' => 1],
      ['slug' => 'rashmi', 'name_bn' => 'রশ্মি', 'base_index' => 2],
      ['slug' => 'kiran', 'name_bn' => 'কিরণ', 'base_index' => 3],
      ['slug' => 'dhruti', 'name_bn' => 'দ্রুতি', 'base_index' => 4],
    ],
  ],
  [
    'key' => 'pro',
    'label_bn' => 'প্রো',
    'short_note_bn' => 'উচ্চতর গতি, বেশি ডিভাইস ও স্মার্ট হোম ব্যবহারের জন্য।',
    'registration_order' => 2,
    'plans' => [
      ['slug' => 'bina', 'name_bn' => 'বীনা', 'base_index' => 5],
      ['slug' => 'shikha', 'name_bn' => 'শিখা', 'base_index' => 6],
      ['slug' => 'rashmi', 'name_bn' => 'রশ্মি', 'base_index' => 7],
      ['slug' => 'kiran', 'name_bn' => 'কিরণ', 'base_index' => 8],
      ['slug' => 'dhruti', 'name_bn' => 'দ্রুতি', 'base_index' => 9],
    ],
  ],
  [
    'key' => 'max',
    'label_bn' => 'ম্যাক্স',
    'short_note_bn' => 'স্ট্রিমিং, গেমিং ও ভারী ব্যবহারের জন্য প্রিমিয়াম গতি।',
    'registration_order' => 3,
    'plans' => [
      ['slug' => 'bina', 'name_bn' => 'বীনা', 'base_index' => 10],
      ['slug' => 'shikha', 'name_bn' => 'শিখা', 'base_index' => 11],
      ['slug' => 'rashmi', 'name_bn' => 'রশ্মি', 'base_index' => 12],
    ],
  ],
];

$homePackageGroups = [];
$homePackageCatalog = [];
$homePackageGroupsByKey = [];

foreach ($homePackageGroupSpecs as $groupSpec) {
  $groupPackages = [];
  foreach ($groupSpec['plans'] as $planIndex => $planSpec) {
    $base = $homePackageBase[$planSpec['base_index']];
    $fullNameBn = $planSpec['name_bn'] . ' ' . $groupSpec['label_bn'];
    $item = [
      'id' => $groupSpec['key'] . '-' . $planSpec['slug'],
      'code' => $base['code'],
      'group_order_registration' => (int) $groupSpec['registration_order'],
      'group_key' => $groupSpec['key'],
      'group_bn' => $groupSpec['label_bn'],
      'name_bn' => $fullNameBn,
      'name_base_bn' => $planSpec['name_bn'],
      'plan_order' => $planIndex + 1,
      'speed_mbps' => $base['speed_mbps'],
      'price_bdt' => $base['price_bdt'],
      'speed_bn' => agni_to_bn_digits((string) $base['speed_mbps']),
      'price_bn' => agni_format_bdt_bn($base['price_bdt']),
      'name_with_price_bn' => $fullNameBn . ' - ' . agni_format_bdt_bn($base['price_bdt']) . '/মাস',
      'badge_bn' => 'আনলিমিটেড',
      'benefits_bn' => [
        'আনলিমিটেড ব্যবহার',
        'অনলাইন বিল পরিশোধ',
        'কভারেজ যাচাই সাপেক্ষে সংযোগ',
      ],
    ];
    $groupPackages[] = $item;
    $homePackageCatalog[] = $item;
  }

  $homePackageGroups[] = [
    'key' => $groupSpec['key'],
    'label_bn' => $groupSpec['label_bn'],
    'short_note_bn' => $groupSpec['short_note_bn'],
    'packages' => $groupPackages,
  ];

  $homePackageGroupsByKey[$groupSpec['key']] = [
    'key' => $groupSpec['key'],
    'label_bn' => $groupSpec['label_bn'],
    'short_note_bn' => $groupSpec['short_note_bn'],
    'registration_order' => (int) $groupSpec['registration_order'],
    'packages' => $groupPackages,
  ];
}

$homeRegistrationGroupOrder = ['light', 'pro', 'max'];
$homeRegistrationPackageGroups = [];
$homeRegistrationPackages = [];

foreach ($homeRegistrationGroupOrder as $groupKey) {
  if (!isset($homePackageGroupsByKey[$groupKey])) {
    continue;
  }

  $group = $homePackageGroupsByKey[$groupKey];
  $homeRegistrationPackageGroups[] = $group;

  foreach ($group['packages'] as $package) {
    $homeRegistrationPackages[] = $package;
  }
}

$homeRegistrationLocations = [
  ['id' => 352, 'location_en' => 'Panchagarh', 'location_bn' => 'পঞ্চগড়', 'thana_en' => 'Panchagarh Sadar', 'thana_bn' => 'পঞ্চগড় সদর', 'district_en' => 'Panchagarh', 'district_bn' => 'পঞ্চগড়'],
  ['id' => 358, 'location_en' => 'Rangpur', 'location_bn' => 'রংপুর', 'thana_en' => 'Rangpur Sadar', 'thana_bn' => 'রংপুর সদর', 'district_en' => 'Rangpur', 'district_bn' => 'রংপুর'],
  ['id' => 366, 'location_en' => 'Thakurgaon', 'location_bn' => 'ঠাকুরগাঁও', 'thana_en' => 'Thakurgaon Sadar', 'thana_bn' => 'ঠাকুরগাঁও সদর', 'district_en' => 'Thakurgaon', 'district_bn' => 'ঠাকুরগাঁও'],
  ['id' => 485, 'location_en' => 'Ranisankail', 'location_bn' => 'রানীশংকৈল', 'thana_en' => 'Ranisankail', 'thana_bn' => 'রানীশংকৈল', 'district_en' => 'Thakurgaon', 'district_bn' => 'ঠাকুরগাঁও'],
  ['id' => 323, 'location_en' => 'Habiganj', 'location_bn' => 'হবিগঞ্জ', 'thana_en' => 'Habiganj Sadar', 'thana_bn' => 'হবিগঞ্জ সদর', 'district_en' => 'Habiganj', 'district_bn' => 'হবিগঞ্জ'],
  ['id' => 340, 'location_en' => 'Moulvibazar', 'location_bn' => 'মৌলভীবাজার', 'thana_en' => 'Moulvibazar Sadar', 'thana_bn' => 'মৌলভীবাজার সদর', 'district_en' => 'Moulvibazar', 'district_bn' => 'মৌলভীবাজার'],
  ['id' => 363, 'location_en' => 'Sunamganj', 'location_bn' => 'সুনামগঞ্জ', 'thana_en' => 'Sunamganj Sadar', 'thana_bn' => 'সুনামগঞ্জ সদর', 'district_en' => 'Sunamganj', 'district_bn' => 'সুনামগঞ্জ'],
  ['id' => 364, 'location_en' => 'Sylhet', 'location_bn' => 'সিলেট', 'thana_en' => 'Sylhet Sadar', 'thana_bn' => 'সিলেট সদর', 'district_en' => 'Sylhet', 'district_bn' => 'সিলেট'],
  ['id' => 314, 'location_en' => 'Chattogram', 'location_bn' => 'চট্টগ্রাম', 'thana_en' => 'Chittagong Kotwali', 'thana_bn' => 'চট্টগ্রাম কোতয়ালী', 'district_en' => 'Chattogram', 'district_bn' => 'চট্টগ্রাম'],
  ['id' => 330, 'location_en' => 'Khulna', 'location_bn' => 'খুলনা', 'thana_en' => 'Khulna Sadar', 'thana_bn' => 'খুলনা সদর', 'district_en' => 'Khulna', 'district_bn' => 'খুলনা'],
  ['id' => 357, 'location_en' => 'Rangamati', 'location_bn' => 'রাঙামাটি', 'thana_en' => 'Rangamati Sadar', 'thana_bn' => 'রাঙামাটি সদর', 'district_en' => 'Rangamati', 'district_bn' => 'রাঙামাটি'],
  ['id' => 365, 'location_en' => 'Tangail', 'location_bn' => 'টাঙ্গাইল', 'thana_en' => 'Tangail Sadar', 'thana_bn' => 'টাঙ্গাইল সদর', 'district_en' => 'Tangail', 'district_bn' => 'টাঙ্গাইল'],
  ['id' => 308, 'location_en' => 'Barisal', 'location_bn' => 'বরিশাল', 'thana_en' => 'Barisal Sadar', 'thana_bn' => 'বরিশাল সদর', 'district_en' => 'Barisal', 'district_bn' => 'বরিশাল'],
  ['id' => 309, 'location_en' => 'Bhola', 'location_bn' => 'ভোলা', 'thana_en' => 'Bhola Sadar', 'thana_bn' => 'ভোলা সদর', 'district_en' => 'Bhola', 'district_bn' => 'ভোলা'],
  ['id' => 353, 'location_en' => 'Patuakhali', 'location_bn' => 'পটুয়াখালী', 'thana_en' => 'Patuakhali Sadar', 'thana_bn' => 'পটুয়াখালী সদর', 'district_en' => 'Patuakhali', 'district_bn' => 'পটুয়াখালী'],
  ['id' => 350, 'location_en' => 'Noakhali', 'location_bn' => 'নোয়াখালী', 'thana_en' => 'Noakhali Sadar', 'thana_bn' => 'নোয়াখালী সদর', 'district_en' => 'Noakhali', 'district_bn' => 'নোয়াখালী'],
  ['id' => 321, 'location_en' => 'Gazipur', 'location_bn' => 'গাজীপুর', 'thana_en' => 'Gazipur Sadar', 'thana_bn' => 'গাজীপুর সদর', 'district_en' => 'Gazipur', 'district_bn' => 'গাজীপুর'],
  ['id' => 355, 'location_en' => 'Rajbari', 'location_bn' => 'রাজবাড়ী', 'thana_en' => 'Rajbari Sadar', 'thana_bn' => 'রাজবাড়ী সদর', 'district_en' => 'Rajbari', 'district_bn' => 'রাজবাড়ী'],
  ['id' => 329, 'location_en' => 'Khagrachhari', 'location_bn' => 'খাগড়াছড়ি', 'thana_en' => 'Khagrachhari Sadar', 'thana_bn' => 'খাগড়াছড়ি সদর', 'district_en' => 'Khagrachhari', 'district_bn' => 'খাগড়াছড়ি'],
  ['id' => 360, 'location_en' => 'Shariatpur', 'location_bn' => 'শরীয়তপুর', 'thana_en' => 'Shariatpur Sadar', 'thana_bn' => 'শরীয়তপুর সদর', 'district_en' => 'Shariatpur', 'district_bn' => 'শরীয়তপুর'],
  ['id' => 356, 'location_en' => 'Rajshahi', 'location_bn' => 'রাজশাহী', 'thana_en' => 'Rajshahi Sadar', 'thana_bn' => 'রাজশাহী সদর', 'district_en' => 'Rajshahi', 'district_bn' => 'রাজশাহী'],
  ['id' => 333, 'location_en' => 'Kushtia', 'location_bn' => 'কুষ্টিয়া', 'thana_en' => 'Kushtia Sadar', 'thana_bn' => 'কুষ্টিয়া সদর', 'district_en' => 'Kushtia', 'district_bn' => 'কুষ্টিয়া'],
  ['id' => 310, 'location_en' => 'Bogura', 'location_bn' => 'বগুড়া', 'thana_en' => 'Bogra Sadar', 'thana_bn' => 'বগুড়া সদর', 'district_en' => 'Bogura', 'district_bn' => 'বগুড়া'],
  ['id' => 68, 'location_en' => 'Adabor', 'location_bn' => 'আদাবর', 'thana_en' => 'Adabor', 'thana_bn' => 'আদাবর', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 80, 'location_en' => 'Aftabnagar', 'location_bn' => 'আফতাবনগর', 'thana_en' => 'Badda', 'thana_bn' => 'বাড্ডা', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 87, 'location_en' => 'Badda', 'location_bn' => 'বাড্ডা', 'thana_en' => 'Badda', 'thana_bn' => 'বাড্ডা', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 94, 'location_en' => 'Zigatola', 'location_bn' => 'জিগাটোলা', 'thana_en' => 'Dhanmondi', 'thana_bn' => 'ধানমন্ডি', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 66, 'location_en' => 'Dhanmondi', 'location_bn' => 'ধানমন্ডি', 'thana_en' => 'Dhanmondi', 'thana_bn' => 'ধানমন্ডি', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 49, 'location_en' => 'Baridhara', 'location_bn' => 'বারিধারা', 'thana_en' => 'Gulshan', 'thana_bn' => 'গুলশান', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 2, 'location_en' => 'Gulshan', 'location_bn' => 'গুলশান', 'thana_en' => 'Gulshan', 'thana_bn' => 'গুলশান', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 72, 'location_en' => 'Khilgaon', 'location_bn' => 'খিলগাঁও', 'thana_en' => 'Khilgaon', 'thana_bn' => 'খিলগাঁও', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 82, 'location_en' => 'Nikunja', 'location_bn' => 'নিকুঞ্জ', 'thana_en' => 'Khilkhet', 'thana_bn' => 'খিলক্ষেত', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 85, 'location_en' => 'Kallyanpur', 'location_bn' => 'কল্যাণপুর', 'thana_en' => 'Mirpur', 'thana_bn' => 'মিরপুর', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 65, 'location_en' => 'Mirpur', 'location_bn' => 'মিরপুর', 'thana_en' => 'Mirpur', 'thana_bn' => 'মিরপুর', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 67, 'location_en' => 'Mohammadpur', 'location_bn' => 'মোহাম্মদপুর', 'thana_en' => 'Mohammadpur', 'thana_bn' => 'মোহাম্মদপুর', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 69, 'location_en' => 'Motijheel', 'location_bn' => 'মতিঝিল', 'thana_en' => 'Motijheel', 'thana_bn' => 'মতিঝিল', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 70, 'location_en' => 'Paltan', 'location_bn' => 'পল্টন', 'thana_en' => 'Paltan', 'thana_bn' => 'পল্টন', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 92, 'location_en' => 'Baily Road', 'location_bn' => 'বেইলি রোড', 'thana_en' => 'Paltan', 'thana_bn' => 'পল্টন', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 89, 'location_en' => 'Moghbazar', 'location_bn' => 'মগবাজার', 'thana_en' => 'Ramna', 'thana_bn' => 'রমনা', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 93, 'location_en' => 'Shahbagh', 'location_bn' => 'শাহবাগ', 'thana_en' => 'Shahbagh', 'thana_bn' => 'শাহবাগ', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 25, 'location_en' => 'Mohakhali', 'location_bn' => 'মহাখালী', 'thana_en' => 'Tejgaon', 'thana_bn' => 'তেজগাঁও', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 73, 'location_en' => 'Tejgaon', 'location_bn' => 'তেজগাঁও', 'thana_en' => 'Tejgaon', 'thana_bn' => 'তেজগাঁও', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 76, 'location_en' => 'Farmgate', 'location_bn' => 'ফার্মগেট', 'thana_en' => 'Tejgaon', 'thana_bn' => 'তেজগাঁও', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 96, 'location_en' => 'Karwan Bazar', 'location_bn' => 'কারওয়ান বাজার', 'thana_en' => 'Tejgaon', 'thana_bn' => 'তেজগাঁও', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 95, 'location_en' => 'Monipuripara', 'location_bn' => 'মনিপুরীপাড়া', 'thana_en' => 'Tejgaon', 'thana_bn' => 'তেজগাঁও', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 7, 'location_en' => 'Uttara-East', 'location_bn' => 'উত্তরা-পূর্ব', 'thana_en' => 'Uttara Purba', 'thana_bn' => 'উত্তরা পূর্বা', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 1, 'location_en' => 'Banani', 'location_bn' => 'বনানী', 'thana_en' => 'Banani', 'thana_bn' => 'বনানী', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 6, 'location_en' => 'Banani DOHS', 'location_bn' => 'বনানী ডিওএইচএস', 'thana_en' => 'Banani', 'thana_bn' => 'বনানী', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 74, 'location_en' => 'Panthapath', 'location_bn' => 'পান্থপথ', 'thana_en' => 'Kalabagan', 'thana_bn' => 'কলাবাগান', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 75, 'location_en' => 'Banglamotor', 'location_bn' => 'বাংলামোটর', 'thana_en' => 'Kalabagan', 'thana_bn' => 'কলাবাগান', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 77, 'location_en' => 'Elephant Road', 'location_bn' => 'এলিফ্যান্ট রোড', 'thana_en' => 'Kalabagan', 'thana_bn' => 'কলাবাগান', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 97, 'location_en' => 'Hatirpool', 'location_bn' => 'হাতিরপুল', 'thana_en' => 'Kalabagan', 'thana_bn' => 'কলাবাগান', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 90, 'location_en' => 'Mugda', 'location_bn' => 'মুগদা', 'thana_en' => 'Mugda', 'thana_bn' => 'মুগদা', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 78, 'location_en' => 'Banasree', 'location_bn' => 'বনশ্রী', 'thana_en' => 'Rampura', 'thana_bn' => 'রামপুরা', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 79, 'location_en' => 'Rampura', 'location_bn' => 'রামপুরা', 'thana_en' => 'Rampura', 'thana_bn' => 'রামপুরা', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 71, 'location_en' => 'Shatinagar', 'location_bn' => 'শতনগর', 'thana_en' => 'Sabujbagh', 'thana_bn' => 'সবুজবাগ', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 91, 'location_en' => 'kamalapur', 'location_bn' => 'কমলাপুর', 'thana_en' => 'Shahjahanpur', 'thana_bn' => 'শাহজাহানপুর', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 88, 'location_en' => 'Malibagh', 'location_bn' => 'মালিবাগ', 'thana_en' => 'Shahjahanpur', 'thana_bn' => 'শাহজাহানপুর', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 84, 'location_en' => 'Agargaon', 'location_bn' => 'আগারগাঁও', 'thana_en' => 'Sher-e-Bangla Nagar', 'thana_bn' => 'শেরেবাংলা নগর', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 307, 'location_en' => 'Barguna', 'location_bn' => 'বরগুনা', 'thana_en' => 'Barguna Sadar', 'thana_bn' => 'বরগুনা সদর', 'district_en' => 'Barguna', 'district_bn' => 'বরগুনা'],
  ['id' => 48, 'location_en' => 'Uttara-West', 'location_bn' => 'উত্তরা-পশ্চিম', 'thana_en' => 'Uttara Paschim', 'thana_bn' => 'উত্তরা পশ্চিম', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 83, 'location_en' => 'Kuril', 'location_bn' => 'কুড়িল', 'thana_en' => 'Bhatara', 'thana_bn' => 'ভাটারা', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 105, 'location_en' => 'Palash Hendry Sen', 'location_bn' => 'পলাশ হেন্দ্রি সেন', 'thana_en' => 'Bhatara', 'thana_bn' => 'ভাটারা', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 81, 'location_en' => 'Bashundhara R/A', 'location_bn' => 'বসুন্ধরা আর/এ', 'thana_en' => 'Bhatara', 'thana_bn' => 'ভাটারা', 'district_en' => 'Dhaka', 'district_bn' => 'ঢাকা'],
  ['id' => 326, 'location_en' => 'Jhalakathi', 'location_bn' => 'ঝালকাঠি', 'thana_en' => 'Jhalokati Sadar', 'thana_bn' => 'ঝালকাঠি সদর', 'district_en' => 'Jhalakathi', 'district_bn' => 'ঝালকাঠি'],
  ['id' => 354, 'location_en' => 'Pirojpur', 'location_bn' => 'পিরোজপুর', 'thana_en' => 'Pirojpur Sadar', 'thana_bn' => 'পিরোজপুর সদর', 'district_en' => 'Pirojpur', 'district_bn' => 'পিরোজপুর'],
  ['id' => 306, 'location_en' => 'Bandarban', 'location_bn' => 'বান্দরবান', 'thana_en' => 'Bandarban Sadar', 'thana_bn' => 'বান্দরবান সদর', 'district_en' => 'Bandarban', 'district_bn' => 'বান্দরবান'],
  ['id' => 311, 'location_en' => 'Brahmanbaria', 'location_bn' => 'ব্রাহ্মণবাড়িয়া', 'thana_en' => 'Brahmanbaria Sadar', 'thana_bn' => 'ব্রাহ্মণবাড়িয়া সদর', 'district_en' => 'Brahmanbaria', 'district_bn' => 'ব্রাহ্মণবাড়িয়া'],
  ['id' => 312, 'location_en' => 'Chandpur', 'location_bn' => 'চাঁদপুর', 'thana_en' => 'Chandpur Sadar', 'thana_bn' => 'চাঁদপুর সদর', 'district_en' => 'Chandpur', 'district_bn' => 'চাঁদপুর'],
  ['id' => 316, 'location_en' => 'Comilla', 'location_bn' => 'কুমিল্লা', 'thana_en' => 'Comilla Sadar', 'thana_bn' => 'কুমিল্লা সদর', 'district_en' => 'Comilla', 'district_bn' => 'কুমিল্লা'],
  ['id' => 317, 'location_en' => 'Cox\'s Bazar', 'location_bn' => 'কক্সবাজার', 'thana_en' => 'Coxsbazar Sadar', 'thana_bn' => 'কক্সবাজার সদর', 'district_en' => 'Cox\'s Bazar', 'district_bn' => 'কক্সবাজার'],
  ['id' => 334, 'location_en' => 'Lakshmipur', 'location_bn' => 'লক্ষ্মীপুর', 'thana_en' => 'Lakshmipur Sadar', 'thana_bn' => 'লক্ষ্মীপুর সদর', 'district_en' => 'Lakshmipur', 'district_bn' => 'লক্ষ্মীপুর'],
  ['id' => 319, 'location_en' => 'Faridpur', 'location_bn' => 'ফরিদপুর', 'thana_en' => 'Faridpur Sadar', 'thana_bn' => 'ফরিদপুর সদর', 'district_en' => 'Faridpur', 'district_bn' => 'ফরিদপুর'],
  ['id' => 322, 'location_en' => 'Gopalganj', 'location_bn' => 'গোপালগঞ্জ', 'thana_en' => 'Gopalganj Sadar', 'thana_bn' => 'গোপালগঞ্জ সদর', 'district_en' => 'Gopalganj', 'district_bn' => 'গোপালগঞ্জ'],
  ['id' => 324, 'location_en' => 'Jamalpur', 'location_bn' => 'জামালপুর', 'thana_en' => 'Jamalpur Sadar', 'thana_bn' => 'জামালপুর সদর', 'district_en' => 'Jamalpur', 'district_bn' => 'জামালপুর'],
  ['id' => 331, 'location_en' => 'Kishoreganj', 'location_bn' => 'কিশোরগঞ্জ', 'thana_en' => 'Kishoreganj Sadar', 'thana_bn' => 'কিশোরগঞ্জ সদর', 'district_en' => 'Kishoreganj', 'district_bn' => 'কিশোরগঞ্জ'],
  ['id' => 336, 'location_en' => 'Madaripur', 'location_bn' => 'মাদারীপুর', 'thana_en' => 'Madaripur Sadar', 'thana_bn' => 'মাদারীপুর সদর', 'district_en' => 'Madaripur', 'district_bn' => 'মাদারীপুর'],
  ['id' => 338, 'location_en' => 'Manikganj', 'location_bn' => 'মানিকগঞ্জ', 'thana_en' => 'Manikganj Sadar', 'thana_bn' => 'মানিকগঞ্জ সদর', 'district_en' => 'Manikganj', 'district_bn' => 'মানিকগঞ্জ'],
  ['id' => 341, 'location_en' => 'Munshiganj', 'location_bn' => 'মুন্সীগঞ্জ', 'thana_en' => 'Munshiganj Sadar', 'thana_bn' => 'মুন্সীগঞ্জ সদর', 'district_en' => 'Munshiganj', 'district_bn' => 'মুন্সীগঞ্জ'],
  ['id' => 342, 'location_en' => 'Mymensingh', 'location_bn' => 'ময়মনসিংহ', 'thana_en' => 'Mymensingh Sadar', 'thana_bn' => 'ময়মনসিংহ সদর', 'district_en' => 'Mymensingh', 'district_bn' => 'ময়মনসিংহ'],
  ['id' => 345, 'location_en' => 'Narayanganj', 'location_bn' => 'নারায়ণগঞ্জ', 'thana_en' => 'Narayanganj Sadar', 'thana_bn' => 'নারায়ণগঞ্জ সদর', 'district_en' => 'Narayanganj', 'district_bn' => 'নারায়ণগঞ্জ'],
  ['id' => 346, 'location_en' => 'Narsingdi', 'location_bn' => 'নরসিংদী', 'thana_en' => 'Narsingdi Sadar', 'thana_bn' => 'নরসিংদী সদর', 'district_en' => 'Narsingdi', 'district_bn' => 'নরসিংদী'],
  ['id' => 348, 'location_en' => 'Netrokona', 'location_bn' => 'নেত্রকোনা', 'thana_en' => 'Netrokona Sadar', 'thana_bn' => 'নেত্রকোনা সদর', 'district_en' => 'Netrokona', 'district_bn' => 'নেত্রকোনা'],
  ['id' => 361, 'location_en' => 'Sherpur', 'location_bn' => 'শেরপুর', 'thana_en' => 'Sherpur Sadar', 'thana_bn' => 'শেরপুর সদর', 'district_en' => 'Sherpur', 'district_bn' => 'শেরপুর'],
  ['id' => 305, 'location_en' => 'Bagerhat', 'location_bn' => 'বাগেরহাট', 'thana_en' => 'Bagerhat Sadar', 'thana_bn' => 'বাগেরহাট সদর', 'district_en' => 'Bagerhat', 'district_bn' => 'বাগেরহাট'],
  ['id' => 315, 'location_en' => 'Chuadanga', 'location_bn' => 'চুয়াডাঙ্গা', 'thana_en' => 'Chuadanga Sadar', 'thana_bn' => 'চুয়াডাঙ্গা সদর', 'district_en' => 'Chuadanga', 'district_bn' => 'চুয়াডাঙ্গা'],
  ['id' => 325, 'location_en' => 'Jashore', 'location_bn' => 'যশোর', 'thana_en' => 'Jessore Sadar', 'thana_bn' => 'যশোর সদর', 'district_en' => 'Jashore', 'district_bn' => 'যশোর'],
  ['id' => 327, 'location_en' => 'Jhenaidah', 'location_bn' => 'ঝিনাইদহ', 'thana_en' => 'Jhenaidah Sadar', 'thana_bn' => 'ঝিনাইদহ সদর', 'district_en' => 'Jhenaidah', 'district_bn' => 'ঝিনাইদহ'],
  ['id' => 337, 'location_en' => 'Magura', 'location_bn' => 'মাগুরা', 'thana_en' => 'Magura Sadar', 'thana_bn' => 'মাগুরা সদর', 'district_en' => 'Magura', 'district_bn' => 'মাগুরা'],
  ['id' => 339, 'location_en' => 'Meherpur', 'location_bn' => 'মেহেরপুর', 'thana_en' => 'Meherpur Sadar', 'thana_bn' => 'মেহেরপুর সদর', 'district_en' => 'Meherpur', 'district_bn' => 'মেহেরপুর'],
  ['id' => 344, 'location_en' => 'Narail', 'location_bn' => 'নড়াইল', 'thana_en' => 'Narail Sadar', 'thana_bn' => 'নড়াইল সদর', 'district_en' => 'Narail', 'district_bn' => 'নড়াইল'],
  ['id' => 359, 'location_en' => 'Satkhira', 'location_bn' => 'সাতক্ষীরা', 'thana_en' => 'Satkhira Sadar', 'thana_bn' => 'সাতক্ষীরা সদর', 'district_en' => 'Satkhira', 'district_bn' => 'সাতক্ষীরা'],
  ['id' => 328, 'location_en' => 'Joypurhat', 'location_bn' => 'জয়পুরহাট', 'thana_en' => 'Joypurhat Sadar', 'thana_bn' => 'জয়পুরহাট সদর', 'district_en' => 'Joypurhat', 'district_bn' => 'জয়পুরহাট'],
  ['id' => 343, 'location_en' => 'Naogaon', 'location_bn' => 'নওগাঁ', 'thana_en' => 'Naogaon Sadar', 'thana_bn' => 'নওগাঁ সদর', 'district_en' => 'Naogaon', 'district_bn' => 'নওগাঁ'],
  ['id' => 347, 'location_en' => 'Natore', 'location_bn' => 'নাটোর', 'thana_en' => 'Natore Sadar', 'thana_bn' => 'নাটোর সদর', 'district_en' => 'Natore', 'district_bn' => 'নাটোর'],
  ['id' => 313, 'location_en' => 'Chapainawabganj', 'location_bn' => 'চাঁপাইনবাবগঞ্জ', 'thana_en' => 'Nawabganj Sadar', 'thana_bn' => 'নবাবগঞ্জ সদর', 'district_en' => 'Chapainawabganj', 'district_bn' => 'চাঁপাইনবাবগঞ্জ'],
  ['id' => 351, 'location_en' => 'Pabna', 'location_bn' => 'পাবনা', 'thana_en' => 'Pabna Sadar', 'thana_bn' => 'পাবনা সদর', 'district_en' => 'Pabna', 'district_bn' => 'পাবনা'],
  ['id' => 362, 'location_en' => 'Sirajganj', 'location_bn' => 'সিরাজগঞ্জ', 'thana_en' => 'Sirajganj Sadar', 'thana_bn' => 'সিরাজগঞ্জ সদর', 'district_en' => 'Sirajganj', 'district_bn' => 'সিরাজগঞ্জ'],
  ['id' => 318, 'location_en' => 'Dinajpur', 'location_bn' => 'দিনাজপুর', 'thana_en' => 'Dinajpur Sadar', 'thana_bn' => 'দিনাজপুর সদর', 'district_en' => 'Dinajpur', 'district_bn' => 'দিনাজপুর'],
  ['id' => 320, 'location_en' => 'Gaibandha', 'location_bn' => 'গাইবান্ধা', 'thana_en' => 'Gaibandha sadar', 'thana_bn' => 'গাইবান্ধা সদর', 'district_en' => 'Gaibandha', 'district_bn' => 'গাইবান্ধা'],
  ['id' => 332, 'location_en' => 'Kurigram', 'location_bn' => 'কুড়িগ্রাম', 'thana_en' => 'Kurigram Sadar', 'thana_bn' => 'কুড়িগ্রাম সদর', 'district_en' => 'Kurigram', 'district_bn' => 'কুড়িগ্রাম'],
  ['id' => 335, 'location_en' => 'Lalmonirhat', 'location_bn' => 'লালমনিরহাট', 'thana_en' => 'Lalmonirhat Sadar', 'thana_bn' => 'লালমনিরহাট সদর', 'district_en' => 'Lalmonirhat', 'district_bn' => 'লালমনিরহাট'],
  ['id' => 349, 'location_en' => 'Nilphamari', 'location_bn' => 'নীলফামারী', 'thana_en' => 'Nilphamari Sadar', 'thana_bn' => 'নীলফামারী সদর', 'district_en' => 'Nilphamari', 'district_bn' => 'নীলফামারী'],
];
// District dropdown + district => area mapping for registration form.
$homeRegistrationDistricts = [];
$homeRegistrationAreasByDistrict = [];

foreach ($homeRegistrationLocations as $location) {
  $districtKey = $location['district_en'];

  if (!isset($homeRegistrationDistricts[$districtKey])) {
    $homeRegistrationDistricts[$districtKey] = [
      'district_en' => $location['district_en'],
      'district_bn' => $location['district_bn'],
    ];
  }

  $homeRegistrationAreasByDistrict[$districtKey][] = [
    'id' => (string) $location['id'],
    'name_en' => $location['location_en'],
    'name_bn' => $location['location_bn'],
    'thana_en' => $location['thana_en'],
    'thana_bn' => $location['thana_bn'],
    'label_bn' => $location['location_bn'] . ' (' . $location['thana_bn'] . ')',
  ];
}

$homeRegistrationDistricts = array_values($homeRegistrationDistricts);

// Legacy package query aliases kept only for older registration links/bookmarks.
$homeLegacyPackageMap = [
  '608' => 'light-bina',
  '611' => 'light-shikha',
  '615' => 'light-rashmi',
  '617' => 'light-kiran',
  '619' => 'light-dhruti',
  '621' => 'pro-bina',
  '620' => 'pro-shikha',
  '618' => 'pro-rashmi',
  '616' => 'pro-kiran',
  '614' => 'pro-dhruti',
  '607' => 'max-bina',
  '613' => 'max-shikha',
  '609' => 'max-rashmi',
];
