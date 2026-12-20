<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function is_bn(): bool
{
    return APP_LANG === 'bn';
}

function bn_digits(string|int|float $input): string
{
    $str = (string) $input;
    if (!is_bn()) {
        return $str;
    }
    return str_replace(['0','1','2','3','4','5','6','7','8','9'], ['০','১','২','৩','৪','৫','৬','৭','৮','৯'], $str);
}

function page_url(string $slug, array $params = []): string
{
    $ext = STATIC_EXPORT ? '.html' : '.php';
    $file = ($slug === 'home' ? 'index' : $slug) . $ext;
    return empty($params) ? $file : ($file . '?' . http_build_query($params));
}

function asset_url(string $relPath): string
{
    $clean = ltrim($relPath, '/');
    $encoded = implode('/', array_map('rawurlencode', explode('/', $clean)));
    return (STATIC_EXPORT && !is_bn()) ? '../' . $encoded : $encoded;
}

function optimized_asset_url(string $relPath): string
{
    $clean = ltrim($relPath, '/');
    $webpRel = preg_replace('/\.(jpe?g|png)$/i', '.webp', $clean);
    if ($webpRel !== null && $webpRel !== $clean && is_file(BASE_PATH . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $webpRel))) {
        return asset_url($webpRel);
    }
    return asset_url($clean);
}

function versioned_asset_url(string $relPath): string
{
    $url = asset_url($relPath);
    $full = BASE_PATH . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, ltrim($relPath, '/'));
    return is_file($full) ? ($url . '?v=' . filemtime($full)) : $url;
}

function lang_switch_url(string $targetLang): string
{
    if (STATIC_EXPORT) {
        return '#lang-' . $targetLang;
    }
    $currentFile = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
    $query = $_GET ?? [];
    $query['lang'] = $targetLang;
    return $currentFile . '?' . http_build_query($query);
}

/**
 * Live chamber status in Asia/Dhaka:
 * Friday (5): Saidpur Chamber 9:00 AM - 4:00 PM
 * Sat–Thu (6,7,1,2,3,4): Dinajpur Chamber 10:00 AM - 3:00 PM & 5:00 PM - 9:00 PM
 */
function get_chamber_status(): array
{
    $day = (int) date('N'); // 1=Mon ... 5=Fri, 6=Sat, 7=Sun
    $hour = (int) date('G');

    if ($day === 5) {
        $open = ($hour >= 9 && $hour < 16);
        return [
            'open'      => $open,
            'label_bn'  => $open
                ? 'শুক্রবার: সৈয়দপুর চেম্বার খোলা (সকাল ৯টা – বিকাল ৪টা)'
                : 'শুক্রবার: সৈয়দপুর চেম্বার (সকাল ৯টা – বিকাল ৪টা) • সিরিয়াল চালু',
            'label_en'  => $open
                ? 'Friday: Saidpur Chamber Open Now (9 AM – 4 PM)'
                : 'Friday Chamber: Saidpur (9 AM – 4 PM) • Serial Booking Open',
            'badge_cls' => $open ? 'bg-teal-100 text-teal-900 border-teal-300' : 'bg-white/15 text-white border-white/25',
            'dot_cls'   => $open ? 'bg-teal-500 animate-pulse' : 'bg-amber-300',
        ];
    }

    $open = (($hour >= 10 && $hour < 15) || ($hour >= 17 && $hour < 21));
    return [
        'open'      => $open,
        'label_bn'  => $open
            ? 'দিনাজপুর চেম্বার এখন খোলা (সকাল ১০–৩ এবং বিকাল ৫–৯)'
            : 'দিনাজপুর (শনি–বৃহঃ): সকাল ১০–৩ ও বিকাল ৫–৯ • সিরিয়াল: ১০টা–৯টা',
        'label_en'  => $open
            ? 'Dinajpur Chamber Open Now (10 AM–3 PM & 5 PM–9 PM)'
            : 'Dinajpur (Sat–Thu): 10 AM–3 PM & 5–9 PM • Booking: 10 AM–9 PM',
        'badge_cls' => $open ? 'bg-teal-100 text-teal-900 border-teal-300' : 'bg-white/15 text-white border-white/25',
        'dot_cls'   => $open ? 'bg-teal-500 animate-pulse' : 'bg-sky-300',
    ];
}

function csrf_token(): string
{
    if (PHP_SAPI === 'cli') {
        return 'cli-token';
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    return !empty($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function normalize_bd_phone(string $phone): string
{
    $bn = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];
    $en = ['0','1','2','3','4','5','6','7','8','9'];
    $clean = str_replace($bn, $en, trim($phone));
    $digits = preg_replace('/\D+/', '', $clean) ?? '';
    if (str_starts_with($digits, '880') && strlen($digits) === 13) {
        $digits = '0' . substr($digits, 3);
    }
    return $digits;
}

function is_valid_bd_phone(string $phone): bool
{
    return (bool) preg_match('/^01[3-9]\d{8}$/', normalize_bd_phone($phone));
}

function status_meta(string $status): array
{
    return match ($status) {
        'confirmed' => ['bn' => 'নিশ্চিতকৃত', 'en' => 'Confirmed', 'cls' => 'bg-emerald-100 text-emerald-800 border-emerald-200'],
        'completed' => ['bn' => 'সম্পন্ন', 'en' => 'Completed', 'cls' => 'bg-sky-100 text-sky-800 border-sky-200'],
        'cancelled' => ['bn' => 'বাতিল', 'en' => 'Cancelled', 'cls' => 'bg-rose-100 text-rose-800 border-rose-200'],
        default     => ['bn' => 'অপেক্ষমাণ', 'en' => 'Pending', 'cls' => 'bg-amber-100 text-amber-800 border-amber-200'],
    };
}

require_once __DIR__ . '/storage.php';
