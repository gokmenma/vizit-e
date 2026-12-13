<?php

declare(strict_types=1);

if (!defined('TANITIM_BOOTSTRAP')) {
    exit;
}

use App\Tanitim\ViziteData;

$features = ViziteData::getFeatures();

$accentMap = [
    'indigo' => 'bg-indigo-50 text-indigo-600 border-indigo-100',
    'emerald' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
    'amber' => 'bg-amber-50 text-amber-600 border-amber-100',
    'blue' => 'bg-blue-50 text-blue-600 border-blue-100',
    'violet' => 'bg-violet-50 text-violet-600 border-violet-100',
    'rose' => 'bg-rose-50 text-rose-600 border-rose-100',
];
?>
<!-- 3. ÖZELLİKLER VE MODÜLLER -->
<section class="py-16 md:py-24 bg-[#FAFAFA] border-b border-zinc-200/80" id="ozellikler">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto space-y-3 mb-14 reveal-item">
            <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-brand-50 text-brand-700 border border-brand-100">
                Tüm SGK Süreçleri Tek Çatı Altında
            </div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-zinc-950 tracking-tight">
                Neden <span class="text-brand-600">Vizit-e</span> Kullanmalısınız?
            </h2>
            <p class="text-sm sm:text-base text-zinc-600 leading-relaxed">
                Her firma için tek tek SGK portalına giriş yapma devrini kapatın. Tüm raporlama, onay, iş kazası ve mahsuplaşma işlemlerini hızlandırın.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($features as $item):
                $iconStyle = $accentMap[$item['accent']] ?? $accentMap['indigo'];
            ?>
                <article class="reveal-item bg-white rounded-2xl p-6 sm:p-7 border border-zinc-200/90 shadow-xs hover:shadow-lg hover:border-zinc-300 transition-all flex flex-col justify-between group">
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <div class="w-12 h-12 rounded-2xl border flex items-center justify-center <?= $iconStyle ?> group-hover:scale-105 transition-transform">
                                <i data-lucide="<?= e($item['icon']) ?>" class="w-6 h-6"></i>
                            </div>
                            <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-zinc-100 text-zinc-600">
                                <?= e($item['badge']) ?>
                            </span>
                        </div>
                        <h3 class="text-lg font-bold text-zinc-950 mb-2"><?= e($item['title']) ?></h3>
                        <p class="text-sm text-zinc-600 leading-relaxed"><?= e($item['desc']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="mt-10 text-center">
            <a href="<?= e(tanitim_url('ozellikler')) ?>" class="inline-flex items-center gap-2 text-sm font-bold text-brand-600 hover:text-brand-700 transition-colors">
                <span>Tüm Modülleri Detaylı İncele</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
    </div>
</section>
