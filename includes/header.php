<?php
declare(strict_types=1);

$activePage = $activePage ?? 'home';
$pageTitle  = $pageTitle ?? (t('doctorName') . ' | ' . t('brandName'));
$pageDesc   = $pageDescription ?? (t('doctorName') . ' (' . t('doctorDegrees') . ') — ' . t('doctorSpecialty') . '। ' . t('dinajpurAddr') . ' | ' . t('saidpurAddr'));
$chamberStatus = get_chamber_status();
$isStatic = STATIC_EXPORT;
$fontHref = is_bn()
    ? 'https://fonts.googleapis.com/css2?family=Anek+Bangla:wght@700;800&family=Hind+Siliguri:wght@400;500;600;700&display=swap'
    : 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap';
?>
<!DOCTYPE html>
<html lang="<?= e(APP_LANG) ?>" class="scroll-smooth overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDesc) ?>">
    <meta name="theme-color" content="#0C4A6E">
    <link rel="icon" type="image/svg+xml" href="<?= e(asset_url('assets/images/vision-logo.svg')) ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDesc) ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
<?php if ($activePage === 'home' || $activePage === 'about'): ?>
    <link rel="preload" as="image" href="<?= e(optimized_asset_url(CLINIC_CONFIG['portrait_path'])) ?>" fetchpriority="high">
<?php endif; ?>

    <link rel="stylesheet" href="<?= e(versioned_asset_url('assets/css/styles.min.css')) ?>">
    <link rel="preload" as="style" href="<?= e($fontHref) ?>" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="<?= e($fontHref) ?>"></noscript>
    <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"></noscript>

    <script type="application/ld+json"><?= json_encode([
        '@context' => 'https://schema.org',
        '@type'    => 'MedicalClinic',
        'name'     => t('brandName'),
        'telephone'=> '+88' . CLINIC_CONFIG['phone_primary'],
        'medicalSpecialty' => 'Ophthalmology',
        'address'  => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => 'Nimnagar (Phulbari Bus Stand)',
            'addressLocality' => 'Dinajpur',
            'addressCountry'  => 'BD',
        ],
        'founder'  => [
            '@type'    => 'Physician',
            'name'     => t('doctorName'),
            'jobTitle' => t('doctorSpecialty'),
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
</head>
<body class="lang-<?= e(APP_LANG) ?> bg-slate-50 text-charcoal antialiased pb-24 md:pb-0 flex flex-col min-h-screen overflow-x-hidden"
      data-static-mode="<?= $isStatic ? '1' : '0' ?>"
      data-lang="<?= e(APP_LANG) ?>"
      data-wa-number="<?= e(CLINIC_CONFIG['whatsapp_intl']) ?>">

    <!-- Top Live Status & Serial Hours Bar -->
    <div class="bg-clinicBlue-dark text-white text-xs py-1.5 sm:py-2 border-b border-white/10 no-print">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2 min-w-0 max-w-full">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border text-[11px] font-medium max-w-full <?= e($chamberStatus['badge_cls']) ?>">
                    <span class="w-2 h-2 rounded-full shrink-0 <?= e($chamberStatus['dot_cls']) ?>"></span>
                    <span class="truncate"><?= e(is_bn() ? $chamberStatus['label_bn'] : $chamberStatus['label_en']) ?></span>
                </span>
            </div>
            <div class="hidden sm:flex items-center gap-4 text-sky-100 shrink-0">
                <span><i class="fa-regular fa-clock text-teal-300 mr-1"></i><?= e(t('serialNote')) ?></span>
                <span class="text-white/30">|</span>
                <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="hover:text-white font-semibold flex items-center gap-1.5">
                    <i class="fa-solid fa-phone text-teal-300"></i>
                    <span><?= e(is_bn() ? CLINIC_CONFIG['phone_primary_bn'] : CLINIC_CONFIG['phone_primary_fmt']) ?></span>
                </a>
            </div>
        </div>
    </div>

    <!-- Sticky Navbar -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-sm no-print">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-2 min-h-[4.25rem] sm:min-h-[5rem] py-2">
                <a href="<?= e(page_url('home')) ?>" class="flex items-center gap-2 sm:gap-3 group text-left min-w-0 flex-1 pr-1">
                    <img src="<?= e(asset_url('assets/images/vision-logo.svg')) ?>" alt="<?= e(t('brandName')) ?>"
                         width="44" height="44" decoding="async"
                         class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl shrink-0">
                    <div class="leading-snug min-w-0">
                        <span class="block font-heading font-bold text-[15px] sm:text-lg text-clinicBlue truncate"><?= e(t('brandShort')) ?></span>
                        <span class="block text-[11px] sm:text-xs text-clinicTeal font-medium truncate"><?= e(t('doctorName')) ?></span>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center space-x-5 xl:space-x-6 font-heading font-medium text-sm text-slate-700 shrink-0">
                    <a href="<?= e(page_url('home')) ?>" class="nav-link <?= $activePage === 'home' ? 'active' : '' ?> hover:text-clinicBlue"><?= e(t('navHome')) ?></a>
                    <a href="<?= e(page_url('about')) ?>" class="nav-link <?= $activePage === 'about' ? 'active' : '' ?> hover:text-clinicBlue"><?= e(t('navAbout')) ?></a>
                    <a href="<?= e(page_url('services')) ?>" class="nav-link <?= $activePage === 'services' ? 'active' : '' ?> hover:text-clinicBlue"><?= e(t('navServices')) ?></a>
                    <a href="<?= e(page_url('appointment')) ?>" class="nav-link <?= $activePage === 'appointment' ? 'active' : '' ?> hover:text-clinicBlue"><?= e(t('navAppointment')) ?></a>
                    <a href="<?= e(page_url('track')) ?>" class="nav-link <?= $activePage === 'track' ? 'active' : '' ?> hover:text-clinicBlue"><?= e(t('navTrack')) ?></a>
                    <a href="<?= e(page_url('contact')) ?>" class="nav-link <?= $activePage === 'contact' ? 'active' : '' ?> hover:text-clinicBlue"><?= e(t('navContact')) ?></a>
                </nav>

                <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                    <?php if ($isStatic):
                        $staticFile = ($activePage === 'home' ? 'index' : $activePage) . '.html';
                    ?>
                        <a href="<?= e(is_bn() ? 'en/' . $staticFile : '../' . $staticFile) ?>"
                           class="inline-flex items-center gap-1 bg-clinicBlue-soft hover:bg-clinicBlue hover:text-white text-clinicBlue border border-sky-200 font-heading font-semibold text-xs sm:text-sm px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-full transition-colors">
                            <i class="fa-solid fa-globe text-xs"></i>
                            <span><?= is_bn() ? 'EN' : 'বাংলা' ?></span>
                        </a>
                    <?php else: ?>
                        <a href="<?= e(lang_switch_url(is_bn() ? 'en' : 'bn')) ?>"
                           class="inline-flex items-center gap-1 bg-clinicBlue-soft hover:bg-clinicBlue hover:text-white text-clinicBlue border border-sky-200 font-heading font-semibold text-xs sm:text-sm px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-full transition-colors">
                            <i class="fa-solid fa-globe text-xs"></i>
                            <span><?= is_bn() ? 'EN' : 'বাংলা' ?></span>
                        </a>
                    <?php endif; ?>

                    <a href="<?= e(page_url('appointment')) ?>"
                       class="hidden md:inline-flex items-center gap-2 bg-clinicCoral hover:bg-clinicCoral-dark text-white font-heading font-semibold text-sm px-5 py-2.5 rounded-xl shadow-sm transition-colors">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span><?= e(t('navCta')) ?></span>
                    </a>

                    <button id="mobile-menu-btn" type="button" aria-label="Toggle Menu"
                            class="lg:hidden p-2 rounded-lg text-clinicBlue hover:bg-slate-100">
                        <i id="menu-icon" class="fa-solid fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobile-nav" class="hidden lg:hidden bg-white border-t border-slate-200 shadow-lg">
            <div class="px-4 py-3 space-y-1 font-heading font-medium">
                <a href="<?= e(page_url('home')) ?>" class="block px-4 py-2.5 rounded-lg <?= $activePage === 'home' ? 'bg-clinicBlue-soft text-clinicBlue font-bold' : 'text-charcoal hover:bg-slate-50' ?>"><?= e(t('navHome')) ?></a>
                <a href="<?= e(page_url('about')) ?>" class="block px-4 py-2.5 rounded-lg <?= $activePage === 'about' ? 'bg-clinicBlue-soft text-clinicBlue font-bold' : 'text-charcoal hover:bg-slate-50' ?>"><?= e(t('navAbout')) ?></a>
                <a href="<?= e(page_url('services')) ?>" class="block px-4 py-2.5 rounded-lg <?= $activePage === 'services' ? 'bg-clinicBlue-soft text-clinicBlue font-bold' : 'text-charcoal hover:bg-slate-50' ?>"><?= e(t('navServices')) ?></a>
                <a href="<?= e(page_url('appointment')) ?>" class="block px-4 py-2.5 rounded-lg <?= $activePage === 'appointment' ? 'bg-clinicBlue-soft text-clinicBlue font-bold' : 'text-charcoal hover:bg-slate-50' ?>"><?= e(t('navAppointment')) ?></a>
                <a href="<?= e(page_url('track')) ?>" class="block px-4 py-2.5 rounded-lg <?= $activePage === 'track' ? 'bg-clinicBlue-soft text-clinicBlue font-bold' : 'text-charcoal hover:bg-slate-50' ?>"><?= e(t('navTrack')) ?></a>
                <a href="<?= e(page_url('contact')) ?>" class="block px-4 py-2.5 rounded-lg <?= $activePage === 'contact' ? 'bg-clinicBlue-soft text-clinicBlue font-bold' : 'text-charcoal hover:bg-slate-50' ?>"><?= e(t('navContact')) ?></a>
                <?php if (!$isStatic): ?>
                <a href="admin.php" class="block px-4 py-2.5 rounded-lg text-slate-500 text-sm border-t border-slate-100 mt-1 pt-2"><?= is_bn() ? 'ডাক্তার প্যানেল (Admin)' : 'Doctor Admin Panel' ?></a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="flex-grow">
