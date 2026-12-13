<?php

declare(strict_types=1);

if (!defined('TANITIM_BOOTSTRAP')) {
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['tanitim_csrf'])) {
    $_SESSION['tanitim_csrf'] = bin2hex(random_bytes(32));
}

$contact = $tanitimConfig['contact'] ?? [];
$formSent = false;
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string) ($_POST['csrf_token'] ?? '');
    if (!hash_equals((string) $_SESSION['tanitim_csrf'], $token)) {
        $formError = 'Güvenlik doğrulaması başarısız oldu. Lütfen sayfayı yenileyip tekrar deneyin.';
    } else {
        $name = trim((string) ($_POST['name'] ?? ''));
        $emailInput = trim((string) ($_POST['email'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));

        if ($name === '' || !filter_var($emailInput, FILTER_VALIDATE_EMAIL) || $message === '') {
            $formError = 'Lütfen ad soyad, geçerli bir e-posta adresi ve mesaj alanlarını doldurun.';
        } else {
            // Talebi logla (ileride veritabanı veya SMTP entegrasyonu eklenebilir)
            $logLine = sprintf(
                "[%s] İletişim Talebi | Ad: %s | E-posta: %s | Mesaj: %s\n",
                date('Y-m-d H:i:s'),
                str_replace(["\r", "\n"], ' ', $name),
                str_replace(["\r", "\n"], ' ', $emailInput),
                str_replace(["\r", "\n"], ' ', $message)
            );
            error_log($logLine);
            $formSent = true;
            $_SESSION['tanitim_csrf'] = bin2hex(random_bytes(32));
        }
    }
}
?>
<section class="py-14 md:py-20 bg-[#FAFAFA] border-b border-zinc-200/80">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl space-y-3 mb-12">
            <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-brand-50 text-brand-700 border border-brand-100">
                İletişim & Demo
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-zinc-950 tracking-tight">Bizimle İletişime Geçin</h1>
            <p class="text-sm sm:text-base text-zinc-600">
                Kurumsal abonelik, çoklu mükellef aktarımı veya teknik destek konularında ekibimiz size yardımcı olmaktan memnuniyet duyar.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- İletişim Bilgileri -->
            <div class="lg:col-span-5 space-y-4">
                <div class="bg-white rounded-2xl p-6 border border-zinc-200/90 shadow-xs space-y-5">
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                            <i data-lucide="mail" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-zinc-400">E-Posta</div>
                            <a href="mailto:<?= e($contact['email'] ?? '') ?>" class="text-sm font-bold text-zinc-950 hover:text-brand-600"><?= e($contact['email'] ?? '') ?></a>
                        </div>
                    </div>
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <i data-lucide="clock" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-zinc-400">Çalışma Saatleri</div>
                            <div class="text-sm font-semibold text-zinc-900"><?= e($contact['working_hours'] ?? '') ?></div>
                        </div>
                    </div>
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-zinc-100 text-zinc-700 flex items-center justify-center shrink-0">
                            <i data-lucide="phone" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-zinc-400">Telefon</div>
                            <a href="tel:<?= e($contact['tel'] ?? '+905079432723') ?>" class="text-sm font-bold text-zinc-950 hover:text-brand-600"><?= e($contact['phone'] ?? '0507 943 27 23') ?></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- İletişim Formu -->
            <div class="lg:col-span-7">
                <div class="bg-white rounded-2xl p-6 sm:p-8 border border-zinc-200/90 shadow-xs">
                    <?php if ($formSent): ?>
                        <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-5 text-emerald-900 space-y-1">
                            <div class="font-bold flex items-center gap-2">
                                <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600"></i>
                                <span>Mesajınız Alındı</span>
                            </div>
                            <p class="text-sm text-emerald-800">Talebiniz ekibimize ulaştı. En kısa sürede e-posta adresiniz üzerinden dönüş yapılacaktır.</p>
                        </div>
                    <?php else: ?>
                        <?php if ($formError !== ''): ?>
                            <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800 font-medium">
                                <?= e($formError) ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="<?= e(tanitim_url('iletisim')) ?>" class="space-y-4">
                            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['tanitim_csrf']) ?>">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="contact-name" class="block text-xs font-bold text-zinc-700 mb-1.5">Adınız Soyadınız</label>
                                    <input id="contact-name" name="name" type="text" required class="w-full px-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500" placeholder="Örn. Ayşe Demir">
                                </div>
                                <div>
                                    <label for="contact-email" class="block text-xs font-bold text-zinc-700 mb-1.5">E-Posta Adresiniz</label>
                                    <input id="contact-email" name="email" type="email" required class="w-full px-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500" placeholder="ornek@firma.com">
                                </div>
                            </div>
                            <div>
                                <label for="contact-message" class="block text-xs font-bold text-zinc-700 mb-1.5">Mesajınız veya Demo Talebiniz</label>
                                <textarea id="contact-message" name="message" rows="4" required class="w-full px-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500" placeholder="Mükellef sayınız veya merak ettiğiniz konular hakkında bilgi verebilirsiniz..."></textarea>
                            </div>
                            <button type="submit" class="inline-flex items-center justify-center gap-2 bg-zinc-950 hover:bg-zinc-800 text-white font-bold text-sm px-7 py-3.5 rounded-full transition-colors cursor-pointer">
                                <span>Mesajı Gönder</span>
                                <i data-lucide="send" class="w-4 h-4"></i>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
