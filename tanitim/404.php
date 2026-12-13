<?php

declare(strict_types=1);

if (!defined('TANITIM_BOOTSTRAP')) {
    exit;
}
?>
<section class="py-24 bg-[#FAFAFA] text-center px-4">
    <div class="max-w-lg mx-auto space-y-5">
        <div class="font-mono text-6xl font-extrabold text-brand-600">404</div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-zinc-950">Aradığınız Sayfa Bulunamadı</h1>
        <p class="text-sm text-zinc-600">Ulaşmaya çalıştığınız sayfa taşınmış veya kaldırılmış olabilir.</p>
        <div class="pt-2">
            <a href="<?= e(tanitim_url('')) ?>" class="inline-flex items-center gap-2 bg-zinc-950 text-white font-bold text-sm px-6 py-3 rounded-full hover:bg-zinc-800 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Ana Sayfaya Dön</span>
            </a>
        </div>
    </div>
</section>
