<?php

declare(strict_types=1);

if (!defined('TANITIM_BOOTSTRAP')) {
    exit;
}

$titles = [
    'kvkk' => 'KVKK Aydınlatma Metni',
    'gizlilik-politikasi' => 'Gizlilik Politikası',
    'kullanim-sartlari' => 'Kullanım Şartları',
];

$docTitle = $titles[$activeLegalSlug] ?? 'Yasal Bilgilendirme';
?>
<section class="py-14 md:py-20 bg-white border-b border-zinc-200/80">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-zinc-100 text-zinc-700">
            Yasal Metin
        </div>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-zinc-950 tracking-tight"><?= e($docTitle) ?></h1>
        <div class="space-y-4 text-sm sm:text-base text-zinc-600 leading-relaxed">
            <p>
                Vizit-e platformu, 6698 sayılı Kişisel Verilerin Korunması Kanunu (KVKK) ve ilgili mevzuat hükümlerine tam uyum içinde faaliyet gösterir.
            </p>
            <p>
                Kullanıcılarımız tarafından sisteme girilen işyeri sicil bilgileri, personel kimlik verileri ve SGK web servis erişim anahtarları endüstri standardı AES-256 şifreleme ile saklanır; üçüncü taraflarla paylaşılmaz.
            </p>
            <p>
                Detaylı bilgi veya veri talepleriniz için <a href="mailto:<?= e($tanitimConfig['contact']['email'] ?? 'destek@vizit-e.com.tr') ?>" class="text-brand-600 font-semibold hover:underline"><?= e($tanitimConfig['contact']['email'] ?? 'destek@vizit-e.com.tr') ?></a> adresinden bizimle iletişime geçebilirsiniz.
            </p>
        </div>
    </div>
</section>
