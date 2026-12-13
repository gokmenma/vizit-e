<?php

declare(strict_types=1);

if (!defined('TANITIM_BOOTSTRAP')) {
    exit;
}

use App\Tanitim\ViziteData;

$faqs = ViziteData::getFaqs();
?>
<!-- 6. SIKÇA SORULAN SORULAR -->
<section class="py-16 md:py-24 bg-white border-b border-zinc-200/80" id="sss">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center space-y-3 mb-12 reveal-item">
            <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-zinc-100 text-zinc-800">
                Merak Edilenler
            </div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-zinc-950 tracking-tight">Sıkça Sorulan Sorular</h2>
            <p class="text-sm text-zinc-600">SGK web servis entegrasyonu, güvenlik ve abonelik süreçleri hakkında en çok sorulanlar.</p>
        </div>

        <div class="space-y-3">
            <?php foreach ($faqs as $i => $faq): ?>
                <details class="reveal-item group bg-[#FAFAFA] border border-zinc-200/90 hover:border-zinc-300 rounded-2xl p-5 shadow-xs transition-all [&_summary::-webkit-details-marker]:hidden" <?= $i === 0 ? 'open' : '' ?>>
                    <summary class="flex items-center justify-between cursor-pointer font-bold text-zinc-950 text-sm sm:text-base list-none">
                        <span><?= e($faq['q']) ?></span>
                        <span class="ml-4 shrink-0 transition-transform duration-200 group-open:rotate-180 text-zinc-500">
                            <i data-lucide="chevron-down" class="w-4 h-4"></i>
                        </span>
                    </summary>
                    <div class="mt-3 text-xs sm:text-sm text-zinc-600 leading-relaxed border-t border-zinc-200/70 pt-3">
                        <?= e($faq['a']) ?>
                    </div>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
