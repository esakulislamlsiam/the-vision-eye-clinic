<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/storage.php';

$activePage = 'contact';
$pageTitle  = t('navContact') . ' | ' . t('brandName');

$sentSuccess = false;
$errorMsg    = '';

if (!STATIC_EXPORT && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'send_contact') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errorMsg = is_bn() ? 'নিরাপত্তা যাচাই ব্যর্থ হয়েছে।' : 'Security check failed.';
    } else {
        $name = trim((string) ($_POST['name'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $subject = trim((string) ($_POST['subject'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));
        if ($name === '' || $phone === '' || $message === '') {
            $errorMsg = is_bn() ? 'নাম, মোবাইল নম্বর ও বার্তা লিখুন।' : 'Please enter name, phone, and message.';
        } else {
            create_message(['name' => $name, 'phone' => $phone, 'subject' => $subject, 'message' => $message]);
            $sentSuccess = true;
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="py-12 lg:py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="text-center max-w-2xl mx-auto">
            <p class="text-xs font-heading font-bold uppercase tracking-wider text-clinicTeal mb-2"><?= e(t('contactTag')) ?></p>
            <h1 class="text-3xl sm:text-4xl font-heading font-bold text-charcoal"><?= e(t('brandName')) ?></h1>
            <p class="text-slate-600 mt-2 text-sm sm:text-base"><?= e(t('serialNote')) ?></p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-5 space-y-5">
                <div class="bg-white rounded-2xl p-6 border border-slate-200 border-t-4 border-t-clinicBlue space-y-3">
                    <h2 class="font-heading font-bold text-xl text-clinicBlue"><?= e(t('dinajpurTitle')) ?></h2>
                    <p class="text-sm text-slate-700"><i class="fa-solid fa-location-dot text-clinicCoral mr-1.5"></i><?= e(t('dinajpurAddr')) ?></p>
                    <p class="text-sm text-slate-600"><strong><?= e(t('dinajpurDays')) ?>:</strong> <?= e(t('dinajpurMorning')) ?> ও <?= e(t('dinajpurEvening')) ?></p>
                    <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="inline-flex items-center gap-2 font-heading font-bold text-clinicBlue text-lg hover:underline">
                        <i class="fa-solid fa-phone"></i>
                        <span><?= e(is_bn() ? CLINIC_CONFIG['phone_primary_bn'] : CLINIC_CONFIG['phone_primary_fmt']) ?></span>
                    </a>
                </div>

                <div class="bg-white rounded-2xl p-6 border border-slate-200 border-t-4 border-t-clinicTeal space-y-3">
                    <h2 class="font-heading font-bold text-xl text-clinicTeal"><?= e(t('saidpurTitle')) ?></h2>
                    <p class="text-sm text-slate-700"><i class="fa-solid fa-location-dot text-clinicCoral mr-1.5"></i><?= e(t('saidpurAddr')) ?></p>
                    <p class="text-sm text-slate-600"><strong><?= e(t('saidpurDays')) ?>:</strong> <?= e(t('saidpurHours')) ?></p>
                    <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="inline-flex items-center gap-2 font-heading font-bold text-clinicTeal text-lg hover:underline">
                        <i class="fa-solid fa-phone"></i>
                        <span><?= e(is_bn() ? CLINIC_CONFIG['phone_primary_bn'] : CLINIC_CONFIG['phone_primary_fmt']) ?></span>
                    </a>
                </div>

                <a href="https://wa.me/<?= e(CLINIC_CONFIG['whatsapp_intl']) ?>" target="_blank" rel="noopener noreferrer"
                   class="w-full inline-flex items-center justify-center gap-2 bg-[#16A34A] hover:bg-[#15803D] text-white font-heading font-bold py-3.5 rounded-xl">
                    <i class="fa-brands fa-whatsapp text-xl"></i>
                    <span><?= is_bn() ? 'WhatsApp-এ যোগাযোগ করুন' : 'Chat on WhatsApp' ?></span>
                </a>
            </div>

            <div class="lg:col-span-7 bg-white rounded-2xl p-6 sm:p-8 border border-slate-200">
                <h2 class="font-heading font-bold text-2xl text-charcoal mb-4">
                    <?= is_bn() ? 'চেম্বারে বার্তা পাঠান' : 'Send a Message' ?>
                </h2>
                <?php if ($sentSuccess): ?>
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 text-sm mb-4">
                        <?= is_bn() ? 'ধন্যবাদ! আপনার বার্তাটি পাঠানো হয়েছে।' : 'Thank you! Your message has been received.' ?>
                    </div>
                <?php elseif ($errorMsg !== ''): ?>
                    <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-xl p-4 text-sm mb-4"><?= e($errorMsg) ?></div>
                <?php endif; ?>

                <form id="tvec-contact-form" method="POST" action="<?= e(page_url('contact')) ?>" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="send_contact">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <input type="text" name="name" required placeholder="<?= is_bn() ? 'আপনার নাম *' : 'Your Name *' ?>" class="w-full px-4 py-3 rounded-xl border border-slate-300 outline-none focus:border-clinicBlue">
                        <input type="tel" name="phone" required placeholder="01XXXXXXXXX" class="w-full px-4 py-3 rounded-xl border border-slate-300 outline-none focus:border-clinicBlue">
                    </div>
                    <input type="text" name="subject" placeholder="<?= is_bn() ? 'বিষয় (যেমন: ফ্যাকো অপারেশন)' : 'Subject' ?>" class="w-full px-4 py-3 rounded-xl border border-slate-300 outline-none focus:border-clinicBlue">
                    <textarea name="message" rows="4" required placeholder="<?= is_bn() ? 'আপনার প্রশ্ন বা বার্তা লিখুন *' : 'Write your message *' ?>" class="w-full px-4 py-3 rounded-xl border border-slate-300 outline-none focus:border-clinicBlue"></textarea>
                    <button type="submit" class="bg-clinicCoral hover:bg-clinicCoral-dark text-white font-heading font-bold px-7 py-3.5 rounded-xl">
                        <?= is_bn() ? 'বার্তা পাঠান' : 'Send Message' ?>
                    </button>
                </form>
            </div>
        </div>

        <div class="rounded-2xl overflow-hidden shadow-sm border border-slate-200 h-80 bg-white p-1.5">
            <iframe title="The Vision Eye Clinic Dinajpur Map" src="https://maps.google.com/maps?q=Phulbari%20Bus%20Stand,%20Dinajpur,%20Bangladesh&t=&z=14&ie=UTF8&iwloc=&output=embed" class="w-full h-full rounded-xl border-0" loading="lazy"></iframe>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
