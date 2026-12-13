<?php
declare(strict_types=1);

require_once __DIR__ . '/_common.php';

use Core\Database;
use Models\KullaniciAbonelikModel;

mobileApiBoot('Dashboard');

try {
    $db = Database::getInstance()->getConnection();
    $userId = (int) $_SESSION['kullanici_id'];
    $isyeriId = (int) ($_SESSION['isyeri_id'] ?? 0);
    $isyeriKodu = (string) ($_SESSION['isyeriKodu'] ?? '');

    $abonelikModel = new KullaniciAbonelikModel();
    $abonelik = $abonelikModel->getSubscriptionByUserId($userId);

    $subscription = null;
    if ($abonelik) {
        $daysLeft = null;
        if (!empty($abonelik->bitis_tarihi)) {
            $diff = (new DateTimeImmutable('today'))->diff(new DateTimeImmutable(substr((string) $abonelik->bitis_tarihi, 0, 10)));
            $daysLeft = $diff->invert ? -$diff->days : $diff->days;
        }
        $subscription = [
            'status' => (string) ($abonelik->durum ?? 'aktif'),
            'end_date' => $abonelik->bitis_tarihi ?? null,
            'days_left' => $daysLeft,
            'firm_limit' => (int) ($abonelik->firma_hakki ?? 0),
            'sub_user_limit' => (int) ($abonelik->alt_kullanici_hakki ?? 0),
        ];
    }

    $summary = [
        'total_approved' => 0,
        'monthly_approved' => 0,
        'weekly_approved' => 0,
        'avg_days' => 0,
        'archived_count' => 0,
        'workplace_count' => count(mobileGetWorkplaces()),
        'has_workplace' => $isyeriId > 0,
    ];

    $recentApproved = [];
    $recentEmployees = [];

    if ($isyeriId > 0) {
        $dateExpr = "COALESCE(NULLIF(onay_tarihi, '0000-00-00 00:00:00'), created_at)";

        $stmt = $db->prepare("SELECT COUNT(*) FROM onaylanan_raporlar WHERE isyeri_id = ? AND onay_durumu IN ('basarili', 'calisti', 'calismadi')");
        $stmt->execute([$isyeriId]);
        $summary['total_approved'] = (int) $stmt->fetchColumn();

        $stmt = $db->prepare("SELECT COUNT(*) FROM onaylanan_raporlar WHERE isyeri_id = ? AND onay_durumu IN ('basarili', 'calisti', 'calismadi') AND MONTH($dateExpr) = MONTH(CURRENT_DATE()) AND YEAR($dateExpr) = YEAR(CURRENT_DATE())");
        $stmt->execute([$isyeriId]);
        $summary['monthly_approved'] = (int) $stmt->fetchColumn();

        $stmt = $db->prepare("SELECT COUNT(*) FROM onaylanan_raporlar WHERE isyeri_id = ? AND onay_durumu IN ('basarili', 'calisti', 'calismadi') AND $dateExpr >= DATE_SUB(CURRENT_DATE(), INTERVAL 7 DAY)");
        $stmt->execute([$isyeriId]);
        $summary['weekly_approved'] = (int) $stmt->fetchColumn();

        $stmt = $db->prepare("SELECT AVG(rapor_gun_sayisi) FROM onaylanan_raporlar WHERE isyeri_id = ? AND onay_durumu IN ('basarili', 'calisti', 'calismadi')");
        $stmt->execute([$isyeriId]);
        $avg = $stmt->fetchColumn();
        $summary['avg_days'] = $avg ? round((float) $avg, 1) : 0;

        if ($isyeriKodu !== '') {
            try {
                $stmt = $db->prepare('SELECT COUNT(*) FROM arsivlenen_raporlar WHERE isyeri_kodu = ?');
                $stmt->execute([$isyeriKodu]);
                $summary['archived_count'] = (int) $stmt->fetchColumn();
            } catch (Throwable $ignore) {
                $summary['archived_count'] = 0;
            }
        }

        $stmt = $db->prepare(
            "SELECT id, MEDULARAPORID, RAPORTAKIPNO, SIGORTALIADSOYAD, TCKIMLIKNO, VAKAADI,
                    ABASTAR, ABITTAR, POLIKLINIKTAR, ISBASKONTTAR, rapor_gun_sayisi, onay_durumu, onay_tarihi, created_at
             FROM onaylanan_raporlar
             WHERE isyeri_id = ? AND onay_durumu IN ('basarili', 'calisti', 'calismadi')
             ORDER BY $dateExpr DESC
             LIMIT 6"
        );
        $stmt->execute([$isyeriId]);
        foreach ($stmt->fetchAll(PDO::FETCH_OBJ) as $r) {
            $recentApproved[] = [
                'id' => (int) $r->id,
                'medula_id' => (string) ($r->MEDULARAPORID ?? ''),
                'takip_no' => (string) ($r->RAPORTAKIPNO ?? ''),
                'name' => (string) ($r->SIGORTALIADSOYAD ?? 'Sigortalı'),
                'tc_masked' => mobileMaskTc($r->TCKIMLIKNO ?? ''),
                'vaka' => (string) ($r->VAKAADI ?? 'Hastalık'),
                'start' => (string) ($r->ABASTAR ?? $r->POLIKLINIKTAR ?? ''),
                'end' => (string) ($r->ABITTAR ?? $r->ISBASKONTTAR ?? ''),
                'days' => (int) ($r->rapor_gun_sayisi ?? 0),
                'status' => (string) ($r->onay_durumu ?? 'basarili'),
                'approved_at' => (string) ($r->onay_tarihi ?? $r->created_at ?? ''),
            ];
        }
    }

    mobileJson([
        'success' => true,
        'summary' => $summary,
        'subscription' => $subscription,
        'recent_approved' => $recentApproved,
        'workplace' => mobileActiveWorkplace(),
    ]);
} catch (Throwable $e) {
    mobileFail('Dashboard', $e);
}
