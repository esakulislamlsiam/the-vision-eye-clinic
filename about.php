<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';

$activePage      = 'about';
$pageTitle       = t('navAbout') . ' | ' . t('doctorName');
$pageDescription = is_bn()
    ? 'ডাঃ শহীদুল ইসলাম খান — এমবিবিএস, ডিও, আই ও এল, ফ্যাকো সার্জারী ফেলো (অরবিন্দ, মাদ্রাজ), গাউসুল আযম বিএনএসবি চক্ষু হাসপাতাল দিনাজপুরের সাবেক চিফ কনসালটেন্ট (অব:)।'
    : 'Profile, degrees, Aravind Phaco Surgery Fellowship, and international clinical training of Dr. Shahidul Islam Khan.';

require __DIR__ . '/includes/header.php';
?>

<section class="page-section">
    <div class="site-container">
        <div class="page-head">
            <h1><?= e(t('doctorName')) ?></h1>
            <p class="lead-line"><?= e(t('doctorSpecialty')) ?> • <?= e(t('doctorDegrees')) ?></p>
        </div>

        <div class="about-grid">
            <div class="about-visual">
                <?= render_portrait_or_chart() ?>
                <?= render_ot_media_card() ?>
            </div>

            <div class="about-content">
                <h2><?= e(t('aboutBioTitle')) ?></h2>
                <p><?= e(t('aboutBioP1')) ?></p>
                <p><?= e(t('aboutBioP2')) ?></p>

                <div class="about-meta-list">
                    <div>
                        <strong><?= is_bn() ? 'প্রাক্তন কর্মস্থল:' : 'Former Role:' ?></strong>
                        <span><?= e(t('doctorDesignation')) ?></span>
                    </div>
                    <div>
                        <strong><?= is_bn() ? 'ফেলোশিপ:' : 'Fellowship:' ?></strong>
                        <span><?= is_bn() ? 'অরবিন্দ আই হাসপাতাল, মাদ্রাজ (ভারত)' : 'Aravind Eye Hospital, Madras (India)' ?></span>
                    </div>
                    <div>
                        <strong><?= is_bn() ? 'বিশেষ প্রশিক্ষণ:' : 'Specialized Training:' ?></strong>
                        <span><?= e(t('trainingCountries')) ?></span>
                    </div>
                </div>

                <div class="hero-cta-row">
                    <a href="<?= e(page_url('appointment')) ?>" class="btn btn-primary"><?= e(t('heroCtaPrimary')) ?></a>
                    <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="btn btn-call"><?= e(t('heroCtaCall')) ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
