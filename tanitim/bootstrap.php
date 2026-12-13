<?php

declare(strict_types=1);

if (!defined('TANITIM_BOOTSTRAP')) {
    define('TANITIM_BOOTSTRAP', true);
}

$tanitimConfig = require __DIR__ . '/config.php';

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

$docRoot = realpath((string) ($_SERVER['DOCUMENT_ROOT'] ?? ''));
$tanitimDir = realpath(__DIR__);
$isDocRootTanitim = ($docRoot !== false && $tanitimDir !== false && $docRoot === $tanitimDir);

// Alt dizinden (/sgk-vizite/tanitim veya /tanitim) erişim tespiti
$scriptDir = str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '')));
$basePrefix = '';
if (!$isDocRootTanitim && $scriptDir !== '/' && $scriptDir !== '.') {
    $basePrefix = rtrim($scriptDir, '/');
}

if (!function_exists('tanitim_url')) {
    function tanitim_url(string $path = ''): string
    {
        global $basePrefix;
        $trimmed = ltrim($path, '/');
        if ($trimmed === '' || $trimmed === 'index') {
            return $basePrefix !== '' ? $basePrefix . '/' : '/';
        }
        if (str_starts_with($trimmed, '#')) {
            return ($basePrefix !== '' ? $basePrefix . '/' : '/') . $trimmed;
        }
        return ($basePrefix !== '' ? $basePrefix : '') . '/' . $trimmed;
    }
}

if (!function_exists('tanitim_asset')) {
    function tanitim_asset(string $path): string
    {
        global $basePrefix;
        $trimmed = ltrim($path, '/');
        return ($basePrefix !== '' ? $basePrefix : '') . '/assets/' . $trimmed;
    }
}

if (!function_exists('app_url')) {
    function app_url(string $path = ''): string
    {
        global $tanitimConfig;
        $base = rtrim((string) ($tanitimConfig['app_url'] ?? 'https://app.vizit-e.com.tr'), '/');
        $trimmed = ltrim($path, '/');
        return $trimmed === '' ? $base : $base . '/' . $trimmed;
    }
}

require_once __DIR__ . '/data.php';
require_once __DIR__ . '/seo.php';

// Rota çözümleme
$route = trim((string) ($_GET['url'] ?? ''), '/');
if ($route === '' && isset($_SERVER['REQUEST_URI'])) {
    $uriPath = trim((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    if ($basePrefix !== '') {
        $prefixTrimmed = trim($basePrefix, '/');
        if ($uriPath === $prefixTrimmed) {
            $uriPath = '';
        } elseif (str_starts_with($uriPath, $prefixTrimmed . '/')) {
            $uriPath = substr($uriPath, strlen($prefixTrimmed) + 1);
        }
    }
    $route = $uriPath;
}

if (str_starts_with($route, 'tanitim/')) {
    $route = substr($route, 8);
} elseif ($route === 'tanitim') {
    $route = '';
}

$validRoutes = [
    '' => 'home',
    'ozellikler' => 'ozellikler',
    'iletisim' => 'iletisim',
    'gizlilik-politikasi' => 'yasal',
    'kullanim-sartlari' => 'yasal',
    'kvkk' => 'yasal',
];

$activePage = $validRoutes[$route] ?? '404';
$activeLegalSlug = in_array($route, ['gizlilik-politikasi', 'kullanim-sartlari', 'kvkk'], true) ? $route : '';

// SEO meta verilerini hazırla
$seoData = \App\Tanitim\ViziteSeo::resolve($activePage, $activeLegalSlug);
