<?php
declare(strict_types=1);
$isStatic = STATIC_EXPORT;
?>
    </main>

    <footer class="site-footer no-print">
        <div class="site-container">
            <div class="footer-grid">
                <div>
                    <h2 class="footer-brand"><?= e(t('brandName')) ?></h2>
                    <p class="footer-doc"><?= e(t('doctorName')) ?> — <?= e(t('doctorSpecialty')) ?></p>
                    <p class="footer-desig"><?= e(t('doctorDesignation')) ?></p>
                </div>

                <div>
                    <h3 class="footer-col-title"><?= is_bn() ? 'প্রয়োজনীয় পাতা' : 'Pages' ?></h3>
                    <ul class="footer-links">
                        <li><a href="<?= e(page_url('home')) ?>"><?= e(t('navHome')) ?></a></li>
                        <li><a href="<?= e(page_url('about')) ?>"><?= e(t('navAbout')) ?></a></li>
                        <li><a href="<?= e(page_url('services')) ?>"><?= e(t('navServices')) ?></a></li>
                        <li><a href="<?= e(page_url('appointment')) ?>"><?= e(t('navAppointment')) ?></a></li>
<?php if (!$isStatic): ?>
                        <li><a href="<?= e(page_url('track')) ?>"><?= e(t('navTrack')) ?></a></li>
<?php endif; ?>
                        <li><a href="<?= e(page_url('contact')) ?>"><?= e(t('navContact')) ?></a></li>
                        <li><a href="<?= e(($activePage === 'home' ? '' : page_url('home')) . '#faq') ?>"><?= e(t('navFaq')) ?></a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="footer-col-title"><?= is_bn() ? 'চেম্বার ও ফোন' : 'Chambers & Phone' ?></h3>
                    <p class="footer-line"><strong><?= is_bn() ? 'দিনাজপুর (শনি–বৃহঃ):' : 'Dinajpur (Sat–Thu):' ?></strong> <?= e(t('dinajpurAddr')) ?></p>
                    <p class="footer-line"><strong><?= is_bn() ? 'সৈয়দপুর (শুক্রবার):' : 'Saidpur (Friday):' ?></strong> <?= e(t('saidpurAddr')) ?></p>
                    <p class="footer-phone">
                        <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>">
                            <?= e(is_bn() ? CLINIC_CONFIG['phone_primary_bn'] : CLINIC_CONFIG['phone_primary_fmt']) ?>
                        </a>
                    </p>
                    <p class="footer-wa">
                        <a href="https://wa.me/<?= e(CLINIC_CONFIG['whatsapp_intl']) ?>" target="_blank" rel="noopener noreferrer">
                            <?= is_bn() ? 'WhatsApp-এ যোগাযোগ করুন: ০১৭১৮-১৯৮৪২৯' : 'WhatsApp: 01718-198429' ?>
                        </a>
                    </p>
                </div>
            </div>

            <div class="footer-bottom">
                <p><?= e(t('footerCopy')) ?></p>
                <div class="footer-bottom-right">
                    <span><?= e(t('footerSub')) ?></span>
<?php if (!$isStatic): ?>
                    <a href="admin.php"><?= is_bn() ? 'ডাক্তার লগইন' : 'Admin' ?></a>
<?php endif; ?>
                </div>
            </div>
        </div>
    </footer>

    <!-- মোবাইলে নিচে স্থির যোগাযোগ বার -->
    <div class="mobile-sticky-bar no-print" aria-label="<?= is_bn() ? 'দ্রুত যোগাযোগ' : 'Quick actions' ?>">
        <a href="tel:<?= e(CLINIC_CONFIG['phone_primary']) ?>" class="sticky-action sticky-call">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            <span><?= e(t('stickyCall')) ?></span>
        </a>
        <a href="<?= e(page_url('appointment')) ?>" class="sticky-action sticky-book">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <span><?= e(t('stickySerial')) ?></span>
        </a>
    </div>

    <script src="<?= e(versioned_asset_url('assets/js/app.js')) ?>" defer></script>
<script src="https://esakulislamlsiam.github.io/demo-lock/lock.js" defer></script>
</body>
</html>
