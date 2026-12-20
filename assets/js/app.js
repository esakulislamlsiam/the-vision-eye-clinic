(function () {
    'use strict';

    const body = document.body;
    const isStatic = body.dataset.staticMode === '1';
    const lang = body.dataset.lang || 'bn';
    const waNumber = body.dataset.waNumber || '8801718198429';
    const isBn = lang === 'bn';

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function toBnDigits(str) {
        const bn = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        return String(str).replace(/\d/g, (d) => bn[Number(d)]);
    }

    function normalizeBdPhone(raw) {
        const bnMap = { '০': '0', '১': '1', '২': '2', '৩': '3', '৪': '4', '৫': '5', '৬': '6', '৭': '7', '৮': '8', '৯': '9' };
        const clean = String(raw || '').trim().replace(/[০-৯]/g, (c) => bnMap[c] || c);
        let digits = clean.replace(/\D+/g, '');
        if (digits.startsWith('880') && digits.length === 13) {
            digits = '0' + digits.slice(3);
        }
        return digits;
    }

    function isValidBdPhone(raw) {
        return /^01[3-9]\d{8}$/.test(normalizeBdPhone(raw));
    }

    function addDaysYmd(ymd, deltaDays) {
        const [y, m, d] = ymd.split('-').map(Number);
        const dt = new Date(Date.UTC(y, m - 1, d + deltaDays));
        return dt.toISOString().slice(0, 10);
    }

    function weekdayOfYmd(ymd) {
        const [y, m, d] = ymd.split('-').map(Number);
        return new Date(Date.UTC(y, m - 1, d)).getUTCDay(); // 0=Sun..5=Fri..6=Sat
    }

    const WEEKDAYS_BN = ['রবিবার', 'সোমবার', 'মঙ্গলবার', 'বুধবার', 'বৃহস্পতিবার', 'শুক্রবার', 'শনিবার'];
    const WEEKDAYS_EN = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    function getDhakaNow() {
        const params = new URLSearchParams(window.location.search);
        const dayMap = { Sun: 0, Mon: 1, Tue: 2, Wed: 3, Thu: 4, Fri: 5, Sat: 6 };
        const testDateParam = params.get('testDate');
        const testDayParam = params.get('testDay');
        const testHourParam = params.get('testHour');

        const fmt = new Intl.DateTimeFormat('en-US', {
            timeZone: 'Asia/Dhaka',
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            weekday: 'short',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false,
        });

        const parts = Object.fromEntries(fmt.formatToParts(new Date()).map((p) => [p.type, p.value]));
        let todayYmd = `${parts.year}-${parts.month}-${parts.day}`;
        let weekday = dayMap[parts.weekday] ?? 0;
        let hour = parseInt(parts.hour, 10) % 24;
        const minute = parseInt(parts.minute, 10);

        if (testDateParam && /^\d{4}-\d{2}-\d{2}$/.test(testDateParam)) {
            todayYmd = testDateParam;
            weekday = weekdayOfYmd(todayYmd);
        } else if (testDayParam && Object.prototype.hasOwnProperty.call(dayMap, testDayParam)) {
            const targetW = dayMap[testDayParam];
            const diff = (targetW - weekday + 7) % 7;
            todayYmd = addDaysYmd(todayYmd, diff);
            weekday = targetW;
        }

        if (testHourParam !== null && /^\d{1,2}$/.test(testHourParam)) {
            hour = Math.max(0, Math.min(23, parseInt(testHourParam, 10)));
        }

        return {
            todayYmd,
            tomorrowYmd: addDaysYmd(todayYmd, 1),
            weekday,
            hour,
            minute,
        };
    }

    function computeChamberStatus(now) {
        const { weekday, hour } = now;

        if (weekday === 5) {
            const open = hour >= 9 && hour < 16;
            if (open) {
                return {
                    open: true,
                    text: isBn
                        ? 'এখন খোলা • সৈয়দপুর চেম্বার (বিকাল ৪টা পর্যন্ত)'
                        : 'Open Now • Saidpur Chamber (until 4:00 PM)',
                };
            }
            if (hour < 9) {
                return {
                    open: false,
                    text: isBn
                        ? 'এখন বন্ধ • আজ সকাল ৯টায় সৈয়দপুরে বসবেন'
                        : 'Closed Now • Opens today at 9:00 AM in Saidpur',
                };
            }
            return {
                open: false,
                text: isBn
                    ? 'এখন বন্ধ • আবার বসবেন শনিবার সকাল ১০টায় দিনাজপুরে'
                    : 'Closed Now • Reopens Saturday at 10:00 AM in Dinajpur',
            };
        }

        const openMorning = hour >= 10 && hour < 15;
        const openEvening = hour >= 17 && hour < 21;
        if (openMorning || openEvening) {
            return {
                open: true,
                text: isBn
                    ? (openMorning
                        ? 'এখন খোলা • দিনাজপুর চেম্বার (বিকাল ৩টা পর্যন্ত)'
                        : 'এখন খোলা • দিনাজপুর চেম্বার (রাত ৯টা পর্যন্ত)')
                    : (openMorning
                        ? 'Open Now • Dinajpur Chamber (until 3:00 PM)'
                        : 'Open Now • Dinajpur Chamber (until 9:00 PM)'),
            };
        }

        if (hour < 10) {
            return {
                open: false,
                text: isBn
                    ? 'এখন বন্ধ • আজ সকাল ১০টায় দিনাজপুরে বসবেন'
                    : 'Closed Now • Opens today at 10:00 AM in Dinajpur',
            };
        }

        if (hour >= 15 && hour < 17) {
            return {
                open: false,
                text: isBn
                    ? 'এখন বন্ধ • আজ বিকাল ৫টায় দিনাজপুরে বসবেন'
                    : 'Closed Now • Reopens today at 5:00 PM in Dinajpur',
            };
        }

        // At/after 9 PM
        if (weekday === 4) {
            return {
                open: false,
                text: isBn
                    ? 'এখন বন্ধ • আবার বসবেন শুক্রবার সকাল ৯টায় সৈয়দপুরে'
                    : 'Closed Now • Next session Friday 9:00 AM in Saidpur',
            };
        }

        const nextW = (weekday + 1) % 7;
        return {
            open: false,
            text: isBn
                ? `এখন বন্ধ • আবার বসবেন ${WEEKDAYS_BN[nextW]} সকাল ১০টায় দিনাজপুরে`
                : `Closed Now • Next session ${WEEKDAYS_EN[nextW]} 10:00 AM in Dinajpur`,
        };
    }

    function updateLiveChamberStatus(now) {
        const st = computeChamberStatus(now);
        const topText = document.getElementById('live-status-text');
        const topDot = document.getElementById('live-status-dot');
        const banner = document.getElementById('chamber-live-banner');
        const bannerText = document.getElementById('chamber-live-text');

        if (topText) topText.textContent = st.text;
        if (topDot) {
            topDot.classList.toggle('is-open', st.open);
            topDot.classList.toggle('is-closed', !st.open);
        }
        if (banner && bannerText) {
            bannerText.textContent = st.text;
            banner.classList.toggle('is-open', st.open);
            banner.classList.toggle('is-closed', !st.open);
            const dot = banner.querySelector('.status-dot');
            if (dot) {
                dot.classList.toggle('is-open', st.open);
                dot.classList.toggle('is-closed', !st.open);
            }
        }
    }

    // Mobile Nav Toggle
    const menuBtn = document.getElementById('mobile-menu-btn');
    const mobileNav = document.getElementById('mobile-nav');
    if (menuBtn && mobileNav) {
        menuBtn.addEventListener('click', () => {
            const isHidden = mobileNav.classList.toggle('hidden');
            menuBtn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
        });
    }

    // Booking Logic (Strict Dhaka Date/Time/Chamber Validation + Static WhatsApp)
    function initBookingForm(now) {
        const bookingForm = document.getElementById('tvec-booking-form');
        if (!bookingForm) return;

        const dateInput = document.getElementById('booking-date');
        const slotSelect = document.getElementById('booking-slot');
        const dinajpurRadio = bookingForm.querySelector('input[name="chamber"][value="dinajpur"]');
        const saidpurRadio = bookingForm.querySelector('input[name="chamber"][value="saidpur"]');
        const hintEl = document.getElementById('booking-schedule-hint');
        const errEl = document.getElementById('booking-js-error');
        const infoEl = document.getElementById('booking-js-info');
        const quickWaBtn = document.getElementById('quick-wa-send-btn');

        function setError(msg) {
            if (!errEl) return;
            if (msg) {
                errEl.textContent = msg;
                errEl.hidden = false;
            } else {
                errEl.textContent = '';
                errEl.hidden = true;
            }
        }

        function setInfoHtml(html) {
            if (!infoEl) return;
            if (html) {
                infoEl.innerHTML = html;
                infoEl.hidden = false;
            } else {
                infoEl.innerHTML = '';
                infoEl.hidden = true;
            }
        }

        function isTodayClosedCompletely(dNow) {
            return dNow.weekday === 5 ? dNow.hour >= 16 : dNow.hour >= 21;
        }

        if (dateInput) {
            dateInput.min = now.todayYmd;
            if (!dateInput.value || dateInput.value < now.todayYmd) {
                dateInput.value = isTodayClosedCompletely(now) ? now.tomorrowYmd : now.todayYmd;
            }
        }

        function getOption(val) {
            return slotSelect ? slotSelect.querySelector(`option[value="${val}"]`) : null;
        }

        function syncScheduleFromDate() {
            if (!dateInput || !slotSelect) return;
            setError('');
            const dVal = dateInput.value;
            if (!dVal || dVal < now.todayYmd) {
                return;
            }

            const wd = weekdayOfYmd(dVal);
            const isFri = wd === 5;
            const isToday = dVal === now.todayYmd;

            const optMorning = getOption('dinajpur-morning');
            const optEvening = getOption('dinajpur-evening');
            const optSaidpur = getOption('saidpur-friday');

            if (isFri) {
                if (saidpurRadio) saidpurRadio.checked = true;
                if (dinajpurRadio) dinajpurRadio.checked = false;

                if (optMorning) optMorning.disabled = true;
                if (optEvening) optEvening.disabled = true;
                if (optSaidpur) optSaidpur.disabled = isToday && now.hour >= 16;

                slotSelect.value = 'saidpur-friday';

                if (hintEl) {
                    hintEl.textContent = (isToday && now.hour >= 16)
                        ? (isBn
                            ? 'আজ শুক্রবার বিকাল ৪টা পার হয়ে গেছে — পরবর্তী কোনো দিন বেছে নিন।'
                            : 'Friday clinic hours ended at 4 PM today. Please select another date.')
                        : (isBn
                            ? 'শুক্রবার — সৈয়দপুর চেম্বার (সকাল ৯টা – বিকাল ৪টা) নির্ধারিত হয়েছে।'
                            : 'Friday — Saidpur Chamber (9:00 AM – 4:00 PM) selected.');
                }
            } else {
                if (dinajpurRadio) dinajpurRadio.checked = true;
                if (saidpurRadio) saidpurRadio.checked = false;

                if (optSaidpur) optSaidpur.disabled = true;
                const morningEnded = isToday && now.hour >= 15;
                const eveningEnded = isToday && now.hour >= 21;
                if (optMorning) optMorning.disabled = morningEnded;
                if (optEvening) optEvening.disabled = eveningEnded;

                if (slotSelect.value === 'saidpur-friday') {
                    slotSelect.value = morningEnded ? 'dinajpur-evening' : 'dinajpur-morning';
                } else if (slotSelect.value === 'dinajpur-morning' && morningEnded) {
                    slotSelect.value = 'dinajpur-evening';
                } else if (!morningEnded && !eveningEnded && slotSelect.value !== 'dinajpur-evening') {
                    slotSelect.value = 'dinajpur-morning';
                }

                if (hintEl) {
                    if (isToday && eveningEnded) {
                        hintEl.textContent = isBn
                            ? 'আজ রাত ৯টা পার হওয়ায় আজকের সময় শেষ। অনুগ্রহ করে আগামীকালের তারিখ বেছে নিন।'
                            : 'Today’s sessions ended at 9 PM. Please select tomorrow or a later date.';
                    } else if (isToday && morningEnded) {
                        hintEl.textContent = isBn
                            ? 'আজকের সকালের সময় শেষ — শুধু বিকালের (৫টা – রাত ৯টা) স্লট খোলা আছে।'
                            : 'Today’s morning session has passed. Evening session (5 PM – 9 PM) is available.';
                    } else {
                        hintEl.textContent = isBn
                            ? `${WEEKDAYS_BN[wd]} — দিনাজপুর চেম্বার নির্ধারিত হয়েছে।`
                            : `${WEEKDAYS_EN[wd]} — Dinajpur Chamber selected.`;
                    }
                }
            }
        }

        function findNextDateForChamber(targetChamber) {
            for (let i = 0; i <= 14; i++) {
                const candidate = addDaysYmd(now.todayYmd, i);
                const wd = weekdayOfYmd(candidate);
                const isCandidateFri = wd === 5;
                if (targetChamber === 'saidpur' && isCandidateFri) {
                    if (i === 0 && now.hour >= 16) continue;
                    return candidate;
                }
                if (targetChamber === 'dinajpur' && !isCandidateFri) {
                    if (i === 0 && now.hour >= 21) continue;
                    return candidate;
                }
            }
            return now.tomorrowYmd;
        }

        if (saidpurRadio) {
            saidpurRadio.addEventListener('change', () => {
                if (!saidpurRadio.checked || !dateInput) return;
                if (weekdayOfYmd(dateInput.value) !== 5) {
                    dateInput.value = findNextDateForChamber('saidpur');
                }
                syncScheduleFromDate();
            });
        }

        if (dinajpurRadio) {
            dinajpurRadio.addEventListener('change', () => {
                if (!dinajpurRadio.checked || !dateInput) return;
                if (weekdayOfYmd(dateInput.value) === 5) {
                    dateInput.value = findNextDateForChamber('dinajpur');
                }
                syncScheduleFromDate();
            });
        }

        if (dateInput) {
            dateInput.addEventListener('change', syncScheduleFromDate);
            syncScheduleFromDate();
        }

        function validateBookingSubmission() {
            const dVal = dateInput ? dateInput.value : '';
            const chamber = bookingForm.querySelector('input[name="chamber"]:checked')?.value || '';
            const slotVal = slotSelect ? slotSelect.value : '';
            const name = (bookingForm.querySelector('[name="name"]')?.value || '').trim();
            const phone = (bookingForm.querySelector('[name="phone"]')?.value || '').trim();
            const age = (bookingForm.querySelector('[name="age"]')?.value || '').trim();
            const problem = (bookingForm.querySelector('[name="problem"]')?.value || '').trim();

            if (!dVal || dVal < now.todayYmd) {
                return isBn ? 'অতীতের তারিখ নির্বাচন করা যাবে না। আজ বা পরের তারিখ দিন।' : 'Past dates are not allowed.';
            }

            const wd = weekdayOfYmd(dVal);
            if (wd === 5 && (chamber !== 'saidpur' || slotVal !== 'saidpur-friday')) {
                return isBn ? 'শুক্রবার শুধু সৈয়দপুর চেম্বারে সিরিয়াল নেওয়া যায়।' : 'Fridays are only for the Saidpur Chamber.';
            }
            if (wd !== 5 && (chamber !== 'dinajpur' || (slotVal !== 'dinajpur-morning' && slotVal !== 'dinajpur-evening'))) {
                return isBn ? 'শনি থেকে বৃহঃ শুধু দিনাজপুর চেম্বার বাছাই করা যাবে।' : 'Sat–Thu bookings are only for the Dinajpur Chamber.';
            }

            if (dVal === now.todayYmd) {
                if (slotVal === 'dinajpur-morning' && now.hour >= 15) {
                    return isBn ? 'আজকের সকালের সময় (সকাল ১০–৩) পার হয়ে গেছে। বিকাল বা অন্য তারিখ বাছুন।' : 'Today’s morning slot has passed.';
                }
                if (slotVal === 'dinajpur-evening' && now.hour >= 21) {
                    return isBn ? 'আজকের রাতের সময় পার হয়ে গেছে। আগামীকাল বা পরের তারিখ বাছুন।' : 'Today’s evening slot has passed.';
                }
                if (slotVal === 'saidpur-friday' && now.hour >= 16) {
                    return isBn ? 'আজকের সৈয়দপুর চেম্বারের সময় শেষ হয়ে গেছে। অন্য তারিখ বাছুন।' : 'Today’s Saidpur session has passed.';
                }
            }

            if (!name) return isBn ? 'রোগীর নাম লিখুন।' : 'Enter patient name.';
            if (!isValidBdPhone(phone)) return isBn ? 'সঠিক ১১ সংখ্যার মোবাইল নম্বর দিন (০১... দিয়ে শুরু)।' : 'Enter a valid 11-digit BD mobile number.';
            if (!age) return isBn ? 'রোগীর বয়স লিখুন।' : 'Enter patient age.';
            if (!problem) return isBn ? 'চোখের সমস্যা সংক্ষেপে লিখুন।' : 'Describe eye concern.';

            return null;
        }

        function buildWaUrl() {
            const name = (bookingForm.querySelector('[name="name"]')?.value || '').trim();
            const phone = normalizeBdPhone(bookingForm.querySelector('[name="phone"]')?.value || '');
            const age = (bookingForm.querySelector('[name="age"]')?.value || '').trim();
            const date = dateInput ? dateInput.value : '';
            const chamber = bookingForm.querySelector('input[name="chamber"]:checked')?.value || 'dinajpur';
            const slotTxt = slotSelect ? slotSelect.options[slotSelect.selectedIndex].text : '';
            const srvSelect = bookingForm.querySelector('[name="service"]');
            const srvTxt = srvSelect ? srvSelect.options[srvSelect.selectedIndex].text : '';
            const problem = (bookingForm.querySelector('[name="problem"]')?.value || '').trim();
            const chamberLabel = chamber === 'saidpur'
                ? (isBn ? 'সৈয়দপুর চেম্বার' : 'Saidpur Chamber')
                : (isBn ? 'দিনাজপুর চেম্বার' : 'Dinajpur Chamber');

            const text = isBn
                ? `আসসালামু আলাইকুম, আমি ডাঃ শহীদুল ইসলাম খানের সিরিয়াল নিতে চাই।\nচেম্বার: ${chamberLabel}\nতারিখ ও সময়: ${toBnDigits(date)} (${slotTxt})\nরোগীর নাম: ${name}\nমোবাইল: ${phone}\nবয়স: ${age}\nবিভাগ: ${srvTxt}\nসমস্যা: ${problem}`
                : `Assalamu Alaikum, I would like to book an appointment with Dr. Shahidul Islam Khan.\nChamber: ${chamberLabel}\nDate & Slot: ${date} (${slotTxt})\nPatient: ${name}\nMobile: ${phone}\nAge: ${age}\nConcern: ${srvTxt}\nSymptoms: ${problem}`;

            return `https://wa.me/${waNumber}?text=${encodeURIComponent(text)}`;
        }

        if (quickWaBtn && !isStatic) {
            quickWaBtn.addEventListener('click', () => {
                setError('');
                const vErr = validateBookingSubmission();
                if (vErr) {
                    setError(vErr);
                    return;
                }
                window.open(buildWaUrl(), '_blank', 'noopener,noreferrer');
            });
        }

        bookingForm.addEventListener('submit', (e) => {
            setError('');
            setInfoHtml('');
            const vErr = validateBookingSubmission();
            if (vErr) {
                e.preventDefault();
                setError(vErr);
                return;
            }

            if (isStatic) {
                e.preventDefault();
                const waUrl = buildWaUrl();
                window.open(waUrl, '_blank', 'noopener,noreferrer');
                const safeHref = escapeHtml(waUrl);
                setInfoHtml(
                    isBn
                        ? `আপনার তথ্যসহ WhatsApp খোলা হয়েছে। চালু না হলে <a href="${safeHref}" target="_blank" rel="noopener noreferrer">এখানে চাপুন</a>।`
                        : `WhatsApp opened with your serial details. If it did not open, <a href="${safeHref}" target="_blank" rel="noopener noreferrer">click here</a>.`
                );
            }
        });
    }

    // Track Search in Static Fallback (requires full 11-digit phone or full code + escapes output)
    function initStaticTrack() {
        const trackForm = document.getElementById('tvec-track-form');
        if (!trackForm || !isStatic) return;

        trackForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const rawQ = (trackForm.querySelector('[name="q"]')?.value || '').trim();
            const box = document.getElementById('static-track-results');
            if (!box || !rawQ) return;

            const qUpper = rawQ.toUpperCase();
            const isFullCode = /^TV[DS]-\d{6}-\d{2,}$/.test(qUpper);
            const isFullPhone = isValidBdPhone(rawQ);
            const normPhone = isFullPhone ? normalizeBdPhone(rawQ) : '';

            if (!isFullCode && !isFullPhone) {
                box.innerHTML = `<p class="form-alert form-alert-info">${escapeHtml(
                    isBn
                        ? 'তথ্যের নিরাপত্তার জন্য পুরো ১১ সংখ্যার মোবাইল নম্বর বা সম্পূর্ণ সিরিয়াল কোড দিন।'
                        : 'Please enter a full 11-digit phone number or full serial code.'
                )}</p>`;
                return;
            }

            const store = JSON.parse(localStorage.getItem('tvec_appointments') || '[]');
            const matches = store.filter((x) => {
                if (isFullCode && String(x.serial_code || '').toUpperCase() === qUpper) return true;
                if (isFullPhone && normalizeBdPhone(x.phone || '') === normPhone) return true;
                return false;
            });

            if (matches.length === 0) {
                box.innerHTML = `<p class="form-alert form-alert-info">${escapeHtml(
                    isBn ? 'কোনো সিরিয়াল পাওয়া যায়নি। সাহায্যের জন্য কল করুন: ০১৭১৮-১৯৮৪২৯' : 'No matching serial found. Call 01718-198429.'
                )}</p>`;
            } else {
                box.innerHTML = matches.map((m) => `
                    <div class="track-item">
                        <div>
                            <p class="track-code">${escapeHtml(m.serial_code)}</p>
                            <h3>${escapeHtml(m.name)} (${escapeHtml(m.phone)})</h3>
                            <p>${escapeHtml(m.date)} • ${escapeHtml(m.time_slot)}</p>
                        </div>
                        <span class="status-tag status-wait">${escapeHtml(isBn ? 'অপেক্ষমাণ' : 'Pending')}</span>
                    </div>
                `).join('');
            }
        });
    }

    const dhakaNow = getDhakaNow();
    updateLiveChamberStatus(dhakaNow);
    initBookingForm(dhakaNow);
    initStaticTrack();

    // Expose safe testable helpers
    window.__TVEC_TIME = {
        getDhakaNow,
        computeChamberStatus,
    };
})();
