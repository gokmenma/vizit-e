<?php

declare(strict_types=1);

if (!defined('TANITIM_BOOTSTRAP')) {
    exit;
}
?>
<!-- 7. ÇAĞRI ŞERİDİ (CTA BANNER) -->
<section class="bg-zinc-950 text-white py-20 relative overflow-hidden">
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -top-24 left-1/4 w-96 h-96 bg-brand-600/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 right-1/4 w-96 h-96 bg-emerald-500/15 rounded-full blur-3xl"></div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6 relative z-10 reveal-item">
        <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white">
            SGK Raporlarını Takip Etmeyi Bırakın, Otomatiğe Bağlayın.
        </h2>
        <p class="text-sm sm:text-base text-zinc-400 max-w-2xl mx-auto leading-relaxed">
            Hemen ücretsiz deneme hesabınızı oluşturun, 15 gün boyunca tüm SGK E-Vizite modüllerini hiçbir taahhüt olmadan deneyimleyin.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
            <a href="<?= e(app_url('sign-up')) ?>" class="inline-flex items-center gap-2 bg-white text-zinc-950 font-extrabold text-sm sm:text-base px-8 py-4 rounded-full shadow-xl hover:bg-zinc-100 hover:scale-105 transition-all">
                <span>15 Gün Ücretsiz Başla</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
            <a href="<?= e(tanitim_url('iletisim')) ?>" class="inline-flex items-center gap-2 bg-zinc-900 border border-zinc-800 text-white font-bold text-sm sm:text-base px-8 py-4 rounded-full hover:bg-zinc-800 transition-all">
                <span>Bize Ulaşın</span>
            </a>
        </div>
    </div>
</section>
