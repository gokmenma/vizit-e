<?php
declare(strict_types=1);

require_once __DIR__ . '/_common.php';
require_once $GLOBALS['__viziteProjectRoot'] . '/Core/Services/SgkViziteService.php';

use Core\Database;
use Core\Services\DatabaseLogger;
use Models\KullaniciAbonelikModel;

$body = mobileApiBoot('Profile');
$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

try {
    $db = Database::getInstance()->getConnection();
    $userId = (int) $_SESSION['kullanici_id'];

    if ($method === 'GET') {
        $stmt = $db->prepare('SELECT id, kullanici_adi, ad_soyad, eposta, telefon, role, durum FROM kullanicilar WHERE id = ? LIMIT 1');
        $stmt->execute([$userId]);
        $u = $stmt->fetch(PDO::FETCH_OBJ);

        $abonelikModel = new KullaniciAbonelikModel();
        $abonelik = $abonelikModel->getSubscriptionByUserId($userId);

        $sgkContact = null;
        if (!empty($_SESSION['isyeri_id'])) {
            try {
                $sgkClient = new SgkViziteService();
                $res = $sgkClient->iletisimBilgileriniGetir();
                if (is_object($res)) {
                    $sgkContact = [
                        'eposta' => (string) ($res->eposta ?? ''),
                        'cepTel' => (string) ($res->cepTel ?? ''),
                    ];
                }
            } catch (Throwable $ignore) {
                $sgkContact = null;
            }
        }

        mobileJson([
            'success' => true,
            'user' => [
                'id' => (int) ($u->id ?? $userId),
                'username' => (string) ($u->kullanici_adi ?? ''),
                'name' => (string) ($u->ad_soyad ?? ''),
                'email' => (string) ($u->eposta ?? ''),
                'phone' => (string) ($u->telefon ?? ''),
                'role' => (string) ($u->role ?? 'user'),
            ],
            'subscription' => $abonelik ? [
                'status' => (string) ($abonelik->durum ?? 'aktif'),
                'start_date' => $abonelik->baslangic_tarihi ?? null,
                'end_date' => $abonelik->bitis_tarihi ?? null,
                'firm_limit' => (int) ($abonelik->firma_hakki ?? 0),
                'sub_user_limit' => (int) ($abonelik->alt_kullanici_hakki ?? 0),
            ] : null,
            'sgk_contact' => $sgkContact,
        ]);
    }

    $action = trim((string) ($body['action'] ?? ''));
    $logger = new DatabaseLogger('mobile-profile');

    if ($action === 'update_profile') {
        $name = trim((string) ($body['name'] ?? ''));
        $email = trim((string) ($body['email'] ?? ''));
        $phone = trim((string) ($body['phone'] ?? ''));

        if ($name === '') {
            mobileJson(['success' => false, 'message' => 'Ad soyad boş bırakılamaz.'], 422);
        }

        $stmt = $db->prepare('UPDATE kullanicilar SET ad_soyad = ?, eposta = ?, telefon = ? WHERE id = ?');
        $stmt->execute([$name, $email, $phone, $userId]);

        if (isset($_SESSION['user']) && is_object($_SESSION['user'])) {
            $_SESSION['user']->ad_soyad = $name;
            $_SESSION['user']->eposta = $email;
            $_SESSION['user']->telefon = $phone;
        }

        $logger->info('Profil bilgileri güncellendi', ['user_id' => $userId]);
        mobileJson(['success' => true, 'message' => 'Profil bilgileri güncellendi.']);
    }

    if ($action === 'change_password') {
        $current = (string) ($body['current_password'] ?? '');
        $next = (string) ($body['new_password'] ?? '');

        if ($current === '' || strlen($next) < 6) {
            mobileJson(['success' => false, 'message' => 'Mevcut şifre ve en az 6 karakterli yeni şifre gereklidir.'], 422);
        }

        $stmt = $db->prepare('SELECT sifre FROM kullanicilar WHERE id = ? LIMIT 1');
        $stmt->execute([$userId]);
        $hash = (string) $stmt->fetchColumn();

        if (!password_verify($current, $hash)) {
            mobileJson(['success' => false, 'message' => 'Mevcut şifreniz hatalı.'], 422);
        }

        $newHash = password_hash($next, PASSWORD_DEFAULT);
        $upd = $db->prepare('UPDATE kullanicilar SET sifre = ? WHERE id = ?');
        $upd->execute([$newHash, $userId]);

        $logger->info('Kullanıcı şifresini güncelledi', ['user_id' => $userId]);
        mobileJson(['success' => true, 'message' => 'Şifreniz başarıyla değiştirildi.']);
    }

    if ($action === 'update_sgk_contact') {
        if (empty($_SESSION['isyeri_id'])) {
            mobileJson(['success' => false, 'message' => 'Aktif işyeri seçili değil.'], 422);
        }
        $eposta = trim((string) ($body['eposta'] ?? ''));
        $cepTel = preg_replace('/\D+/', '', (string) ($body['cepTel'] ?? ''));

        if ($eposta === '' || $cepTel === '') {
            mobileJson(['success' => false, 'message' => 'E-posta ve cep telefonu zorunludur.'], 422);
        }

        $sgkClient = new SgkViziteService();
        $res = $sgkClient->iletisimBilgileriniGuncelle($eposta, $cepTel);
        if (!isset($res->sonucKod) || (string) $res->sonucKod !== '0') {
            mobileJson(['success' => false, 'message' => (string) ($res->sonucAciklama ?? 'SGK iletişim bilgileri güncellenemedi.')], 422);
        }

        $logger->info('SGK iletişim bilgileri güncellendi', ['user_id' => $userId]);
        mobileJson(['success' => true, 'message' => 'SGK işyeri iletişim bilgileri güncellendi.']);
    }

    mobileJson(['success' => false, 'message' => 'Bilinmeyen işlem.'], 400);
} catch (Throwable $e) {
    mobileFail('Profile', $e);
}
