<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage = 'home';
$pageTitle  = t('doctorName') . ' | ' . t('brandName');
$services   = get_services_catalog();
$faqs       = get_faqs();
$portrait   = optimized_asset_url(CLINIC_CONFIG['portrait_path']);

require __DIR__ . '/includes/header.php';
?>

<!-- HERO SECTION -->
<section class="clinic-hero-surface pt-6 pb-10 sm:py-12 lg:py-16 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-7 text-center lg:text-left">
                <p class="inline-flex flex-wrap items-center justify-center lg:justify-start gap-2 text-xs sm:text-sm font-heading font-semibold text-clinicTeal mb-3">
                    <span class="bg-clinicTeal-soft text-clinicTeal border border-teal-200 px-3 py-1 rounded-full">
                        <?= e(t('doctorSpecialty')) ?>
                    </span>
                    <span class="text-slate-400 hidden sm:inline">•</span>
                    <span class="text-clinicBlue"><?= e(t('brandName')) ?></span>
                </p>

                <h1 class="text-[1.75rem] sm:text-4xl lg:text-[2.85rem] font-heading font-extrabold text-charcoal leading-[1.24] mb-4">
                    <?= t('heroTitle') ?>
                </h1>

                <p class="text-sm sm:text-lg text-slate-700 leading-relaxed mb-4 max-w-2xl mx-auto lg:mx-0">
                    <strong class="text-clinicBlue text-lg sm:text-xl"><?= e(t('doctorName')) ?></strong><br>
                    <span class="text-sm sm:text-base font-medium text-slate-700"><?= e(t('doctorDegrees')) ?></span>
                </p>

                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-6 max-w-2xl mx-auto lg:mx-0">
                    <?= e(t('heroSubtitle')) ?>
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3">
                    <a href="#home-booking" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-clinicCoral hover:bg-clinicCoral-dark text-white font-heading font-semibold text-sm sm:text-base px-6 py-3.5 rounded-xl shadow-sm transition-colors">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span><?= e(t('heroCtaPrimary')) ?></span>
                    </a>
                    <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white hover:bg-sky-50 text-clinicBlue border border-sky-300 font-heading font-semibold text-sm sm:text-base px-5 py-3 rounded-xl shadow-sm transition-colors">
                        <i class="fa-solid fa-phone-volume"></i>
                        <span><?= e(t('heroCtaCall')) ?></span>
                    </a>
                    <a href="<?= e(page_url('track')) ?>" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 text-clinicTeal hover:text-clinicBlue font-heading font-semibold text-sm px-4 py-2.5 rounded-xl hover:bg-white transition-colors">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span><?= e(t('heroCtaTrack')) ?></span>
                    </a>
                </div>
            </div>

            <!-- Doctor Portrait Card -->
            <div class="lg:col-span-5 flex justify-center">
                <div class="w-full max-w-sm bg-white rounded-2xl shadow-lg border border-slate-200 p-2.5 sm:p-3">
                    <div class="rounded-xl overflow-hidden bg-slate-100 aspect-[4/5]">
                        <img src="<?= e($portrait) ?>"
                             alt="<?= e(t('doctorName')) ?>"
                             width="760" height="950"
                             fetchpriority="high" decoding="async"
                             class="w-full h-full object-cover object-top">
                    </div>
                    <div class="pt-3.5 pb-1.5 px-2 text-center">
                        <h3 class="font-heading font-bold text-lg sm:text-xl text-charcoal"><?= e(t('doctorName')) ?></h3>
                        <p class="text-xs text-slate-600 mt-0.5"><?= e(t('doctorDegrees')) ?></p>
                        <div class="mt-2.5 pt-2.5 border-t border-slate-100 flex flex-wrap items-center justify-center gap-2 text-[11px] font-medium">
                            <span class="bg-clinicBlue-soft text-clinicBlue px-2.5 py-0.5 rounded-md">
                                <?= is_bn() ? 'সাবেক প্রধান সার্জন (বিএনএসবি দিনাজপুর)' : 'Former Chief Surgeon (BNSB Dinajpur)' ?>
                            </span>
                            <span class="bg-clinicTeal-soft text-clinicTeal px-2.5 py-0.5 rounded-md">
                                <?= is_bn() ? 'অরবিন্দ (মাদ্রাজ) ফেলো' : 'Aravind (Madras) Fellow' ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TWO CHAMBERS & VISITING SCHEDULE -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Dinajpur Chamber -->
        <div class="lg:col-span-7 bg-clinicBlue-dark text-white rounded-2xl p-6 sm:p-8 shadow-md border-b-4 border-clinicCoral flex flex-col justify-between">
            <div class="space-y-4">
                <span class="inline-block bg-white/15 text-teal-200 text-xs font-heading font-semibold px-3 py-1 rounded-full">
                    <?= e(t('dinajpurDays')) ?>
                </span>
                <h2 class="font-heading font-bold text-xl sm:text-2xl"><?= e(t('dinajpurTitle')) ?></h2>
                <p class="text-sky-100 text-sm sm:text-base flex items-start gap-2">
                    <i class="fa-solid fa-location-dot text-teal-300 mt-1"></i>
                    <span><?= e(t('dinajpurAddr')) ?></span>
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                    <div class="bg-white/10 rounded-xl p-3.5 border border-white/15">
                        <span class="block text-xs text-sky-200"><?= is_bn() ? 'সকালের সময়' : 'Morning Session' ?></span>
                        <strong class="block font-heading text-base mt-0.5 text-white"><?= e(t('dinajpurMorning')) ?></strong>
                    </div>
                    <div class="bg-white/10 rounded-xl p-3.5 border border-white/15">
                        <span class="block text-xs text-sky-200"><?= is_bn() ? 'বিকালের সময়' : 'Evening Session' ?></span>
                        <strong class="block font-heading text-base mt-0.5 text-white"><?= e(t('dinajpurEvening')) ?></strong>
                    </div>
                </div>
            </div>
            <div class="mt-5 pt-4 border-t border-white/15 flex flex-wrap items-center justify-between gap-2 text-sm">
                <span><i class="fa-solid fa-phone text-teal-300 mr-1.5"></i><?= is_bn() ? 'সিরিয়ালের জন্য:' : 'For Serial:' ?></span>
                <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="font-heading font-bold text-lg text-teal-200 hover:underline">
                    <?= e(is_bn() ? CLINIC_CONFIG['phone_primary_bn'] : CLINIC_CONFIG['phone_primary_fmt']) ?>
                </a>
            </div>
        </div>

        <!-- Saidpur Chamber -->
        <div class="lg:col-span-5 bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200 border-b-4 border-b-clinicTeal flex flex-col justify-between">
            <div class="space-y-4">
                <span class="inline-block bg-clinicTeal-soft text-clinicTeal text-xs font-heading font-bold px-3 py-1 rounded-full">
                    <?= e(t('saidpurDays')) ?>
                </span>
                <h2 class="font-heading font-bold text-xl sm:text-2xl text-charcoal"><?= e(t('saidpurTitle')) ?></h2>
                <p class="text-slate-700 text-sm sm:text-base flex items-start gap-2">
                    <i class="fa-solid fa-location-dot text-clinicCoral mt-1"></i>
                    <span><?= e(t('saidpurAddr')) ?></span>
                </p>
                <div class="bg-clinicTeal-soft rounded-xl p-4 border border-teal-200">
                    <span class="block text-xs text-clinicTeal font-medium"><?= is_bn() ? 'শুক্রবার রোগী দেখার সময়' : 'Friday Visiting Hours' ?></span>
                    <strong class="block font-heading text-lg text-charcoal mt-0.5"><?= e(t('saidpurHours')) ?></strong>
                </div>
            </div>
            <div class="mt-5 pt-4 border-t border-slate-100 space-y-2 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-slate-600 font-medium"><?= is_bn() ? 'সিরিয়ালের জন্য:' : 'For Serial:' ?></span>
                    <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="font-heading font-bold text-lg text-clinicBlue hover:underline">
                        <?= e(is_bn() ? CLINIC_CONFIG['phone_primary_bn'] : CLINIC_CONFIG['phone_primary_fmt']) ?>
                    </a>
                </div>
                <p class="text-xs font-semibold text-clinicCoral bg-clinicCoral-soft px-3 py-2 rounded-lg">
                    <?= e(t('serialNote')) ?>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- EYE SERVICES -->
<section class="py-12 sm:py-14 bg-white border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <p class="text-xs font-heading font-bold uppercase tracking-wider text-clinicTeal mb-2"><?= e(t('servicesTag')) ?></p>
            <h2 class="text-2xl sm:text-4xl font-heading font-bold text-charcoal"><?= t('servicesHeading') ?></h2>
            <p class="text-slate-600 text-sm sm:text-base mt-2"><?= e(t('servicesSub')) ?></p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($services as $srv):
                $title = is_bn() ? $srv['title_bn'] : $srv['title_en'];
                $short = is_bn() ? $srv['short_bn'] : $srv['short_en'];
                $conds = is_bn() ? $srv['conditions_bn'] : $srv['conditions_en'];
            ?>
                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200 hover:border-clinicBlue/40 transition-colors flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-xl <?= e($srv['color_bg']) ?> flex items-center justify-center mb-4">
                            <i class="<?= e($srv['icon']) ?> text-xl"></i>
                        </div>
                        <h3 class="font-heading font-bold text-lg text-charcoal mb-2"><?= e($title) ?></h3>
                        <p class="text-slate-600 text-sm leading-relaxed mb-4"><?= e($short) ?></p>
                        <div class="flex flex-wrap gap-1.5 mb-5">
                            <?php foreach ($conds as $c): ?>
                                <span class="text-[11px] bg-white text-slate-700 border border-slate-200 px-2.5 py-0.5 rounded-md font-medium"><?= e($c) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <a href="<?= e(page_url('appointment', ['service' => $srv['id']])) ?>"
                       class="inline-flex items-center gap-1.5 text-clinicBlue font-heading font-bold text-sm hover:underline">
                        <span><?= is_bn() ? 'সিরিয়াল নিন' : 'Book Serial' ?></span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- DOCTOR PROFILE SUMMARY & INTERNATIONAL TRAINING -->
<section class="py-12 sm:py-14 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-5">
                <img src="<?= e($portrait) ?>"
                     alt="<?= e(t('doctorName')) ?>"
                     width="760" height="950" loading="lazy" decoding="async"
                     class="w-full max-w-sm mx-auto rounded-2xl shadow-lg border border-slate-200 bg-white p-1.5 object-cover object-top aspect-[4/5]">
            </div>
            <div class="lg:col-span-7 space-y-4">
                <p class="text-xs font-heading font-bold uppercase tracking-wider text-clinicTeal"><?= e(t('aboutTag')) ?></p>
                <h2 class="text-2xl sm:text-3xl font-heading font-bold text-charcoal"><?= e(t('doctorName')) ?></h2>
                <p class="text-clinicBlue font-semibold text-sm sm:text-base"><?= e(t('doctorDesignation')) ?></p>
                <p class="text-slate-700 leading-relaxed text-sm sm:text-base"><?= e(t('aboutBioP1')) ?></p>
                <p class="text-slate-700 leading-relaxed text-sm sm:text-base"><?= e(t('aboutBioP2')) ?></p>
                <div class="bg-white rounded-xl p-4 border border-slate-200">
                    <strong class="block font-heading text-xs uppercase tracking-wider text-clinicCoral mb-1">
                        <?= is_bn() ? 'আন্তর্জাতিক বিশেষ প্রশিক্ষণপ্রাপ্ত' : 'International Clinical Training' ?>
                    </strong>
                    <p class="text-sm text-slate-700 font-medium"><?= e(t('trainingCountries')) ?></p>
                </div>
                <div class="pt-2">
                    <a href="<?= e(page_url('about')) ?>" class="inline-flex items-center gap-2 bg-clinicBlue hover:bg-clinicBlue-dark text-white font-heading font-semibold px-6 py-3 rounded-xl transition-colors">
                        <span><?= is_bn() ? 'বিস্তারিত পরিচিতি' : 'Full Doctor Profile' ?></span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- INLINE APPOINTMENT BOOKING -->
<section id="home-booking" class="py-12 sm:py-16 bg-white border-t border-slate-200">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php require __DIR__ . '/includes/booking_widget.php'; ?>
    </div>
</section>

<!-- FAQ SECTION -->
<section class="py-12 sm:py-16 bg-slate-50 border-t border-slate-200">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8 sm:mb-10">
            <p class="text-xs font-heading font-bold uppercase tracking-wider text-clinicTeal mb-2">FAQ</p>
            <h2 class="text-2xl sm:text-3xl font-heading font-bold text-charcoal">
                <?= is_bn() ? 'সাধারণ <span class="text-clinicBlue">প্রশ্ন ও উত্তর</span>' : 'Frequently Asked <span class="text-clinicBlue">Questions</span>' ?>
            </h2>
        </div>

        <div class="space-y-3">
            <?php foreach ($faqs as $idx => $faq): ?>
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <button type="button" data-faq-btn
                            class="w-full px-5 sm:px-6 py-4 text-left flex items-center justify-between gap-4 font-heading font-bold text-sm sm:text-base text-charcoal hover:text-clinicBlue">
                        <span><?= e(is_bn() ? $faq['q_bn'] : $faq['q_en']) ?></span>
                        <i class="fa-solid fa-chevron-down faq-icon text-clinicBlue transition-transform shrink-0 <?= $idx === 0 ? 'rotate-180' : '' ?>"></i>
                    </button>
                    <div class="px-5 sm:px-6 pb-5 text-sm text-slate-600 leading-relaxed <?= $idx === 0 ? '' : 'hidden' ?>">
                        <?= e(is_bn() ? $faq['a_bn'] : $faq['a_en']) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
