<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';

$activePage = 'about';
$pageTitle  = t('navAbout') . ' | ' . t('doctorName');
$portrait   = optimized_asset_url(CLINIC_CONFIG['portrait_path']);

require __DIR__ . '/includes/header.php';
?>

<section class="py-12 lg:py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <p class="text-xs font-heading font-bold uppercase tracking-wider text-clinicTeal mb-2"><?= e(t('aboutTag')) ?></p>
            <h1 class="text-3xl sm:text-4xl font-heading font-bold text-charcoal"><?= e(t('doctorName')) ?></h1>
            <p class="text-clinicBlue font-semibold mt-2"><?= e(t('doctorDegrees')) ?></p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-5 bg-white rounded-2xl p-4 shadow-sm border border-slate-200">
                <img src="<?= e($portrait) ?>" alt="<?= e(t('doctorName')) ?>" width="760" height="950" fetchpriority="high" decoding="async" class="w-full rounded-xl aspect-[4/5] object-cover object-top">
                <div class="mt-4 p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-2 text-sm">
                    <p><strong><?= is_bn() ? 'বিশেষত্ব:' : 'Specialty:' ?></strong> <?= e(t('doctorSpecialty')) ?></p>
                    <p><strong><?= is_bn() ? 'ফেলোশিপ:' : 'Fellowship:' ?></strong> <?= is_bn() ? 'অরবিন্দ আই হাসপাতাল, মাদ্রাজ (ভারত)' : 'Aravind Eye Hospital, Madras (India)' ?></p>
                    <p><strong><?= is_bn() ? 'প্রাক্তন কর্মস্থল:' : 'Former Role:' ?></strong> <?= e(t('doctorDesignation')) ?></p>
                </div>
            </div>

            <div class="lg:col-span-7 space-y-6">
                <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 space-y-4 text-slate-700 leading-relaxed">
                    <h2 class="font-heading font-bold text-2xl text-clinicBlue"><?= e(t('aboutBioTitle')) ?></h2>
                    <p><?= e(t('aboutBioP1')) ?></p>
                    <p><?= e(t('aboutBioP2')) ?></p>
                    <div class="bg-clinicBlue-soft rounded-xl p-4 border border-sky-200">
                        <strong class="block font-heading text-xs uppercase tracking-wider text-clinicBlue mb-1"><?= is_bn() ? 'বিশেষ প্রশিক্ষণপ্রাপ্ত দেশসমূহ' : 'Countries of Advanced Training' ?></strong>
                        <p class="text-sm font-medium text-charcoal"><?= e(t('trainingCountries')) ?></p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="<?= e(page_url('appointment')) ?>" class="bg-clinicCoral hover:bg-clinicCoral-dark text-white font-heading font-semibold px-6 py-3 rounded-xl shadow-sm inline-flex items-center gap-2">
                        <i class="fa-regular fa-calendar-check"></i>
                        <span><?= e(t('heroCtaPrimary')) ?></span>
                    </a>
                    <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="bg-white border border-sky-300 text-clinicBlue font-heading font-semibold px-6 py-3 rounded-xl inline-flex items-center gap-2">
                        <i class="fa-solid fa-phone"></i>
                        <span><?= e(t('heroCtaCall')) ?></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
