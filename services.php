<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage      = 'services';
$pageTitle       = t('navServices') . ' | ' . t('brandName');
$pageDescription = is_bn()
    ? 'ছানি ফ্যাকো অপারেশন, চশমার পাওয়ার ও দৃষ্টি পরীক্ষা, গ্লুকোমা (চোখের প্রেসার), ডায়াবেটিক রেটিনোপ্যাথি ও চোখের অ্যালার্জির চিকিৎসা — দি ভিশন ডে-কেয়ার চক্ষু ক্লিনিক।'
    : 'Eye care services by Dr. Shahidul Islam Khan: sutureless cataract phaco surgery, computerized vision testing, glaucoma & diabetic eye evaluation.';
$services   = get_services_catalog();

require __DIR__ . '/includes/header.php';
?>

<section class="page-section">
    <div class="site-container">
        <div class="page-head">
            <h1><?= e(t('servicesHeading')) ?></h1>
            <p class="lead-line"><?= e(t('servicesSub')) ?></p>
        </div>

        <ul class="patient-problem-list">
            <?php foreach ($services as $srv):
                $title = is_bn() ? $srv['title_bn'] : $srv['title_en'];
                $what  = is_bn() ? $srv['what_bn'] : $srv['what_en'];
            ?>
                <li class="problem-row">
                    <h2 class="problem-title"><?= e($title) ?></h2>
                    <p class="problem-desc"><?= e($what) ?></p>
                    <a href="<?= e(page_url('appointment', ['service' => $srv['id']])) ?>" class="problem-link">
                        <?= is_bn() ? 'সিরিয়াল নিন →' : 'Book Serial →' ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
