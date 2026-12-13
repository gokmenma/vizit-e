<?php

declare(strict_types=1);

/**
 * Vizit-e Tanıtım Sitesi Yapılandırması
 *
 * Alan adı geçişinde (tanitim.vizit-e.site -> vizit-e.com.tr
 * ve uygulama için app.vizit-e.com.tr) yalnızca buradaki veya .env içindeki
 * APP_URL / TANITIM_URL değerlerinin güncellenmesi yeterlidir.
 */

$rootDir = dirname(__DIR__);
if (file_exists($rootDir . '/vendor/autoload.php')) {
    require_once $rootDir . '/vendor/autoload.php';
}

if (class_exists(\Dotenv\Dotenv::class) && file_exists($rootDir . '/.env')) {
    try {
        $dotenv = \Dotenv\Dotenv::createImmutable($rootDir);
        $dotenv->safeLoad();
    } catch (\Throwable $e) {
        error_log('[Tanitim Config] Dotenv yükleme hatası: ' . $e->getMessage());
    }
}

$host = $_SERVER['HTTP_HOST'] ?? 'tanitim.vizit-e.site';
$isLocalSite = str_contains($host, 'vizit-e.site');

$defaultAppUrl = $isLocalSite ? 'https://vizit-e.site' : 'https://app.vizit-e.com.tr';
$defaultSiteUrl = $isLocalSite ? 'https://tanitim.vizit-e.site' : 'https://vizit-e.com.tr';

return [
    'site_name' => 'Vizit-e',
    'site_tagline' => 'SGK E-Vizite ve İş Göremezlik Rapor Yönetim Platformu',
    'site_url' => rtrim((string) ($_ENV['TANITIM_URL'] ?? $defaultSiteUrl), '/'),
    'app_url' => rtrim((string) ($_ENV['TANITIM_APP_URL'] ?? $_ENV['APP_URL'] ?? $defaultAppUrl), '/'),
    'contact' => [
        'phone' => '+90 (850) 000 00 00',
        'email' => 'destek@vizit-e.com.tr',
        'kep' => 'vizite@hs01.kep.tr',
        'address' => 'Teknopark / İstanbul, Türkiye',
        'working_hours' => 'Hafta içi 09:00 - 18:00',
    ],
    'geo' => [
        'region' => 'TR-34',
        'placename' => 'İstanbul, Türkiye',
        'latitude' => '41.0082',
        'longitude' => '28.9784',
    ],
    'verification' => [
        'google' => $_ENV['GOOGLE_SITE_VERIFICATION'] ?? '',
        'bing' => $_ENV['BING_SITE_VERIFICATION'] ?? '',
        'yandex' => $_ENV['YANDEX_VERIFICATION'] ?? '',
    ],
];
