<?php
declare(strict_types=1);

$prefillService = $prefillService ?? ($_GET['service'] ?? '');
$selectedDate   = $selectedDate ?? ($_POST['date'] ?? date('Y-m-d'));
$timeSlots      = get_time_slots();
$services       = get_services_catalog();
?>
<div id="tvec-booking-card" class="bg-white rounded-2xl shadow-md border border-slate-200 overflow-hidden">
    <div class="bg-clinicBlue text-white p-5 sm:p-8 text-center border-b-4 border-clinicTeal">
        <p class="text-xs font-heading font-semibold uppercase tracking-wider text-teal-200 mb-1">
            <?= e(t('serialNote')) ?>
        </p>
        <h2 class="text-2xl sm:text-3xl font-heading font-bold"><?= e(t('appHeading')) ?></h2>
        <p class="text-sky-100 text-sm mt-1.5 max-w-xl mx-auto"><?= e(t('appSub')) ?></p>
    </div>

    <div class="p-4 sm:p-8 lg:p-10">
        <form id="tvec-booking-form" action="<?= e(page_url('appointment')) ?>" method="POST" class="space-y-5">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="book_appointment">

            <!-- Chamber Selection -->
            <div>
                <label class="block text-sm font-heading font-bold text-charcoal mb-2">
                    <?= is_bn() ? 'কোন চেম্বারে দেখাবেন তা নির্বাচন করুন *' : 'Select Chamber Location *' ?>
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="chamber" value="dinajpur" class="peer sr-only" checked>
                        <div class="p-4 rounded-xl border-2 border-slate-200 peer-checked:border-clinicBlue peer-checked:bg-clinicBlue-soft transition-colors">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-heading font-bold text-sm text-charcoal"><?= is_bn() ? 'দিনাজপুর চেম্বার' : 'Dinajpur Chamber' ?></span>
                                <span class="text-xs font-bold bg-clinicBlue text-white px-2.5 py-0.5 rounded-full"><?= is_bn() ? 'শনি – বৃহঃ' : 'Sat – Thu' ?></span>
                            </div>
                            <p class="text-xs text-slate-600 mt-1"><?= e(t('dinajpurAddr')) ?></p>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="chamber" value="saidpur" class="peer sr-only">
                        <div class="p-4 rounded-xl border-2 border-slate-200 peer-checked:border-clinicTeal peer-checked:bg-clinicTeal-soft transition-colors">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-heading font-bold text-sm text-charcoal"><?= is_bn() ? 'সৈয়দপুর চেম্বার' : 'Saidpur Chamber' ?></span>
                                <span class="text-xs font-bold bg-clinicTeal text-white px-2.5 py-0.5 rounded-full"><?= is_bn() ? 'প্রতি শুক্রবার' : 'Every Friday' ?></span>
                            </div>
                            <p class="text-xs text-slate-600 mt-1"><?= e(t('saidpurAddr')) ?></p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Date & Time Slot -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="booking-date" class="block text-sm font-heading font-semibold text-slate-700 mb-1.5">
                        <?= is_bn() ? 'তারিখ নির্বাচন করুন *' : 'Preferred Date *' ?>
                    </label>
                    <input id="booking-date" type="date" name="date" required
                           min="<?= date('Y-m-d') ?>"
                           value="<?= e($selectedDate) ?>"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-clinicBlue outline-none">
                </div>
                <div>
                    <label for="booking-slot" class="block text-sm font-heading font-semibold text-slate-700 mb-1.5">
                        <?= is_bn() ? 'চেম্বার ও সময় *' : 'Chamber Slot *' ?>
                    </label>
                    <select id="booking-slot" name="time_slot" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-clinicBlue outline-none">
                        <?php foreach ($timeSlots as $key => $slot): ?>
                            <option value="<?= e($key) ?>"><?= e($slot[APP_LANG]) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Patient Name & Mobile -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-heading font-semibold text-slate-700 mb-1.5">
                        <?= is_bn() ? 'রোগীর নাম *' : 'Patient Name *' ?>
                    </label>
                    <input type="text" name="name" required
                           placeholder="<?= is_bn() ? 'যেমন: মোঃ রফিকুল ইসলাম' : 'Full name' ?>"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-clinicBlue outline-none">
                </div>
                <div>
                    <label class="block text-sm font-heading font-semibold text-slate-700 mb-1.5">
                        <?= is_bn() ? 'মোবাইল নম্বর *' : 'Mobile Number *' ?>
                    </label>
                    <input type="tel" name="phone" required pattern="^(?:\+?88)?01[3-9]\d{8}$"
                           placeholder="01XXXXXXXXX"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-clinicBlue outline-none">
                </div>
            </div>

            <!-- Age & Service -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-heading font-semibold text-slate-700 mb-1.5">
                        <?= is_bn() ? 'বয়স *' : 'Age *' ?>
                    </label>
                    <input type="text" name="age" required
                           placeholder="<?= is_bn() ? 'যেমন: ৪৫ বছর' : 'e.g. 45 years' ?>"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-clinicBlue outline-none">
                </div>
                <div>
                    <label class="block text-sm font-heading font-semibold text-slate-700 mb-1.5">
                        <?= is_bn() ? 'চোখের সমস্যার বিভাগ' : 'Eye Care Service' ?>
                    </label>
                    <select name="service" id="booking-service" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-clinicBlue outline-none">
                        <option value=""><?= is_bn() ? 'সাধারণ চক্ষু পরীক্ষা' : 'General Eye Checkup' ?></option>
                        <?php foreach ($services as $srv): ?>
                            <option value="<?= e($srv['id']) ?>" <?= $prefillService === $srv['id'] ? 'selected' : '' ?>>
                                <?= e(is_bn() ? $srv['title_bn'] : $srv['title_en']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-heading font-semibold text-slate-700 mb-1.5">
                    <?= is_bn() ? 'সমস্যার সংক্ষিপ্ত বিবরণ *' : 'Brief Eye Symptoms *' ?>
                </label>
                <textarea name="problem" rows="2" required
                          placeholder="<?= is_bn() ? 'যেমন: ঝাপসা দেখা, ছানি সমস্যা, চোখ লাল বা পানি পড়া...' : 'Describe symptoms briefly...' ?>"
                          class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-clinicBlue outline-none"></textarea>
            </div>

            <!-- Submit Buttons -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                <button type="submit"
                        class="w-full bg-clinicCoral hover:bg-clinicCoral-dark text-white font-heading font-bold text-base py-3.5 rounded-xl shadow-sm transition-colors flex items-center justify-center gap-2">
                    <i class="fa-solid fa-ticket"></i>
                    <span><?= is_bn() ? 'সিরিয়াল বুক করুন ও টোকেন নিন' : 'Confirm Serial & Get Token' ?></span>
                </button>
                <button type="button" id="quick-wa-send-btn"
                        class="w-full bg-[#16A34A] hover:bg-[#15803D] text-white font-heading font-bold text-base py-3.5 rounded-xl shadow-sm transition-colors flex items-center justify-center gap-2">
                    <i class="fa-brands fa-whatsapp text-xl"></i>
                    <span><?= is_bn() ? 'WhatsApp-এ পাঠান (০১৭১৮-১৯৮৪২৯)' : 'Send on WhatsApp (01718-198429)' ?></span>
                </button>
            </div>
        </form>
    </div>
</div>
