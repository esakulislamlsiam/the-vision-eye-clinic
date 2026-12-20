(function () {
    const body = document.body;
    const isStatic = body.dataset.staticMode === '1';
    const lang = body.dataset.lang || 'bn';
    const waNumber = body.dataset.waNumber || '8801718198429';

    // Mobile Nav Toggle
    const menuBtn = document.getElementById('mobile-menu-btn');
    const mobileNav = document.getElementById('mobile-nav');
    const menuIcon = document.getElementById('menu-icon');
    if (menuBtn && mobileNav) {
        menuBtn.addEventListener('click', () => {
            mobileNav.classList.toggle('hidden');
            if (menuIcon) {
                menuIcon.classList.toggle('fa-bars');
                menuIcon.classList.toggle('fa-xmark');
            }
        });
    }

    // FAQ Accordion
    document.querySelectorAll('[data-faq-btn]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const panel = btn.nextElementSibling;
            const icon = btn.querySelector('.faq-icon');
            if (!panel) return;
            panel.classList.toggle('hidden');
            if (icon) icon.classList.toggle('rotate-180');
        });
    });

    // Booking Form + Friday/Saidpur Smart Slot Sync + Static Preview
    const bookingForm = document.getElementById('tvec-booking-form');
    if (bookingForm) {
        const dateInput = document.getElementById('booking-date');
        const slotSelect = document.getElementById('booking-slot');
        const chamberRadios = bookingForm.querySelectorAll('input[name="chamber"]');
        const quickWaBtn = document.getElementById('quick-wa-send-btn');

        function syncChamberSlot() {
            const val = dateInput?.value;
            if (!val) return;
            const day = new Date(val + 'T12:00:00').getDay(); // 5 = Friday
            if (day === 5) {
                const sRadio = bookingForm.querySelector('input[name="chamber"][value="saidpur"]');
                if (sRadio) sRadio.checked = true;
                if (slotSelect) slotSelect.value = 'saidpur-friday';
            } else if (slotSelect && slotSelect.value === 'saidpur-friday') {
                slotSelect.value = 'dinajpur-morning';
            }
        }

        chamberRadios.forEach((r) => {
            r.addEventListener('change', () => {
                if (!slotSelect) return;
                if (r.value === 'saidpur') {
                    slotSelect.value = 'saidpur-friday';
                } else if (slotSelect.value === 'saidpur-friday') {
                    slotSelect.value = 'dinajpur-morning';
                }
            });
        });
        if (dateInput) {
            dateInput.addEventListener('change', syncChamberSlot);
            syncChamberSlot();
        }

        function buildWaText(serialCode) {
            const name = bookingForm.querySelector('[name="name"]')?.value.trim() || '';
            const phone = bookingForm.querySelector('[name="phone"]')?.value.trim() || '';
            const age = bookingForm.querySelector('[name="age"]')?.value.trim() || '';
            const date = bookingForm.querySelector('[name="date"]')?.value || '';
            const chamber = bookingForm.querySelector('input[name="chamber"]:checked')?.value || 'dinajpur';
            const slotTxt = slotSelect ? slotSelect.options[slotSelect.selectedIndex].text : '';
            const problem = bookingForm.querySelector('[name="problem"]')?.value.trim() || '';
            const chamberLabel = chamber === 'saidpur'
                ? (lang === 'bn' ? 'সৈয়দপুর চেম্বার' : 'Saidpur Chamber')
                : (lang === 'bn' ? 'দিনাজপুর চেম্বার' : 'Dinajpur Chamber');

            if (lang === 'bn') {
                return `আসসালামু আলাইকুম, আমি ডাঃ শহীদুল ইসলাম খানের সিরিয়াল নিতে চাই।\n`
                    + (serialCode ? `সিরিয়াল কোড: ${serialCode}\n` : '')
                    + `চেম্বার: ${chamberLabel}\nরোগীর নাম: ${name}\nমোবাইল: ${phone}\nবয়স: ${age}\nতারিখ ও সময়: ${date} (${slotTxt})\nসমস্যা: ${problem}`;
            }
            return `Assalamu Alaikum, I want to book an appointment with Dr. Shahidul Islam Khan.\n`
                + (serialCode ? `Serial Code: ${serialCode}\n` : '')
                + `Chamber: ${chamberLabel}\nPatient: ${name}\nPhone: ${phone}\nAge: ${age}\nDate & Slot: ${date} (${slotTxt})\nSymptoms: ${problem}`;
        }

        if (quickWaBtn) {
            quickWaBtn.addEventListener('click', () => {
                if (!bookingForm.reportValidity()) return;
                window.open(`https://wa.me/${waNumber}?text=${encodeURIComponent(buildWaText(''))}`, '_blank', 'noopener,noreferrer');
            });
        }

        if (isStatic) {
            bookingForm.addEventListener('submit', (e) => {
                e.preventDefault();
                if (!bookingForm.reportValidity()) return;

                const name = bookingForm.querySelector('[name="name"]').value.trim();
                const phone = bookingForm.querySelector('[name="phone"]').value.trim();
                const age = bookingForm.querySelector('[name="age"]').value.trim();
                const date = bookingForm.querySelector('[name="date"]').value;
                const chamber = bookingForm.querySelector('input[name="chamber"]:checked')?.value || 'dinajpur';
                const slotTxt = slotSelect ? slotSelect.options[slotSelect.selectedIndex].text : '';
                const problem = bookingForm.querySelector('[name="problem"]').value.trim();

                const store = JSON.parse(localStorage.getItem('tvec_appointments') || '[]');
                const token = store.filter((x) => x.date === date && x.chamber === chamber).length + 1;
                const prefix = chamber === 'saidpur' ? 'TVS' : 'TVD';
                const serialCode = `${prefix}-${date.replace(/-/g, '').slice(2)}-${String(token).padStart(2, '0')}`;
                store.unshift({ serial_code: serialCode, token_number: token, chamber, name, phone, age, date, time_slot: slotTxt, problem });
                localStorage.setItem('tvec_appointments', JSON.stringify(store));

                const waUrl = `https://wa.me/${waNumber}?text=${encodeURIComponent(buildWaText(serialCode))}`;
                const wrapper = bookingForm.closest('#tvec-booking-card');
                if (wrapper) {
                    wrapper.innerHTML = `
                        <div class="p-6 sm:p-10 text-center space-y-5">
                            <h3 class="font-heading font-bold text-2xl text-clinicBlue">
                                ${lang === 'bn' ? 'আপনার সিরিয়াল বুকিং হয়েছে!' : 'Serial Booked!'}
                            </h3>
                            <div class="max-w-md mx-auto bg-slate-50 border border-slate-200 rounded-xl p-5 text-left space-y-2 text-sm">
                                <div class="flex justify-between"><span class="text-slate-500">${lang === 'bn' ? 'সিরিয়াল কোড:' : 'Serial Code:'}</span><strong class="text-clinicBlue">${serialCode}</strong></div>
                                <div class="flex justify-between"><span class="text-slate-500">${lang === 'bn' ? 'নাম:' : 'Patient:'}</span><strong>${name} (${age})</strong></div>
                                <div class="flex justify-between"><span class="text-slate-500">${lang === 'bn' ? 'মোবাইল:' : 'Phone:'}</span><strong>${phone}</strong></div>
                                <div class="flex justify-between"><span class="text-slate-500">${lang === 'bn' ? 'সময়:' : 'Slot:'}</span><strong>${date} (${slotTxt})</strong></div>
                            </div>
                            <div class="flex flex-wrap gap-3 justify-center">
                                <a href="${waUrl}" target="_blank" rel="noopener noreferrer" class="bg-[#16A34A] text-white font-heading font-bold px-6 py-3 rounded-xl inline-flex items-center gap-2">
                                    <i class="fa-brands fa-whatsapp text-xl"></i>
                                    <span>${lang === 'bn' ? 'WhatsApp-এ নিশ্চিত করুন' : 'Confirm on WhatsApp'}</span>
                                </a>
                            </div>
                        </div>`;
                }
            });
        }
    }

    // Track Search in Static Mode
    const trackForm = document.getElementById('tvec-track-form');
    if (trackForm && isStatic) {
        trackForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const q = (trackForm.querySelector('[name="q"]')?.value || '').trim().toUpperCase();
            const box = document.getElementById('static-track-results');
            if (!box || !q) return;
            const store = JSON.parse(localStorage.getItem('tvec_appointments') || '[]');
            const matches = store.filter((x) => (x.serial_code || '').toUpperCase() === q || (x.phone || '').includes(q));
            if (matches.length === 0) {
                box.innerHTML = `<div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-xl p-5 text-center text-sm">${
                    lang === 'bn' ? 'কোনো সিরিয়াল পাওয়া যায়নি। সহায়তার জন্য কল করুন: ০১৭১৮-১৯৮৪২৯' : 'No serial found. Call 01718-198429.'
                }</div>`;
            } else {
                box.innerHTML = matches.map((m) => `
                    <div class="bg-white rounded-2xl p-5 border border-slate-200 flex justify-between items-center">
                        <div>
                            <span class="text-xs font-bold bg-clinicBlue-soft text-clinicBlue px-3 py-1 rounded-full">${m.serial_code}</span>
                            <h3 class="font-heading font-bold text-lg mt-2">${m.name} (${m.phone})</h3>
                            <p class="text-sm text-slate-600">${m.date} • ${m.time_slot}</p>
                        </div>
                        <span class="text-xs font-bold bg-amber-100 text-amber-800 px-3 py-1 rounded-full">${lang === 'bn' ? 'অপেক্ষমাণ' : 'Pending'}</span>
                    </div>`).join('');
            }
        });
    }
})();
