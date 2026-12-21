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

function absolute_site_url(string $relPath = ''): string
{
    $base = rtrim((string) CLINIC_CONFIG['site_url'], '/');
    $clean = ltrim($relPath, '/');
    return $clean === '' ? ($base . '/') : ($base . '/' . $clean);
}

function canonical_page_url(string $activePage, string $lang): string
{
    $isHome = ($activePage === 'home');
    if (STATIC_EXPORT) {
        if ($lang === 'en') {
            return absolute_site_url($isHome ? 'en/' : ('en/' . $activePage . '.html'));
        }
        return absolute_site_url($isHome ? '' : ($activePage . '.html'));
    }
    $rel = ($isHome ? 'index.php' : ($activePage . '.php')) . ($lang === 'en' ? '?lang=en' : '');
    return absolute_site_url($rel);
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

function render_eye_chart_svg(): string
{
    if (is_bn()) {
        return <<<'SVG'
<svg class="snellen-svg" viewBox="0 0 380 420" role="img" aria-label="বাংলা অক্ষরের দৃষ্টি পরীক্ষার চার্ট">
  <rect x="1" y="1" width="378" height="418" fill="#FFFFFF" stroke="#0C4A6E" stroke-width="2"/>
  <line x1="28" y1="54" x2="352" y2="54" stroke="#0F766E" stroke-width="2"/>
  <text x="190" y="38" text-anchor="middle" font-family="'Hind Siliguri', sans-serif" font-size="16" font-weight="700" fill="#0F766E">দৃষ্টি পরীক্ষা • চক্ষু চার্ট</text>

  <text x="190" y="138" text-anchor="middle" font-family="'Anek Bangla', sans-serif" font-size="88" font-weight="800" fill="#0A253B">অ</text>
  <text x="190" y="206" text-anchor="middle" font-family="'Anek Bangla', sans-serif" font-size="52" font-weight="800" letter-spacing="18" fill="#0A253B">ক ত</text>
  <text x="190" y="264" text-anchor="middle" font-family="'Anek Bangla', sans-serif" font-size="36" font-weight="700" letter-spacing="12" fill="#0A253B">ম প ল</text>
  <text x="190" y="312" text-anchor="middle" font-family="'Anek Bangla', sans-serif" font-size="25" font-weight="700" letter-spacing="8" fill="#0A253B">দ স ন র</text>

  <line x1="42" y1="336" x2="338" y2="336" stroke="#0F766E" stroke-width="4"/>
  <text x="190" y="366" text-anchor="middle" font-family="'Anek Bangla', sans-serif" font-size="19" font-weight="700" letter-spacing="3" fill="#0C4A6E">ঝা প সা  থে কে  প রি ষ্কা র</text>
  <text x="190" y="398" text-anchor="middle" font-family="'Hind Siliguri', sans-serif" font-size="14" font-weight="600" fill="#475569">দূর ও কাছের দৃষ্টি পরীক্ষা</text>
</svg>
SVG;
    }

    return <<<'SVG'
<svg class="snellen-svg" viewBox="0 0 380 420" role="img" aria-label="Visual acuity eye test chart">
  <rect x="1" y="1" width="378" height="418" fill="#FFFFFF" stroke="#0C4A6E" stroke-width="2"/>
  <line x1="28" y1="54" x2="352" y2="54" stroke="#0F766E" stroke-width="2"/>
  <text x="190" y="38" text-anchor="middle" font-family="'Inter', sans-serif" font-size="15" font-weight="700" fill="#0F766E">VISION TEST CHART</text>

  <text x="190" y="140" text-anchor="middle" font-family="'Plus Jakarta Sans', sans-serif" font-size="88" font-weight="800" fill="#0A253B">E</text>
  <text x="190" y="206" text-anchor="middle" font-family="'Plus Jakarta Sans', sans-serif" font-size="50" font-weight="800" letter-spacing="18" fill="#0A253B">F P</text>
  <text x="190" y="264" text-anchor="middle" font-family="'Plus Jakarta Sans', sans-serif" font-size="34" font-weight="700" letter-spacing="12" fill="#0A253B">T O Z</text>
  <text x="190" y="312" text-anchor="middle" font-family="'Plus Jakarta Sans', sans-serif" font-size="24" font-weight="700" letter-spacing="8" fill="#0A253B">L P E D</text>

  <line x1="42" y1="336" x2="338" y2="336" stroke="#0F766E" stroke-width="4"/>
  <text x="190" y="366" text-anchor="middle" font-family="'Plus Jakarta Sans', sans-serif" font-size="16" font-weight="700" letter-spacing="3" fill="#0C4A6E">BLURRY TO CLEAR VISION</text>
  <text x="190" y="398" text-anchor="middle" font-family="'Inter', sans-serif" font-size="14" font-weight="600" fill="#475569">Distance &amp; Near Sight Check</text>
</svg>
SVG;
}

/**
 * Renders either configured doctor photo OR crisp SVG eye acuity chart when portrait_path is empty.
 */
function render_portrait_or_chart(): string
{
    $path = trim((string) (CLINIC_CONFIG['portrait_path'] ?? ''));
    if ($path !== '') {
        $fullPath = BASE_PATH . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, ltrim($path, '/'));
        if (is_file($fullPath)) {
            $alt = e(t('doctorName')) . ' — ' . e(t('doctorSpecialty'));
            $src = e(asset_url($path));
            return '<div class="portrait-frame"><img src="' . $src . '" alt="' . $alt . '" width="520" height="650" fetchpriority="high" decoding="async"></div>';
        }
    }

    return render_eye_chart_svg();
}

function render_ot_media_card(): string
{
    $path = trim((string) (CLINIC_CONFIG['ot_photo_path'] ?? ''));
    if ($path === '') {
        return '';
    }
    $fullPath = BASE_PATH . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, ltrim($path, '/'));
    if (!is_file($fullPath)) {
        return '';
    }
    $src = e(asset_url($path));
    $alt = e(t('doctorName') . ' — ' . (is_bn() ? 'অপারেশন থিয়েটারে ফ্যাকো ও চক্ষু সার্জারী' : 'Phaco and ophthalmic surgery in the operating theatre'));
    $caption = e(is_bn() ? 'অপারেশন থিয়েটারে ফ্যাকো ও মাইক্রো-সার্জারী' : 'Phaco & Eye Microsurgery in Operating Theatre');
    return '<figure class="ot-media-frame"><img src="' . $src . '" alt="' . $alt . '" width="708" height="885" loading="lazy" decoding="async"><figcaption class="ot-media-caption">' . $caption . '</figcaption></figure>';
}

/**
 * Initial PHP fallback label (always overwritten on load by JS using live Asia/Dhaka clock).
 */
function get_chamber_status(): array
{
    $day = (int) date('N');
    $hour = (int) date('G');

    if ($day === 5) {
        $open = ($hour >= 9 && $hour < 16);
        return [
            'open'     => $open,
            'label_bn' => $open
                ? 'এখন খোলা: সৈয়দপুর চেম্বার (সকাল ৯টা – বিকাল ৪টা)'
                : ($hour < 9
                    ? 'এখন বন্ধ • আজ সকাল ৯টায় সৈয়দপুরে বসবেন'
                    : 'এখন বন্ধ • আবার বসবেন শনিবার সকাল ১০টায় দিনাজপুরে'),
            'label_en' => $open
                ? 'Open Now: Saidpur Chamber (9 AM – 4 PM)'
                : ($hour < 9
                    ? 'Closed Now • Opens today at 9 AM in Saidpur'
                    : 'Closed Now • Next session Saturday 10 AM in Dinajpur'),
        ];
    }

    $open = (($hour >= 10 && $hour < 15) || ($hour >= 17 && $hour < 21));
    if ($open) {
        $bnText = 'এখন খোলা: দিনাজপুর চেম্বার (সকাল ১০–৩ ও বিকাল ৫–৯)';
        $enText = 'Open Now: Dinajpur Chamber (10 AM–3 PM & 5 PM–9 PM)';
    } elseif ($hour < 10) {
        $bnText = 'এখন বন্ধ • আজ সকাল ১০টায় দিনাজপুরে বসবেন';
        $enText = 'Closed Now • Opens today at 10 AM in Dinajpur';
    } elseif ($hour >= 15 && $hour < 17) {
        $bnText = 'এখন বন্ধ • আজ বিকাল ৫টায় দিনাজপুরে বসবেন';
        $enText = 'Closed Now • Reopens today at 5 PM in Dinajpur';
    } else {
        $bnText = ($day === 4)
            ? 'এখন বন্ধ • আবার বসবেন শুক্রবার সকাল ৯টায় সৈয়দপুরে'
            : 'এখন বন্ধ • আবার বসবেন আগামীকাল সকাল ১০টায় দিনাজপুরে';
        $enText = ($day === 4)
            ? 'Closed Now • Next session Friday 9 AM in Saidpur'
            : 'Closed Now • Next session tomorrow 10 AM in Dinajpur';
    }

    return [
        'open'     => $open,
        'label_bn' => $bnText,
        'label_en' => $enText,
    ];
}

/**
 * Validates booking date, chamber (Friday = Saidpur only, Sat-Thu = Dinajpur only), and time slot.
 */
function validate_booking_schedule(string $date, string $chamber, string $timeSlot, bool $bn = true): ?string
{
    $tz = new DateTimeZone('Asia/Dhaka');
    $dt = DateTimeImmutable::createFromFormat('!Y-m-d', $date, $tz);
    if ($dt === false || $dt->format('Y-m-d') !== $date) {
        return $bn ? 'সঠিক তারিখ নির্বাচন করুন।' : 'Please choose a valid date.';
    }

    $now = new DateTimeImmutable('now', $tz);
    $todayYmd = $now->format('Y-m-d');
    if ($date < $todayYmd) {
        return $bn ? 'অতীতের তারিখ নির্বাচন করা যাবে না।' : 'Past dates cannot be selected.';
    }

    $weekday = (int) $dt->format('N'); // 5 = Friday
    if ($weekday === 5) {
        if ($chamber !== 'saidpur' || $timeSlot !== 'saidpur-friday') {
            return $bn
                ? 'শুক্রবার শুধু সৈয়দপুর চেম্বারে (সকাল ৯টা – বিকাল ৪টা) সিরিয়াল নেওয়া যায়।'
                : 'On Fridays, only the Saidpur Chamber (9 AM – 4 PM) is available.';
        }
    } else {
        if ($chamber !== 'dinajpur' || !in_array($timeSlot, ['dinajpur-morning', 'dinajpur-evening'], true)) {
            return $bn
                ? 'শনিবার থেকে বৃহস্পতিবার শুধু দিনাজপুর চেম্বারের সকাল বা বিকালের সময় নেওয়া যায়।'
                : 'Saturday to Thursday bookings are only for the Dinajpur Chamber.';
        }
    }

    if ($date === $todayYmd) {
        $hour = (int) $now->format('G');
        if ($timeSlot === 'dinajpur-morning' && $hour >= 15) {
            return $bn
                ? 'আজকের সকালের সময় (সকাল ১০টা–৩টা) পার হয়ে গেছে। বিকাল বা পরের দিনের তারিখ বাছুন।'
                : 'Today’s morning session has already ended. Please choose the evening session or a future date.';
        }
        if ($timeSlot === 'dinajpur-evening' && $hour >= 21) {
            return $bn
                ? 'আজকের রাতের সময় (বিকাল ৫টা–রাত ৯টা) পার হয়ে গেছে। আগামীকালের তারিখ বাছুন।'
                : 'Today’s evening session has already ended. Please pick tomorrow or a future date.';
        }
        if ($timeSlot === 'saidpur-friday' && $hour >= 16) {
            return $bn
                ? 'আজকের সৈয়দপুর চেম্বারের সময় (বিকাল ৪টা পর্যন্ত) পার হয়ে গেছে। পরবর্তী তারিখ বাছুন।'
                : 'Today’s Saidpur session has ended. Please select a future date.';
        }
    }

    return null;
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
        'confirmed' => ['bn' => 'নিশ্চিতকৃত', 'en' => 'Confirmed', 'tone' => 'ok'],
        'completed' => ['bn' => 'সম্পন্ন', 'en' => 'Completed', 'tone' => 'done'],
        'cancelled' => ['bn' => 'বাতিল', 'en' => 'Cancelled', 'tone' => 'cancel'],
        default     => ['bn' => 'অপেক্ষমাণ', 'en' => 'Pending', 'tone' => 'wait'],
    };
}

require_once __DIR__ . '/storage.php';
