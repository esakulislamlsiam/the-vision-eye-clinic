<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';

$activePage      = 'contact';
$pageTitle       = t('navContact') . ' | ' . t('brandName');
$pageDescription = is_bn()
    ? 'দিনাজপুর চেম্বার (নিমনগর, ফুলবাড়ী বাসস্ট্যান্ড) ও সৈয়দপুর চেম্বারের (রংপুর রোড) ঠিকানা, ম্যাপ ও সিরিয়াল নম্বর ০১৭১৮-১৯৮৪২৯।'
    : 'Clinic locations, visiting hours, map directions, and serial phone (01718-198429) for Dinajpur and Saidpur chambers.';

$sentSuccess = false;
$errorMsg    = '';

if (!STATIC_EXPORT && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'send_contact') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errorMsg = is_bn() ? 'নিরাপত্তা যাচাই ব্যর্থ হয়েছে।' : 'Security check failed.';
    } else {
        $name = trim((string) ($_POST['name'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $subject = trim((string) ($_POST['subject'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));
        if ($name === '' || !is_valid_bd_phone($phone) || $message === '') {
            $errorMsg = is_bn() ? 'নাম, সঠিক ১১ সংখ্যার মোবাইল নম্বর ও বার্তা লিখুন।' : 'Enter name, valid 11-digit phone, and message.';
        } else {
            create_message(['name' => $name, 'phone' => $phone, 'subject' => $subject, 'message' => $message]);
            $sentSuccess = true;
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-section">
    <div class="site-container">
        <div class="page-head">
            <h1><?= e(t('brandName')) ?></h1>
            <p class="lead-line"><?= e(t('serialNote')) ?></p>
        </div>

        <div class="chambers-split">
            <article class="chamber-col chamber-dinajpur">
                <h2><?= e(t('dinajpurTitle')) ?></h2>
                <p class="chamber-big-days"><?= e(t('dinajpurDays')) ?></p>
                <p class="chamber-big-hours"><?= e(t('dinajpurHours')) ?></p>
                <p class="chamber-addr"><?= e(t('dinajpurAddr')) ?></p>
                <p class="chamber-phone-line">
                    <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>"><?= e(is_bn() ? CLINIC_CONFIG['phone_primary_bn'] : CLINIC_CONFIG['phone_primary_fmt']) ?></a>
                </p>
            </article>

            <article class="chamber-col chamber-saidpur">
                <h2><?= e(t('saidpurTitle')) ?></h2>
                <p class="chamber-big-days"><?= e(t('saidpurDays')) ?></p>
                <p class="chamber-big-hours"><?= e(t('saidpurHours')) ?></p>
                <p class="chamber-addr"><?= e(t('saidpurAddr')) ?></p>
                <p class="chamber-phone-line">
                    <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>"><?= e(is_bn() ? CLINIC_CONFIG['phone_primary_bn'] : CLINIC_CONFIG['phone_primary_fmt']) ?></a>
                </p>
            </article>
        </div>

        <div class="contact-bottom-grid">
            <div class="contact-form-panel">
                <h2><?= is_bn() ? 'চেম্বারে বার্তা বা জিজ্ঞাসা' : 'Send a Message' ?></h2>

                <?php if ($sentSuccess): ?>
                    <p class="form-alert form-alert-info"><?= is_bn() ? 'ধন্যবাদ, আপনার বার্তাটি পাঠানো হয়েছে।' : 'Thank you! Your message has been received.' ?></p>
                <?php elseif ($errorMsg !== ''): ?>
                    <p class="form-alert form-alert-error" role="alert"><?= e($errorMsg) ?></p>
                <?php endif; ?>

                <form id="tvec-contact-form" method="POST" action="<?= e(page_url('contact')) ?>" class="stack-form">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="send_contact">
                    <div class="form-two">
                        <div class="field">
                            <label for="c-name"><?= is_bn() ? 'আপনার নাম *' : 'Your Name *' ?></label>
                            <input id="c-name" type="text" name="name" required>
                        </div>
                        <div class="field">
                            <label for="c-phone"><?= is_bn() ? 'মোবাইল নম্বর *' : 'Mobile Number *' ?></label>
                            <input id="c-phone" type="tel" name="phone" required placeholder="01XXXXXXXXX">
                        </div>
                    </div>
                    <div class="field">
                        <label for="c-subj"><?= is_bn() ? 'বিষয় (ঐচ্ছিক)' : 'Subject (optional)' ?></label>
                        <input id="c-subj" type="text" name="subject" placeholder="<?= is_bn() ? 'যেমন: ফ্যাকো অপারেশন সংক্রান্ত' : 'e.g. Phaco surgery inquiry' ?>">
                    </div>
                    <div class="field">
                        <label for="c-msg"><?= is_bn() ? 'আপনার বার্তা *' : 'Message *' ?></label>
                        <textarea id="c-msg" name="message" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary"><?= is_bn() ? 'বার্তা পাঠান' : 'Send Message' ?></button>
                </form>
            </div>

            <div class="map-wrap">
                <iframe title="The Vision Eye Clinic Dinajpur Map"
                        src="https://maps.google.com/maps?q=Phulbari%20Bus%20Stand,%20Dinajpur,%20Bangladesh&t=&z=14&ie=UTF8&iwloc=&output=embed"
                        loading="lazy"></iframe>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
