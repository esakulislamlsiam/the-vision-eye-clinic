<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage      = 'home';
$pageTitle       = t('doctorName') . ' | ' . t('brandName');
$pageDescription = is_bn()
    ? 'ডাঃ শহীদুল ইসলাম খান (এমবিবিএস, ডিও, আই ও এল, ফ্যাকো সার্জারী ফেলো) — চক্ষু ও ফ্যাকো সার্জারী। দিনাজপুর (শনি–বৃহঃ) ও সৈয়দপুর (শুক্রবার)। সিরিয়াল: ০১৭১৮-১৯৮৪২৯।'
    : 'Dr. Shahidul Islam Khan (MBBS, DO, IOL, Phaco Surgery Fellow) — Eye Specialist & Phaco Surgeon in Dinajpur (Sat–Thu) and Saidpur (Friday). Call 01718-198429.';
$services        = get_services_catalog();
$faqs            = get_faqs();
$chamberStatus   = get_chamber_status();

require __DIR__ . '/includes/header.php';
?>

<!-- ১. হিরো: চোখের চার্টের মতো ওপর থেকে নিচে ছোট অক্ষর + ঝাপসা থেকে ১.৫ সেকেন্ডে পরিষ্কার -->
<section class="hero-section">
    <div class="site-container hero-grid">
        <div class="hero-copy">
            <div class="eye-chart-stack">
                <h1 class="chart-l1"><span class="blur-to-clear"><?= e(t('heroLine1')) ?></span></h1>
                <p class="chart-l2"><?= e(t('heroLine2')) ?></p>
                <p class="chart-l3"><?= e(t('heroLine3')) ?></p>
                <p class="chart-l4"><?= e(t('heroLine4')) ?></p>
            </div>

            <p class="hero-cred">
                <?= e(t('doctorDegrees')) ?> • <?= e(t('doctorDesignation')) ?>
            </p>

            <div class="hero-cta-row">
                <a href="#home-booking" class="btn btn-primary"><?= e(t('heroCtaPrimary')) ?></a>
                <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="btn btn-call">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <span><?= e(t('heroCtaCall')) ?></span>
                </a>
            </div>
        </div>

        <!-- ডানে (মোবাইলে ওপরে): config-এ portrait_path ফাঁকা থাকলে বাংলা অক্ষরের চোখের চার্ট SVG -->
        <div class="hero-visual">
            <?= render_portrait_or_chart() ?>
        </div>
    </div>
</section>

<!-- ২. দুই চেম্বার: দিনাজপুর ও সৈয়দপুর পাশাপাশি, দিন আর সময় সবচেয়ে বড় অক্ষরে -->
<section class="chambers-section">
    <div class="site-container">
        <div id="chamber-live-banner" class="chamber-live-banner <?= $chamberStatus['open'] ? 'is-open' : 'is-closed' ?>" role="status" aria-live="polite">
            <span class="status-dot <?= $chamberStatus['open'] ? 'is-open' : 'is-closed' ?>" aria-hidden="true"></span>
            <span id="chamber-live-text"><?= e(is_bn() ? $chamberStatus['label_bn'] : $chamberStatus['label_en']) ?></span>
        </div>

        <div class="chambers-split">
            <article class="chamber-col chamber-dinajpur">
                <h2><?= e(t('dinajpurTitle')) ?></h2>
                <p class="chamber-big-days"><?= e(t('dinajpurDays')) ?></p>
                <p class="chamber-big-hours"><?= e(t('dinajpurHours')) ?></p>
                <p class="chamber-addr"><?= e(t('dinajpurAddr')) ?></p>
            </article>

            <article class="chamber-col chamber-saidpur">
                <h2><?= e(t('saidpurTitle')) ?></h2>
                <p class="chamber-big-days"><?= e(t('saidpurDays')) ?></p>
                <p class="chamber-big-hours"><?= e(t('saidpurHours')) ?></p>
                <p class="chamber-addr"><?= e(t('saidpurAddr')) ?></p>
            </article>
        </div>
    </div>
</section>

<!-- ৩. সেবা ও বাংলা চোখের চার্ট: একই মাপের ৪টা কার্ড নয় — রোগীর ভাষায় তালিকা -->
<section class="services-section">
    <div class="site-container">
        <h2 class="section-heading"><?= e(t('servicesHeading')) ?></h2>
        <p class="section-intro"><?= e(t('servicesSub')) ?></p>

        <div class="services-with-chart">
            <div class="services-chart-col">
                <?= render_eye_chart_svg() ?>
            </div>

            <ul class="patient-problem-list">
                <?php foreach ($services as $srv):
                    $title = is_bn() ? $srv['title_bn'] : $srv['title_en'];
                    $what  = is_bn() ? $srv['what_bn'] : $srv['what_en'];
                ?>
                    <li class="problem-row">
                        <h3 class="problem-title"><?= e($title) ?></h3>
                        <p class="problem-desc"><?= e($what) ?></p>
                        <a href="<?= e(page_url('appointment', ['service' => $srv['id']])) ?>" class="problem-link">
                            <?= is_bn() ? 'সিরিয়াল নিন →' : 'Book Serial →' ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<!-- ৪. চিকিৎসক পরিচিতি, প্রশিক্ষণ ও অপারেশন থিয়েটার মিডিয়া -->
<section class="bio-section">
    <div class="site-container bio-grid">
        <div class="bio-main-col">
            <h2 class="section-heading"><?= e(t('aboutBioTitle')) ?></h2>
            <p class="bio-p"><?= e(t('aboutBioP1')) ?></p>
            <p class="bio-p"><?= e(t('aboutBioP2')) ?></p>

            <div class="training-summary">
                <h3 class="training-heading"><?= is_bn() ? 'বিশেষ প্রশিক্ষণপ্রাপ্ত দেশসমূহ' : 'Countries of Clinical Training' ?></h3>
                <p class="training-countries"><?= e(t('trainingCountries')) ?></p>
                <a href="<?= e(page_url('about')) ?>" class="btn btn-outline">
                    <?= is_bn() ? 'সম্পূর্ণ পরিচিতি পড়ুন' : 'Read Full Profile' ?>
                </a>
            </div>
        </div>

        <div class="bio-media-col">
            <?= render_ot_media_card() ?>
        </div>
    </div>
</section>

<!-- ৫. অনলাইন / WhatsApp সিরিয়াল বুকিং -->
<section id="home-booking" class="booking-section">
    <div class="site-container narrow-container">
        <?php require __DIR__ . '/includes/booking_widget.php'; ?>
    </div>
</section>

<!-- ৬. সাধারণ প্রশ্ন ও উত্তর -->
<section id="faq" class="faq-section">
    <div class="site-container narrow-container">
        <h2 class="section-heading"><?= e(t('faqHeading')) ?></h2>
        <div class="faq-accordion">
            <?php foreach ($faqs as $faq): ?>
                <details class="faq-row">
                    <summary><?= e(is_bn() ? $faq['q_bn'] : $faq['q_en']) ?></summary>
                    <p><?= e(is_bn() ? $faq['a_bn'] : $faq['a_en']) ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
