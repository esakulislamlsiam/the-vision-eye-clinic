<?php
declare(strict_types=1);

$activePage    = $activePage ?? 'home';
$pageTitle     = $pageTitle ?? (t('doctorName') . ' | ' . t('brandName'));
$pageDesc      = $pageDescription ?? (t('doctorName') . ' (' . t('doctorDegrees') . ') — ' . t('doctorSpecialty') . '। ' . t('dinajpurAddr') . ' | ' . t('saidpurAddr'));
$chamberStatus = get_chamber_status();
$isStatic      = STATIC_EXPORT;
$isDemo        = !empty(CLINIC_CONFIG['is_demo']);
$noindexPage   = !empty($noindexPage) || $isDemo;
$ogImageUrl    = absolute_site_url('assets/images/og.jpg');
$ogPageUrl     = canonical_page_url($activePage, APP_LANG);
$bnPageUrl     = canonical_page_url($activePage, 'bn');
$enPageUrl     = canonical_page_url($activePage, 'en');
$faqAnchorUrl  = ($activePage === 'home' ? '' : page_url('home')) . '#faq';

$fontHref = is_bn()
    ? 'https://fonts.googleapis.com/css2?family=Anek+Bangla:wght@700;800&family=Hind+Siliguri:wght@400;500;600;700&display=swap'
    : 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap';

$physicianSchema = [
    '@context'         => 'https://schema.org',
    '@type'            => 'Physician',
    '@id'              => absolute_site_url('#doctor'),
    'name'             => 'Dr. Shahidul Islam Khan',
    'alternateName'    => [
        'ডাঃ শহীদুল ইসলাম খান',
        'Dr. Md. Shahidul Islam Khan',
        'The Vision Day-Care Eye Clinic',
        'দি ভিশন ডে-কেয়ার চক্ষু ক্লিনিক',
    ],
    'description'      => 'Eye Specialist and Phaco Surgeon in Dinajpur and Saidpur. MBBS, DO, IOL, Phaco Surgery Fellow (Aravind, Madras). Former Chief Surgeon & Chief Consultant (Retd.), Gausul Azam BNSB Eye Hospital, Dinajpur. Provides cataract phaco surgery, vision and refraction testing, glaucoma and diabetic eye care.',
    'url'              => absolute_site_url(),
    'image'            => $ogImageUrl,
    'telephone'        => '+88' . CLINIC_CONFIG['phone_primary'],
    'medicalSpecialty' => 'Ophthalmology',
    'worksFor'         => [
        '@type'   => 'MedicalClinic',
        'name'    => 'The Vision Day-Care Eye Clinic',
        'url'     => absolute_site_url(),
        'telephone' => '+88' . CLINIC_CONFIG['phone_primary'],
        'address' => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => 'Nimnagar (Phulbari Bus Stand)',
            'addressLocality' => 'Dinajpur',
            'addressCountry'  => 'BD',
        ],
    ],
    'address'          => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => 'Nimnagar (Phulbari Bus Stand)',
        'addressLocality' => 'Dinajpur',
        'addressCountry'  => 'BD',
    ],
    'openingHoursSpecification' => [
        [
            '@type'     => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'],
            'opens'     => '10:00',
            'closes'    => '15:00',
        ],
        [
            '@type'     => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'],
            'opens'     => '17:00',
            'closes'    => '21:00',
        ],
    ],
    'location'         => [
        [
            '@type'     => 'Place',
            'name'      => 'Dinajpur Chamber - The Vision Day-Care Eye Clinic',
            'telephone' => '+88' . CLINIC_CONFIG['phone_primary'],
            'address'   => 'Nimnagar (Phulbari Bus Stand), Dinajpur',
            'openingHoursSpecification' => [
                [
                    '@type'     => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'],
                    'opens'     => '10:00',
                    'closes'    => '15:00',
                ],
                [
                    '@type'     => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'],
                    'opens'     => '17:00',
                    'closes'    => '21:00',
                ],
            ],
        ],
        [
            '@type'     => 'Place',
            'name'      => 'Saidpur Chamber - Dr. Shahidul Islam Khan',
            'telephone' => '+88' . CLINIC_CONFIG['phone_primary'],
            'address'   => 'Rangpur Road, Saidpur',
            'openingHoursSpecification' => [
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => 'Friday',
                'opens'     => '09:00',
                'closes'    => '16:00',
            ],
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="<?= e(APP_LANG) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php if ($noindexPage): ?>
    <meta name="robots" content="noindex, nofollow">
<?php else: ?>
    <meta name="robots" content="index, follow">
<?php endif; ?>
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDesc) ?>">
    <link rel="canonical" href="<?= e($ogPageUrl) ?>">
    <link rel="alternate" hreflang="bn" href="<?= e($bnPageUrl) ?>">
    <link rel="alternate" hreflang="en" href="<?= e($enPageUrl) ?>">
    <link rel="alternate" hreflang="x-default" href="<?= e($bnPageUrl) ?>">
    <meta name="theme-color" content="#0A253B">
    <link rel="icon" type="image/svg+xml" href="<?= e(asset_url('assets/images/vision-logo.svg')) ?>">

    <!-- Open Graph (WhatsApp / Facebook লিংক শেয়ারের জন্য) -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="<?= is_bn() ? 'bn_BD' : 'en_US' ?>">
    <meta property="og:site_name" content="<?= e(t('brandName')) ?>">
    <meta property="og:url" content="<?= e($ogPageUrl) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDesc) ?>">
    <meta property="og:image" content="<?= e($ogImageUrl) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="<?= e(t('doctorName')) ?> — <?= e(t('brandName')) ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="<?= e($fontHref) ?>">
<?php if (!empty(CLINIC_CONFIG['portrait_path']) && ($activePage === 'home' || $activePage === 'about')): ?>
    <link rel="preload" as="image" href="<?= e(asset_url((string) CLINIC_CONFIG['portrait_path'])) ?>" fetchpriority="high">
<?php endif; ?>

    <link rel="stylesheet" href="<?= e(versioned_asset_url('assets/css/styles.min.css')) ?>">

    <script type="application/ld+json"><?= json_encode($physicianSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<?php if ($activePage === 'home' && function_exists('get_faqs')):
    $faqSchemaEntities = [];
    foreach (get_faqs() as $fq) {
        $faqSchemaEntities[] = [
            '@type'          => 'Question',
            'name'           => is_bn() ? $fq['q_bn'] : $fq['q_en'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => is_bn() ? $fq['a_bn'] : $fq['a_en'],
            ],
        ];
    }
    $faqSchema = [
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => $faqSchemaEntities,
    ];
?>
    <script type="application/ld+json"><?= json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<?php endif; ?>
</head>
<body class="lang-<?= e(APP_LANG) ?>"
      data-static-mode="<?= $isStatic ? '1' : '0' ?>"
      data-lang="<?= e(APP_LANG) ?>"
      data-wa-number="<?= e(CLINIC_CONFIG['whatsapp_intl']) ?>">

    <a class="skip-link" href="#main-content"><?= is_bn() ? 'মূল লেখায় যান' : 'Skip to content' ?></a>

    <!-- উপরের লাইভ অবস্থা বার (JavaScript দিয়ে ঢাকা সময় ধরে আপডেট হয়) -->
    <div id="live-status-bar" class="top-status-bar no-print">
        <div class="site-container top-status-inner">
            <div class="live-status-wrap" role="status" aria-live="polite">
                <span id="live-status-dot" class="status-dot <?= $chamberStatus['open'] ? 'is-open' : 'is-closed' ?>" aria-hidden="true"></span>
                <span id="live-status-text"><?= e(is_bn() ? $chamberStatus['label_bn'] : $chamberStatus['label_en']) ?></span>
            </div>
            <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="top-phone-link">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <span><?= e(is_bn() ? CLINIC_CONFIG['phone_primary_bn'] : CLINIC_CONFIG['phone_primary_fmt']) ?></span>
            </a>
        </div>
    </div>

    <!-- হেডার নেভিগেশন -->
    <header class="site-header no-print">
        <div class="site-container header-inner">
            <a href="<?= e(page_url('home')) ?>" class="brand-lockup">
                <img src="<?= e(asset_url('assets/images/vision-logo.svg')) ?>" alt="<?= e(t('brandName')) ?>" width="44" height="44" decoding="async" class="brand-mark">
                <span class="brand-copy">
                    <span class="brand-title"><?= e(t('brandShort')) ?></span>
                    <span class="brand-doc"><?= e(t('doctorName')) ?></span>
                </span>
            </a>

            <nav class="desktop-nav" aria-label="<?= is_bn() ? 'মূল মেনু' : 'Primary navigation' ?>">
                <a href="<?= e(page_url('home')) ?>" class="nav-link <?= $activePage === 'home' ? 'is-active' : '' ?>"><?= e(t('navHome')) ?></a>
                <a href="<?= e(page_url('about')) ?>" class="nav-link <?= $activePage === 'about' ? 'is-active' : '' ?>"><?= e(t('navAbout')) ?></a>
                <a href="<?= e(page_url('services')) ?>" class="nav-link <?= $activePage === 'services' ? 'is-active' : '' ?>"><?= e(t('navServices')) ?></a>
                <a href="<?= e(page_url('appointment')) ?>" class="nav-link <?= $activePage === 'appointment' ? 'is-active' : '' ?>"><?= e(t('navAppointment')) ?></a>
<?php if (!$isStatic): ?>
                <a href="<?= e(page_url('track')) ?>" class="nav-link <?= $activePage === 'track' ? 'is-active' : '' ?>"><?= e(t('navTrack')) ?></a>
<?php endif; ?>
                <a href="<?= e(page_url('contact')) ?>" class="nav-link <?= $activePage === 'contact' ? 'is-active' : '' ?>"><?= e(t('navContact')) ?></a>
                <a href="<?= e($faqAnchorUrl) ?>" class="nav-link"><?= e(t('navFaq')) ?></a>
            </nav>

            <div class="header-actions">
<?php if ($isStatic):
    $staticFile = ($activePage === 'home' ? 'index' : $activePage) . '.html';
?>
                <a href="<?= e(is_bn() ? 'en/' . $staticFile : '../' . $staticFile) ?>" class="lang-switch"><?= is_bn() ? 'English' : 'বাংলা' ?></a>
<?php else: ?>
                <a href="<?= e(lang_switch_url(is_bn() ? 'en' : 'bn')) ?>" class="lang-switch"><?= is_bn() ? 'English' : 'বাংলা' ?></a>
<?php endif; ?>

                <a href="<?= e(page_url('appointment')) ?>" class="btn btn-primary header-cta"><?= e(t('navCta')) ?></a>

                <button id="mobile-menu-btn" type="button" aria-label="<?= is_bn() ? 'মেনু খুলুন' : 'Toggle menu' ?>" aria-expanded="false" aria-controls="mobile-nav" class="mobile-menu-btn">
                    <svg id="menu-icon-open" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
            </div>
        </div>

        <nav id="mobile-nav" class="mobile-nav hidden" aria-label="<?= is_bn() ? 'মোবাইল মেনু' : 'Mobile navigation' ?>">
            <a href="<?= e(page_url('home')) ?>" class="<?= $activePage === 'home' ? 'is-active' : '' ?>"><?= e(t('navHome')) ?></a>
            <a href="<?= e(page_url('about')) ?>" class="<?= $activePage === 'about' ? 'is-active' : '' ?>"><?= e(t('navAbout')) ?></a>
            <a href="<?= e(page_url('services')) ?>" class="<?= $activePage === 'services' ? 'is-active' : '' ?>"><?= e(t('navServices')) ?></a>
            <a href="<?= e(page_url('appointment')) ?>" class="<?= $activePage === 'appointment' ? 'is-active' : '' ?>"><?= e(t('navAppointment')) ?></a>
<?php if (!$isStatic): ?>
            <a href="<?= e(page_url('track')) ?>" class="<?= $activePage === 'track' ? 'is-active' : '' ?>"><?= e(t('navTrack')) ?></a>
            <a href="admin.php"><?= is_bn() ? 'ডাক্তার প্যানেল' : 'Doctor Admin' ?></a>
<?php endif; ?>
            <a href="<?= e(page_url('contact')) ?>" class="<?= $activePage === 'contact' ? 'is-active' : '' ?>"><?= e(t('navContact')) ?></a>
            <a href="<?= e($faqAnchorUrl) ?>"><?= e(t('navFaq')) ?></a>
        </nav>
    </header>

    <main id="main-content" class="site-main">
