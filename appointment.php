<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage = 'appointment';
$pageTitle  = t('navAppointment') . ' | ' . t('brandName');

$bookedRecord = null;
$errors       = [];

if (!STATIC_EXPORT && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'book_appointment') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = is_bn() ? 'নিরাপত্তা যাচাই ব্যর্থ হয়েছে। আবার চেষ্টা করুন।' : 'Security check failed.';
    } else {
        $name     = trim((string) ($_POST['name'] ?? ''));
        $phone    = trim((string) ($_POST['phone'] ?? ''));
        $age      = trim((string) ($_POST['age'] ?? ''));
        $chamber  = trim((string) ($_POST['chamber'] ?? 'dinajpur'));
        $service  = trim((string) ($_POST['service'] ?? ''));
        $date     = trim((string) ($_POST['date'] ?? date('Y-m-d')));
        $timeSlot = trim((string) ($_POST['time_slot'] ?? 'dinajpur-morning'));
        $problem  = trim((string) ($_POST['problem'] ?? ''));

        if ($name === '') {
            $errors[] = is_bn() ? 'রোগীর নাম লিখুন।' : 'Enter patient name.';
        }
        if (!is_valid_bd_phone($phone)) {
            $errors[] = is_bn() ? 'সঠিক ১১ সংখ্যার মোবাইল নম্বর দিন।' : 'Enter a valid 11-digit BD mobile number.';
        }
        if ($age === '') {
            $errors[] = is_bn() ? 'রোগীর বয়স লিখুন।' : 'Enter patient age.';
        }
        if ($problem === '') {
            $errors[] = is_bn() ? 'সমস্যার বিবরণ লিখুন।' : 'Describe eye symptoms.';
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

<section class="py-12 lg:py-16 bg-slate-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 no-print">
            <div class="bg-white rounded-2xl p-5 border border-slate-200 border-t-4 border-t-clinicBlue">
                <h3 class="font-heading font-bold text-lg text-clinicBlue mb-1"><?= e(t('dinajpurTitle')) ?></h3>
                <p class="text-sm text-slate-600 mb-2"><?= e(t('dinajpurAddr')) ?></p>
                <p class="text-sm font-semibold text-charcoal"><?= e(t('dinajpurDays')) ?>: <?= e(t('dinajpurMorning')) ?> ও <?= e(t('dinajpurEvening')) ?></p>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-slate-200 border-t-4 border-t-clinicTeal">
                <h3 class="font-heading font-bold text-lg text-clinicTeal mb-1"><?= e(t('saidpurTitle')) ?></h3>
                <p class="text-sm text-slate-600 mb-2"><?= e(t('saidpurAddr')) ?></p>
                <p class="text-sm font-semibold text-charcoal"><?= e(t('saidpurDays')) ?>: <?= e(t('saidpurHours')) ?></p>
            </div>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-xl p-4 text-sm">
                <ul class="list-disc pl-5">
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($bookedRecord !== null):
            $slotLabel = $timeSlots[$bookedRecord['time_slot']][APP_LANG] ?? $bookedRecord['time_slot'];
            $chamberTxt = $bookedRecord['chamber'] === 'saidpur' ? t('saidpurTitle') : t('dinajpurTitle');
            $waMessage = "আসসালামু আলাইকুম, আমি ডাঃ শহীদুল ইসলাম খানের সিরিয়াল বুক করেছি।\nসিরিয়াল: {$bookedRecord['serial_code']}\nচেম্বার: {$chamberTxt}\nরোগীর নাম: {$bookedRecord['name']}\nমোবাইল: {$bookedRecord['phone']}\nতারিখ: {$bookedRecord['date']} ({$slotLabel})\nসমস্যা: {$bookedRecord['problem']}";
            $waUrl = 'https://wa.me/' . CLINIC_CONFIG['whatsapp_intl'] . '?text=' . rawurlencode($waMessage);
        ?>
            <div class="bg-white rounded-2xl shadow-md border-2 border-clinicBlue/30 p-6 sm:p-8 print-only-card">
                <div class="text-center space-y-2 pb-5 border-b border-dashed border-slate-300">
                    <h1 class="font-heading font-bold text-2xl text-clinicBlue">
                        <?= is_bn() ? 'সিরিয়াল বুকিং সফল হয়েছে!' : 'Appointment Confirmed!' ?>
                    </h1>
                    <p class="text-sm text-slate-600"><?= e(t('brandName')) ?></p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-5 text-sm">
                    <div class="bg-clinicBlue-soft p-4 rounded-xl">
                        <span class="text-xs text-slate-500 block"><?= is_bn() ? 'সিরিয়াল কোড' : 'Serial Code' ?></span>
                        <strong class="text-2xl font-heading text-clinicBlue"><?= e($bookedRecord['serial_code']) ?></strong>
                    </div>
                    <div class="bg-clinicTeal-soft p-4 rounded-xl">
                        <span class="text-xs text-slate-500 block"><?= is_bn() ? 'চেম্বার' : 'Chamber' ?></span>
                        <strong class="font-heading text-base text-clinicTeal"><?= e($chamberTxt) ?></strong>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl"><span class="text-slate-500 block text-xs"><?= is_bn() ? 'নাম ও বয়স' : 'Patient' ?></span><strong><?= e($bookedRecord['name']) ?> (<?= e($bookedRecord['age']) ?>)</strong></div>
                    <div class="p-3 bg-slate-50 rounded-xl"><span class="text-slate-500 block text-xs"><?= is_bn() ? 'তারিখ ও সময়' : 'Date & Slot' ?></span><strong><?= e($bookedRecord['date']) ?> — <?= e($slotLabel) ?></strong></div>
                </div>
                <div class="flex flex-wrap justify-center gap-3 pt-2 no-print">
                    <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener noreferrer" class="bg-[#16A34A] text-white font-heading font-bold px-6 py-3 rounded-xl inline-flex items-center gap-2">
                        <i class="fa-brands fa-whatsapp text-xl"></i>
                        <span><?= is_bn() ? 'WhatsApp-এ নিশ্চিত করুন' : 'Confirm via WhatsApp' ?></span>
                    </a>
                    <button type="button" onclick="window.print()" class="bg-white border border-clinicBlue text-clinicBlue font-heading font-semibold px-5 py-3 rounded-xl">
                        <i class="fa-solid fa-print mr-1"></i><?= is_bn() ? 'প্রিন্ট করুন' : 'Print' ?>
                    </button>
                </div>
            </div>
        <?php else: ?>
            <?php require __DIR__ . '/includes/booking_widget.php'; ?>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
