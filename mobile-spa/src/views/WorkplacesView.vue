<script setup>
import { onMounted, ref } from 'vue'
import { Building2, Check, Pencil, Plus, Trash2 } from '@lucide/vue'
import TopBar from '../components/TopBar.vue'
import ManageSheet from '../components/ManageSheet.vue'
import ConfirmDialog from '../components/ConfirmDialog.vue'
import { apiGet, apiPost } from '../services/api.js'
import { auth } from '../services/auth.js'
import { useToast } from '../composables/useToast.js'

const toast = useToast()
const loading = ref(true)
const error = ref('')
const items = ref([])
const remainingQuota = ref(0)
const canManage = ref(false)

const sheetOpen = ref(false)
const busy = ref(false)
const confirmDelete = ref(null)

const form = ref({
  enc_id: '',
  firma_adi: '',
  kullanici_kodu: '',
  isyeri_kodu: '',
  ws_sifre: '',
  varsayilan_mi: false,
  otomatik_rapor_onay: false,
  mahsuplasma_protokolu: false,
  otomatik_onay_eposta: '',
})

async function load() {
  loading.value = true
  error.value = ''
  try {
    const res = await apiGet('workplaces.php')
    items.value = res.items || []
    remainingQuota.value = res.remaining_quota ?? 0
    canManage.value = Boolean(res.can_manage)
  } catch (err) {
    error.value = err.message || 'İşyerleri alınamadı.'
  } finally {
    loading.value = false
  }
}

function openCreate() {
  form.value = {
    enc_id: '',
    firma_adi: '',
    kullanici_kodu: '',
    isyeri_kodu: '',
    ws_sifre: '',
    varsayilan_mi: false,
    otomatik_rapor_onay: false,
    mahsuplasma_protokolu: false,
    otomatik_onay_eposta: '',
  }
  sheetOpen.value = true
}

function openEdit(item) {
  form.value = {
    enc_id: item.enc_id,
    firma_adi: item.firma_adi,
    kullanici_kodu: item.kullanici_kodu,
    isyeri_kodu: item.isyeri_kodu,
    ws_sifre: '',
    varsayilan_mi: item.varsayilan_mi,
    otomatik_rapor_onay: item.otomatik_rapor_onay,
    mahsuplasma_protokolu: item.mahsuplasma_protokolu,
    otomatik_onay_eposta: item.otomatik_onay_eposta || '',
  }
  sheetOpen.value = true
}

async function selectWorkplace(item) {
  try {
    await auth.switchFirma(item.id)
    toast.success(`Aktif işyeri: ${item.firma_adi}`)
    await load()
  } catch (err) {
    toast.error(err.message)
  }
}

async function save() {
  if (busy.value) return
  busy.value = true
  try {
    const res = await apiPost('workplaces.php', { action: 'save', ...form.value })
    toast.success(res.message)
    sheetOpen.value = false
    await auth.bootstrap(true)
    await load()
  } catch (err) {
    toast.error(err.message)
  } finally {
    busy.value = false
  }
}

async function removeWorkplace() {
  if (!confirmDelete.value || busy.value) return
  busy.value = true
  try {
    const res = await apiPost('workplaces.php', { action: 'delete', enc_id: confirmDelete.value.enc_id })
    toast.success(res.message)
    confirmDelete.value = null
    await auth.bootstrap(true)
    await load()
  } catch (err) {
    toast.error(err.message)
  } finally {
    busy.value = false
  }
}

onMounted(load)
</script>

<template>
  <div class="m-page">
    <TopBar eyebrow="YÖNETİM" title="İşyerlerim" />

    <main class="m-main">
      <div v-if="canManage" class="m-hint">
        Kalan işyeri tanımlama hakkı: <strong>{{ remainingQuota }}</strong>
      </div>

      <div v-if="error" class="m-notice"><span>{{ error }}</span><button type="button" @click="load">Yenile</button></div>

      <div v-if="loading" class="m-skeletons"><i v-for="n in 3" :key="n" /></div>

      <div v-else-if="!items.length" class="m-empty">
        <Building2 :size="28" />
        <p>Kayıtlı işyeri bulunmuyor.</p>
      </div>

      <div v-else class="list-stack">
        <div v-for="item in items" :key="item.id" class="m-card">
          <div class="m-card__top">
            <div class="m-card__id">
              <span class="m-avatar" style="background:#1f2a44;"><Building2 :size="18" /></span>
              <div>
                <strong>{{ item.firma_adi }}</strong>
                <small>İşyeri Kodu: {{ item.isyeri_kodu }} · Kul: {{ item.kullanici_kodu }}</small>
              </div>
            </div>
            <span v-if="item.is_active_session" class="m-badge m-tone-emerald">Aktif</span>
          </div>

          <div class="sub-card__actions">
            <button
              v-if="!item.is_active_session"
              type="button"
              class="m-icon-btn m-icon-btn--ok"
              @click="selectWorkplace(item)"
            >
              <Check :size="15" /> Seç
            </button>
            <button v-if="canManage" type="button" class="m-icon-btn" @click="openEdit(item)">
              <Pencil :size="15" /> Düzenle
            </button>
            <button v-if="canManage" type="button" class="m-icon-btn m-icon-btn--danger" @click="confirmDelete = item">
              <Trash2 :size="15" /> Sil
            </button>
          </div>
        </div>
      </div>
    </main>

    <button v-if="canManage" type="button" class="m-fab" @click="openCreate">
      <Plus :size="20" /> İşyeri Ekle
    </button>

    <ManageSheet :open="sheetOpen" :title="form.enc_id ? 'İşyerini Düzenle' : 'Yeni İşyeri Ekle'" @close="sheetOpen = false">
      <form style="display:grid;gap:12px;" @submit.prevent="save">
        <label class="m-field">
          <span>Firma / İşyeri Adı</span>
          <input v-model.trim="form.firma_adi" type="text" required />
        </label>
        <div class="m-two">
          <label class="m-field">
            <span>SGK Kullanıcı Adı</span>
            <input v-model.trim="form.kullanici_kodu" type="text" required />
          </label>
          <label class="m-field">
            <span>SGK İşyeri Kodu</span>
            <input v-model.trim="form.isyeri_kodu" type="text" required />
          </label>
        </div>
        <label class="m-field">
          <span>SGK Web Servis Şifresi {{ form.enc_id ? '(Değiştirmek için girin)' : '' }}</span>
          <input v-model="form.ws_sifre" type="password" :required="!form.enc_id" />
        </label>
        <label class="m-field">
          <span>Otomatik Onay Bildirim E-postası</span>
          <input v-model.trim="form.otomatik_onay_eposta" type="email" placeholder="opsiyonel@firma.com" />
        </label>
        <label class="m-switch">
          <span>Varsayılan İşyeri</span>
          <input v-model="form.varsayilan_mi" type="checkbox" />
        </label>
        <label class="m-switch">
          <span>Otomatik Rapor Onay</span>
          <input v-model="form.otomatik_rapor_onay" type="checkbox" />
        </label>
        <label class="m-switch">
          <span>Mahsuplaşma Protokolü Var</span>
          <input v-model="form.mahsuplasma_protokolu" type="checkbox" />
        </label>
        <button type="submit" class="m-btn m-btn--primary" :disabled="busy">
          {{ busy ? 'Kaydediliyor...' : 'Kaydet' }}
        </button>
      </form>
    </ManageSheet>

    <ConfirmDialog
      :open="Boolean(confirmDelete)"
      title="İşyerini Sil"
      :message="`${confirmDelete?.firma_adi || ''} işyerini silmek istediğinize emin misiniz?`"
      confirm-text="Evet, Sil"
      danger
      :busy="busy"
      @close="confirmDelete = null"
      @confirm="removeWorkplace"
    />
  </div>
</template>
