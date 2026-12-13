<?php
declare(strict_types=1);

require_once __DIR__ . '/_common.php';

use Core\Database;
use Core\Services\DatabaseLogger;
use Models\KullaniciIsyeriModel;
use Models\UserModel;

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

if ($GLOBALS['__viziteProjectRoot'] === null) {
    mobileJson(['success' => false, 'message' => 'Sistem yapılandırma hatası oluştu.'], 500);
}

$action = trim((string) ($_GET['action'] ?? 'session'));
$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

try {
    if ($action === 'session' && $method === 'GET') {
        mobileJson(mobileSessionPayload());
    }

    if ($method !== 'POST') {
        mobileJson(['success' => false, 'message' => 'Geçersiz istek yöntemi.'], 405);
    }

    mobileVerifyCsrf();
    $body = mobileReadJsonBody();

    if ($action === 'login') {
        $username = trim((string) ($body['username'] ?? ''));
        $password = (string) ($body['password'] ?? '');

        if ($username === '' || $password === '') {
            mobileJson(['success' => false, 'message' => 'Kullanıcı adı ve şifre zorunludur.'], 422);
        }

        $userModel = new UserModel();
        $user = $userModel->login($username);

        if (!$user || !password_verify($password, (string) $user->sifre)) {
            mobileJson(['success' => false, 'message' => 'Kullanıcı adı veya şifre hatalı.'], 401);
        }

        if (($user->durum ?? '') === 'Pasif') {
            mobileJson(['success' => false, 'message' => 'Hesabınız pasif durumda. Yöneticinizle iletişime geçin.'], 403);
        }

        session_regenerate_id(true);
        $_SESSION['mobile_csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['kullanici_id'] = (int) $user->id;
        $_SESSION['kullanici_adi'] = (string) $user->kullanici_adi;
        $_SESSION['role'] = (string) ($user->role ?? 'user');
        $_SESSION['yetkiler'] = (string) ($user->yetkiler ?? '');
        $_SESSION['user'] = $user;

        // Varsayılan veya ilk aktif işyerini seç
        $workplaces = mobileGetWorkplaces();
        $defaultWp = null;
        foreach ($workplaces as $wp) {
            if ($wp['varsayilan_mi']) {
                $defaultWp = $wp;
                break;
            }
        }
        if ($defaultWp === null && $workplaces !== []) {
            $defaultWp = $workplaces[0];
        }

        if ($defaultWp !== null) {
            $isyeriModel = new KullaniciIsyeriModel();
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare('SELECT * FROM kullanici_isyerleri WHERE id = ? LIMIT 1');
            $stmt->execute([$defaultWp['id']]);
            $row = $stmt->fetch(PDO::FETCH_OBJ);
            if ($row) {
                $_SESSION['isyeri_id'] = (int) $row->id;
                $_SESSION['firma_adi'] = (string) $row->firma_adi;
                $_SESSION['kullaniciAdi'] = (string) $row->kullanici_kodu;
                $_SESSION['isyeriKodu'] = (string) $row->isyeri_kodu;
                $_SESSION['wsSifre'] = (string) $row->isyeri_sifre;
            }
        }

        $logger = new DatabaseLogger('mobile-auth');
        $logger->success('Mobil SPA girişi yapıldı: ' . $user->kullanici_adi, ['user_id' => $user->id]);

        mobileJson(mobileSessionPayload());
    }

    if ($action === 'switch_firma') {
        if (!mobileIsAuthenticated()) {
            mobileJson(['success' => false, 'message' => 'Oturum bulunamadı.'], 401);
        }

        $targetId = (int) ($body['isyeri_id'] ?? 0);
        $allowed = mobileGetWorkplaces();
        $found = false;
        foreach ($allowed as $wp) {
            if ($wp['id'] === $targetId) {
                $found = true;
                break;
            }
        }

        if (!$found) {
            mobileJson(['success' => false, 'message' => 'Seçilen işyerine erişim yetkiniz yok.'], 403);
        }

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare('SELECT * FROM kullanici_isyerleri WHERE id = ? LIMIT 1');
        $stmt->execute([$targetId]);
        $row = $stmt->fetch(PDO::FETCH_OBJ);

        if (!$row) {
            mobileJson(['success' => false, 'message' => 'İşyeri bulunamadı.'], 404);
        }

        $_SESSION['isyeri_id'] = (int) $row->id;
        $_SESSION['firma_adi'] = (string) $row->firma_adi;
        $_SESSION['kullaniciAdi'] = (string) $row->kullanici_kodu;
        $_SESSION['isyeriKodu'] = (string) $row->isyeri_kodu;
        $_SESSION['wsSifre'] = (string) $row->isyeri_sifre;

        mobileJson(mobileSessionPayload());
    }

    if ($action === 'logout') {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        session_start();
        $_SESSION['mobile_csrf_token'] = bin2hex(random_bytes(32));
        mobileJson(mobileSessionPayload());
    }

    mobileJson(['success' => false, 'message' => 'Bilinmeyen işlem.'], 400);
} catch (Throwable $e) {
    mobileFail('Auth', $e);
}
