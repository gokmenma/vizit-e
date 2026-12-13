<?php

declare(strict_types=1);

if (!defined('TANITIM_BOOTSTRAP')) {
    exit;
}

use App\Tanitim\ViziteData;

$features = ViziteData::getFeatures();
?>
<section class="py-14 md:py-20 bg-[#FAFAFA] border-b border-zinc-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl space-y-4 mb-14">
            <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-brand-50 text-brand-700 border border-brand-100">
                Modüller ve Yetenekler
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-zinc-950 tracking-tight">
                SGK İş Göremezlik Süreçleri İçin Eksiksiz Araç Seti
            </h1>
            <p class="text-base text-zinc-600 leading-relaxed">
                Vizit-e, Sosyal Güvenlik Kurumu E-Vizite servisleriyle doğrudan haberleşerek manuel iş yükünü ve gecikme kaynaklı idari para cezası risklerini ortadan kaldırır.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($features as $item): ?>
                <div class="bg-white rounded-2xl p-6 sm:p-7 border border-zinc-200/90 shadow-xs space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="w-11 h-11 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center">
                            <i data-lucide="<?= e($item['icon']) ?>" class="w-5 h-5"></i>
                        </div>
                        <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-zinc-100 text-zinc-600"><?= e($item['badge']) ?></span>
                    </div>
                    <h2 class="text-lg font-bold text-zinc-950"><?= e($item['title']) ?></h2>
                    <p class="text-sm text-zinc-600 leading-relaxed"><?= e($item['desc']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-12 rounded-2xl bg-zinc-950 text-white p-8 sm:p-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="space-y-2 text-center md:text-left">
                <h2 class="text-2xl font-extrabold">Tüm Modülleri 15 Gün Ücretsiz Test Edin</h2>
                <p class="text-sm text-zinc-400">Dakikalar içinde hesabınızı oluşturun, ilk işyerinizi bağlayın.</p>
            </div>
            <a href="<?= e(app_url('sign-up')) ?>" class="shrink-0 inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-400 text-zinc-950 font-extrabold text-sm px-7 py-3.5 rounded-full transition-colors">
                <span>Hemen Başla</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
    </div>
</section>
