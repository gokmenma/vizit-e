<?php

declare(strict_types=1);

if (!defined('TANITIM_BOOTSTRAP')) {
    exit;
}

use App\Tanitim\ViziteData;

$packages = ViziteData::getPackages();
?>
<!-- 5. ABONELİK PAKETLERİ -->
<section class="py-16 md:py-24 bg-[#FAFAFA] border-b border-zinc-200/80" id="paketler">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto space-y-3 mb-12 reveal-item">
            <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                Şeffaf Fiyatlandırma
            </div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-zinc-950 tracking-tight">İhtiyacınıza Uygun Paketi Seçin</h2>
            <p class="text-sm sm:text-base text-zinc-600">
                Tüm paketlere önce <strong class="text-zinc-900">15 gün ücretsiz deneme</strong> ile başlayın. Dilediğiniz zaman paket değişikliği yapabilirsiniz.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 items-stretch">
            <?php foreach ($packages as $pkg):
                $isPopular = !empty($pkg['is_popular']);
                $cardClasses = $isPopular
                    ? 'bg-zinc-950 text-white border-zinc-900 shadow-2xl ring-2 ring-brand-500'
                    : 'bg-white text-zinc-950 border-zinc-200/90 shadow-xs hover:shadow-lg';
                $mutedText = $isPopular ? 'text-zinc-400' : 'text-zinc-500';
                $featureText = $isPopular ? 'text-zinc-200' : 'text-zinc-700';
                $btnClasses = $isPopular
                    ? 'bg-emerald-500 text-zinc-950 hover:bg-emerald-400 font-extrabold'
                    : 'bg-zinc-950 text-white hover:bg-zinc-800 font-bold';
            ?>
                <div class="reveal-item relative rounded-2xl p-6 sm:p-7 border flex flex-col justify-between transition-all <?= $cardClasses ?>">
                    <?php if ($isPopular): ?>
                        <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-brand-600 text-white text-[11px] font-bold uppercase tracking-wider px-3.5 py-1 rounded-full shadow-md whitespace-nowrap">
                            En Çok Tercih Edilen
                        </div>
                    <?php endif; ?>

                    <div>
                        <h3 class="text-lg font-bold"><?= e($pkg['name']) ?></h3>
                        <p class="text-xs mt-1 <?= $mutedText ?>">
                            <?= (int) $pkg['firm_limit'] ?> Firma &bull; <?= (int) $pkg['subuser_limit'] ?> Alt Kullanıcı
                        </p>

                        <div class="mt-5 mb-6 flex items-baseline gap-1.5">
                            <span class="text-3xl sm:text-4xl font-extrabold font-mono tracking-tight">
                                <?= number_format((float) $pkg['price'], 0, ',', '.') ?> &#8378;
                            </span>
                            <span class="text-xs font-medium <?= $mutedText ?>">/ <?= (int) $pkg['duration'] ?> gün</span>
                        </div>

                        <ul class="space-y-3 text-sm mb-8">
                            <li class="flex items-start gap-2.5 <?= $featureText ?>">
                                <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5"></i>
                                <span><strong><?= (int) $pkg['firm_limit'] ?> Adet</strong> İşyeri / Mükellef Hakkı</span>
                            </li>
                            <li class="flex items-start gap-2.5 <?= $featureText ?>">
                                <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5"></i>
                                <span><strong><?= (int) $pkg['subuser_limit'] ?> Adet</strong> Alt Kullanıcı Yetkisi</span>
                            </li>
                            <?php foreach ($pkg['features'] as $feat): ?>
                                <li class="flex items-start gap-2.5 <?= $featureText ?>">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5"></i>
                                    <span><?= e($feat) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <a href="<?= e(app_url('sign-up')) ?>" class="w-full inline-flex items-center justify-center gap-2 py-3.5 px-5 rounded-xl text-sm transition-all <?= $btnClasses ?>">
                        <span>15 Gün Ücretsiz Dene</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Kurumsal / Yüksek Adetli Firma Bandı -->
        <div class="mt-10 rounded-2xl bg-white border border-zinc-200/90 p-6 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6 shadow-xs reveal-item">
            <div class="space-y-1 text-center md:text-left">
                <h3 class="text-base sm:text-lg font-bold text-zinc-950">100'den fazla mükellef veya özel kurumsal entegrasyon mu gerekiyor?</h3>
                <p class="text-xs sm:text-sm text-zinc-600">Büyük ölçekli mali müşavirlik ofisleri ve holdingler için özel kota ve destek planları sunuyoruz.</p>
            </div>
            <a href="<?= e(tanitim_url('iletisim')) ?>" class="shrink-0 inline-flex items-center gap-2 px-6 py-3 rounded-full bg-zinc-100 hover:bg-zinc-200 text-zinc-900 font-bold text-sm transition-colors">
                <i data-lucide="message-square" class="w-4 h-4"></i>
                <span>Teklif Alın</span>
            </a>
        </div>
    </div>
</section>
