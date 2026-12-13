<?php
declare(strict_types=1);

require_once __DIR__ . '/_common.php';
require_once $GLOBALS['__viziteProjectRoot'] . '/Core/Services/SgkViziteService.php';

use App\Helper\Security;
use Core\Database;
use Core\Services\DatabaseLogger;
use Models\KullaniciIsyeriModel;

$body = mobileApiBoot('Workplaces');
$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

try {
    $db = Database::getInstance()->getConnection();
    $userId = (int) $_SESSION['kullanici_id'];
    $role = (string) ($_SESSION['role'] ?? 'user');
    $isyeriModel = new KullaniciIsyeriModel();

    if ($method === 'GET') {
        $rows = [];
        if ($role === 'user') {
            $user = $_SESSION['user'] ?? null;
            $ids = array_values(array_filter(array_map('intval', explode(',', (string) ($user->yetkili_oldugu_isyeri_ids ?? '')))));
            if ($ids !== []) {
                $rows = $isyeriModel->altKullanicininYetkiliOlduguIsyerleri($ids);
            }
        } else {
            $rows = $isyeriModel->findByUserId($userId);
        }

        $items = [];
        foreach ($rows as $row) {
            $items[] = [
                'id' => (int) $row->id,
                'enc_id' => Security::encrypt((string) $row->id),
                'firma_adi' => (string) ($row->firma_adi ?? ''),
                'kullanici_kodu' => (string) ($row->kullanici_kodu ?? ''),
                'isyeri_kodu' => (string) ($row->isyeri_kodu ?? ''),
                'varsayilan_mi' => (int) ($row->varsayilan_mi ?? 0) === 1,
                'aktif_mi' => (int) ($row->aktif_mi ?? 1) === 1,
                'otomatik_rapor_onay' => (int) ($row->otomatik_rapor_onay ?? 0) === 1,
                'mahsuplasma_protokolu' => (int) ($row->mahsuplasma_protokolu ?? 0) === 1,
                'otomatik_onay_eposta' => (string) ($row->otomatik_onay_eposta ?? ''),
                'is_active_session' => (int) ($_SESSION['isyeri_id'] ?? 0) === (int) $row->id,
            ];
        }

        $remaining = 0;
        if ($role !== 'user') {
            try {
                $remaining = (int) $isyeriModel->kalanFirmaHakki($userId);
            } catch (Throwable $ignore) {
                $remaining = 0;
            }
        }

        mobileJson([
            'success' => true,
            'items' => $items,
            'remaining_quota' => $remaining,
            'can_manage' => $role !== 'user',
        ]);
    }

    if ($role === 'user') {
        mobileJson(['success' => false, 'message' => 'İşyeri ekleme/düzenleme yetkiniz yok.'], 403);
    }

    $action = trim((string) ($body['action'] ?? ''));
    $logger = new DatabaseLogger('mobile-workplaces');

    if ($action === 'save') {
        $id = mobileDecryptId((string) ($body['enc_id'] ?? $body['id'] ?? ''));
        $firmaAdi = trim((string) ($body['firma_adi'] ?? ''));
        $kullaniciKodu = trim((string) ($body['kullanici_kodu'] ?? ''));
        $isyeriKodu = trim((string) ($body['isyeri_kodu'] ?? ''));
        $wsSifre = (string) ($body['ws_sifre'] ?? '');
        $varsayilanMi = !empty($body['varsayilan_mi']) ? 1 : 0;
        $otoOnay = !empty($body['otomatik_rapor_onay']) ? 1 : 0;
        $mahsup = !empty($body['mahsuplasma_protokolu']) ? 1 : 0;
        $otoEposta = trim((string) ($body['otomatik_onay_eposta'] ?? ''));

        if ($firmaAdi === '' || $kullaniciKodu === '' || $isyeriKodu === '') {
            mobileJson(['success' => false, 'message' => 'Firma adı, kullanıcı kodu ve işyeri kodu zorunludur.'], 422);
        }

        if ($id === 0) {
            if ($wsSifre === '') {
                mobileJson(['success' => false, 'message' => 'Yeni işyeri için SGK web servis şifresi zorunludur.'], 422);
            }
            $sgkClient = new SgkViziteService($kullaniciKodu, $isyeriKodu, $wsSifre);
            $dogrulama = $sgkClient->bilgileriDogrula($kullaniciKodu, $isyeriKodu, $wsSifre);
            if (!isset($dogrulama->sonucKod) || (string) $dogrulama->sonucKod !== '0') {
                mobileJson(['success' => false, 'message' => 'SGK bilgileri doğrulanamadı. Lütfen kontrol edip tekrar deneyin.'], 422);
            }
        } else {
            // Sahiplik kontrolü
            $stmt = $db->prepare('SELECT id FROM kullanici_isyerleri WHERE id = ? AND kullanici_id = ? LIMIT 1');
            $stmt->execute([$id, $userId]);
            if (!$stmt->fetchColumn()) {
                mobileJson(['success' => false, 'message' => 'İşyerine erişim yetkiniz yok.'], 403);
            }
        }

        if ($varsayilanMi === 1) {
            $stmt = $db->prepare('UPDATE kullanici_isyerleri SET varsayilan_mi = 0 WHERE kullanici_id = ?');
            $stmt->execute([$userId]);
        }

        $data = [
            'id' => $id > 0 ? $id : null,
            'kullanici_id' => $userId,
            'firma_adi' => $firmaAdi,
            'kullanici_kodu' => $kullaniciKodu,
            'isyeri_kodu' => $isyeriKodu,
            'otomatik_rapor_onay' => $otoOnay,
            'mahsuplasma_protokolu' => $mahsup,
            'otomatik_onay_eposta' => $otoEposta,
            'varsayilan_mi' => $varsayilanMi,
            'aktif_mi' => 1,
        ];
        if ($wsSifre !== '') {
            $data['isyeri_sifre'] = Security::encrypt($wsSifre);
        }

        $savedId = $isyeriModel->saveWithAttr($data);
        $logger->info(($id === 0 ? 'Yeni işyeri eklendi: ' : 'İşyeri güncellendi: ') . $firmaAdi, ['user_id' => $userId]);

        mobileJson(['success' => true, 'message' => 'İşyeri başarıyla kaydedildi.', 'id' => $savedId]);
    }

    if ($action === 'delete') {
        $id = mobileDecryptId((string) ($body['enc_id'] ?? $body['id'] ?? ''));
        if ($id <= 0) {
            mobileJson(['success' => false, 'message' => 'Geçersiz işyeri.'], 422);
        }

        $stmt = $db->prepare('UPDATE kullanici_isyerleri SET silinme_tarihi = NOW(), aktif_mi = 0 WHERE id = ? AND kullanici_id = ?');
        $stmt->execute([$id, $userId]);

        if ((int) ($_SESSION['isyeri_id'] ?? 0) === $id) {
            unset($_SESSION['isyeri_id'], $_SESSION['firma_adi'], $_SESSION['kullaniciAdi'], $_SESSION['isyeriKodu'], $_SESSION['wsSifre']);
        }

        $logger->warning("İşyeri silindi: ID=$id", ['user_id' => $userId]);
        mobileJson(['success' => true, 'message' => 'İşyeri silindi.']);
    }

    mobileJson(['success' => false, 'message' => 'Bilinmeyen işlem.'], 400);
} catch (Throwable $e) {
    mobileFail('Workplaces', $e);
}
