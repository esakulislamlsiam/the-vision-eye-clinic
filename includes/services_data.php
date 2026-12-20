<?php
declare(strict_types=1);

/**
 * Ophthalmology Services, Visiting Slots & FAQs - The Vision Day-Care Eye Clinic
 */

function get_services_catalog(): array
{
    return [
        [
            'id'           => 'phaco',
            'icon'         => 'fa-solid fa-eye',
            'color_bg'     => 'bg-sky-50 text-clinicBlue',
            'title_bn'     => 'ফ্যাকো (ছানি) অপারেশন ও IOL',
            'title_en'     => 'Phaco Cataract Surgery & IOL',
            'short_bn'     => 'অরবিন্দ (মাদ্রাজ) ফেলোশিপপ্রাপ্ত সার্জনের মাধ্যমে সেলাইবিহীন আধুনিক ফ্যাকো ছানি অপারেশন ও লেন্স সংযোজন।',
            'short_en'     => 'Modern sutureless phacoemulsification cataract surgery with foldable IOL implantation.',
            'conditions_bn'=> ['চোখের ছানি (Cataract)', 'সেলাইবিহীন ফ্যাকো', 'ফোল্ডেবল IOL লেন্স', 'দ্রুত সুস্থতা'],
            'conditions_en'=> ['Cataract Surgery', 'Sutureless Phaco', 'Foldable IOL', 'Same-Day Care'],
        ],
        [
            'id'           => 'vision',
            'icon'         => 'fa-solid fa-glasses',
            'color_bg'     => 'bg-teal-50 text-clinicTeal',
            'title_bn'     => 'দৃষ্টি পরীক্ষা ও পাওয়ার নির্ণয়',
            'title_en'     => 'Vision Testing & Refraction',
            'short_bn'     => 'শিশু ও বড়দের ঝাপসা দেখা, মাথাব্যথা ও চোখের সঠিক পাওয়ার পরীক্ষা ও চশমার পরামর্শ।',
            'short_en'     => 'Accurate computerised refraction, pediatric vision checks, and corrective eyewear advice.',
            'conditions_bn'=> ['দৃষ্টিশক্তি পরীক্ষা', 'চশমার পাওয়ার', 'মাথাব্যথা ও চোখ জ্বালা', 'কম্পিউটার ভিশন'],
            'conditions_en'=> ['Refraction Test', 'Power Assessment', 'Eye Strain', 'School Vision Check'],
        ],
        [
            'id'           => 'glaucoma',
            'icon'         => 'fa-solid fa-gauge-high',
            'color_bg'     => 'bg-amber-50 text-amber-800',
            'title_bn'     => 'গ্লুকোমা (চোখের প্রেসার) ও রেটিনা',
            'title_en'     => 'Glaucoma & Diabetic Eye Care',
            'short_bn'     => 'চোখের অভ্যন্তরীণ চাপ (IOP) পরীক্ষা, গ্লুকোমা নিয়ন্ত্রণ ও ডায়াবেটিসজনিত চোখের পর্দার সমস্যা নির্ণয়।',
            'short_en'     => 'Intraocular pressure (IOP) screening, glaucoma management, and diabetic retinopathy follow-up.',
            'conditions_bn'=> ['চোখের প্রেসার (IOP)', 'গ্লুকোমা চিকিৎসা', 'ডায়াবেটিক চক্ষু পরীক্ষা', 'চোখের পর্দার যত্ন'],
            'conditions_en'=> ['Eye Pressure Check', 'Glaucoma Care', 'Diabetic Eye Screening', 'Retinal Follow-up'],
        ],
        [
            'id'           => 'infection',
            'icon'         => 'fa-solid fa-droplet',
            'color_bg'     => 'bg-rose-50 text-clinicCoral',
            'title_bn'     => 'চোখের অ্যালার্জি, লাল হওয়া ও আঘাত',
            'title_en'     => 'Allergy, Infections & Eye Trauma',
            'short_bn'     => 'চোখ লাল হওয়া, পানি পড়া, চুলকানি, অ্যালার্জি, নেত্রনালি ও চোখের কর্নিয়ার জরুরি চিকিৎসা।',
            'short_en'     => 'Treatment for red eyes, watering, allergic conjunctivitis, corneal injury & tear duct issues.',
            'conditions_bn'=> ['চোখ ওঠা ও লাল হওয়া', 'অ্যালার্জি ও পানি পড়া', 'নেত্রনালি ব্লক', 'কর্নিয়ার সমস্যা'],
            'conditions_en'=> ['Conjunctivitis', 'Allergy & Watering', 'Tear Duct Issues', 'Corneal Care'],
        ],
    ];
}

function get_time_slots(): array
{
    return [
        'dinajpur-morning' => [
            'bn'       => 'দিনাজপুর — সকাল ১০.০০ – বিকাল ৩.০০ (শনি–বৃহঃ)',
            'en'       => 'Dinajpur — 10:00 AM – 3:00 PM (Sat–Thu)',
            'capacity' => 25,
        ],
        'dinajpur-evening' => [
            'bn'       => 'দিনাজপুর — বিকাল ৫.০০ – রাত ৯.০০ (শনি–বৃহঃ)',
            'en'       => 'Dinajpur — 5:00 PM – 9:00 PM (Sat–Thu)',
            'capacity' => 25,
        ],
        'saidpur-friday' => [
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
            'q_bn' => 'দিনাজপুর ও সৈয়দপুরে কোন কোন দিন ও সময়ে রোগী দেখেন?',
            'q_en' => 'What are the visiting hours in Dinajpur and Saidpur?',
            'a_bn' => 'শনিবার থেকে বৃহস্পতিবার পর্যন্ত দি ভিশন ডে-কেয়ার চক্ষু ক্লিনিক, নিমনগর (ফুলবাড়ী বাসস্ট্যান্ড), দিনাজপুরে সকাল ১০টা–৩টা এবং বিকাল ৫টা–রাত ৯টা পর্যন্ত রোগী দেখেন। আর প্রতি শুক্রবার রংপুর রোড, সৈয়দপুরে সকাল ৯টা–বিকাল ৪টা পর্যন্ত বসেন।',
            'a_en' => 'Dr. Shahidul Islam Khan consults in Dinajpur (Nimnagar, Phulbari Bus Stand) Saturday–Thursday from 10:00 AM to 3:00 PM and 5:00 PM to 9:00 PM, and in Saidpur (Rangpur Road) every Friday from 9:00 AM to 4:00 PM.',
        ],
        [
            'q_bn' => 'ফ্যাকো (ছানি) অপারেশনের জন্য কতক্ষণ ভর্তি থাকতে হয়?',
            'q_en' => 'Is hospital admission required for Phaco cataract surgery?',
            'a_bn' => 'আধুনিক সেলাইবিহীন ফ্যাকো সার্জারী সাধারণত ডে-কেয়ার প্রক্রিয়ায় সম্পন্ন হয়—অপারেশনের পর প্রয়োজনীয় পর্যবেক্ষণ শেষে রোগী ওই দিনই বাসায় ফিরতে পারেন।',
            'a_en' => 'Modern sutureless phacoemulsification is typically performed as a day-care procedure, allowing patients to return home the same day after post-operative review.',
        ],
        [
            'q_bn' => 'সিরিয়াল নেওয়ার সময় ও মোবাইল নম্বর কী?',
            'q_en' => 'When and how can I book a serial?',
            'a_bn' => 'প্রতিদিন সকাল ১০টা হতে রাত্রি ৯টা পর্যন্ত ০১৭১৮-১৯৮৪২৯ নম্বরে কল করে অথবা এই ওয়েবসাইটের অনলাইন ফর্ম ও WhatsApp বাটনের মাধ্যমে সিরিয়াল নেওয়া যায়।',
            'a_en' => 'Serials can be booked daily between 10:00 AM and 9:00 PM by calling 01718-198429 or using our online form / WhatsApp option.',
        ],
        [
            'q_bn' => 'চেম্বারে আসার সময় কী কী সঙ্গে আনতে হবে?',
            'q_en' => 'What should patients bring to the consultation?',
            'a_bn' => 'পূর্ববর্তী চোখের প্রেসক্রিপশন, ব্যবহৃত চশমা, চলমান চোখের ড্রপ বা ডায়াবেটিস/উচ্চ রক্তচাপের রিপোর্ট থাকলে তা সাথে নিয়ে আসুন।',
            'a_en' => 'Please bring previous eye prescriptions, current glasses, ongoing eye drops, and any recent diabetes or blood pressure reports.',
        ],
    ];
}
