<?php

declare(strict_types=1);

if (!defined('TANITIM_BOOTSTRAP')) {
    exit;
}

use App\Tanitim\ViziteData;

$steps = ViziteData::getWorkflowSteps();
?>
<!-- 4. NASIL ÇALIŞIR? -->
<section class="py-16 md:py-24 bg-white border-b border-zinc-200/80" id="nasil-calisir">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto space-y-3 mb-14 reveal-item">
            <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-zinc-100 text-zinc-800">
                3 Adımda Kurulum
            </div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-zinc-950 tracking-tight">Dakikalar İçinde Kullanmaya Başlayın</h2>
            <p class="text-sm sm:text-base text-zinc-600">Karmaşık kurulumlar olmadan tamamen bulut üzerinden çalışır.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            <?php foreach ($steps as $step): ?>
                <div class="reveal-item relative bg-[#FAFAFA] rounded-2xl p-7 border border-zinc-200/80">
                    <div class="flex items-center justify-between mb-6">
                        <span class="font-mono text-2xl font-extrabold text-brand-600"><?= e($step['step']) ?></span>
                        <div class="w-11 h-11 rounded-xl bg-white border border-zinc-200 flex items-center justify-center text-zinc-800 shadow-xs">
                            <i data-lucide="<?= e($step['icon']) ?>" class="w-5 h-5"></i>
                        </div>
                    </div>
                    <h3 class="text-lg font-bold text-zinc-950 mb-2"><?= e($step['title']) ?></h3>
                    <p class="text-sm text-zinc-600 leading-relaxed"><?= e($step['desc']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
