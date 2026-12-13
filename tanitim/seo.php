<?php

declare(strict_types=1);

namespace App\Tanitim;

class ViziteSeo
{
    public static function resolve(string $page, string $legalSlug = ''): array
    {
        global $tanitimConfig;
        $siteUrl = rtrim((string) ($tanitimConfig['site_url'] ?? 'https://vizit-e.com.tr'), '/');

        $defaultKeywords = 'sgk e-vizite, iş göremezlik raporu onaylama, rapor takip programı, mali müşavir sgk programı, iş kazası bildirimi, sgk mahsuplaşma, toplu vizite onay, vizit-e';

        $map = [
            'home' => [
                'page' => 'home',
                'title' => 'Vizit-e | SGK E-Vizite ve İş Göremezlik Rapor Yönetim Sistemi',
                'description' => 'Mali müşavirler, İK departmanları ve işletmeler için SGK E-Vizite raporlarını tek panelden yönetin. Onay bekleyen raporlar, iş kazası bildirimleri, mahsuplaşma ve çoklu firma takibi.',
                'keywords' => $defaultKeywords,
                'canonical' => $siteUrl . '/',
                'robots' => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
                'breadcrumbs' => [
                    ['name' => 'Ana Sayfa', 'url' => $siteUrl . '/'],
                ],
            ],
            'ozellikler' => [
                'page' => 'ozellikler',
                'title' => 'Özellikler ve Modüller | Vizit-e SGK E-Vizite Otomasyonu',
                'description' => 'SGK web servis entegrasyonu, toplu rapor onaylama, 3 iş günü iş kazası bildirimi, mahsuplaşma ve otomatik arşivleme modüllerini inceleyin.',
                'keywords' => 'sgk web servis, toplu rapor onaylama, iş kazası bildirimi, mahsuplaşma, manuel rapor bildirimi, ' . $defaultKeywords,
                'canonical' => $siteUrl . '/ozellikler',
                'robots' => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
                'breadcrumbs' => [
                    ['name' => 'Ana Sayfa', 'url' => $siteUrl . '/'],
                    ['name' => 'Özellikler', 'url' => $siteUrl . '/ozellikler'],
                ],
            ],
            'iletisim' => [
                'page' => 'iletisim',
                'title' => 'İletişim ve Demo Talebi | Vizit-e',
                'description' => 'Vizit-e kurumsal destek, 100+ mükellef için özel teklif ve demo talebi için bizimle iletişime geçin.',
                'keywords' => 'vizit-e iletişim, sgk vizite demo, kurumsal sgk raporu takip, ' . $defaultKeywords,
                'canonical' => $siteUrl . '/iletisim',
                'robots' => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
                'breadcrumbs' => [
                    ['name' => 'Ana Sayfa', 'url' => $siteUrl . '/'],
                    ['name' => 'İletişim', 'url' => $siteUrl . '/iletisim'],
                ],
            ],
            '404' => [
                'page' => '404',
                'title' => 'Sayfa Bulunamadı | Vizit-e',
                'description' => 'Aradığınız sayfa bulunamadı.',
                'keywords' => $defaultKeywords,
                'canonical' => $siteUrl . '/',
                'robots' => 'noindex, nofollow',
                'breadcrumbs' => [
                    ['name' => 'Ana Sayfa', 'url' => $siteUrl . '/'],
                ],
            ],
        ];

        if ($page === 'yasal') {
            $titles = [
                'gizlilik-politikasi' => 'Gizlilik Politikası | Vizit-e',
                'kullanim-sartlari' => 'Kullanım Şartları | Vizit-e',
                'kvkk' => 'KVKK Aydınlatma Metni | Vizit-e',
            ];
            $shortTitles = [
                'gizlilik-politikasi' => 'Gizlilik Politikası',
                'kullanim-sartlari' => 'Kullanım Şartları',
                'kvkk' => 'KVKK Aydınlatma Metni',
            ];
            return [
                'page' => 'yasal',
                'title' => $titles[$legalSlug] ?? 'Yasal Bilgilendirme | Vizit-e',
                'description' => 'Vizit-e platformu gizlilik politikası, kullanım koşulları ve 6698 sayılı KVKK aydınlatma metni.',
                'keywords' => 'vizit-e kvkk, gizlilik politikası, kullanım şartları',
                'canonical' => $siteUrl . '/' . $legalSlug,
                'robots' => 'index, follow',
                'breadcrumbs' => [
                    ['name' => 'Ana Sayfa', 'url' => $siteUrl . '/'],
                    ['name' => $shortTitles[$legalSlug] ?? 'Yasal Bilgilendirme', 'url' => $siteUrl . '/' . $legalSlug],
                ],
            ];
        }

        return $map[$page] ?? $map['home'];
    }

    public static function renderMetaTags(array $seo): string
    {
        global $tanitimConfig;

        $title = e($seo['title'] ?? 'Vizit-e');
        $desc = e($seo['description'] ?? '');
        $keywords = e($seo['keywords'] ?? '');
        $canonical = e($seo['canonical'] ?? '');
        $robots = e($seo['robots'] ?? 'index, follow');

        $siteUrl = rtrim((string) ($tanitimConfig['site_url'] ?? 'https://vizit-e.com.tr'), '/');
        $logoUrl = e($siteUrl . tanitim_asset('images/logo.svg'));

        $geo = $tanitimConfig['geo'] ?? [];
        $geoRegion = e($geo['region'] ?? 'TR-34');
        $geoPlacename = e($geo['placename'] ?? 'İstanbul, Türkiye');
        $geoLat = (string) ($geo['latitude'] ?? '41.0082');
        $geoLon = (string) ($geo['longitude'] ?? '28.9784');
        $geoPos = e($geoLat . ';' . $geoLon);
        $geoIcbm = e($geoLat . ', ' . $geoLon);

        $verif = $tanitimConfig['verification'] ?? [];
        $verifTags = '';
        if (!empty($verif['google'])) {
            $verifTags .= "\n    <meta name=\"google-site-verification\" content=\"" . e((string) $verif['google']) . "\">";
        }
        if (!empty($verif['bing'])) {
            $verifTags .= "\n    <meta name=\"msvalidate.01\" content=\"" . e((string) $verif['bing']) . "\">";
        }
        if (!empty($verif['yandex'])) {
            $verifTags .= "\n    <meta name=\"yandex-verification\" content=\"" . e((string) $verif['yandex']) . "\">";
        }

        return <<<HTML
    <title>{$title}</title>
    <meta name="description" content="{$desc}">
    <meta name="keywords" content="{$keywords}">
    <meta name="author" content="Vizit-e">
    <meta name="robots" content="{$robots}">
    <meta http-equiv="content-language" content="tr">
    <link rel="canonical" href="{$canonical}">
    <link rel="alternate" hreflang="tr-TR" href="{$canonical}">
    <link rel="alternate" hreflang="x-default" href="{$canonical}">

    <!-- Coğrafi (GEO) Meta Etiketleri -->
    <meta name="geo.region" content="{$geoRegion}">
    <meta name="geo.placename" content="{$geoPlacename}">
    <meta name="geo.position" content="{$geoPos}">
    <meta name="ICBM" content="{$geoIcbm}">{$verifTags}

    <!-- OpenGraph / Sosyal Medya -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Vizit-e">
    <meta property="og:locale" content="tr_TR">
    <meta property="og:title" content="{$title}">
    <meta property="og:description" content="{$desc}">
    <meta property="og:url" content="{$canonical}">
    <meta property="og:image" content="{$logoUrl}">
    <meta property="og:image:alt" content="Vizit-e SGK E-Vizite Otomasyonu">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{$title}">
    <meta name="twitter:description" content="{$desc}">
    <meta name="twitter:image" content="{$logoUrl}">
HTML;
    }

    public static function renderJsonLd(array $seo = []): string
    {
        global $tanitimConfig;

        $siteUrl = rtrim((string) ($tanitimConfig['site_url'] ?? 'https://vizit-e.com.tr'), '/');
        $appUrl = rtrim((string) ($tanitimConfig['app_url'] ?? 'https://app.vizit-e.com.tr'), '/');
        $contact = $tanitimConfig['contact'] ?? [];
        $geo = $tanitimConfig['geo'] ?? [];
        $logoUrl = $siteUrl . tanitim_asset('images/logo.svg');

        $graph = [];

        // 1. Organization
        $graph[] = [
            '@type' => 'Organization',
            '@id' => $siteUrl . '/#organization',
            'name' => 'Vizit-e',
            'url' => $siteUrl . '/',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => $logoUrl,
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => $contact['tel'] ?? '+905079432723',
                'email' => $contact['email'] ?? 'destek@vizit-e.com.tr',
                'contactType' => 'customer support',
                'areaServed' => 'TR',
                'availableLanguage' => ['Turkish'],
            ],
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => $geo['placename'] ?? 'İstanbul',
                'addressCountry' => 'TR',
            ],
        ];

        // 2. WebSite
        $graph[] = [
            '@type' => 'WebSite',
            '@id' => $siteUrl . '/#website',
            'url' => $siteUrl . '/',
            'name' => 'Vizit-e',
            'description' => 'SGK E-Vizite ve İş Göremezlik Rapor Yönetim Platformu',
            'inLanguage' => 'tr-TR',
            'publisher' => ['@id' => $siteUrl . '/#organization'],
        ];

        // 3. SoftwareApplication (Paket Fiyatlarıyla)
        $packages = ViziteData::getPackages();
        $offers = [
            [
                '@type' => 'Offer',
                'name' => '15 Günlük Ücretsiz Deneme Paketi',
                'price' => '0',
                'priceCurrency' => 'TRY',
                'url' => $appUrl . '/sign-up',
                'availability' => 'https://schema.org/InStock',
            ],
        ];
        foreach ($packages as $pkg) {
            $offers[] = [
                '@type' => 'Offer',
                'name' => $pkg['name'],
                'price' => number_format((float) $pkg['price'], 2, '.', ''),
                'priceCurrency' => 'TRY',
                'url' => $appUrl . '/sign-up',
                'availability' => 'https://schema.org/InStock',
            ];
        }

        $graph[] = [
            '@type' => 'SoftwareApplication',
            '@id' => $siteUrl . '/#software',
            'name' => 'Vizit-e',
            'applicationCategory' => 'BusinessApplication',
            'applicationSubCategory' => 'SGK E-Vizite ve İK Otomasyonu',
            'operatingSystem' => 'Web',
            'url' => $appUrl,
            'inLanguage' => 'tr-TR',
            'provider' => ['@id' => $siteUrl . '/#organization'],
            'description' => 'Mali müşavirler, insan kaynakları departmanları ve işletmeler için SGK E-Vizite iş göremezlik raporu onaylama, iş kazası bildirimi ve mahsuplaşma yönetim platformu.',
            'featureList' => [
                'Onay Bekleyen SGK Raporları Anlık Takibi',
                'Tek Tıkla ve Toplu Rapor Onaylama',
                'İş Kazası Bildirimleri (3 İş Günü Yasal Süre Koruması)',
                'SGK Mahsuplaşma İşlemleri',
                'Manuel Rapor Bildirimi ve Arşivleme',
                'Excel ile Toplu İşyeri Aktarımı ve Alt Kullanıcı Yetkilendirme',
            ],
            'offers' => $offers,
        ];

        // 4. Ana sayfada FAQPage & HowTo (AI / GEO ve Rich Results için)
        if (($seo['page'] ?? '') === 'home') {
            $faqs = ViziteData::getFaqs();
            if (!empty($faqs)) {
                $faqEntities = [];
                foreach ($faqs as $f) {
                    $faqEntities[] = [
                        '@type' => 'Question',
                        'name' => $f['q'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => $f['a'],
                        ],
                    ];
                }
                $graph[] = [
                    '@type' => 'FAQPage',
                    '@id' => $siteUrl . '/#faq',
                    'mainEntity' => $faqEntities,
                ];
            }

            $steps = ViziteData::getWorkflowSteps();
            if (!empty($steps)) {
                $howToSteps = [];
                foreach ($steps as $idx => $s) {
                    $howToSteps[] = [
                        '@type' => 'HowToStep',
                        'position' => $idx + 1,
                        'name' => $s['title'],
                        'text' => $s['desc'],
                    ];
                }
                $graph[] = [
                    '@type' => 'HowTo',
                    '@id' => $siteUrl . '/#howto',
                    'name' => 'Vizit-e ile SGK Rapor Takibine Nasıl Başlanır?',
                    'step' => $howToSteps,
                ];
            }
        }

        // 5. BreadcrumbList
        if (!empty($seo['breadcrumbs']) && is_array($seo['breadcrumbs'])) {
            $itemList = [];
            foreach ($seo['breadcrumbs'] as $pos => $bc) {
                $itemList[] = [
                    '@type' => 'ListItem',
                    'position' => $pos + 1,
                    'name' => $bc['name'],
                    'item' => $bc['url'],
                ];
            }
            $graph[] = [
                '@type' => 'BreadcrumbList',
                'itemListElement' => $itemList,
            ];
        }

        $payload = [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];

        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        return '<script type="application/ld+json">' . "\n" . $json . "\n" . '</script>';
    }
}
