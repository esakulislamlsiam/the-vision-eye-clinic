<?php
declare(strict_types=1);

$rootDir = dirname(__DIR__);
require_once $rootDir . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'config.php';
$outDir  = $argv[1] ?? ($rootDir . DIRECTORY_SEPARATOR . 'dist');

if (!is_dir($outDir)) {
    mkdir($outDir, 0755, true);
}
if (!is_dir($outDir . DIRECTORY_SEPARATOR . 'en')) {
    mkdir($outDir . DIRECTORY_SEPARATOR . 'en', 0755, true);
}

$pages = ['index', 'about', 'services', 'appointment', 'track', 'contact'];
foreach (['bn', 'en'] as $lang) {
    foreach ($pages as $page) {
        $destFile = ($lang === 'bn')
            ? $outDir . DIRECTORY_SEPARATOR . $page . '.html'
            : $outDir . DIRECTORY_SEPARATOR . 'en' . DIRECTORY_SEPARATOR . $page . '.html';
        $cmd = sprintf('php %s %s %s', escapeshellarg(__DIR__ . DIRECTORY_SEPARATOR . 'render_page.php'), escapeshellarg($page), escapeshellarg($lang));
        $html = shell_exec($cmd);
        if ($html === null || trim($html) === '' || str_contains($html, 'Fatal error') || str_contains($html, 'Uncaught Error')) {
            fwrite(STDERR, "Failed to render {$page}.php ({$lang})\n");
            exit(1);
        }
        file_put_contents($destFile, $html);
        echo "Rendered: {$destFile}\n";
    }
}

function copy_dir(string $src, string $dst): void
{
    if (!is_dir($dst)) {
        mkdir($dst, 0755, true);
    }
    $items = scandir($src);
    if ($items === false) {
        return;
    }
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $s = $src . DIRECTORY_SEPARATOR . $item;
        $d = $dst . DIRECTORY_SEPARATOR . $item;
        if (is_dir($s)) {
            copy_dir($s, $d);
        } else {
            copy($s, $d);
        }
    }
}

copy_dir($rootDir . DIRECTORY_SEPARATOR . 'assets', $outDir . DIRECTORY_SEPARATOR . 'assets');
file_put_contents($outDir . DIRECTORY_SEPARATOR . '.nojekyll', '');

$baseUrl = rtrim((string) CLINIC_CONFIG['site_url'], '/');
$today   = date('Y-m-d');
$sitemapPaths = ['', 'about.html', 'services.html', 'appointment.html', 'contact.html', 'en/', 'en/about.html', 'en/services.html', 'en/appointment.html', 'en/contact.html'];
$xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
foreach ($sitemapPaths as $rel) {
    $loc = $baseUrl . '/' . $rel;
    $xml .= "  <url>\n    <loc>" . htmlspecialchars($loc, ENT_XML1, 'UTF-8') . "</loc>\n    <lastmod>{$today}</lastmod>\n  </url>\n";
}
$xml .= "</urlset>\n";
file_put_contents($outDir . DIRECTORY_SEPARATOR . 'sitemap.xml', $xml);

$robots = "User-agent: *\nAllow: /\nDisallow: /storage/\nDisallow: /config/\n\nSitemap: {$baseUrl}/sitemap.xml\n";
file_put_contents($outDir . DIRECTORY_SEPARATOR . 'robots.txt', $robots);
echo "Static export + sitemap.xml + robots.txt complete in {$outDir}\n";
