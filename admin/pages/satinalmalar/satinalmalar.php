<?php
if (file_exists(__DIR__ . '/../../../autoload.php')) {
    require_once __DIR__ . '/../../../autoload.php';
}
require_once __DIR__ . '/../../autoload.php';

use Admin\Models\PurchaseModel;
use Admin\Models\PackageModel;
use Admin\Models\UserModel;

$purchaseModel = new PurchaseModel();
$paketModel = new PackageModel();
$userModel = new UserModel();

// Fetch Packages (for selection)
$paketler = $paketModel->all();

// Fetch Purchases
$abonelikler = $purchaseModel->getPurchases();

// Fetch All Users (for Add Purchase modal)
$kullanicilar = $userModel->getMainUsers();

// Pre-process users to fix "0" or empty names
foreach ($kullanicilar as $user) {
    if (empty($user->adi_soyadi) || $user->adi_soyadi == '0') {
        $user->display_name = $user->kullanici_adi;
    } else {
        $user->display_name = $user->adi_soyadi;
    }
}
?>

<style>
.pulse-dot {
    position: relative;
}
.pulse-dot::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: inherit;
    animation: pulse-ring 1.4s cubic-bezier(0.24, 0, 0.38, 1) infinite;
}
@keyframes pulse-ring {
    0% { transform: scale(0.6); opacity: 1; }
    80%, 100% { transform: scale(2.8); opacity: 0; }
}
dialog {
    position: fixed !important;
    top: 50% !important;
    left: 50% !important;
    transform: translate(-50%, -50%) !important;
    margin: 0 !important;
    max-width: 90vw !important;
}
dialog::backdrop {
    background: rgba(0, 0, 0, 0.4) !important;
    backdrop-filter: blur(4px) !important;
    -webkit-backdrop-filter: blur(4px) !important;
}
</style>

<div class="animate-in" style="display: flex; flex-direction: column; flex: 1; min-height: 0;">
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
        <div>
            <h1 style="font-size: 1.875rem; font-weight: 700; letter-spacing: -0.025em; margin: 0;">Satın Almalar & Abonelikler</h1>
            <p style="color: #71717a; font-size: 0.875rem; margin-top: 0.25rem;">Tüm abonelik işlemlerini ve satın alma geçmişini buradan takip edebilirsiniz.</p>
        </div>
        <button class="btn btn-primary" onclick="document.getElementById('add-purchase-modal').showModal()">
            <i data-lucide="shopping-bag" style="width: 16px;"></i> Yeni İşlem Ekle
        </button>
    </div>

    <div class="card dt-container" style="padding: 0; overflow: hidden; flex: 1; display: flex; flex-direction: column;">
        <div class="dt-header">
            <div style="font-weight: 600;">İşlem Listesi</div>
            <div class="dt-actions">
                <div class="dt-search-wrapper">
                    <i data-lucide="search" style="position: absolute; left: 0.75rem; top: 50%; transform: translateY(-50%); width: 16px; color: #71717a; z-index: 10;"></i>
                    <input type="text" id="purchase-search" class="dt-search-input" placeholder="Satın alma ara..." onkeyup="App.DataTable.search('purchase-search', '.purchase-row', '.user-cell', '.package-cell')">
                </div>
            </div>
        </div>
        
        <div class="table-container" style="flex: 1; min-height: 0;">
            <table class="data-table" id="purchases-table" style="min-width: 900px;">
                <thead>
                    <tr>
                        <th class="sortable" style="width: 80px;">ID</th>
                        <th class="sortable" style="width: 250px;">Kullanıcı</th>
                        <th class="sortable" style="width: 150px;">Paket</th>
                        <th class="sortable" style="width: 180px;">Başlangıç / Bitiş</th>
                        <th class="sortable" style="width: 120px;">Tutar</th>
                        <th style="width: 120px;">Durum</th>
                        <th style="text-align: right;">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($abonelikler as $row): ?>
                    <tr class="purchase-row">
                        <td style="color: var(--muted-foreground); font-family: monospace; font-size: 0.75rem;">#<?php echo $row->id; ?></td>
                        <td class="user-cell">
                            <div style="display: flex; flex-direction: column;">
                                <span style="font-weight: 600; color: var(--foreground); cursor: pointer;" 
                                      onclick="openEditSubscriberModal(this)"
                                      data-id="<?php echo \App\Helper\Security::encrypt($row->kullanici_id); ?>"
                                      data-purchase-id="<?php echo \App\Helper\Security::encrypt($row->id); ?>"
                                      data-name="<?php echo htmlspecialchars($row->ad_soyad ?? $row->kullanici_adi); ?>"
                                      data-email="<?php echo htmlspecialchars($row->email); ?>"
                                      data-package="<?php echo $row->current_package_id; ?>"
                                      data-firma-hakki="<?php echo $row->firma_hakki; ?>"
                                      data-alt-kullanici-hakki="<?php echo $row->alt_kullanici_hakki; ?>"
                                      data-start-date="<?php echo $row->baslangic_tarihi; ?>"
                                      data-end-date="<?php echo $row->bitis_tarihi; ?>">
                                    <?php echo !empty($row->ad_soyad) ? $row->ad_soyad : $row->kullanici_adi; ?>
                                </span>
                                <span style="font-size: 0.75rem; color: var(--muted-foreground);">@<?php echo $row->kullanici_adi; ?></span>
                            </div>
                        </td>
                        <td class="package-cell">
                            <span class="badge badge-secondary" style="font-weight: 600;">
                                <?php echo $row->paket_adi; ?>
                            </span>
                        </td>
                        <td style="font-size: 0.8125rem; color: #3f3f46;">
                            <div style="display: flex; flex-direction: column;">
                                <span><?php echo date('d.m.Y', strtotime($row->baslangic_tarihi)); ?></span>
                                <span style="font-size: 0.75rem; color: var(--muted-foreground);"><?php echo date('d.m.Y', strtotime($row->bitis_tarihi)); ?></span>
                            </div>
                        </td>
                        <td style="font-weight: 700; color: var(--foreground);">₺<?php echo number_format($row->fiyat ?? 0, 0); ?></td>
                        <td>
                            <?php
                            $isExpired = !empty($row->bitis_tarihi) && strtotime($row->bitis_tarihi) < strtotime(date('Y-m-d'));
                            ?>
                            <?php if ($row->durum == 'aktif' && $isExpired): ?>
                                <span class="badge" style="background: #fef2f2; color: #b91c1c; border: 1px solid #fee2e2; display: inline-flex; align-items: center; gap: 0.375rem;">
                                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #ef4444;"></span>
                                    Süresi Doldu
                                </span>
                            <?php elseif ($row->durum == 'aktif'): ?>
                                <span class="badge badge-success" style="background: #f0fdf4; color: #15803d; border: 1px solid #dcfce7; display: inline-flex; align-items: center; gap: 0.375rem;">
                                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #22c55e;"></span>
                                    Aktif
                                </span>
                            <?php elseif ($row->durum == 'onay_bekliyor' || $row->durum == 'onay_bekleyen'): ?>
                                <span class="badge" style="background: rgba(245, 158, 11, 0.1); color: #d97706; border: 1px solid rgba(245, 158, 11, 0.25); display: inline-flex; align-items: center; gap: 0.375rem; font-weight: 600;">
                                    <span class="pulse-dot" style="width: 6px; height: 6px; border-radius: 50%; background: #d97706; display: inline-block;"></span>
                                    Onay Bekliyor
                                </span>
                            <?php else: ?>
                                <span class="badge badge-secondary" style="background: #f4f4f5; color: #71717a; border: 1px solid #e4e4e7;"><?php echo ucfirst($row->durum); ?></span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                                <?php if ($row->durum == 'onay_bekliyor' || $row->durum == 'onay_bekleyen'): ?>
                                    <button class="btn-icon-outline" title="Onayla" 
                                            onclick="approvePurchase(<?php echo $row->id; ?>)"
                                            style="border-color: #22c55e; color: #22c55e; background: rgba(34, 197, 94, 0.05);">
                                        <i data-lucide="check" style="color: #22c55e; width: 16px; height: 16px;"></i>
                                    </button>
                                <?php endif; ?>
                                <button class="btn-icon-outline" title="Düzenle" 
                                        onclick="openEditSubscriberModal(this)"
                                        data-id="<?php echo \App\Helper\Security::encrypt($row->kullanici_id); ?>"
                                        data-purchase-id="<?php echo \App\Helper\Security::encrypt($row->id); ?>"
                                        data-name="<?php echo htmlspecialchars($row->ad_soyad ?? $row->kullanici_adi); ?>"
                                        data-email="<?php echo htmlspecialchars($row->email); ?>"
                                        data-package="<?php echo $row->current_package_id; ?>"
                                        data-firma-hakki="<?php echo $row->firma_hakki; ?>"
                                        data-alt-kullanici-hakki="<?php echo $row->alt_kullanici_hakki; ?>"
                                        data-start-date="<?php echo $row->baslangic_tarihi; ?>"
                                        data-end-date="<?php echo $row->bitis_tarihi; ?>">
                                    <i data-lucide="edit-2"></i>
                                </button>
                                <button class="btn-icon-outline" title="Sil" onclick="deletePurchase(<?php echo $row->id; ?>)">
                                    <i data-lucide="trash-2" style="color: #ef4444;"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="dt-footer">
            <div>Toplam <b><?php echo count($abonelikler); ?></b> işlem kayıtlı.</div>
            <div class="dt-pagination">
                <button class="dt-page-btn" disabled><i data-lucide="chevron-left" style="width: 14px;"></i></button>
                <button class="dt-page-btn active">1</button>
                <button class="dt-page-btn"><i data-lucide="chevron-right" style="width: 14px;"></i></button>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <dialog id="add-purchase-modal" class="card" style="width: 480px; padding: 0; border: none; border-radius: 12px; box-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.25);">
        <div style="padding: 1rem 1.5rem; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h2 style="font-size: 1rem; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                <i data-lucide="shopping-cart" style="width: 18px;"></i> Yeni İşlem Ekle
            </h2>
            <button onclick="this.closest('dialog').close()" style="background: none; border: none; cursor: pointer; color: #71717a;"><i data-lucide="x" style="width: 20px;"></i></button>
        </div>
        <form id="add-purchase-form" style="padding: 1rem 1.5rem; display: flex; flex-direction: column; gap: 0.75rem;" onsubmit="event.preventDefault(); submitAddPurchase(this);">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Kullanıcı Seçin</label>
                <div class="custom-select" id="subscriber-select">
                    <button type="button" class="select-trigger btn-outline">
                        <span class="select-label truncate">Kullanıcı seçiniz...</span>
                        <i data-lucide="chevrons-up-down" style="width: 14px; opacity: 0.5;"></i>
                    </button>
                    <div class="select-popover" popover="manual">
                        <header>
                            <i data-lucide="search" style="width: 14px; opacity: 0.5;"></i>
                            <input type="text" class="select-search" placeholder="Kullanıcı ara..." autocomplete="off">
                        </header>
                        <div class="select-options">
                            <?php foreach ($kullanicilar as $user): ?>
                                <div class="select-option" data-value="<?php echo $user->id; ?>">
                                    <div style="display: flex; flex-direction: column;">
                                        <span style="font-weight: 500;"><?php echo $user->display_name; ?></span>
                                        <span style="font-size: 0.75rem; color: #71717a;"><?php echo $user->email; ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <input type="hidden" name="kullanici_id" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Paket Seçin</label>
                <div class="custom-select" id="package-select">
                    <button type="button" class="select-trigger btn-outline">
                        <span class="select-label truncate">Paket seçiniz...</span>
                        <i data-lucide="chevrons-up-down" style="width: 14px; opacity: 0.5;"></i>
                    </button>
                    <div class="select-popover" popover="manual">
                        <header>
                            <i data-lucide="search" style="width: 14px; opacity: 0.5;"></i>
                            <input type="text" class="select-search" placeholder="Paket ara..." autocomplete="off">
                        </header>
                        <div class="select-options">
                            <?php foreach ($paketler as $p): ?>
                                <div class="select-option" data-value="<?php echo $p->id; ?>"><?php echo $p->ad; ?> (₺<?php echo number_format($p->fiyat, 0); ?>)</div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <input type="hidden" name="paket_id" required onchange="handlePackageChange(this.value)">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Firma Hakkı</label>
                    <input type="number" name="firma_hakki" id="add-firma-hakki" class="form-input" placeholder="30" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kullanıcı Hakkı</label>
                    <input type="number" name="alt_kullanici_hakki" id="add-alt-kullanici-hakki" class="form-input" placeholder="3" required>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Başlangıç Tarihi</label>
                    <input type="date" name="baslangic_tarihi" class="form-input" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Bitiş Tarihi</label>
                    <input type="date" name="bitis_tarihi" class="form-input" value="<?php echo date('Y-m-d', strtotime('+30 days')); ?>" required>
                </div>
            </div>
            <div style="display: flex; gap: 0.75rem; margin-top: 0.5rem;">
                <button type="button" class="btn btn-outline" style="flex: 1;" onclick="this.closest('dialog').close()">Vazgeç</button>
                <button type="submit" class="btn btn-primary" style="flex: 1;">İşlemi Kaydet</button>
            </div>
        </form>
    </dialog>

    <dialog id="edit-subscriber-modal" class="card" style="width: 480px; padding: 0; border: none; border-radius: 12px; box-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.25);">
        <div style="padding: 1rem 1.5rem; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h2 style="font-size: 1rem; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                <i data-lucide="shopping-cart" style="width: 18px;"></i> İşlem Düzenle
            </h2>
            <button onclick="this.closest('dialog').close()" style="background: none; border: none; cursor: pointer; color: #71717a;"><i data-lucide="x" style="width: 20px;"></i></button>
        </div>
        <form id="edit-subscriber-form" style="padding: 1rem 1.5rem; display: flex; flex-direction: column; gap: 0.75rem;" onsubmit="event.preventDefault(); submitEditSubscriber(this);">
            <input type="hidden" id="sub-edit-id" name="id">
            <input type="hidden" id="sub-edit-purchase-id" name="subscription_id">
            
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Kullanıcı</label>
                <div class="custom-select disabled" id="edit-user-select" style="opacity: 0.7; pointer-events: none;">
                    <button type="button" class="select-trigger btn-outline">
                        <span class="select-label truncate">Kullanıcı seçiniz...</span>
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Paket Seçin</label>
                <div class="custom-select" id="edit-package-select">
                    <button type="button" class="select-trigger btn-outline">
                        <span class="select-label truncate">Paket seçiniz...</span>
                        <i data-lucide="chevrons-up-down" style="width: 14px; opacity: 0.5;"></i>
                    </button>
                    <div class="select-popover" popover="manual">
                        <header>
                            <i data-lucide="search" style="width: 14px; opacity: 0.5;"></i>
                            <input type="text" class="select-search" placeholder="Paket ara..." autocomplete="off">
                        </header>
                        <div class="select-options">
                            <?php foreach ($paketler as $p): ?>
                                <div class="select-option" data-value="<?php echo $p->id; ?>"><?php echo $p->ad; ?> (₺<?php echo number_format($p->fiyat, 0); ?>)</div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <input type="hidden" id="sub-edit-package" name="paket_id" required onchange="handleEditPackageChange(this.value)">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Firma Hakkı</label>
                    <input type="number" id="sub-edit-firma-hakki" name="firma_hakki" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kullanıcı Hakkı</label>
                    <input type="number" id="sub-edit-alt-kullanici-hakki" name="alt_kullanici_hakki" class="form-input" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Başlangıç Tarihi</label>
                    <input type="date" id="sub-edit-start-date" name="baslangic_tarihi" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Bitiş Tarihi</label>
                    <input type="date" id="sub-edit-end-date" name="bitis_tarihi" class="form-input" required>
                </div>
            </div>

            <div style="display: flex; gap: 0.75rem; margin-top: 0.5rem;">
                <button type="button" class="btn btn-outline" style="flex: 1;" onclick="this.closest('dialog').close()">Vazgeç</button>
                <button type="submit" class="btn btn-primary" style="flex: 1;">Güncelle</button>
            </div>
        </form>
    </dialog>

    <dialog id="confirm-delete-modal" class="card" style="width: 400px; padding: 0; border: none; border-radius: 12px; box-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.25);">
        <div style="padding: 1.5rem; text-align: center;">
            <div style="width: 48px; height: 48px; background: #fee2e2; color: #ef4444; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                <i data-lucide="alert-triangle" style="width: 24px;"></i>
            </div>
            <h2 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 0.5rem;">Kaydı Sil?</h2>
            <p style="color: #71717a; font-size: 0.875rem;">Bu satın alma kaydını silmek istediğinize emin misiniz? Bu işlem geri alınamaz.</p>
        </div>
        <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--border); display: flex; gap: 0.75rem; border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
            <button type="button" class="btn btn-outline" style="flex: 1;" onclick="this.closest('dialog').close()">Vazgeç</button>
            <button type="button" id="confirm-delete-btn" class="btn" style="flex: 1; background: #ef4444; color: white;">Evet, Sil</button>
        </div>
    </dialog>

    <dialog id="confirm-approve-modal" class="card" style="width: 400px; padding: 0; border: none; border-radius: 12px; box-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.25);">
        <div style="padding: 1.5rem; text-align: center;">
            <div style="width: 48px; height: 48px; background: #dcfce7; color: #22c55e; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                <i data-lucide="check-circle" style="width: 24px; color: #22c55e;"></i>
            </div>
            <h2 style="font-size: 1.125rem; font-weight: 700; margin-bottom: 0.5rem;">Aboneliği Onayla?</h2>
            <p style="color: #71717a; font-size: 0.875rem;">Bu satın alma kaydını onaylayarak aboneliği aktif hale getirmek istediğinize emin misiniz?</p>
        </div>
        <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--border); display: flex; gap: 0.75rem; border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
            <button type="button" class="btn btn-outline" style="flex: 1;" onclick="this.closest('dialog').close()">Vazgeç</button>
            <button type="button" id="confirm-approve-btn" class="btn" style="flex: 1; background: #22c55e; color: white;">Evet, Onayla</button>
        </div>
    </dialog>
</div>

<script>
    const availablePackages = <?php echo json_encode($paketler); ?>;

    if (window.lucide) {
        lucide.createIcons();
    }

    function handlePackageChange(paketId) {
        const paket = availablePackages.find(p => p.id == paketId);
        if (paket) {
            document.getElementById('add-firma-hakki').value = paket.firma_hakki || 30;
            document.getElementById('add-alt-kullanici-hakki').value = paket.alt_kullanici_hakki || 3;
            
            // Set bitis_tarihi dynamically based on paket.sure (days)
            const sure = parseInt(paket.sure) || 30;
            const startInput = document.querySelector('#add-purchase-form input[name="baslangic_tarihi"]');
            const refDate = startInput && startInput.value ? new Date(startInput.value) : new Date();
            refDate.setDate(refDate.getDate() + sure);
            const calculatedEnd = refDate.toISOString().split('T')[0];
            const endInput = document.querySelector('#add-purchase-form input[name="bitis_tarihi"]');
            if (endInput) {
                endInput.value = calculatedEnd;
                if (endInput._flatpickr) endInput._flatpickr.setDate(calculatedEnd);
            }
        }
    }

    async function submitAddPurchase(form) {
        if (!App.validateForm('add-purchase-form')) return;

        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<div class="spinner" style="width: 14px; height: 14px;"></div> İşleniyor...';

        try {
            const formData = new FormData(form);
            formData.append('action', 'create');

            const response = await fetch('abonelik-kaydet', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            const result = await response.json();

            if (result.success || result.status === 'success') {
                App.toast('success', 'Başarılı', result.message || 'Satın alma işlemi başarıyla kaydedildi.');
                document.getElementById('add-purchase-modal').close();
                form.reset();
                setTimeout(() => App.refreshContent(), 500);
            } else {
                App.toast('error', 'Hata', result.message || 'Bir hata oluştu.');
            }
        } catch (error) {
            console.error('Error:', error);
            App.toast('error', 'Hata', 'Sunucuya bağlanılamadı.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    }

    function handleEditPackageChange(paketId) {
        const paket = availablePackages.find(p => p.id == paketId);
        if (paket) {
            document.getElementById('sub-edit-firma-hakki').value = paket.firma_hakki || 30;
            document.getElementById('sub-edit-alt-kullanici-hakki').value = paket.alt_kullanici_hakki || 3;
            
            // Set bitis_tarihi dynamically based on paket.sure (days)
            const sure = parseInt(paket.sure) || 30;
            const startInput = document.getElementById('sub-edit-start-date');
            const refDate = startInput && startInput.value ? new Date(startInput.value) : new Date();
            refDate.setDate(refDate.getDate() + sure);
            const calculatedEnd = refDate.toISOString().split('T')[0];
            const endInput = document.getElementById('sub-edit-end-date');
            if (endInput) {
                endInput.value = calculatedEnd;
                if (endInput._flatpickr) endInput._flatpickr.setDate(calculatedEnd);
            }
        }
    }

    function openEditSubscriberModal(el) {
        document.getElementById('sub-edit-id').value = el.dataset.id;
        document.getElementById('sub-edit-purchase-id').value = el.dataset.purchaseId;
        
        // User Label Update
        const userSelect = document.getElementById('edit-user-select');
        userSelect.querySelector('.select-label').textContent = el.dataset.name + ' (' + el.dataset.email + ')';

        // Package Select Update
        const pkgId = el.dataset.package;
        const pkgSelect = document.getElementById('edit-package-select');
        const pkgInput = pkgSelect.querySelector('input[type="hidden"]');
        const pkgLabel = pkgSelect.querySelector('.select-label');
        const pkgOption = pkgSelect.querySelector(`.select-option[data-value="${pkgId}"]`);
        
        pkgInput.value = pkgId;
        pkgLabel.textContent = pkgOption ? pkgOption.textContent.trim() : 'Paket seçiniz...';
        pkgSelect.querySelectorAll('.select-option').forEach(opt => opt.classList.toggle('selected', opt.dataset.value == pkgId));

        document.getElementById('sub-edit-firma-hakki').value = el.dataset.firmaHakki;
        document.getElementById('sub-edit-alt-kullanici-hakki').value = el.dataset.altKullaniciHakki;
        
        // Date Update
        const startDate = el.dataset.startDate;
        const endDate = el.dataset.endDate;
        
        const startInput = document.getElementById('sub-edit-start-date');
        if (startDate && startDate !== '0000-00-00') {
            startInput.value = startDate;
            if (startInput._flatpickr) startInput._flatpickr.setDate(startDate);
        } else {
            const today = new Date().toISOString().split('T')[0];
            startInput.value = today;
            if (startInput._flatpickr) startInput._flatpickr.setDate(today);
        }
        
        const endInput = document.getElementById('sub-edit-end-date');
        if (endDate && endDate !== '0000-00-00') {
            endInput.value = endDate;
            if (endInput._flatpickr) endInput._flatpickr.setDate(endDate);
        } else {
            const pkgId = el.dataset.package;
            const paket = availablePackages.find(p => p.id == pkgId);
            const sure = paket ? parseInt(paket.sure) : 30;
            const refDate = (startDate && startDate !== '0000-00-00') ? new Date(startDate) : new Date();
            refDate.setDate(refDate.getDate() + sure);
            const calculatedEnd = refDate.toISOString().split('T')[0];
            endInput.value = calculatedEnd;
            if (endInput._flatpickr) endInput._flatpickr.setDate(calculatedEnd);
        }

        document.getElementById('edit-subscriber-modal').showModal();
    }

    async function submitEditSubscriber(form) {
        if (!App.validateForm('edit-subscriber-form')) return;

        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<div class="spinner" style="width: 14px; height: 14px;"></div> Kaydediliyor...';

        try {
            const formData = new FormData(form);
            formData.append('action', 'admin-kullanici-guncelle');
            // Form verileri name attributeleri üzerinden zaten otomatik alınacak

            const response = await fetch('admin-kullanici-guncelle', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            const result = await response.json();

            if (result.success || result.status === 'success') {
                App.toast('success', 'Başarılı', result.message || 'Satın alma işlemi güncellendi.');
                document.getElementById('edit-subscriber-modal').close();
                setTimeout(() => App.refreshContent(), 500);
            } else {
                App.toast('error', 'Hata', result.message || 'Bir hata oluştu.');
            }
        } catch (error) {
            console.error('Error:', error);
            App.toast('error', 'Hata', 'Sunucuya bağlanılamadı.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    }

    function deletePurchase(id) {
        const modal = document.getElementById('confirm-delete-modal');
        const confirmBtn = document.getElementById('confirm-delete-btn');
        
        modal.showModal();
        
        confirmBtn.onclick = async () => {
            const originalText = confirmBtn.innerHTML;
            confirmBtn.disabled = true;
            confirmBtn.innerHTML = '<div class="spinner" style="width: 14px; height: 14px;"></div>';

            try {
                const formData = new FormData();
                formData.append('id', id);
                formData.append('action', 'delete');

                const response = await fetch('satinalma-sil', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });

                const result = await response.json();

                if (result.success) {
                    App.toast('success', 'Başarılı', result.message);
                    modal.close();
                    setTimeout(() => App.refreshContent(), 500);
                } else {
                    App.toast('error', 'Hata', result.message || 'Bir hata oluştu.');
                }
            } catch (error) {
                console.error('Error:', error);
                App.toast('error', 'Hata', 'Sunucuya bağlanılamadı.');
            } finally {
                confirmBtn.disabled = false;
                confirmBtn.innerHTML = originalText;
            }
        };
    }

    function approvePurchase(id) {
        const modal = document.getElementById('confirm-approve-modal');
        const confirmBtn = document.getElementById('confirm-approve-btn');
        
        modal.showModal();
        
        confirmBtn.onclick = async () => {
            const originalText = confirmBtn.innerHTML;
            confirmBtn.disabled = true;
            confirmBtn.innerHTML = '<div class="spinner" style="width: 14px; height: 14px;"></div>';

            try {
                const formData = new FormData();
                formData.append('id', id);
                formData.append('action', 'approve');

                const response = await fetch('satinalma-onayla', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });

                const result = await response.json();

                if (result.success) {
                    App.toast('success', 'Başarılı', result.message);
                    modal.close();
                    setTimeout(() => App.refreshContent(), 500);
                } else {
                    App.toast('error', 'Hata', result.message || 'Bir hata oluştu.');
                }
            } catch (error) {
                console.error('Error:', error);
                App.toast('error', 'Hata', 'Sunucuya bağlanılamadı.');
            } finally {
                confirmBtn.disabled = false;
                confirmBtn.innerHTML = originalText;
            }
        };
    }
</script>
