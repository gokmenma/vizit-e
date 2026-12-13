<?php
declare(strict_types=1);

require_once __DIR__ . '/_common.php';

use App\Helper\Security;
use Core\Database;
use Core\Services\DatabaseLogger;

$body = mobileApiBoot('Users', false, true);
$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

try {
    $db = Database::getInstance()->getConnection();
    $userId = (int) $_SESSION['kullanici_id'];

    if ($method === 'GET') {
        $stmt = $db->prepare(
            "SELECT id, kullanici_adi, ad_soyad, eposta, telefon, role, durum, yetkili_oldugu_isyeri_ids, olusturma_tarihi
             FROM kullanicilar
             WHERE admin_id = ? AND (silinme_tarihi IS NULL OR silinme_tarihi = '')
             ORDER BY id DESC"
        );
        $stmt->execute([$userId]);
        $rows = $stmt->fetchAll(PDO::FETCH_OBJ);

        $items = [];
        foreach ($rows as $row) {
            $wpIds = array_values(array_filter(array_map('intval', explode(',', (string) ($row->yetkili_oldugu_isyeri_ids ?? '')))));
            $items[] = [
                'id' => (int) $row->id,
                'enc_id' => Security::encrypt((string) $row->id),
                'username' => (string) ($row->kullanici_adi ?? ''),
                'name' => (string) ($row->ad_soyad ?? $row->kullanici_adi ?? ''),
                'email' => (string) ($row->eposta ?? ''),
                'phone' => (string) ($row->telefon ?? ''),
                'role' => (string) ($row->role ?? 'user'),
                'status' => (string) ($row->durum ?? 'Aktif'),
                'workplace_ids' => $wpIds,
                'created_at' => (string) ($row->olusturma_tarihi ?? ''),
            ];
        }

        mobileJson([
            'success' => true,
            'items' => $items,
            'workplaces' => mobileGetWorkplaces(),
        ]);
    }

    $action = trim((string) ($body['action'] ?? ''));
    $logger = new DatabaseLogger('mobile-users');

    if ($action === 'save') {
        $id = mobileDecryptId((string) ($body['enc_id'] ?? $body['id'] ?? ''));
        $username = trim((string) ($body['username'] ?? ''));
        $name = trim((string) ($body['name'] ?? ''));
        $email = trim((string) ($body['email'] ?? ''));
        $phone = trim((string) ($body['phone'] ?? ''));
        $password = (string) ($body['password'] ?? '');
        $status = ($body['status'] ?? 'Aktif') === 'Pasif' ? 'Pasif' : 'Aktif';
        $wpIds = array_values(array_filter(array_map('intval', (array) ($body['workplace_ids'] ?? []))));
        $wpIdsStr = implode(',', $wpIds);

        if ($username === '' || $name === '') {
            mobileJson(['success' => false, 'message' => 'Kullanıcı adı ve ad soyad zorunludur.'], 422);
        }

        if ($id === 0) {
            if (strlen($password) < 6) {
                mobileJson(['success' => false, 'message' => 'Yeni kullanıcı için en az 6 karakterli şifre girin.'], 422);
            }
            $chk = $db->prepare('SELECT id FROM kullanicilar WHERE kullanici_adi = ? LIMIT 1');
            $chk->execute([$username]);
            if ($chk->fetchColumn()) {
                mobileJson(['success' => false, 'message' => 'Bu kullanıcı adı zaten kayıtlı.'], 422);
            }

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare(
                "INSERT INTO kullanicilar (admin_id, kullanici_adi, ad_soyad, eposta, telefon, sifre, role, durum, yetkili_oldugu_isyeri_ids, olusturma_tarihi)
                 VALUES (?, ?, ?, ?, ?, ?, 'user', ?, ?, NOW())"
            );
            $stmt->execute([$userId, $username, $name, $email, $phone, $hash, $status, $wpIdsStr]);
            $logger->success("Alt kullanıcı oluşturuldu: $username", ['admin_id' => $userId]);
            mobileJson(['success' => true, 'message' => 'Alt kullanıcı oluşturuldu.']);
        } else {
            $chk = $db->prepare('SELECT id FROM kullanicilar WHERE id = ? AND admin_id = ? LIMIT 1');
            $chk->execute([$id, $userId]);
            if (!$chk->fetchColumn()) {
                mobileJson(['success' => false, 'message' => 'Kullanıcı bulunamadı.'], 404);
            }

            if ($password !== '') {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $db->prepare(
                    'UPDATE kullanicilar SET ad_soyad = ?, eposta = ?, telefon = ?, sifre = ?, durum = ?, yetkili_oldugu_isyeri_ids = ? WHERE id = ? AND admin_id = ?'
                );
                $stmt->execute([$name, $email, $phone, $hash, $status, $wpIdsStr, $id, $userId]);
            } else {
                $stmt = $db->prepare(
                    'UPDATE kullanicilar SET ad_soyad = ?, eposta = ?, telefon = ?, durum = ?, yetkili_oldugu_isyeri_ids = ? WHERE id = ? AND admin_id = ?'
                );
                $stmt->execute([$name, $email, $phone, $status, $wpIdsStr, $id, $userId]);
            }

            $logger->info("Alt kullanıcı güncellendi: $username", ['admin_id' => $userId]);
            mobileJson(['success' => true, 'message' => 'Alt kullanıcı güncellendi.']);
        }
    }

    if ($action === 'toggle_status') {
        $id = mobileDecryptId((string) ($body['enc_id'] ?? $body['id'] ?? ''));
        if ($id <= 0) {
            mobileJson(['success' => false, 'message' => 'Geçersiz kullanıcı.'], 422);
        }
        $stmt = $db->prepare("UPDATE kullanicilar SET durum = IF(durum = 'Aktif', 'Pasif', 'Aktif') WHERE id = ? AND admin_id = ?");
        $stmt->execute([$id, $userId]);
        mobileJson(['success' => true, 'message' => 'Kullanıcı durumu güncellendi.']);
    }

    mobileJson(['success' => false, 'message' => 'Bilinmeyen işlem.'], 400);
} catch (Throwable $e) {
    mobileFail('Users', $e);
}
