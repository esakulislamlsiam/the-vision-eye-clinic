<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/services_data.php';

$activePage = 'services';
$pageTitle  = t('navServices') . ' | ' . t('brandName');
$services   = get_services_catalog();

require __DIR__ . '/includes/header.php';
?>

<section class="py-12 lg:py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <p class="text-xs font-heading font-bold uppercase tracking-wider text-clinicTeal mb-2"><?= e(t('servicesTag')) ?></p>
            <h1 class="text-3xl sm:text-4xl font-heading font-bold text-charcoal"><?= t('servicesHeading') ?></h1>
            <p class="text-slate-600 mt-2 text-sm sm:text-base"><?= e(t('servicesSub')) ?></p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php foreach ($services as $srv):
                $title = is_bn() ? $srv['title_bn'] : $srv['title_en'];
                $short = is_bn() ? $srv['short_bn'] : $srv['short_en'];
                $conds = is_bn() ? $srv['conditions_bn'] : $srv['conditions_en'];
            ?>
                <div class="bg-white rounded-2xl p-6 sm:p-7 border border-slate-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-start gap-4 mb-4">
                            <div class="w-14 h-14 rounded-xl <?= e($srv['color_bg']) ?> flex items-center justify-center shrink-0">
                                <i class="<?= e($srv['icon']) ?> text-2xl"></i>
                            </div>
                            <div>
                                <h2 class="font-heading font-bold text-xl text-charcoal"><?= e($title) ?></h2>
                                <p class="text-slate-600 text-sm leading-relaxed mt-1"><?= e($short) ?></p>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2 mb-5">
                            <?php foreach ($conds as $c): ?>
                                <span class="text-xs bg-slate-50 text-slate-700 border border-slate-200 px-3 py-1 rounded-full font-medium"><?= e($c) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-xs text-slate-500"><?= e(t('serialNote')) ?></span>
                        <a href="<?= e(page_url('appointment', ['service' => $srv['id']])) ?>"
                           class="inline-flex items-center gap-2 bg-clinicCoral hover:bg-clinicCoral-dark text-white font-heading font-semibold text-xs sm:text-sm px-5 py-2.5 rounded-xl">
                            <span><?= is_bn() ? 'সিরিয়াল নিন' : 'Book Serial' ?></span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
