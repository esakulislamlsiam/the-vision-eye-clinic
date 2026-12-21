<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage      = 'appointment';
$pageTitle       = t('navAppointment') . ' | ' . t('brandName');
$pageDescription = is_bn()
    ? 'ডাঃ শহীদুল ইসলাম খানের দিনাজপুর (শনি–বৃহঃ) ও সৈয়দপুর (শুক্রবার) চেম্বারে অনলাইন বা WhatsApp-এ সিরিয়াল বুকিং করুন। সিরিয়াল হেল্পলাইন: ০১৭১৮-১৯৮৪২৯।'
    : 'Book an eye consultation serial with Dr. Shahidul Islam Khan in Dinajpur (Sat–Thu) or Saidpur (Friday) via phone 01718-198429 or WhatsApp.';

$bookedRecord = null;
$errors       = [];

if (!STATIC_EXPORT && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'book_appointment') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = is_bn() ? 'নিরাপত্তা যাচাই ব্যর্থ হয়েছে। পাতা রিফ্রেশ করে আবার চেষ্টা করুন।' : 'Security check failed. Please refresh and try again.';
    } else {
        $name     = trim((string) ($_POST['name'] ?? ''));
        $phone    = trim((string) ($_POST['phone'] ?? ''));
        $age      = trim((string) ($_POST['age'] ?? ''));
        $chamber  = trim((string) ($_POST['chamber'] ?? ''));
        $service  = trim((string) ($_POST['service'] ?? ''));
        $date     = trim((string) ($_POST['date'] ?? date('Y-m-d')));
        $timeSlot = trim((string) ($_POST['time_slot'] ?? ''));
        $problem  = trim((string) ($_POST['problem'] ?? ''));

        if ($name === '') {
            $errors[] = is_bn() ? 'রোগীর নাম লিখুন।' : 'Enter patient name.';
        }
        if (!is_valid_bd_phone($phone)) {
            $errors[] = is_bn() ? 'সঠিক ১১ সংখ্যার মোবাইল নম্বর দিন (০১... দিয়ে শুরু)।' : 'Enter a valid 11-digit BD mobile number.';
        }
        if ($age === '') {
            $errors[] = is_bn() ? 'রোগীর বয়স লিখুন।' : 'Enter patient age.';
        }
        if ($problem === '') {
            $errors[] = is_bn() ? 'চোখের সমস্যার বিবরণ লিখুন।' : 'Describe eye symptoms.';
        }

        $scheduleErr = validate_booking_schedule($date, $chamber, $timeSlot, is_bn());
        if ($scheduleErr !== null) {
            $errors[] = $scheduleErr;
        }

        if (empty($errors)) {
            $bookedRecord = create_appointment([
                'name'      => $name,
                'phone'     => $phone,
                'age'       => $age,
                'chamber'   => $chamber === 'saidpur' ? 'saidpur' : 'dinajpur',
                'service'   => $service,
                'date'      => $date,
                'time_slot' => $timeSlot,
                'problem'   => $problem,
            ]);
        }
    }
}

$timeSlots = get_time_slots();
require __DIR__ . '/includes/header.php';
?>

<section class="page-section">
    <div class="site-container narrow-container">
        <div class="chambers-split chambers-compact no-print">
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

        <?php if (!empty($errors)): ?>
            <div class="form-alert form-alert-error" role="alert">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (!STATIC_EXPORT && $bookedRecord !== null):
            $slotLabel = $timeSlots[$bookedRecord['time_slot']][APP_LANG] ?? $bookedRecord['time_slot'];
            $chamberTxt = $bookedRecord['chamber'] === 'saidpur' ? t('saidpurTitle') : t('dinajpurTitle');
            $waMessage = "আসসালামু আলাইকুম, আমি ডাঃ শহীদুল ইসলাম খানের সিরিয়াল বুক করেছি।\nসিরিয়াল: {$bookedRecord['serial_code']}\nচেম্বার: {$chamberTxt}\nরোগীর নাম: {$bookedRecord['name']}\nমোবাইল: {$bookedRecord['phone']}\nতারিখ: {$bookedRecord['date']} ({$slotLabel})\nসমস্যা: {$bookedRecord['problem']}";
            $waUrl = 'https://wa.me/' . CLINIC_CONFIG['whatsapp_intl'] . '?text=' . rawurlencode($waMessage);
        ?>
            <div class="token-slip print-only-card">
                <h1><?= is_bn() ? 'সিরিয়াল তালিকাভুক্ত হয়েছে' : 'Appointment Confirmed' ?></h1>
                <p><?= e(t('brandName')) ?></p>

                <dl class="token-details">
                    <div>
                        <dt><?= is_bn() ? 'সিরিয়াল কোড' : 'Serial Code' ?></dt>
                        <dd class="token-code"><?= e($bookedRecord['serial_code']) ?></dd>
                    </div>
                    <div>
                        <dt><?= is_bn() ? 'চেম্বার' : 'Chamber' ?></dt>
                        <dd><?= e($chamberTxt) ?></dd>
                    </div>
                    <div>
                        <dt><?= is_bn() ? 'রোগীর নাম ও বয়স' : 'Patient & Age' ?></dt>
                        <dd><?= e($bookedRecord['name']) ?> (<?= e($bookedRecord['age']) ?>)</dd>
                    </div>
                    <div>
                        <dt><?= is_bn() ? 'তারিখ ও সময়' : 'Date & Session' ?></dt>
                        <dd><?= e($bookedRecord['date']) ?> — <?= e($slotLabel) ?></dd>
                    </div>
                </dl>

                <div class="hero-cta-row no-print">
                    <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp">
                        <?= is_bn() ? 'WhatsApp-এ জানান' : 'Send on WhatsApp' ?>
                    </a>
                    <button type="button" onclick="window.print()" class="btn btn-outline">
                        <?= is_bn() ? 'প্রিন্ট করুন' : 'Print' ?>
                    </button>
                </div>
            </div>
        <?php else: ?>
            <?php require __DIR__ . '/includes/booking_widget.php'; ?>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
