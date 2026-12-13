<?php

declare(strict_types=1);

if (!defined('TANITIM_BOOTSTRAP')) {
    require_once __DIR__ . '/bootstrap.php';
    exit;
}

use App\Tanitim\ViziteSeo;

$contact = $tanitimConfig['contact'] ?? [];
$phone = $contact['phone'] ?? '0507 943 27 23';
$tel = $contact['tel'] ?? '+905079432723';
$email = $contact['email'] ?? 'destek@vizit-e.com.tr';
?>
<!DOCTYPE html>
<html lang="tr" class="scroll-smooth w-full max-w-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <?= ViziteSeo::renderMetaTags($seoData) ?>

    <link rel="icon" type="image/svg+xml" href="<?= e(tanitim_asset('images/logo.svg')) ?>">
    <link rel="apple-touch-icon" href="<?= e(tanitim_asset('images/logo.svg')) ?>">

    <?= ViziteSeo::renderJsonLd($seoData) ?>

    <!-- Google Fonts: Inter & Fira Code -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@500;600;700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Inter"', 'system-ui', 'sans-serif'],
                        mono: ['"Fira Code"', 'monospace'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                            accent: '#10b981',
                        }
                    },
                    keyframes: {
                        floatBlob1: {
                            '0%, 100%': { transform: 'translate(0px, 0px) scale(1)' },
                            '50%': { transform: 'translate(35px, -25px) scale(1.06)' }
                        },
                        floatBlob2: {
                            '0%, 100%': { transform: 'translate(0px, 0px) scale(1)' },
                            '50%': { transform: 'translate(-30px, 25px) scale(0.95)' }
                        }
                    },
                    animation: {
                        'float-blob-1': 'floatBlob1 14s ease-in-out infinite alternate',
                        'float-blob-2': 'floatBlob2 18s ease-in-out infinite alternate',
                    }
                }
            }
        }
    </script>

    <!-- Lucide Icons (Local) -->
    <script src="<?= e(tanitim_asset('js/lucide.min.js')) ?>"></script>

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html {
            overflow-x: clip;
            max-width: 100%;
            width: 100%;
            scroll-padding-top: 5rem;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #FAFAFA;
            color: #09090b;
            -webkit-font-smoothing: antialiased;
            overflow-x: clip;
            max-width: 100%;
            width: 100%;
            position: relative;
        }
        .bg-dot-matrix {
            background-image: radial-gradient(circle, rgba(99, 102, 241, 0.22) 1.2px, transparent 1.2px);
            background-size: 28px 28px;
        }
        /* Native Popover Mobile Menu */
        #mobile-nav-popover:popover-open {
            display: flex;
            flex-direction: column;
        }
        #mobile-nav-popover::backdrop {
            background: rgba(9, 9, 11, 0.45);
            backdrop-filter: blur(4px);
        }
        /* Scroll Reveal */
        .reveal-item {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity 0.55s cubic-bezier(0.16, 1, 0.3, 1), transform 0.55s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal-item.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
            .reveal-item {
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col selection:bg-brand-500 selection:text-white">

    <!-- ÜST DUYURU ŞERİDİ -->
    <div class="bg-zinc-950 text-zinc-200 text-xs py-2 px-4 border-b border-zinc-800/80">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                <span class="font-medium">SGK E-Vizite Web Servisleri ile %100 Uyumlu • <strong class="text-white">15 Gün Ücretsiz Deneyin</strong></span>
            </div>
            <div class="hidden sm:flex items-center gap-4 text-zinc-400">
                <a href="mailto:<?= e($email) ?>" class="hover:text-white transition-colors inline-flex items-center gap-1.5">
                    <i data-lucide="mail" class="w-3.5 h-3.5"></i>
                    <span><?= e($email) ?></span>
                </a>
            </div>
        </div>
    </div>

    <!-- HEADER / NAVBAR -->
    <header class="sticky top-0 z-40 w-full bg-white/85 backdrop-blur-lg border-b border-zinc-200/80 transition-shadow duration-200" id="site-header">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-[72px] flex items-center justify-between gap-4">
            <!-- Marka Logosu -->
            <a href="<?= e(tanitim_url('')) ?>" class="flex items-center gap-2.5 shrink-0 group focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 rounded-lg">
                <img src="<?= e(tanitim_asset('images/logo.svg')) ?>" alt="Vizit-e Logo" class="w-9 h-9 rounded-xl shadow-xs group-hover:scale-105 transition-transform">
                <div class="flex flex-col">
                    <span class="text-lg font-extrabold tracking-tight text-zinc-950 leading-none">Vizit<span class="text-brand-600">-e</span></span>
                    <span class="text-[10px] font-semibold text-zinc-500 tracking-wider uppercase mt-0.5">SGK E-Vizite Otomasyonu</span>
                </div>
            </a>

            <!-- Masaüstü Navigasyon -->
            <nav class="hidden lg:flex items-center gap-1" aria-label="Ana Navigasyon">
                <a href="<?= e(tanitim_url('')) ?>" class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors <?= $activePage === 'home' ? 'text-zinc-950 bg-zinc-100' : 'text-zinc-600 hover:text-zinc-950 hover:bg-zinc-50' ?>" <?= $activePage === 'home' ? 'aria-current="page"' : '' ?>>Ana Sayfa</a>
                <a href="<?= e(tanitim_url('ozellikler')) ?>" class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors <?= $activePage === 'ozellikler' ? 'text-zinc-950 bg-zinc-100' : 'text-zinc-600 hover:text-zinc-950 hover:bg-zinc-50' ?>" <?= $activePage === 'ozellikler' ? 'aria-current="page"' : '' ?>>Özellikler</a>
                <a href="<?= e(tanitim_url('#paketler')) ?>" class="px-3.5 py-2 rounded-lg text-sm font-semibold text-zinc-600 hover:text-zinc-950 hover:bg-zinc-50 transition-colors">Paketler</a>
                <a href="<?= e(tanitim_url('#sss')) ?>" class="px-3.5 py-2 rounded-lg text-sm font-semibold text-zinc-600 hover:text-zinc-950 hover:bg-zinc-50 transition-colors">S.S.S.</a>
                <a href="<?= e(tanitim_url('iletisim')) ?>" class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors <?= $activePage === 'iletisim' ? 'text-zinc-950 bg-zinc-100' : 'text-zinc-600 hover:text-zinc-950 hover:bg-zinc-50' ?>" <?= $activePage === 'iletisim' ? 'aria-current="page"' : '' ?>>İletişim</a>
            </nav>

            <!-- Sağ Aksiyon Butonları -->
            <div class="hidden sm:flex items-center gap-2.5 shrink-0">
                <a href="<?= e(app_url('sign-in')) ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-semibold text-zinc-700 hover:text-zinc-950 hover:bg-zinc-100 border border-zinc-200/90 transition-all">
                    <i data-lucide="log-in" class="w-4 h-4 text-zinc-500"></i>
                    <span>Uygulamaya Giriş</span>
                </a>
                <a href="<?= e(app_url('sign-up')) ?>" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full text-sm font-bold text-white bg-zinc-950 hover:bg-zinc-800 shadow-sm hover:shadow-md transition-all">
                    <span>Ücretsiz Dene</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>

            <!-- Mobil Menü Tetikleyici (Native Popover) -->
            <button type="button" popovertarget="mobile-nav-popover" popovertargetaction="toggle" aria-controls="mobile-nav-popover" aria-label="Menüyü Aç" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl border border-zinc-200 bg-white text-zinc-800 hover:bg-zinc-50 cursor-pointer">
                <i data-lucide="menu" class="w-5 h-5" aria-hidden="true"></i>
            </button>
        </div>

        <!-- Mobil Popover Menü -->
        <div id="mobile-nav-popover" popover="auto" class="m-auto mt-20 w-[calc(100vw-2rem)] max-w-md rounded-2xl bg-white border border-zinc-200 shadow-2xl p-5 gap-2">
            <div class="flex items-center justify-between pb-3 mb-2 border-b border-zinc-100">
                <span class="font-extrabold text-zinc-950">Vizit-e Menü</span>
                <button type="button" popovertarget="mobile-nav-popover" popovertargetaction="hide" class="p-1.5 rounded-lg text-zinc-500 hover:bg-zinc-100" aria-label="Menüyü Kapat">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <a href="<?= e(tanitim_url('')) ?>" class="px-3.5 py-2.5 rounded-xl text-sm font-semibold text-zinc-800 hover:bg-zinc-100">Ana Sayfa</a>
            <a href="<?= e(tanitim_url('ozellikler')) ?>" class="px-3.5 py-2.5 rounded-xl text-sm font-semibold text-zinc-800 hover:bg-zinc-100">Özellikler & Modüller</a>
            <a href="<?= e(tanitim_url('#paketler')) ?>" onclick="document.getElementById('mobile-nav-popover').hidePopover?.()" class="px-3.5 py-2.5 rounded-xl text-sm font-semibold text-zinc-800 hover:bg-zinc-100">Abonelik Paketleri</a>
            <a href="<?= e(tanitim_url('#sss')) ?>" onclick="document.getElementById('mobile-nav-popover').hidePopover?.()" class="px-3.5 py-2.5 rounded-xl text-sm font-semibold text-zinc-800 hover:bg-zinc-100">Sıkça Sorulan Sorular</a>
            <a href="<?= e(tanitim_url('iletisim')) ?>" class="px-3.5 py-2.5 rounded-xl text-sm font-semibold text-zinc-800 hover:bg-zinc-100">İletişim</a>
            <div class="pt-3 mt-2 border-t border-zinc-100 flex flex-col gap-2">
                <a href="<?= e(app_url('sign-in')) ?>" class="w-full text-center py-2.5 rounded-xl border border-zinc-200 text-sm font-bold text-zinc-800 hover:bg-zinc-50">Uygulamaya Giriş</a>
                <a href="<?= e(app_url('sign-up')) ?>" class="w-full text-center py-2.5 rounded-xl bg-zinc-950 text-sm font-bold text-white hover:bg-zinc-800">15 Gün Ücretsiz Dene</a>
            </div>
        </div>
    </header>

    <!-- ANA İÇERİK -->
    <main class="flex-1">
        <?= $pageContent ?>
    </main>

    <!-- FOOTER -->
    <footer class="bg-zinc-950 text-zinc-400 border-t border-zinc-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                <div class="space-y-4">
                    <a href="<?= e(tanitim_url('')) ?>" class="inline-flex items-center gap-2.5">
                        <img src="<?= e(tanitim_asset('images/logo_dark.svg')) ?>" alt="Vizit-e" class="w-9 h-9 rounded-xl">
                        <span class="text-lg font-extrabold text-white tracking-tight">Vizit<span class="text-emerald-400">-e</span></span>
                    </a>
                    <p class="text-xs sm:text-sm leading-relaxed text-zinc-400">
                        Mali müşavirler, insan kaynakları ekipleri ve işletmeler için geliştirilmiş yeni nesil SGK E-Vizite ve iş göremezlik rapor yönetim platformu.
                    </p>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Platform</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="<?= e(tanitim_url('ozellikler')) ?>" class="hover:text-white transition-colors">Tüm Özellikler</a></li>
                        <li><a href="<?= e(tanitim_url('#paketler')) ?>" class="hover:text-white transition-colors">Abonelik Paketleri</a></li>
                        <li><a href="<?= e(tanitim_url('#sss')) ?>" class="hover:text-white transition-colors">Sıkça Sorulan Sorular</a></li>
                        <li><a href="<?= e(app_url('sign-in')) ?>" class="hover:text-emerald-400 transition-colors">Uygulama Paneli</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Yasal</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="<?= e(tanitim_url('kvkk')) ?>" class="hover:text-white transition-colors">KVKK Aydınlatma Metni</a></li>
                        <li><a href="<?= e(tanitim_url('gizlilik-politikasi')) ?>" class="hover:text-white transition-colors">Gizlilik Politikası</a></li>
                        <li><a href="<?= e(tanitim_url('kullanim-sartlari')) ?>" class="hover:text-white transition-colors">Kullanım Şartları</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-white mb-4">İletişim</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li class="flex items-start gap-2">
                            <i data-lucide="mail" class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5"></i>
                            <a href="mailto:<?= e($email) ?>" class="hover:text-white transition-colors"><?= e($email) ?></a>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="phone" class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5"></i>
                            <a href="tel:<?= e($tel) ?>" class="hover:text-white transition-colors"><?= e($phone) ?></a>
                        </li>
                        <li class="pt-2">
                            <a href="<?= e(tanitim_url('iletisim')) ?>" class="inline-flex items-center gap-1.5 text-xs font-bold text-white bg-zinc-900 border border-zinc-800 hover:border-zinc-700 px-3.5 py-2 rounded-lg transition-colors">
                                <span>Demo & Destek Talebi</span>
                                <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 pt-8 border-t border-zinc-800/80 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-zinc-500">
                <p>&copy; <?= date('Y') ?> Vizit-e. Tüm hakları saklıdır.</p>
                <p>AES-256 Şifreli Altyapı • SGK Web Servis Uyumlu</p>
            </div>
        </div>
    </footer>

    <script>
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
        }

        // Sticky Header Gölge
        (function () {
            const header = document.getElementById('site-header');
            if (!header) return;
            window.addEventListener('scroll', function () {
                if (window.scrollY > 12) {
                    header.classList.add('shadow-sm');
                } else {
                    header.classList.remove('shadow-sm');
                }
            }, { passive: true });
        })();

        // IntersectionObserver ile Hafif Scroll Reveal
        (function () {
            const items = document.querySelectorAll('.reveal-item');
            if (!items.length || !('IntersectionObserver' in window)) {
                items.forEach(el => el.classList.add('is-visible'));
                return;
            }
            const obs = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });
            items.forEach(el => obs.observe(el));
        })();
    </script>
</body>
</html>
