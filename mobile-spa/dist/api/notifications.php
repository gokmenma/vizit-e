<?php
declare(strict_types=1);

require_once __DIR__ . '/_common.php';
require_once $GLOBALS['__viziteProjectRoot'] . '/Core/Services/SgkViziteService.php';

use Core\Services\DatabaseLogger;

$body = mobileApiBoot('Notifications', true);
$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

try {
    $sgkClient = new SgkViziteService();
    $logger = new DatabaseLogger('mobile-notifications');
    $userId = (int) $_SESSION['kullanici_id'];

    if ($method === 'GET') {
        $type = trim((string) ($_GET['type'] ?? 'manuel'));
        $tc = preg_replace('/\D+/', '', (string) ($_GET['tc'] ?? ''));

        if ($type === 'manuel') {
            if (strlen($tc) !== 11) {
                mobileJson(['success' => true, 'type' => 'manuel', 'items' => []]);
            }
            $res = $sgkClient->manuelBildirimleriGetir($tc);
            $rawList = [];
            if (is_object($res) && isset($res->viziteManuelList)) {
                $rawList = is_array($res->viziteManuelList) ? $res->viziteManuelList : [$res->viziteManuelList];
            } elseif (is_array($res)) {
                $rawList = $res;
            }
            $items = [];
            foreach ($rawList as $item) {
                $r = is_object($item) ? (array) $item : (array) $item;
                $items[] = [
                    'bildirim_id' => (string) ($r['bildirimId'] ?? $r['BILDIRIMID'] ?? ''),
                    'tc' => (string) ($r['tcKimlikNo'] ?? $r['TCKIMLIKNO'] ?? $tc),
                    'tc_masked' => mobileMaskTc((string) ($r['tcKimlikNo'] ?? $tc)),
                    'name' => (string) ($r['adiSoyadi'] ?? $r['ADISOYADI'] ?? 'Sigortalı'),
                    'baslangic' => (string) ($r['raporBaslangicTarihi'] ?? $r['ABASTAR'] ?? ''),
                    'ise_baslama' => (string) ($r['iseBaslamaTarihi'] ?? $r['ISBASKONTTAR'] ?? ''),
                    'nitelik' => (string) ($r['nitelikDurumu'] ?? ''),
                ];
            }
            mobileJson(['success' => true, 'type' => 'manuel', 'items' => $items]);
        }

        if ($type === 'iskazasi') {
            $start = trim((string) ($_GET['start'] ?? date('Y-m-d', strtotime('-30 days'))));
            $end = trim((string) ($_GET['end'] ?? date('Y-m-d')));

            if (strlen($tc) === 11) {
                $res = $sgkClient->isKazasiGetirTcIle($tc);
            } else {
                $res = $sgkClient->isKazasiGetirTarihIle(new DateTime($start), new DateTime($end));
            }

            $rawList = [];
            if (is_object($res) && isset($res->isKazasiList)) {
                $rawList = is_array($res->isKazasiList) ? $res->isKazasiList : [$res->isKazasiList];
            } elseif (is_array($res)) {
                $rawList = $res;
            }

            $items = [];
            foreach ($rawList as $item) {
                $r = is_object($item) ? (array) $item : (array) $item;
                $items[] = [
                    'bildirim_id' => (string) ($r['bildirimId'] ?? $r['BILDIRIMID'] ?? ''),
                    'tc_masked' => mobileMaskTc((string) ($r['tcKimlikNo'] ?? $r['TCKIMLIKNO'] ?? '')),
                    'name' => (string) ($r['adiSoyadi'] ?? $r['ADISOYADI'] ?? 'Sigortalı'),
                    'kaza_tarihi' => (string) ($r['kazaTarihi'] ?? $r['KAZATAR'] ?? ''),
                    'durum' => (string) ($r['durum'] ?? $r['DURUM'] ?? ''),
                ];
            }

            mobileJson(['success' => true, 'type' => 'iskazasi', 'items' => $items]);
        }

        mobileJson(['success' => false, 'message' => 'Geçersiz bildirim türü.'], 400);
    }

    $action = trim((string) ($body['action'] ?? ''));

    if ($action === 'manuel_create') {
        $tc = preg_replace('/\D+/', '', (string) ($body['tc'] ?? ''));
        $baslangic = trim((string) ($body['baslangic'] ?? ''));
        $iseBaslama = trim((string) ($body['ise_baslama'] ?? ''));
        $nitelik = trim((string) ($body['nitelik'] ?? '1'));

        if (strlen($tc) !== 11 || $baslangic === '' || $iseBaslama === '') {
            mobileJson(['success' => false, 'message' => '11 haneli TC Kimlik No ve tarihler zorunludur.'], 422);
        }

        $res = $sgkClient->manuelBildirimGir($tc, new DateTime($baslangic), new DateTime($iseBaslama), $nitelik);
        if (!isset($res->sonucKod) || (string) $res->sonucKod !== '0') {
            mobileJson(['success' => false, 'message' => (string) ($res->sonucAciklama ?? 'Manuel bildirim gönderilemedi.')], 422);
        }

        $logger->success('Manuel bildirim girildi', ['user_id' => $userId, 'tc' => mobileMaskTc($tc)]);
        mobileJson(['success' => true, 'message' => 'Manuel rapor bildirimi SGK\'ya kaydedildi.']);
    }

    if ($action === 'manuel_delete') {
        $bildirimId = trim((string) ($body['bildirim_id'] ?? ''));
        $tc = preg_replace('/\D+/', '', (string) ($body['tc'] ?? ''));
        if ($bildirimId === '' || strlen($tc) !== 11) {
            mobileJson(['success' => false, 'message' => 'Bildirim ID ve TC Kimlik No gereklidir.'], 422);
        }

        $res = $sgkClient->manuelBildirimSil($bildirimId, $tc);
        if (!isset($res->sonucKod) || (string) $res->sonucKod !== '0') {
            mobileJson(['success' => false, 'message' => (string) ($res->sonucAciklama ?? 'Bildirim silinemedi.')], 422);
        }

        $logger->info("Manuel bildirim silindi: $bildirimId", ['user_id' => $userId]);
        mobileJson(['success' => true, 'message' => 'Manuel bildirim silindi.']);
    }

    if ($action === 'iskazasi_close') {
        $bildirimId = trim((string) ($body['bildirim_id'] ?? ''));
        if ($bildirimId === '') {
            mobileJson(['success' => false, 'message' => 'Bildirim ID eksik.'], 422);
        }

        $res = $sgkClient->isKazasiKapat($bildirimId);
        if (!isset($res->sonucKod) || (string) $res->sonucKod !== '0') {
            mobileJson(['success' => false, 'message' => (string) ($res->sonucAciklama ?? 'İş kazası bildirimi kapatılamadı.')], 422);
        }

        $logger->info("İş kazası bildirimi kapatıldı: $bildirimId", ['user_id' => $userId]);
        mobileJson(['success' => true, 'message' => 'İş kazası bildirimi kapatıldı.']);
    }

    mobileJson(['success' => false, 'message' => 'Bilinmeyen işlem.'], 400);
} catch (Throwable $e) {
    mobileFail('Notifications', $e);
}
