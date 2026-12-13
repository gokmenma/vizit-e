<?php
declare(strict_types=1);

require_once __DIR__ . '/_common.php';
require_once $GLOBALS['__viziteProjectRoot'] . '/Core/Services/SgkViziteService.php';

use Core\Services\DatabaseLogger;

$body = mobileApiBoot('Mahsuplastirma', true);
$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

try {
    $sgkClient = new SgkViziteService();
    $logger = new DatabaseLogger('mobile-mahsuplastirma');
    $userId = (int) $_SESSION['kullanici_id'];

    if ($method === 'GET') {
        $type = trim((string) ($_GET['type'] ?? 'pending'));
        $start = new DateTime(trim((string) ($_GET['start'] ?? date('Y-m-d', strtotime('-30 days')))));
        $end = new DateTime(trim((string) ($_GET['end'] ?? date('Y-m-d'))));
        $q = mb_strtolower(trim((string) ($_GET['q'] ?? '')), 'UTF-8');

        $raw = [];
        if ($type === 'pending') {
            $raw = $sgkClient->mahsuplastirilacakRaporlariGetir($start, $end);
        } elseif ($type === 'approved') {
            $raw = $sgkClient->mahsuplasmisRaporlariGetir($start, $end);
        } elseif ($type === 'deducted') {
            $raw = $sgkClient->primBorcunaMahsupEdilenleriGetir($start, $end);
        }

        $list = is_array($raw) ? $raw : [];
        $items = [];
        foreach ($list as $row) {
            $r = is_object($row) ? (array) $row : (array) $row;
            $name = (string) ($r['adiSoyadi'] ?? $r['SIGORTALIADSOYAD'] ?? 'Sigortalı');
            $tc = (string) ($r['tcKimlikNo'] ?? $r['TCKIMLIKNO'] ?? '');
            if ($q !== '' && !str_contains(mb_strtolower($name . ' ' . $tc, 'UTF-8'), $q)) {
                continue;
            }
            $items[] = [
                'name' => $name,
                'tc_masked' => mobileMaskTc($tc),
                'medula_id' => (string) ($r['medulaRaporId'] ?? $r['MEDULARAPORID'] ?? ''),
                'tutar' => (float) ($r['odemeTutari'] ?? $r['tutar'] ?? 0),
                'baslangic' => (string) ($r['raporBaslangicTarihi'] ?? $r['ABASTAR'] ?? ''),
                'bitis' => (string) ($r['raporBitisTarihi'] ?? $r['ABITTAR'] ?? ''),
                'donem' => (string) ($r['donem'] ?? $r['mahsupDonem'] ?? ''),
                'raw' => $r,
            ];
        }

        mobileJson(['success' => true, 'type' => $type, 'items' => $items]);
    }

    $action = trim((string) ($body['action'] ?? ''));
    if ($action === 'approve') {
        $rapor = is_array($body['rapor'] ?? null) ? $body['rapor'] : [];
        if ($rapor === []) {
            mobileJson(['success' => false, 'message' => 'Mahsuplaştırılacak rapor verisi eksik.'], 422);
        }

        $res = $sgkClient->mahsuplasmayiOnayla($rapor);
        if (!isset($res->sonucKod) || (string) $res->sonucKod !== '0') {
            mobileJson(['success' => false, 'message' => (string) ($res->sonucAciklama ?? 'Mahsuplaştırma başarısız.')], 422);
        }

        $logger->success('Mahsuplaştırma onaylandı', ['user_id' => $userId]);
        mobileJson(['success' => true, 'message' => 'Rapor başarıyla mahsuplaştırıldı.']);
    }

    mobileJson(['success' => false, 'message' => 'Bilinmeyen işlem.'], 400);
} catch (Throwable $e) {
    mobileFail('Mahsuplastirma', $e);
}
