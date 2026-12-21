<?php
declare(strict_types=1);

/**
 * Patient-centered Ophthalmology Care Catalog, Time Slots & FAQs
 * The Vision Day-Care Eye Clinic
 */

function get_services_catalog(): array
{
    return [
        [
            'id'       => 'cataract',
            'title_bn' => 'ছানি পড়েছে',
            'title_en' => 'Cataract (Cloudy Lens)',
            'what_bn'  => 'চোখ পরীক্ষা করে সেলাইবিহীন আধুনিক ফ্যাকো অপারেশন ও ভাঁজ-করা কৃত্রিম লেন্স (IOL) বসানো হয়।',
            'what_en'  => 'Complete eye examination followed by sutureless phaco surgery and foldable IOL lens placement.',
        ],
        [
            'id'       => 'blurry-vision',
            'title_bn' => 'দূরের বা কাছের জিনিস ঝাপসা',
            'title_en' => 'Blurry Distance or Near Vision',
            'what_bn'  => 'চোখের দৃষ্টিশক্তি ও কম্পিউটারাইজড পাওয়ার পরীক্ষা করে সঠিক চশমার পাওয়ার ও পরামর্শ দেওয়া হয়।',
            'what_en'  => 'Vision screening and computerised refraction testing to prescribe accurate corrective eyeglasses.',
        ],
        [
            'id'       => 'pressure-diabetes',
            'title_bn' => 'চোখের প্রেসার বা ডায়াবেটিস',
            'title_en' => 'Eye Pressure or Diabetic Eye Check',
            'what_bn'  => 'চোখের ভেতরের চাপ (গ্লুকোমা) মাপা হয় এবং ডায়াবেটিসজনিত চোখের পর্দার সমস্যা পরীক্ষা করে চিকিৎসা দেওয়া হয়।',
            'what_en'  => 'Intraocular pressure (glaucoma) measurement and retinal examination for diabetic eye management.',
        ],
        [
            'id'       => 'red-watery-eye',
            'title_bn' => 'চোখ লাল, চুলকানি বা পানি পড়া',
            'title_en' => 'Redness, Itching or Watery Eyes',
            'what_bn'  => 'চোখ ওঠা, অ্যালার্জি, কর্নিয়ার সংক্রমণ, নেত্রনালির সমস্যা বা চোখের আঘাত পরীক্ষা করে চিকিৎসা দেওয়া হয়।',
            'what_en'  => 'Evaluation and medical care for conjunctivitis, allergies, corneal issues, tear duct block, or eye injury.',
        ],
    ];
}

function get_time_slots(): array
{
    return [
        'dinajpur-morning' => [
            'chamber'  => 'dinajpur',
            'bn'       => 'দিনাজপুর — সকাল ১০.০০ – বিকাল ৩.০০ (শনি–বৃহঃ)',
            'en'       => 'Dinajpur — 10:00 AM – 3:00 PM (Sat–Thu)',
            'capacity' => 25,
        ],
        'dinajpur-evening' => [
            'chamber'  => 'dinajpur',
            'bn'       => 'দিনাজপুর — বিকাল ৫.০০ – রাত ৯.০০ (শনি–বৃহঃ)',
            'en'       => 'Dinajpur — 5:00 PM – 9:00 PM (Sat–Thu)',
            'capacity' => 25,
        ],
        'saidpur-friday' => [
            'chamber'  => 'saidpur',
            'bn'       => 'সৈয়দপুর — সকাল ৯.০০ – বিকাল ৪.০০ (শুক্রবার)',
            'en'       => 'Saidpur — 9:00 AM – 4:00 PM (Friday)',
            'capacity' => 30,
        ],
    ];
}

function get_faqs(): array
{
    return [
        [
            'q_bn' => 'দিনাজপুর ও সৈয়দপুরে কোন কোন দিন ও সময়ে বসেন?',
            'q_en' => 'Where and when does Dr. Shahidul Islam Khan see patients?',
            'a_bn' => 'শনিবার থেকে বৃহস্পতিবার পর্যন্ত দিনাজপুর চেম্বারে (দি ভিশন ডে-কেয়ার চক্ষু ক্লিনিক, নিমনগর, ফুলবাড়ী বাসস্ট্যান্ড) সকাল ১০টা থেকে বিকাল ৩টা এবং বিকাল ৫টা থেকে রাত ৯টা পর্যন্ত রোগী দেখেন। প্রতি শুক্রবার সৈয়দপুর চেম্বারে (রংপুর রোড, সৈয়দপুর) সকাল ৯টা থেকে বিকাল ৪টা পর্যন্ত বসেন।',
            'a_en' => 'Saturday to Thursday at Dinajpur Chamber (The Vision Day-Care Eye Clinic, Nimnagar, Phulbari Bus Stand): 10:00 AM to 3:00 PM and 5:00 PM to 9:00 PM. Every Friday at Saidpur Chamber (Rangpur Road, Saidpur): 9:00 AM to 4:00 PM.',
        ],
        [
            'q_bn' => 'কীভাবে সিরিয়াল নেব?',
            'q_en' => 'How do I book a serial?',
            'a_bn' => 'প্রতিদিন সকাল ১০টা থেকে রাত্রি ৯টা পর্যন্ত ০১৭১৮-১৯৮৪২৯ নম্বরে কল করে অথবা এই ওয়েবসাইটের ফরমে WhatsApp-এর মাধ্যমে সিরিয়াল নিতে পারেন। শুক্রবারের জন্য শুধু সৈয়দপুর এবং শনি থেকে বৃহস্পতিবার দিনাজপুর চেম্বারে সিরিয়াল দেওয়া হয়।',
            'a_en' => 'Call 01718-198429 daily between 10:00 AM and 9:00 PM, or submit the online form on this website via WhatsApp. Fridays are scheduled for Saidpur Chamber, and Saturday–Thursday for Dinajpur Chamber.',
        ],
        [
            'q_bn' => 'চোখের কোন কোন সমস্যায় দেখাতে পারি?',
            'q_en' => 'Which eye problems can be checked here?',
            'a_bn' => 'ছানি পড়া (ক্যাটার্যাক্ট), দূরের বা কাছের জিনিস ঝাপসা দেখা ও চশমার পাওয়ার পরীক্ষা, চোখের প্রেসার (গ্লুকোমা) ও ডায়াবেটিসজনিত চোখের সমস্যা এবং চোখ লাল, চুলকানি বা পানি পড়ার চিকিৎসা দেওয়া হয়।',
            'a_en' => 'Cataract evaluation and phaco surgery, blurry distance or near vision with computerized eyeglasses power testing, intraocular pressure (glaucoma) and diabetic eye checks, as well as red, itchy, or watery eye treatment.',
        ],
        [
            'q_bn' => 'ফ্যাকো (ছানি) অপারেশনের পর কি হাসপাতালে থাকতে হয়?',
            'q_en' => 'Do patients need overnight admission for Phaco cataract surgery?',
            'a_bn' => 'না, ফ্যাকো সার্জারী সাধারণত সেলাইবিহীন ডে-কেয়ার প্রক্রিয়ায় ভাঁজ-করা কৃত্রিম লেন্স (IOL) বসিয়ে করা হয়। অপারেশনের পর চিকিৎসকের পর্যবেক্ষণ শেষে ওই দিনই বাসায় ফেরা যায়।',
            'a_en' => 'No, modern sutureless phacoemulsification with foldable IOL placement is typically performed as a day-care procedure, allowing patients to return home the same day after clinical review.',
        ],
        [
            'q_bn' => 'চেম্বারে আসার সময় কী কী সঙ্গে আনতে হবে?',
            'q_en' => 'What should patients bring to the appointment?',
            'a_bn' => 'আগের চোখের কাগজপত্র ও প্রেসক্রিপশন, বর্তমান চশমা, চলমান চোখের ড্রপ এবং ডায়াবেটিস বা উচ্চ রক্তচাপের রিপোর্ট থাকলে সাথে নিয়ে আসবেন।',
            'a_en' => 'Please bring previous eye prescriptions, current glasses, ongoing eye drops, and any recent diabetes or blood pressure reports.',
        ],
        [
            'q_bn' => 'ডাক্তারের যোগ্যতা ও প্রশিক্ষণ কী?',
            'q_en' => 'What are the doctor’s qualifications and training?',
            'a_bn' => 'ডাঃ শহীদুল ইসলাম খান এমবিবিএস, ডিও, আই ও এল এবং অরবিন্দ আই হাসপাতাল (মাদ্রাজ) থেকে ফ্যাকো সার্জারী ফেলো। তিনি গাউসুল আযম বিএনএসবি চক্ষু হাসপাতাল, দিনাজপুরের সাবেক প্রধান সার্জন ও চিফ কনসালটেন্ট (অব:) এবং লন্ডন, অস্ট্রেলিয়া, কানাডা, চীন, সিঙ্গাপুর, হংকং, ইন্দোনেশিয়া, নেপাল ও ভারতে বিশেষ প্রশিক্ষণ গ্রহণ করেছেন।',
            'a_en' => 'Dr. Shahidul Islam Khan holds MBBS, DO, IOL, and a Phaco Surgery Fellowship (Aravind Eye Hospital, Madras). He served as Former Chief Surgeon & Chief Consultant (Retd.) at Gausul Azam BNSB Eye Hospital, Dinajpur, and completed specialized clinical training in London, Australia, Canada, China, Singapore, Hong Kong, Indonesia, Nepal, and India.',
        ],
    ];
}
