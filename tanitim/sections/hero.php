<?php

declare(strict_types=1);

if (!defined('TANITIM_BOOTSTRAP')) {
    exit;
}
?>
<!-- 1. HERO SECTION -->
<section class="relative overflow-hidden pt-12 pb-16 md:pt-20 md:pb-24 bg-[#FAFAFA] border-b border-zinc-200/80">
    <!-- Ambient Arka Plan -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden select-none">
        <div class="absolute inset-0 bg-dot-matrix opacity-50"></div>
        <div class="absolute -top-32 -left-24 w-96 h-96 sm:w-[520px] sm:h-[520px] bg-gradient-to-tr from-brand-200/40 via-indigo-100/30 to-emerald-100/25 rounded-full blur-3xl animate-float-blob-1"></div>
        <div class="absolute top-1/4 -right-24 w-96 h-96 sm:w-[540px] sm:h-[540px] bg-gradient-to-bl from-emerald-100/35 via-brand-100/25 to-zinc-200/30 rounded-full blur-3xl animate-float-blob-2"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-4xl mx-auto text-center space-y-6">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/90 backdrop-blur-md border border-zinc-200/90 text-xs font-semibold text-zinc-800 shadow-xs">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>SGK E-Vizite Web Servis Otomasyonu</span>
                <span class="bg-brand-50 text-brand-700 text-[10px] px-2 py-0.5 rounded-full font-bold uppercase tracking-wider">v2.0</span>
            </div>

            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-zinc-950 leading-[1.12]">
                SGK Raporlarını Tek Panelden
                <span class="bg-gradient-to-r from-brand-600 via-indigo-600 to-emerald-600 bg-clip-text text-transparent">Cezasız ve Hızlı</span>
                Yönetin.
            </h1>

            <p class="text-base sm:text-lg text-zinc-600 max-w-2xl mx-auto leading-relaxed">
                Mali müşavirler ve İK ekipleri için geliştirilen <strong class="text-zinc-900">Vizit-e</strong>; tüm işyerlerinizin onay bekleyen istirahat raporlarını, iş kazası bildirimlerini ve mahsuplaşma süreçlerini tek ekranda toplar.
            </p>

            <div class="flex flex-wrap items-center justify-center gap-3.5 pt-2">
                <a href="<?= e(app_url('sign-up')) ?>" class="inline-flex items-center justify-center gap-2 bg-zinc-950 text-white font-bold text-sm sm:text-base px-8 py-4 rounded-full hover:bg-zinc-800 transition-all shadow-xl hover:shadow-2xl hover:scale-[1.02] active:scale-95 group">
                    <i data-lucide="sparkles" class="w-4 h-4 text-emerald-400"></i>
                    <span>15 Gün Ücretsiz Başla</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                </a>
                <a href="<?= e(app_url('sign-in')) ?>" class="inline-flex items-center justify-center gap-2 bg-white/95 backdrop-blur-md text-zinc-800 font-bold text-sm sm:text-base px-7 py-4 rounded-full hover:bg-zinc-100 transition-all border border-zinc-200/90 shadow-xs hover:shadow-md">
                    <i data-lucide="log-in" class="w-4 h-4 text-brand-600"></i>
                    <span>Uygulamaya Giriş</span>
                </a>
            </div>

            <div class="pt-2 flex flex-wrap items-center justify-center gap-y-2 gap-x-6 text-xs text-zinc-500 font-medium">
                <span class="inline-flex items-center gap-1.5">
                    <i data-lucide="check" class="w-4 h-4 text-emerald-600"></i> Kredi Kartı Gerekmez
                </span>
                <span class="hidden sm:inline text-zinc-300">&bull;</span>
                <span class="inline-flex items-center gap-1.5">
                    <i data-lucide="shield-check" class="w-4 h-4 text-brand-600"></i> AES-256 Şifreli Veri Güvenliği
                </span>
                <span class="hidden sm:inline text-zinc-300">&bull;</span>
                <span class="inline-flex items-center gap-1.5">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4 text-zinc-700"></i> Excel ile Toplu İşyeri Aktarımı
                </span>
            </div>
        </div>

        <!-- PANEL ÖNİZLEME MOCKUP -->
        <div class="mt-12 md:mt-16 max-w-5xl mx-auto reveal-item">
            <div class="rounded-2xl sm:rounded-3xl bg-zinc-950 p-2 sm:p-3 shadow-2xl border border-zinc-800/80">
                <div class="rounded-xl sm:rounded-2xl bg-white overflow-hidden border border-zinc-200">
                    <!-- Mockup Üst Bar -->
                    <div class="bg-zinc-50 border-b border-zinc-200/80 px-4 py-3 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-rose-400"></span>
                            <span class="w-3 h-3 rounded-full bg-amber-400"></span>
                            <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
                            <span class="ml-3 text-xs font-mono text-zinc-500 hidden sm:inline">app.vizit-e.com.tr/onay-bekleyen-raporlar</span>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            SGK Servis Aktif
                        </span>
                    </div>

                    <!-- Mockup İçerik -->
                    <div class="p-4 sm:p-6 bg-[#FAFAFA] space-y-5">
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <div class="bg-white p-3.5 rounded-xl border border-zinc-200/80">
                                <div class="text-[11px] font-semibold text-zinc-500">Onay Bekleyen</div>
                                <div class="text-xl sm:text-2xl font-extrabold text-amber-600 font-mono mt-0.5">14</div>
                            </div>
                            <div class="bg-white p-3.5 rounded-xl border border-zinc-200/80">
                                <div class="text-[11px] font-semibold text-zinc-500">Bu Ay Onaylanan</div>
                                <div class="text-xl sm:text-2xl font-extrabold text-emerald-600 font-mono mt-0.5">128</div>
                            </div>
                            <div class="bg-white p-3.5 rounded-xl border border-zinc-200/80">
                                <div class="text-[11px] font-semibold text-zinc-500">İş Kazası Bildirimi</div>
                                <div class="text-xl sm:text-2xl font-extrabold text-brand-600 font-mono mt-0.5">3</div>
                            </div>
                            <div class="bg-white p-3.5 rounded-xl border border-zinc-200/80">
                                <div class="text-[11px] font-semibold text-zinc-500">Aktif İşyeri</div>
                                <div class="text-xl sm:text-2xl font-extrabold text-zinc-900 font-mono mt-0.5">42</div>
                            </div>
                        </div>

                        <!-- Örnek Tablo -->
                        <div class="bg-white rounded-xl border border-zinc-200/80 overflow-hidden">
                            <div class="px-4 py-3 border-b border-zinc-100 flex items-center justify-between">
                                <span class="text-xs sm:text-sm font-bold text-zinc-900">Son Düşen İş Göremezlik Raporları</span>
                                <span class="text-[11px] font-semibold text-brand-600">Tüm Firmalar</span>
                            </div>
                            <div class="divide-y divide-zinc-100 text-xs sm:text-sm">
                                <div class="px-4 py-3 flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <div class="font-bold text-zinc-900">Ahmet Yılmaz <span class="font-mono text-xs font-normal text-zinc-400">• 34***82</span></div>
                                        <div class="text-xs text-zinc-500">Atlas Lojistik A.Ş. &bull; Hastalık Raporu (5 Gün)</div>
                                    </div>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-bold border border-amber-200">Onay Bekliyor</span>
                                </div>
                                <div class="px-4 py-3 flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <div class="font-bold text-zinc-900">Elif Demir <span class="font-mono text-xs font-normal text-zinc-400">• 19***44</span></div>
                                        <div class="text-xs text-zinc-500">Marmara Tekstil Ltd. &bull; Analık İstirahati</div>
                                    </div>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200">Onaylandı</span>
                                </div>
                                <div class="px-4 py-3 flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <div class="font-bold text-zinc-900">Mehmet Kaya <span class="font-mono text-xs font-normal text-zinc-400">• 52***10</span></div>
                                        <div class="text-xs text-zinc-500">Kuzey İnşaat San. &bull; İş Kazası Bildirimi</div>
                                    </div>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-brand-50 text-brand-700 text-xs font-bold border border-brand-200">Mahsuplaşma Hazır</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
