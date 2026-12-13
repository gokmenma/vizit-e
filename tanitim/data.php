<?php

declare(strict_types=1);

namespace App\Tanitim;

class ViziteData
{
    public static function getStats(): array
    {
        return [
            ['value' => '15 Gün', 'label' => 'Ücretsiz Deneme İmkanı', 'icon' => 'sparkles'],
            ['value' => '100+', 'label' => 'Tek Panelden İşyeri Yönetimi', 'icon' => 'building-2'],
            ['value' => '%99.9', 'label' => 'SGK Servis Senkronizasyonu', 'icon' => 'activity'],
            ['value' => '7/24', 'label' => 'Anlık Rapor & Süre Takibi', 'icon' => 'shield-check'],
        ];
    }

    public static function getFeatures(): array
    {
        return [
            [
                'icon' => 'clock-alert',
                'badge' => 'Otomatik Çekim',
                'title' => 'Onay Bekleyen Raporlar',
                'desc' => 'Tüm mükellef veya şubelerinizin SGK sistemine düşen iş göremezlik raporlarını tek ekranda listeleyin, son onay tarihini kaçırmayın.',
                'accent' => 'indigo',
            ],
            [
                'icon' => 'check-circle-2',
                'badge' => 'Tek Tıkla İşlem',
                'title' => 'Hızlı & Toplu Rapor Onaylama',
                'desc' => 'Çalışanların istirahat sürelerini ve çalışmadı/çalıştı bildirimlerini SGK portallarında vakit kaybetmeden saniyeler içinde onaylayın.',
                'accent' => 'emerald',
            ],
            [
                'icon' => 'alert-triangle',
                'badge' => 'Yasal Süre Koruması',
                'title' => 'İş Kazası Bildirimleri',
                'desc' => '3 iş günü yasal süresi kritik olan iş kazası bildirimlerini doğrudan web servis üzerinden hatasız oluşturun ve takip edin.',
                'accent' => 'amber',
            ],
            [
                'icon' => 'calculator',
                'badge' => 'Finansal Uyum',
                'title' => 'Mahsuplaşma İşlemleri',
                'desc' => 'SGK iş göremezlik ödenekleri ile personel maaş kesinti/mahsuplaşma kayıtlarını düzenli olarak yönetin ve raporlayın.',
                'accent' => 'blue',
            ],
            [
                'icon' => 'file-plus-2',
                'badge' => 'Esnek Giriş',
                'title' => 'Manuel Rapor Bildirimi',
                'desc' => 'Kağıt ortamında veya özel durumlarda gelen istirahat raporlarını manuel olarak sisteme işleyip arşiv bütünlüğünü koruyun.',
                'accent' => 'violet',
            ],
            [
                'icon' => 'building',
                'badge' => 'Müşavir & İK Dostu',
                'title' => 'Çoklu İşyeri & Alt Kullanıcı',
                'desc' => 'Excel ile toplu işyeri aktarın, alt kullanıcılarınıza rol ve firma bazlı yetki vererek ekip çalışmasını güvenle ölçeklendirin.',
                'accent' => 'rose',
            ],
        ];
    }

    public static function getWorkflowSteps(): array
    {
        return [
            [
                'step' => '01',
                'title' => 'İşyerlerinizi Bağlayın',
                'desc' => 'SGK işyeri sicil ve web servis bilgilerinizi tek seferde tanımlayın veya Excel şablonuyla yüzlerce firmayı saniyeler içinde içeri aktarın.',
                'icon' => 'upload-cloud',
            ],
            [
                'step' => '02',
                'title' => 'Raporları Anlık İzleyin',
                'desc' => 'Sistem tüm işyerlerinizdeki onay bekleyen, onaylanan, iptal edilen ve arşive alınan raporları tek merkezde sizin için toplar.',
                'icon' => 'radar',
            ],
            [
                'step' => '03',
                'title' => 'Cezasız & Hızlı Onaylayın',
                'desc' => 'İdari para cezası riskini sıfıra indirin. Tek tıkla rapor onaylarını tamamlayın, mahsuplaşma ve iş kazası süreçlerini güvenle yönetin.',
                'icon' => 'shield-check',
            ],
        ];
    }

    /**
     * Abonelik paketlerini PDO / AbonelikPaketModel üzerinden çeker.
     * Veritabanına erişilemezse güvenli fallback listesi döner.
     */
    public static function getPackages(): array
    {
        $packages = [];
        try {
            $rootDir = dirname(__DIR__);
            require_once $rootDir . '/Models/Model.php';
            require_once $rootDir . '/Models/AbonelikPaketModel.php';

            $model = new \Models\AbonelikPaketModel();
            $rows = $model->all();
            if (is_array($rows) && count($rows) > 0) {
                foreach ($rows as $row) {
                    $price = (float) ($row->fiyat ?? 0);
                    $name = (string) ($row->ad ?? '');
                    if ($price <= 0 || stripos($name, 'deneme') !== false) {
                        continue;
                    }
                    $featuresRaw = (string) ($row->ozellikler ?? '');
                    $features = array_values(array_filter(array_map('trim', explode(';', $featuresRaw))));
                    $packages[] = [
                        'id' => (int) $row->id,
                        'name' => $name,
                        'price' => $price,
                        'duration' => (int) ($row->sure ?? 30),
                        'firm_limit' => (int) ($row->firma_hakki ?? 0),
                        'subuser_limit' => (int) ($row->alt_kullanici_hakki ?? 0),
                        'features' => $features,
                        'is_popular' => stripos($name, 'Standart') !== false || stripos($name, 'Full') !== false && (int) ($row->firma_hakki ?? 0) === 25,
                    ];
                }
            }
        } catch (\Throwable $e) {
            error_log('[Tanitim ViziteData] Paket çekme hatası: ' . $e->getMessage());
        }

        if (!empty($packages)) {
            return $packages;
        }

        return [
            [
                'id' => 1,
                'name' => 'Başlangıç Paketi',
                'price' => 250.0,
                'duration' => 30,
                'firm_limit' => 5,
                'subuser_limit' => 3,
                'features' => ['5 Adet Firma Hakkı', 'Tüm Web Servisleri', 'Anlık Durum Takibi'],
                'is_popular' => false,
            ],
            [
                'id' => 2,
                'name' => 'Standart Paketi',
                'price' => 500.0,
                'duration' => 30,
                'firm_limit' => 10,
                'subuser_limit' => 3,
                'features' => ['10 Adet Firma Hakkı', 'Tüm Web Servisleri', 'Anlık Durum Takibi'],
                'is_popular' => true,
            ],
            [
                'id' => 3,
                'name' => 'Full Paket',
                'price' => 750.0,
                'duration' => 30,
                'firm_limit' => 25,
                'subuser_limit' => 3,
                'features' => ['25 Adet Firma Hakkı', 'Tüm Web Servisleri', 'Anlık Durum Takibi'],
                'is_popular' => false,
            ],
            [
                'id' => 5,
                'name' => 'Müşavir Paketi',
                'price' => 1000.0,
                'duration' => 30,
                'firm_limit' => 100,
                'subuser_limit' => 3,
                'features' => ['100 Adet Firma Hakkı', 'Tüm Web Servisleri', 'Anlık Durum Takibi'],
                'is_popular' => false,
            ],
        ];
    }

    public static function getFaqs(): array
    {
        return [
            [
                'q' => 'Vizit-e nedir ve kimler kullanabilir?',
                'a' => 'Vizit-e; Serbest Muhasebeci Mali Müşavirler (SMMM), insan kaynakları departmanları ve çok şubeli işletmelerin SGK E-Vizite sistemindeki iş göremezlik raporlarını, iş kazası bildirimlerini ve mahsuplaşma süreçlerini tek bir modern panelden yönetmelerini sağlayan bulut tabanlı otomasyon platformudur.',
            ],
            [
                'q' => '15 Günlük Ücretsiz Deneme Paketi neleri kapsar?',
                'a' => 'Kayıt olduğunuzda hiçbir kredi kartı bilgisi girmeden 15 gün boyunca 2 firmaya kadar tüm SGK web servislerini, rapor sorgulama ve onaylama modüllerini ücretsiz olarak test edebilirsiniz.',
            ],
            [
                'q' => 'SGK şifrelerim ve verilerim güvende mi?',
                'a' => 'Evet. Tüm hassas veriler, kimlik numaraları ve SGK erişim anahtarları endüstri standardı AES-256 şifreleme ile korunur. Bağlantılar uçtan uca TLS/SSL üzerinden gerçekleştirilir.',
            ],
            [
                'q' => 'Birden fazla mükellefi veya şubeyi nasıl ekleyebilirim?',
                'a' => 'Yönetim panelindeki "İşyerlerim" modülü üzerinden tek tek firma ekleyebileceğiniz gibi, hazır Excel şablonunu kullanarak yüzlerce mükellefi saniyeler içinde toplu olarak sisteme aktarabilirsiniz.',
            ],
            [
                'q' => 'Alt kullanıcı tanımlayıp yetki kısıtlaması yapabilir miyim?',
                'a' => 'Tüm ücretli paketlerimizde ekip arkadaşlarınız için alt kullanıcı hesapları oluşturabilir, her personelin yalnızca yetkili olduğu firmaları görmesini ve işlem yapmasını sağlayabilirsiniz.',
            ],
            [
                'q' => 'Mevcut uygulamaya nereden giriş yapacağım?',
                'a' => 'Üst menüdeki "Uygulamaya Giriş" butonunu kullanarak doğrudan uygulama paneline (app.vizit-e.com.tr) yönlendirilir ve mevcut hesabınızla oturum açabilirsiniz.',
            ],
        ];
    }
}
