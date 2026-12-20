<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage = 'track';
$pageTitle  = t('navTrack') . ' | ' . t('brandName');
$query      = trim((string) ($_GET['q'] ?? ''));
$results    = (!STATIC_EXPORT && $query !== '') ? find_appointments_by_query($query) : [];
$slots      = get_time_slots();

require __DIR__ . '/includes/header.php';
?>

<section class="py-12 lg:py-16 bg-slate-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="text-center space-y-2">
            <p class="text-xs font-heading font-bold uppercase tracking-wider text-clinicTeal">
                <?= is_bn() ? 'সিরিয়াল যাচাই' : 'Track Serial' ?>
            </p>
            <h1 class="text-3xl sm:text-4xl font-heading font-bold text-charcoal">
                <?= is_bn() ? 'আপনার <span class="text-clinicBlue">সিরিয়াল স্ট্যাটাস</span> দেখুন' : 'Check Your <span class="text-clinicBlue">Serial Status</span>' ?>
            </h1>
            <p class="text-sm sm:text-base text-slate-600">
                <?= is_bn() ? 'সিরিয়াল কোড অথবা মোবাইল নম্বর দিয়ে খুঁজুন (সিরিয়াল সহায়তা: ০১৭১৮-১৯৮৪২৯)।' : 'Search using your serial code or phone number (Help: 01718-198429).' ?>
            </p>
        </div>

        <form id="tvec-track-form" method="GET" action="<?= e(page_url('track')) ?>" class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-slate-200 flex flex-col sm:flex-row gap-3">
            <input type="text" name="q" required value="<?= e($query) ?>"
                   placeholder="<?= is_bn() ? 'সিরিয়াল কোড বা মোবাইল নম্বর লিখুন...' : 'Enter serial code or mobile...' ?>"
                   class="flex-1 px-4 py-3.5 rounded-xl border border-slate-300 focus:border-clinicBlue outline-none">
            <button type="submit" class="bg-clinicBlue hover:bg-clinicBlue-dark text-white font-heading font-bold px-7 py-3.5 rounded-xl">
                <i class="fa-solid fa-magnifying-glass mr-1.5"></i><?= is_bn() ? 'খুঁজুন' : 'Check' ?>
            </button>
        </form>

        <div id="static-track-results" class="space-y-4">
            <?php if (!STATIC_EXPORT && $query !== ''): ?>
                <?php if (empty($results)): ?>
                    <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-xl p-5 text-center text-sm">
                        <?= is_bn() ? 'কোনো সিরিয়াল পাওয়া যায়নি। সহায়তার জন্য কল করুন: ০১৭১৮-১৯৮৪২৯' : 'No matching serial found. Call 01718-198429.' ?>
                    </div>
                <?php else: ?>
                    <?php foreach ($results as $row):
                        $stMeta = status_meta((string) ($row['status'] ?? 'pending'));
                        $slotTxt = $slots[$row['time_slot']][APP_LANG] ?? ($row['time_slot'] ?? '');
                    ?>
                        <div class="bg-white rounded-2xl p-5 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <span class="text-xs font-heading font-bold bg-clinicBlue-soft text-clinicBlue px-3 py-1 rounded-full"><?= e($row['serial_code']) ?></span>
                                <h3 class="font-heading font-bold text-lg text-charcoal mt-2"><?= e($row['name']) ?></h3>
                                <p class="text-sm text-slate-600"><?= e($row['date']) ?> • <?= e($slotTxt) ?></p>
                            </div>
                            <span class="px-3.5 py-1.5 rounded-full text-xs font-heading font-bold border <?= e($stMeta['cls']) ?>">
                                <?= e($stMeta[APP_LANG]) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
