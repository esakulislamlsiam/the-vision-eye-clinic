<?php
declare(strict_types=1);

$prefillService = $prefillService ?? ($_GET['service'] ?? '');
$selectedDate   = $selectedDate ?? ($_POST['date'] ?? date('Y-m-d'));
$timeSlots      = get_time_slots();
$services       = get_services_catalog();
$isStatic       = STATIC_EXPORT;
?>
<div id="tvec-booking-card" class="booking-panel">
    <div class="booking-head">
        <h2><?= e(t('appHeading')) ?></h2>
        <p class="booking-sub"><?= e(t('appSub')) ?></p>
        <p class="booking-hours-note"><?= e(t('serialNote')) ?></p>
    </div>

    <form id="tvec-booking-form" action="<?= e(page_url('appointment')) ?>" method="POST" class="stack-form" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="book_appointment">

        <div class="form-two">
            <div class="field">
                <label for="booking-date"><?= is_bn() ? 'দেখানোর তারিখ *' : 'Preferred Date *' ?></label>
                <input id="booking-date" type="date" name="date" required
                       min="<?= e(date('Y-m-d')) ?>"
                       value="<?= e($selectedDate) ?>">
            </div>

            <div class="field">
                <label for="booking-slot"><?= is_bn() ? 'কোন সময়ে দেখাবেন *' : 'Session Time *' ?></label>
                <select id="booking-slot" name="time_slot" required>
                    <?php foreach ($timeSlots as $key => $slot): ?>
                        <option value="<?= e($key) ?>" data-chamber="<?= e($slot['chamber']) ?>"><?= e($slot[APP_LANG]) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <fieldset class="chamber-fieldset">
            <legend><?= is_bn() ? 'চেম্বার (তারিখ অনুযায়ী নির্ধারিত) *' : 'Chamber (Set automatically by date) *' ?></legend>
            <div class="chamber-choices">
                <label class="choice-tile">
                    <input type="radio" name="chamber" value="dinajpur" checked>
                    <span class="choice-body">
                        <strong><?= e(t('dinajpurTitle')) ?> — <?= e(t('dinajpurDays')) ?></strong>
                        <span><?= e(t('dinajpurAddr')) ?></span>
                    </span>
                </label>
                <label class="choice-tile">
                    <input type="radio" name="chamber" value="saidpur">
                    <span class="choice-body">
                        <strong><?= e(t('saidpurTitle')) ?> — <?= e(t('saidpurDays')) ?></strong>
                        <span><?= e(t('saidpurAddr')) ?></span>
                    </span>
                </label>
            </div>
            <p id="booking-schedule-hint" class="field-hint" role="status" aria-live="polite"></p>
        </fieldset>

        <div class="form-two">
            <div class="field">
                <label for="booking-name"><?= is_bn() ? 'রোগীর নাম *' : 'Patient Name *' ?></label>
                <input id="booking-name" type="text" name="name" required autocomplete="name"
                       placeholder="<?= is_bn() ? 'যেমন: মোঃ রফিকুল ইসলাম' : 'Patient full name' ?>">
            </div>
            <div class="field">
                <label for="booking-phone"><?= is_bn() ? 'মোবাইল নম্বর *' : 'Mobile Number *' ?></label>
                <input id="booking-phone" type="tel" name="phone" required inputmode="tel" autocomplete="tel"
                       pattern="^(?:\+?88)?[0০][1১][3-9৩-৯][\d০-৯]{8}$"
                       placeholder="01XXXXXXXXX">
            </div>
        </div>

        <div class="form-two">
            <div class="field">
                <label for="booking-age"><?= is_bn() ? 'বয়স *' : 'Age *' ?></label>
                <input id="booking-age" type="text" name="age" required
                       placeholder="<?= is_bn() ? 'যেমন: ৫৫ বছর' : 'e.g. 55 years' ?>">
            </div>
            <div class="field">
                <label for="booking-service"><?= is_bn() ? 'চোখের সমস্যা' : 'Eye Concern' ?></label>
                <select name="service" id="booking-service">
                    <option value=""><?= is_bn() ? 'সাধারণ চোখ পরীক্ষা' : 'General Eye Checkup' ?></option>
                    <?php foreach ($services as $srv): ?>
                        <option value="<?= e($srv['id']) ?>" <?= $prefillService === $srv['id'] ? 'selected' : '' ?>>
                            <?= e(is_bn() ? $srv['title_bn'] : $srv['title_en']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="field">
            <label for="booking-problem"><?= is_bn() ? 'সমস্যার সংক্ষিপ্ত বিবরণ *' : 'Brief Symptoms *' ?></label>
            <textarea id="booking-problem" name="problem" rows="3" required
                      placeholder="<?= is_bn() ? 'কী সমস্যা হচ্ছে বা কবে থেকে ঝাপসা দেখছেন...' : 'Describe your eye concern briefly...' ?>"></textarea>
        </div>

        <p id="booking-js-error" class="form-alert form-alert-error" role="alert" aria-live="assertive" hidden></p>
        <p id="booking-js-info" class="form-alert form-alert-info" role="status" aria-live="polite" hidden></p>

<?php if ($isStatic): ?>
        <button type="submit" id="static-wa-submit-btn" class="btn btn-whatsapp btn-full">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
            <span><?= is_bn() ? 'WhatsApp-এ সিরিয়াল পাঠান' : 'Send Serial on WhatsApp' ?></span>
        </button>
<?php else: ?>
        <div class="form-actions-row">
            <button type="submit" class="btn btn-primary btn-full">
                <?= is_bn() ? 'সিরিয়াল বুক করুন ও টোকেন নিন' : 'Confirm Serial & Get Token' ?>
            </button>
            <button type="button" id="quick-wa-send-btn" class="btn btn-whatsapp btn-full">
                <?= is_bn() ? 'সরাসরি WhatsApp-এ পাঠান' : 'Send Directly on WhatsApp' ?>
            </button>
        </div>
<?php endif; ?>
    </form>
</div>
