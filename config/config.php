<?php
declare(strict_types=1);

/**
 * The Vision Day-Care Eye Clinic - Central Configuration
 * Dr. Shahidul Islam Khan
 */

date_default_timezone_set('Asia/Dhaka');

if (session_status() === PHP_SESSION_NONE && PHP_SAPI !== 'cli') {
    session_start();
}

if (PHP_SAPI !== 'cli' && isset($_GET['lang']) && in_array($_GET['lang'], ['bn', 'en'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
    setcookie('tvec_lang', $_GET['lang'], [
        'expires'  => time() + (86400 * 30),
        'path'     => '/',
        'samesite' => 'Lax',
    ]);
}

$exportLang = getenv('TVEC_EXPORT_LANG');
$currentLang = ($exportLang && in_array($exportLang, ['bn', 'en'], true))
    ? $exportLang
    : ($_SESSION['lang'] ?? ($_COOKIE['tvec_lang'] ?? 'bn'));
if (!in_array($currentLang, ['bn', 'en'], true)) {
    $currentLang = 'bn';
}

define('APP_LANG', $currentLang);
define('BASE_PATH', dirname(__DIR__));
define('STORAGE_DIR', BASE_PATH . DIRECTORY_SEPARATOR . 'storage');

if (!defined('STATIC_EXPORT')) {
    define('STATIC_EXPORT', getenv('TVEC_STATIC_EXPORT') === '1');
}

const CLINIC_CONFIG = [
    'site_url'          => 'https://esakulislamlsiam.github.io/the-vision-eye-clinic',
    'is_demo'           => false, // ডেমো হিসেবে সার্চ থেকে লুকাতে চাইলে true করুন (noindex চালু হবে)
    'brand_bn'          => 'দি ভিশন ডে-কেয়ার চক্ষু ক্লিনিক',
    'brand_short_bn'    => 'দি ভিশন চক্ষু ক্লিনিক',
    'brand_en'          => 'The Vision Day-Care Eye Clinic',
    'doctor_bn'         => 'ডাঃ শহীদুল ইসলাম খান',
    'doctor_en'         => 'Dr. Shahidul Islam Khan',
    'degrees_bn'        => 'এমবিবিএস, ডিও, আই ও এল, ফ্যাকো সার্জারী ফেলো (অরবিন্দ, মাদ্রাজ)',
    'degrees_en'        => 'MBBS, DO, IOL, Phaco Surgery Fellow (Aravind, Madras)',
    'designation_bn'    => 'প্রধান সার্জন ও চিফ কনসালটেন্ট (অব:), গাউসুল আযম বিএনএসবি চক্ষু হাসপাতাল, দিনাজপুর',
    'designation_en'    => 'Former Chief Surgeon & Chief Consultant (Retd.), Gausul Azam BNSB Eye Hospital, Dinajpur',
    'specialty_bn'      => 'চক্ষু বিশেষজ্ঞ ও ফ্যাকো সার্জন',
    'specialty_en'      => 'Eye Specialist & Phaco Surgeon',
    'training_bn'       => 'লন্ডন, অস্ট্রেলিয়া, কানাডা, চীন, সিঙ্গাপুর, হংকং, ইন্দোনেশিয়া, নেপাল ও ভারত',
    'training_en'       => 'London, Australia, Canada, China, Singapore, Hong Kong, Indonesia, Nepal & India',
    'phone_primary'     => '01718198429',
    'phone_primary_fmt' => '01718-198429',
    'phone_primary_bn'  => '০১৭১৮-১৯৮৪২৯',
    'whatsapp_intl'     => '8801718198429',
    'dinajpur_addr_bn'  => 'নিমনগর (ফুলবাড়ী বাসস্ট্যান্ড), দিনাজপুর।',
    'dinajpur_addr_en'  => 'Nimnagar (Phulbari Bus Stand), Dinajpur.',
    'saidpur_addr_bn'   => 'রংপুর রোড, সৈয়দপুর।',
    'saidpur_addr_en'   => 'Rangpur Road, Saidpur.',
    'serial_note_bn'    => 'সিরিয়াল নেওয়ার সময়: সকাল ১০টা হতে রাত্রি ৯টা পর্যন্ত।',
    'serial_note_en'    => 'Serial Booking Hours: 10:00 AM to 9:00 PM Daily.',
    'portrait_path'     => 'assets/images/dr-shahidul-islam-khan.webp', // ডাক্তারের পোর্ট্রেট ছবি; ফাঁকা রাখলে বাংলা চোখের চার্ট SVG দেখাবে
    'ot_photo_path'     => 'assets/images/dr-shahidul-ot-surgery.webp', // অপারেশন থিয়েটারে সার্জারীর ছবি
];

function get_local_secrets(): array
{
    $localFile = BASE_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'config.local.php';
    if (is_file($localFile)) {
        $data = require $localFile;
        if (is_array($data)) {
            return $data;
        }
    }
    return [];
}
