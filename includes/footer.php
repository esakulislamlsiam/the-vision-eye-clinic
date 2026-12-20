<?php
declare(strict_types=1);
$isStatic = STATIC_EXPORT;
?>
    </main>

    <footer class="bg-clinicBlue-dark text-white pt-12 pb-8 mt-auto no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pb-8 border-b border-white/15">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <img src="<?= e(asset_url('assets/images/vision-logo.svg')) ?>" alt="<?= e(t('brandName')) ?>" width="44" height="44" loading="lazy" decoding="async" class="w-11 h-11 rounded-xl shrink-0">
                        <div>
                            <h3 class="font-heading font-bold text-lg text-white"><?= e(t('brandName')) ?></h3>
                            <p class="text-xs text-sky-200"><?= e(t('doctorName')) ?> • <?= e(t('doctorSpecialty')) ?></p>
                        </div>
                    </div>
                    <p class="text-sm text-sky-100/85 leading-relaxed">
                        <?= e(t('doctorDesignation')) ?>
                    </p>
                </div>

                <div class="space-y-2.5 text-sm">
                    <h4 class="font-heading font-bold text-teal-300 uppercase tracking-wider text-xs">
                        <?= is_bn() ? 'দ্রুত লিঙ্কসমূহ' : 'Quick Links' ?>
                    </h4>
                    <div class="grid grid-cols-2 gap-2 text-sky-100/90">
                        <a href="<?= e(page_url('home')) ?>" class="hover:text-white"><?= e(t('navHome')) ?></a>
                        <a href="<?= e(page_url('about')) ?>" class="hover:text-white"><?= e(t('navAbout')) ?></a>
                        <a href="<?= e(page_url('services')) ?>" class="hover:text-white"><?= e(t('navServices')) ?></a>
                        <a href="<?= e(page_url('appointment')) ?>" class="hover:text-white"><?= e(t('navAppointment')) ?></a>
                        <a href="<?= e(page_url('track')) ?>" class="hover:text-white"><?= e(t('navTrack')) ?></a>
                        <a href="<?= e(page_url('contact')) ?>" class="hover:text-white"><?= e(t('navContact')) ?></a>
                    </div>
                </div>

                <div class="space-y-2 text-sm">
                    <h4 class="font-heading font-bold text-teal-300 uppercase tracking-wider text-xs">
                        <?= is_bn() ? 'চেম্বার ও সিরিয়াল' : 'Chambers & Serial' ?>
                    </h4>
                    <p class="text-sky-100/90"><strong><?= is_bn() ? 'দিনাজপুর (শনি–বৃহঃ):' : 'Dinajpur (Sat–Thu):' ?></strong> <?= e(t('dinajpurAddr')) ?></p>
                    <p class="text-sky-100/90"><strong><?= is_bn() ? 'সৈয়দপুর (শুক্রবার):' : 'Saidpur (Friday):' ?></strong> <?= e(t('saidpurAddr')) ?></p>
                    <p class="text-white font-heading font-bold text-base pt-1">
                        <i class="fa-solid fa-phone text-teal-300 mr-1.5"></i>
                        <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="hover:underline">
                            <?= e(is_bn() ? CLINIC_CONFIG['phone_primary_bn'] : CLINIC_CONFIG['phone_primary_fmt']) ?>
                        </a>
                    </p>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-sky-200/85">
                <p><?= e(t('footerCopy')) ?></p>
                <div class="flex items-center gap-4">
                    <span><?= e(t('footerSub')) ?></span>
                    <?php if (!$isStatic): ?>
                        <a href="admin.php" class="hover:text-white">
                            <i class="fa-solid fa-user-lock mr-1"></i><?= is_bn() ? 'ডাক্তার লগইন' : 'Admin' ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </footer>

    <!-- Mobile Sticky Bar -->
    <div class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white/95 backdrop-blur-md border-t border-slate-200 shadow-[0_-4px_14px_rgba(0,0,0,0.08)] px-3 py-2 no-print">
        <div class="grid grid-cols-3 gap-2">
            <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="flex items-center justify-center gap-1.5 bg-clinicCoral text-white font-heading font-semibold text-xs py-2.5 rounded-xl">
                <i class="fa-solid fa-phone"></i><span><?= e(t('stickyCall')) ?></span>
            </a>
            <a href="<?= e(page_url('appointment')) ?>" class="flex items-center justify-center gap-1.5 bg-clinicBlue text-white font-heading font-semibold text-xs py-2.5 rounded-xl">
                <i class="fa-regular fa-calendar-check"></i><span><?= e(t('stickySerial')) ?></span>
            </a>
            <a href="https://wa.me/<?= e(CLINIC_CONFIG['whatsapp_intl']) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center gap-1.5 bg-[#16A34A] text-white font-heading font-semibold text-xs py-2.5 rounded-xl">
                <i class="fa-brands fa-whatsapp text-base"></i><span><?= e(t('stickyWa')) ?></span>
            </a>
        </div>
    </div>

    <script src="<?= e(versioned_asset_url('assets/js/app.js')) ?>" defer></script>
</body>
</html>
