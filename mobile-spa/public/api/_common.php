<?php
declare(strict_types=1);

$GLOBALS['__viziteProjectRoot'] = null;
foreach ([dirname(__DIR__, 3), dirname(__DIR__, 4), dirname(__DIR__, 2)] as $candidate) {
    if (is_file($candidate . '/vendor/autoload.php') && is_file($candidate . '/config.php')) {
        $GLOBALS['__viziteProjectRoot'] = $candidate;
        break;
    }
}

if ($GLOBALS['__viziteProjectRoot'] !== null) {
    require_once $GLOBALS['__viziteProjectRoot'] . '/vendor/autoload.php';
}

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? null) === '443');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

use App\Helper\Security;
use Models\KullaniciIsyeriModel;

function mobileJson(array $payload, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function mobileFail(string $label, Throwable $e, int $status = 500): void
{
    error_log('Mobile ' . $label . ' API Error: ' . $e->getMessage());
    mobileJson(['success' => false, 'message' => 'İşlem tamamlanamadı.'], $status);
}

function mobileCsrfToken(): string
{
    if (empty($_SESSION['mobile_csrf_token']) || !is_string($_SESSION['mobile_csrf_token'])) {
        $_SESSION['mobile_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['mobile_csrf_token'];
}

function mobileVerifyCsrf(): void
{
    $provided = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $expected = $_SESSION['mobile_csrf_token'] ?? '';
    if ($expected === '' || !is_string($provided) || !hash_equals($expected, $provided)) {
        mobileJson([
            'success' => false,
            'message' => 'Güvenlik doğrulaması başarısız oldu. Sayfayı yenileyip tekrar deneyin.',
            'csrf_token' => mobileCsrfToken(),
        ], 419);
    }
}

function mobileReadJsonBody(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function mobileDecryptId(string $encryptedOrNumeric): int
{
    $val = trim($encryptedOrNumeric);
    if ($val === '') {
        return 0;
    }
    if (ctype_digit($val)) {
        return (int) $val;
    }
    $dec = Security::decrypt($val);
    if ($dec === null || !ctype_digit((string) $dec)) {
        return 0;
    }
    return (int) $dec;
}

function mobileMaskTc(?string $rawTc): string
{
    $tc = preg_replace('/\D+/', '', (string) $rawTc);
    if (strlen($tc) !== 11) {
        return $tc !== '' ? $tc : '-';
    }
    return substr($tc, 0, 3) . '*****' . substr($tc, -3);
}

function mobileIsAuthenticated(): bool
{
    return !empty($_SESSION['kullanici_id']);
}

function mobileGetWorkplaces(): array
{
    if (!mobileIsAuthenticated()) {
        return [];
    }
    $userId = (int) $_SESSION['kullanici_id'];
    $role = (string) ($_SESSION['role'] ?? 'user');
    $user = $_SESSION['user'] ?? null;

    $isyeriModel = new KullaniciIsyeriModel();
    $rows = [];

    if ($role === 'user') {
        $idsStr = is_object($user) ? ($user->yetkili_oldugu_isyeri_ids ?? '') : '';
        $ids = array_values(array_filter(array_map('intval', explode(',', (string) $idsStr))));
        if ($ids !== []) {
            $rows = $isyeriModel->altKullanicininYetkiliOlduguIsyerleri($ids);
        }
    } else {
        $rows = $isyeriModel->findByUserId($userId);
    }

    $result = [];
    foreach ($rows as $row) {
        if ((int) ($row->aktif_mi ?? 1) !== 1) {
            continue;
        }
        $result[] = [
            'id' => (int) $row->id,
            'enc_id' => Security::encrypt((string) $row->id),
            'firma_adi' => (string) ($row->firma_adi ?? ''),
            'isyeri_kodu' => (string) ($row->isyeri_kodu ?? ''),
            'kullanici_kodu' => (string) ($row->kullanici_kodu ?? ''),
            'varsayilan_mi' => (int) ($row->varsayilan_mi ?? 0) === 1,
            'otomatik_rapor_onay' => (int) ($row->otomatik_rapor_onay ?? 0) === 1,
            'mahsuplasma_protokolu' => (int) ($row->mahsuplasma_protokolu ?? 0) === 1,
        ];
    }

    return $result;
}

function mobileActiveWorkplace(): ?array
{
    if (empty($_SESSION['isyeri_id'])) {
        return null;
    }
    return [
        'id' => (int) $_SESSION['isyeri_id'],
        'firma_adi' => (string) ($_SESSION['firma_adi'] ?? ''),
        'isyeri_kodu' => (string) ($_SESSION['isyeriKodu'] ?? $_SESSION['isyeri_kodu'] ?? ''),
        'kullanici_kodu' => (string) ($_SESSION['kullaniciAdi'] ?? ''),
    ];
}

function mobilePermissions(): array
{
    $role = (string) ($_SESSION['role'] ?? 'user');
    $isManager = in_array($role, ['admin', 'superadmin', 'yonetici'], true);

    return [
        'dashboard' => true,
        'reports' => true,
        'notifications' => true,
        'mahsuplastirma' => true,
        'workplaces' => $isManager,
        'users' => $isManager,
        'profile' => true,
    ];
}

function mobileSessionPayload(): array
{
    $authenticated = mobileIsAuthenticated();
    $userObj = $_SESSION['user'] ?? null;

    $user = null;
    if ($authenticated) {
        $fullName = '';
        if (is_object($userObj)) {
            $fullName = trim(($userObj->ad ?? '') . ' ' . ($userObj->soyad ?? ''));
            if ($fullName === '') {
                $fullName = (string) ($userObj->ad_soyad ?? $userObj->kullanici_adi ?? '');
            }
        }
        $user = [
            'id' => (int) $_SESSION['kullanici_id'],
            'username' => (string) ($_SESSION['kullanici_adi'] ?? ''),
            'name' => $fullName !== '' ? $fullName : (string) ($_SESSION['kullanici_adi'] ?? 'Kullanıcı'),
            'email' => is_object($userObj) ? (string) ($userObj->eposta ?? $userObj->email ?? '') : '',
            'phone' => is_object($userObj) ? (string) ($userObj->telefon ?? '') : '',
            'role' => (string) ($_SESSION['role'] ?? 'user'),
        ];
    }

    return [
        'success' => true,
        'authenticated' => $authenticated,
        'csrf_token' => mobileCsrfToken(),
        'user' => $user,
        'firma' => $authenticated ? mobileActiveWorkplace() : null,
        'firmalar' => $authenticated ? mobileGetWorkplaces() : [],
        'permissions' => $authenticated ? mobilePermissions() : [],
    ];
}

function mobileApiBoot(string $label, bool $requireFirma = false, bool $requireManager = false): array
{
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

    if ($GLOBALS['__viziteProjectRoot'] === null) {
        error_log('Mobile ' . $label . ' API: project root bulunamadı.');
        mobileJson(['success' => false, 'message' => 'Sistem yapılandırma hatası oluştu.'], 500);
    }

    $method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
    if (!in_array($method, ['GET', 'POST'], true)) {
        mobileJson(['success' => false, 'message' => 'Geçersiz istek yöntemi.'], 405);
    }

    if (!mobileIsAuthenticated()) {
        mobileJson(['success' => false, 'message' => 'Oturum bulunamadı veya süresi doldu.'], 401);
    }

    if ($requireManager) {
        $role = (string) ($_SESSION['role'] ?? 'user');
        if (!in_array($role, ['admin', 'superadmin', 'yonetici'], true)) {
            mobileJson(['success' => false, 'message' => 'Bu işlem için yönetici yetkisi gerekir.'], 403);
        }
    }

    if ($requireFirma && empty($_SESSION['isyeri_id'])) {
        mobileJson([
            'success' => false,
            'code' => 'NO_WORKPLACE',
            'message' => 'Devam etmek için önce bir işyeri seçmelisiniz.',
        ], 422);
    }

    $body = [];
    if ($method === 'POST') {
        mobileVerifyCsrf();
        $contentType = strtolower((string) ($_SERVER['CONTENT_TYPE'] ?? ''));
        if (str_contains($contentType, 'application/json')) {
            $body = mobileReadJsonBody();
        } else {
            $body = $_POST;
        }
    }

    return $body;
}
