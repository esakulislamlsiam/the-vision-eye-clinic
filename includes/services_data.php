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
            'q_en' => 'What are the visiting hours in Dinajpur and Saidpur?',
            'a_bn' => 'শনিবার থেকে বৃহস্পতিবার পর্যন্ত দিনাজপুর চেম্বারে (নিমনগর, ফুলবাড়ী বাসস্ট্যান্ড) সকাল ১০টা থেকে বিকাল ৩টা এবং বিকাল ৫টা থেকে রাত ৯টা পর্যন্ত রোগী দেখেন। প্রতি শুক্রবার সৈয়দপুর চেম্বারে (রংপুর রোড) সকাল ৯টা থেকে বিকাল ৪টা পর্যন্ত বসেন।',
            'a_en' => 'Dr. Shahidul Islam Khan consults in Dinajpur (Nimnagar, Phulbari Bus Stand) Saturday–Thursday from 10:00 AM to 3:00 PM and 5:00 PM to 9:00 PM, and in Saidpur (Rangpur Road) every Friday from 9:00 AM to 4:00 PM.',
        ],
        [
            'q_bn' => 'ফ্যাকো (ছানি) অপারেশনের পর কি হাসপাতালে থাকতে হয়?',
            'q_en' => 'Do patients need overnight admission for Phaco cataract surgery?',
            'a_bn' => 'না, ফ্যাকো সার্জারী সাধারণত ডে-কেয়ার প্রক্রিয়ায় করা হয়। অপারেশনের পর চিকিৎসকের পর্যবেক্ষণ শেষে ওই দিনই বাসায় ফেরা যায়।',
            'a_en' => 'Modern sutureless phacoemulsification is typically performed as a day-care procedure, allowing patients to go home the same day after clinical review.',
        ],
        [
            'q_bn' => 'চেম্বারে আসার সময় কী কী সঙ্গে আনতে হবে?',
            'q_en' => 'What should patients bring to the appointment?',
            'a_bn' => 'আগের চোখের কাগজপত্র ও প্রেসক্রিপশন, বর্তমান চশমা, চলমান চোখের ড্রপ এবং ডায়াবেটিস বা উচ্চ রক্তচাপের রিপোর্ট থাকলে সাথে নিয়ে আসবেন।',
            'a_en' => 'Please bring previous eye prescriptions, current glasses, ongoing eye drops, and any recent diabetes or blood pressure reports.',
        ],
    ];
}
