<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

header('Content-Type: application/xml; charset=UTF-8');

$siteUrl = rtrim((string) ($tanitimConfig['site_url'] ?? 'https://vizit-e.com.tr'), '/');
$today = date('Y-m-d');

$entries = [
    ['loc' => $siteUrl . '/', 'changefreq' => 'daily', 'priority' => '1.0'],
    ['loc' => $siteUrl . '/ozellikler', 'changefreq' => 'weekly', 'priority' => '0.9'],
    ['loc' => $siteUrl . '/iletisim', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['loc' => $siteUrl . '/kvkk', 'changefreq' => 'yearly', 'priority' => '0.4'],
    ['loc' => $siteUrl . '/gizlilik-politikasi', 'changefreq' => 'yearly', 'priority' => '0.4'],
    ['loc' => $siteUrl . '/kullanim-sartlari', 'changefreq' => 'yearly', 'priority' => '0.4'],
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($entries as $item) {
    echo "  <url>\n";
    echo "    <loc>" . e($item['loc']) . "</loc>\n";
    echo "    <lastmod>" . $today . "</lastmod>\n";
    echo "    <changefreq>" . $item['changefreq'] . "</changefreq>\n";
    echo "    <priority>" . $item['priority'] . "</priority>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
