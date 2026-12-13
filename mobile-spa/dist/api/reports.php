<?php
declare(strict_types=1);

require_once __DIR__ . '/_common.php';
require_once $GLOBALS['__viziteProjectRoot'] . '/Core/Services/SgkViziteService.php';

use Core\Database;
use Core\Services\DatabaseLogger;
use Models\ArsivRaporModel;
use Models\RaporModel;

$body = mobileApiBoot('Reports', true);
$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

function mobileIsReportFuture(array $r): bool
{
    $abittar = trim((string) ($r['ABITTAR'] ?? ''));
    if ($abittar === '' || $abittar === '0001-01-01') {
        return true;
    }
    try {
        $raporBitis = new DateTime($abittar);
        $raporBitis->setTime(0, 0, 0);
        $bugun = new DateTime('today');
        return $raporBitis >= $bugun;
    } catch (Throwable $e) {
        return true;
    }
}

try {
    $db = Database::getInstance()->getConnection();
    $isyeriId = (int) $_SESSION['isyeri_id'];
    $isyeriKodu = (string) ($_SESSION['isyeriKodu'] ?? '');
    $userId = (int) $_SESSION['kullanici_id'];

    if ($method === 'GET') {
        $type = trim((string) ($_GET['type'] ?? 'approved'));
        $q = mb_strtolower(trim((string) ($_GET['q'] ?? '')), 'UTF-8');

        if ($type === 'pending') {
            $tarihStr = trim((string) ($_GET['tarih'] ?? date('Y-m-d')));
            $tarih = new DateTime($tarihStr);
            $sgkClient = new SgkViziteService();
            $raporModel = new RaporModel();
            $result = $sgkClient->bekleyenRaporlariGetir($tarih, $raporModel);
            $rows = is_array($result['raporlar'] ?? null) ? $result['raporlar'] : [];

            $items = [];
            foreach ($rows as $row) {
                $r = is_object($row) ? (array) $row : (array) $row;
                $name = (string) ($r['SIGORTALIADSOYAD'] ?? $r['ADISOYADI'] ?? 'Sigortalı');
                $tc = (string) ($r['TCKIMLIKNO'] ?? '');
                if ($q !== '' && !str_contains(mb_strtolower($name . ' ' . $tc . ' ' . ($r['RAPORTAKIPNO'] ?? ''), 'UTF-8'), $q)) {
                    continue;
                }
                $items[] = [
                    'medula_id' => (string) ($r['MEDULARAPORID'] ?? ''),
                    'takip_no' => (string) ($r['RAPORTAKIPNO'] ?? ''),
                    'sira_no' => (string) ($r['RAPORSIRANO'] ?? ''),
                    'tc' => $tc,
                    'tc_masked' => mobileMaskTc($tc),
                    'name' => $name,
                    'vaka' => (string) ($r['VAKA'] ?? ''),
                    'vaka_adi' => (string) ($r['VAKAADI'] ?? ''),
                    'poliklinik_tar' => (string) ($r['POLIKLINIKTAR'] ?? ''),
                    'baslangic' => (string) ($r['ABASTAR'] ?? $r['POLIKLINIKTAR'] ?? ''),
                    'bitis' => (string) ($r['ABITTAR'] ?? $r['ISBASKONTTAR'] ?? ''),
                    'ise_baslama' => (string) ($r['ISBASKONTTAR'] ?? ''),
                    'rapor_durumu' => (string) ($r['RAPORDURUMU'] ?? ''),
                    'can_approve' => !mobileIsReportFuture($r),
                    'raw' => $r,
                ];
            }

            mobileJson(['success' => true, 'type' => 'pending', 'tarih' => $tarih->format('Y-m-d'), 'items' => $items]);
        }

        if ($type === 'archived') {
            $start = trim((string) ($_GET['start'] ?? date('Y-m-d', strtotime('-30 days'))));
            $end = trim((string) ($_GET['end'] ?? date('Y-m-d')));
            $arsivModel = new ArsivRaporModel();
            $rows = $arsivModel->tarihAraligindaGetir($isyeriKodu, new DateTime($start), new DateTime($end));

            $items = [];
            foreach ($rows as $row) {
                $r = is_array($row) ? $row : (array) $row;
                $name = (string) ($r['SIGORTALIADSOYAD'] ?? 'Sigortalı');
                $tc = (string) ($r['TCKIMLIKNO'] ?? '');
                if ($q !== '' && !str_contains(mb_strtolower($name . ' ' . $tc . ' ' . ($r['RAPORTAKIPNO'] ?? ''), 'UTF-8'), $q)) {
                    continue;
                }
                $items[] = [
                    'medula_id' => (string) ($r['MEDULARAPORID'] ?? ''),
                    'takip_no' => (string) ($r['RAPORTAKIPNO'] ?? ''),
                    'tc_masked' => mobileMaskTc($tc),
                    'name' => $name,
                    'vaka_adi' => (string) ($r['VAKAADI'] ?? ''),
                    'baslangic' => (string) ($r['ABASTAR'] ?? $r['POLIKLINIKTAR'] ?? ''),
                    'bitis' => (string) ($r['ABITTAR'] ?? $r['ISBASKONTTAR'] ?? ''),
                    'poliklinik_tar' => (string) ($r['POLIKLINIKTAR'] ?? ''),
                ];
            }

            mobileJson(['success' => true, 'type' => 'archived', 'items' => $items]);
        }

        // approved veya cancelled (veritabanından)
        $start = trim((string) ($_GET['start'] ?? date('Y-m-d', strtotime('-30 days'))));
        $end = trim((string) ($_GET['end'] ?? date('Y-m-d')));
        $dateExpr = "DATE(COALESCE(NULLIF(onay_tarihi, '0000-00-00 00:00:00'), created_at))";

        $statusFilter = $type === 'cancelled'
            ? "onay_durumu IN ('iptal', 'iptal_edildi', 'basarisiz')"
            : "onay_durumu IN ('basarili', 'calisti', 'calismadi')";

        $stmt = $db->prepare(
            "SELECT * FROM onaylanan_raporlar
             WHERE isyeri_id = ? AND $statusFilter AND $dateExpr BETWEEN ? AND ?
             ORDER BY COALESCE(NULLIF(onay_tarihi, '0000-00-00 00:00:00'), created_at) DESC
             LIMIT 150"
        );
        $stmt->execute([$isyeriId, $start, $end]);
        $rows = $stmt->fetchAll(PDO::FETCH_OBJ);

        $items = [];
        foreach ($rows as $r) {
            $name = (string) ($r->SIGORTALIADSOYAD ?? 'Sigortalı');
            $tc = (string) ($r->TCKIMLIKNO ?? '');
            $takip = (string) ($r->RAPORTAKIPNO ?? '');
            if ($q !== '' && !str_contains(mb_strtolower($name . ' ' . $tc . ' ' . $takip, 'UTF-8'), $q)) {
                continue;
            }
            $items[] = [
                'id' => (int) $r->id,
                'medula_id' => (string) ($r->MEDULARAPORID ?? ''),
                'takip_no' => $takip,
                'sira_no' => (string) ($r->RAPORSIRANO ?? ''),
                'tc_masked' => mobileMaskTc($tc),
                'name' => $name,
                'vaka_adi' => (string) ($r->VAKAADI ?? ''),
                'baslangic' => (string) ($r->ABASTAR ?? $r->POLIKLINIKTAR ?? ''),
                'bitis' => (string) ($r->ABITTAR ?? $r->ISBASKONTTAR ?? ''),
                'poliklinik_tar' => (string) ($r->POLIKLINIKTAR ?? ''),
                'days' => (int) ($r->rapor_gun_sayisi ?? 0),
                'status' => (string) ($r->onay_durumu ?? ''),
                'approved_at' => (string) ($r->onay_tarihi ?? $r->created_at ?? ''),
            ];
        }

        mobileJson(['success' => true, 'type' => $type, 'items' => $items]);
    }

    // POST actions
    $action = trim((string) ($body['action'] ?? ''));
    $sgkClient = new SgkViziteService();
    $logger = new DatabaseLogger('mobile-reports');

    if ($action === 'approve') {
        $rapor = is_array($body['rapor'] ?? null) ? $body['rapor'] : [];
        $nitelik = trim((string) ($body['nitelikDurumu'] ?? '1')); // 1: Çalışmadı, 2: Çalıştı
        $bitisStr = trim((string) ($body['raporBitisTarihi'] ?? ''));
        $medulaId = (string) ($rapor['MEDULARAPORID'] ?? $body['medula_id'] ?? '');
        $tc = (string) ($rapor['TCKIMLIKNO'] ?? $body['tc'] ?? '');

        if ($medulaId === '' || $tc === '' || $bitisStr === '') {
            mobileJson(['success' => false, 'message' => 'Eksik rapor bilgisi gönderildi.'], 422);
        }

        if (mobileIsReportFuture($rapor)) {
            mobileJson(['success' => false, 'message' => 'Rapor bitiş tarihi henüz gelmediği veya belirsiz olduğu için onaylanamaz.'], 422);
        }

        $vakaMap = ['İŞ KAZASI' => 1, 'MESLEK HASTALIK' => 2, 'HASTALIK' => 3, 'ANALIK' => 4];
        $vakaRaw = $rapor['VAKA'] ?? 3;
        $vaka = in_array((int) $vakaRaw, [1, 2, 3, 4], true)
            ? (int) $vakaRaw
            : ($vakaMap[mb_strtoupper(trim((string) $vakaRaw), 'UTF-8')] ?? 3);

        $onayResponse = $sgkClient->raporuOnayla($medulaId, $tc, $vaka, $nitelik, new DateTime($bitisStr));

        if (!isset($onayResponse->sonucKod) || (string) $onayResponse->sonucKod !== '0') {
            $msg = (string) ($onayResponse->sonucAciklama ?? 'SGK rapor onaylama başarısız.');
            mobileJson(['success' => false, 'message' => $msg], 422);
        }

        $sgkClient->raporuKapat($medulaId);

        $raporModel = new RaporModel();
        $dataToSave = [
            'isyeri_id' => $isyeriId,
            'kullanici_id' => $userId,
            'MEDULARAPORID' => $medulaId,
            'RAPORTAKIPNO' => $rapor['RAPORTAKIPNO'] ?? '',
            'RAPORSIRANO' => $rapor['RAPORSIRANO'] ?? '',
            'TCKIMLIKNO' => $tc,
            'SIGORTALIADSOYAD' => $rapor['SIGORTALIADSOYAD'] ?? '',
            'VAKA' => $vaka,
            'VAKAADI' => $rapor['VAKAADI'] ?? '',
            'POLIKLINIKTAR' => $rapor['POLIKLINIKTAR'] ?? null,
            'ABASTAR' => $rapor['ABASTAR'] ?? null,
            'ABITTAR' => $rapor['ABITTAR'] ?? null,
            'ISBASKONTTAR' => $rapor['ISBASKONTTAR'] ?? $bitisStr,
            'onay_durumu' => $nitelik === '2' ? 'calisti' : 'calismadi',
            'onay_tarihi' => date('Y-m-d H:i:s'),
        ];
        $raporModel->saveWithAttr($dataToSave);

        $logger->success("Mobil SPA üzerinden rapor onaylandı: $medulaId", ['user_id' => $userId, 'isyeri_id' => $isyeriId]);
        mobileJson(['success' => true, 'message' => 'Rapor başarıyla onaylandı.']);
    }

    if ($action === 'not_my_employee') {
        $medulaId = trim((string) ($body['medula_id'] ?? ''));
        $tc = trim((string) ($body['tc'] ?? ''));
        $vaka = trim((string) ($body['vaka'] ?? '3'));

        if ($medulaId === '' || $tc === '') {
            mobileJson(['success' => false, 'message' => 'Rapor veya TC bilgisi eksik.'], 422);
        }

        $res = $sgkClient->personelimDegilBildir($medulaId, $tc, $vaka);
        if (!isset($res->sonucKod) || (string) $res->sonucKod !== '0') {
            mobileJson(['success' => false, 'message' => (string) ($res->sonucAciklama ?? 'Bildirim gönderilemedi.')], 422);
        }

        $logger->info("Personelim değil bildirildi: $medulaId", ['user_id' => $userId]);
        mobileJson(['success' => true, 'message' => 'Personelim değil bildirimi SGK\'ya iletildi.']);
    }

    if ($action === 'archive') {
        $rapor = is_array($body['rapor'] ?? null) ? $body['rapor'] : [];
        $medulaId = trim((string) ($rapor['MEDULARAPORID'] ?? $body['medula_id'] ?? ''));
        if ($medulaId === '') {
            mobileJson(['success' => false, 'message' => 'Arşivlenecek rapor bulunamadı.'], 422);
        }

        $arsivModel = new ArsivRaporModel();
        $arsivModel->arsivle($rapor, $isyeriKodu, $isyeriId, $userId);
        $sgkClient->raporuKapat($medulaId);
        $arsivModel->kapatildiOlarakIsaretle($isyeriKodu, $medulaId);

        $logger->info("Rapor arşivlendi: $medulaId", ['user_id' => $userId]);
        mobileJson(['success' => true, 'message' => 'Rapor arşive kaldırıldı.']);
    }

    if ($action === 'cancel_approval') {
        $medulaId = trim((string) ($body['medula_id'] ?? ''));
        $id = (int) ($body['id'] ?? 0);
        if ($medulaId === '') {
            mobileJson(['success' => false, 'message' => 'Medula rapor numarası eksik.'], 422);
        }

        $res = $sgkClient->raporOnayIptalEt($medulaId);
        if (!isset($res->sonucKod) || (string) $res->sonucKod !== '0') {
            mobileJson(['success' => false, 'message' => (string) ($res->sonucAciklama ?? 'Onay iptal edilemedi.')], 422);
        }

        if ($id > 0) {
            $stmt = $db->prepare("UPDATE onaylanan_raporlar SET onay_durumu = 'iptal_edildi' WHERE id = ? AND isyeri_id = ?");
            $stmt->execute([$id, $isyeriId]);
        }

        $logger->warning("Rapor onayı iptal edildi: $medulaId", ['user_id' => $userId]);
        mobileJson(['success' => true, 'message' => 'Rapor onayı SGK sisteminde iptal edildi.']);
    }

    mobileJson(['success' => false, 'message' => 'Bilinmeyen işlem.'], 400);
} catch (Throwable $e) {
    mobileFail('Reports', $e);
}
