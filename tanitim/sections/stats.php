<?php

declare(strict_types=1);

if (!defined('TANITIM_BOOTSTRAP')) {
    exit;
}

use App\Tanitim\ViziteData;

$stats = ViziteData::getStats();
?>
<!-- 2. İSTATİSTİK ŞERİDİ -->
<section class="bg-white text-zinc-950 border-b border-zinc-200/80 py-12" id="istatistikler">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">
            <?php foreach ($stats as $stat): ?>
                <div class="space-y-1.5 reveal-item">
                    <div class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-brand-50 text-brand-600 mb-1">
                        <i data-lucide="<?= e($stat['icon']) ?>" class="w-5 h-5"></i>
                    </div>
                    <div class="text-3xl sm:text-4xl font-extrabold text-zinc-950 font-mono tracking-tight"><?= e($stat['value']) ?></div>
                    <div class="text-xs sm:text-sm font-semibold text-zinc-500"><?= e($stat['label']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
