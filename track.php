<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage  = 'track';
$noindexPage = true;
$pageTitle   = t('navTrack') . ' | ' . t('brandName');
$query      = trim((string) ($_GET['q'] ?? ''));
$results    = (!STATIC_EXPORT && $query !== '') ? find_appointments_by_query($query) : [];
$slots      = get_time_slots();

require __DIR__ . '/includes/header.php';
?>

<section class="page-section">
    <div class="site-container narrow-container">
        <div class="page-head">
            <h1><?= is_bn() ? 'সিরিয়াল যাচাই করুন' : 'Check Serial Status' ?></h1>
            <p class="lead-line">
                <?= is_bn()
                    ? 'আপনার পুরো ১১ সংখ্যার মোবাইল নম্বর অথবা সম্পূর্ণ সিরিয়াল কোড (যেমন TVD-261220-01) দিয়ে খুঁজুন।'
                    : 'Enter your full 11-digit mobile number or full serial code (e.g. TVD-261220-01).' ?>
            </p>
        </div>

        <form id="tvec-track-form" method="GET" action="<?= e(page_url('track')) ?>" class="search-row">
            <input type="text" name="q" required value="<?= e($query) ?>"
                   aria-label="<?= is_bn() ? 'মোবাইল নম্বর অথবা সিরিয়াল কোড' : 'Mobile number or serial code' ?>"
                   placeholder="<?= is_bn() ? 'পুরো মোবাইল নম্বর বা সিরিয়াল কোড লিখুন...' : 'Full 11-digit mobile or serial code...' ?>">
            <button type="submit" class="btn btn-primary"><?= is_bn() ? 'খুঁজুন' : 'Check' ?></button>
        </form>

        <div id="static-track-results" class="track-results">
            <?php if (!STATIC_EXPORT && $query !== ''): ?>
                <?php if (empty($results)): ?>
                    <p class="form-alert form-alert-info">
                        <?= is_bn()
                            ? 'কোনো সিরিয়াল পাওয়া যায়নি। পুরো ১১ সংখ্যার নম্বর বা সম্পূর্ণ কোড সঠিক আছে কি না দেখুন, অথবা কল করুন: ০১৭১৮-১৯৮৪২৯।'
                            : 'No serial found. Verify your full 11-digit phone or full serial code, or call 01718-198429.' ?>
                    </p>
                <?php else: ?>
                    <?php foreach ($results as $row):
                        $stMeta = status_meta((string) ($row['status'] ?? 'pending'));
                        $slotTxt = $slots[$row['time_slot']][APP_LANG] ?? ($row['time_slot'] ?? '');
                    ?>
                        <div class="track-item">
                            <div>
                                <p class="track-code"><?= e($row['serial_code']) ?></p>
                                <h3><?= e($row['name']) ?></h3>
                                <p><?= e($row['date']) ?> • <?= e($slotTxt) ?></p>
                            </div>
                            <span class="status-tag status-<?= e($stMeta['tone']) ?>"><?= e($stMeta[APP_LANG]) ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
