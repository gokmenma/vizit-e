<script setup>
import { onMounted, ref } from 'vue'
import { Archive, CheckCircle2, Clock, Search, UserX } from '@lucide/vue'
import TopBar from '../components/TopBar.vue'
import ManageSheet from '../components/ManageSheet.vue'
import { apiGet, apiPost } from '../services/api.js'
import { useToast } from '../composables/useToast.js'

const toast = useToast()
const loading = ref(true)
const error = ref('')
const items = ref([])
const q = ref('')
const tarih = ref(new Date().toISOString().slice(0, 10))

const selected = ref(null)
const nitelikDurumu = ref('1')
const raporBitisTarihi = ref('')
const busy = ref(false)

async function load() {
  loading.value = true
  error.value = ''
  try {
    const res = await apiGet('reports.php', { type: 'pending', tarih: tarih.value, q: q.value })
    items.value = res.items || []
  } catch (err) {
    error.value = err.message || 'Bekleyen raporlar alınamadı.'
    items.value = []
  } finally {
    loading.value = false
  }
}

function openDetail(item) {
  selected.value = item
  nitelikDurumu.value = '1'
  raporBitisTarihi.value = normalizeDateInput(item.ise_baslama || item.bitis || tarih.value)
}

function normalizeDateInput(val) {
  if (!val) return new Date().toISOString().slice(0, 10)
  const s = String(val).trim()
  if (/^\d{4}-\d{2}-\d{2}/.test(s)) return s.slice(0, 10)
  if (/^\d{2}\.\d{2}\.\d{4}/.test(s)) {
    const [d, m, y] = s.slice(0, 10).split('.')
    return `${y}-${m}-${d}`
  }
  return new Date().toISOString().slice(0, 10)
}

async function approve() {
  if (!selected.value || busy.value) return
  busy.value = true
  try {
    const res = await apiPost('reports.php', {
      action: 'approve',
      rapor: selected.value.raw,
      nitelikDurumu: nitelikDurumu.value,
      raporBitisTarihi: raporBitisTarihi.value,
    })
    toast.success(res.message || 'Rapor onaylandı.')
    selected.value = null
    await load()
  } catch (err) {
    toast.error(err.message || 'Rapor onaylanamadı.')
  } finally {
    busy.value = false
  }
}

async function markNotMyEmployee() {
  if (!selected.value || busy.value) return
  busy.value = true
  try {
    const res = await apiPost('reports.php', {
      action: 'not_my_employee',
      medula_id: selected.value.medula_id,
      tc: selected.value.tc,
      vaka: selected.value.vaka || '3',
    })
    toast.success(res.message)
    selected.value = null
    await load()
  } catch (err) {
    toast.error(err.message)
  } finally {
    busy.value = false
  }
}

async function archiveReport() {
  if (!selected.value || busy.value) return
  busy.value = true
  try {
    const res = await apiPost('reports.php', {
      action: 'archive',
      rapor: selected.value.raw,
    })
    toast.success(res.message)
    selected.value = null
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
    <TopBar eyebrow="RAPORLAR" title="Onay Bekleyenler" @firma-changed="load" />

    <main class="m-main">
      <div class="m-two">
        <label class="m-field">
          <span>Sorgu Tarihi</span>
          <input v-model="tarih" type="date" @change="load" />
        </label>
        <div class="m-field" style="align-self:end;">
          <button type="button" class="m-btn m-btn--primary" @click="load">SGK Sorgula</button>
        </div>
      </div>

      <label class="m-search">
        <Search :size="18" />
        <input v-model.trim="q" type="search" placeholder="Ad, TC veya Takip No ara..." @input="load" />
      </label>

      <div v-if="error" class="m-notice">
        <span>{{ error }}</span>
        <button type="button" @click="load">Yenile</button>
      </div>

      <div v-if="loading" class="m-skeletons">
        <i v-for="n in 4" :key="n" />
      </div>

      <div v-else-if="!items.length" class="m-empty">
        <Clock :size="28" />
        <p>Seçilen tarihte onay bekleyen rapor bulunamadı.</p>
      </div>

      <ul v-else class="m-list">
        <li v-for="item in items" :key="item.medula_id">
          <button type="button" class="m-row" @click="openDetail(item)">
            <span class="m-avatar"><Clock :size="18" /></span>
            <span class="m-row__text">
              <strong>{{ item.name }}</strong>
              <small>{{ item.tc_masked }} · {{ item.vaka_adi || 'Hastalık' }} · Takip: {{ item.takip_no }}</small>
              <small v-if="item.baslangic">{{ item.baslangic }} → {{ item.bitis }}</small>
            </span>
            <span class="m-badge m-tone-amber">Bekliyor</span>
          </button>
        </li>
      </ul>
    </main>

    <ManageSheet :open="Boolean(selected)" title="Rapor Onay İşlemi" @close="selected = null">
      <template v-if="selected">
        <div class="m-card" style="background:var(--ds-surface-subtle);box-shadow:none;">
          <div class="detail-row"><span>Sigortalı</span><strong>{{ selected.name }}</strong></div>
          <div class="detail-row"><span>TC Kimlik</span><strong>{{ selected.tc_masked }}</strong></div>
          <div class="detail-row"><span>Medula ID</span><strong>{{ selected.medula_id }}</strong></div>
          <div class="detail-row"><span>Takip / Sıra</span><strong>{{ selected.takip_no }} / {{ selected.sira_no }}</strong></div>
          <div class="detail-row"><span>Vaka Türü</span><strong>{{ selected.vaka_adi || 'Hastalık' }}</strong></div>
          <div class="detail-row"><span>Rapor Tarihleri</span><strong>{{ selected.baslangic }} - {{ selected.bitis }}</strong></div>
        </div>

        <label class="m-field">
          <span>Çalışma Durumu (Nitelik)</span>
          <select v-model="nitelikDurumu">
            <option value="1">1 - İstirahat Süresince Çalışmamıştır</option>
            <option value="2">2 - İstirahat Süresince Çalışmıştır</option>
          </select>
        </label>

        <label class="m-field">
          <span>İşe Başlama / Bitiş Tarihi</span>
          <input v-model="raporBitisTarihi" type="date" />
        </label>

        <button type="button" class="m-btn m-btn--primary" :disabled="busy" @click="approve">
          <CheckCircle2 :size="18" />
          <span>{{ busy ? 'Onaylanıyor...' : 'Raporu Onayla' }}</span>
        </button>

        <div class="m-two">
          <button type="button" class="m-btn m-btn--light" :disabled="busy" @click="archiveReport">
            <Archive :size="16" /> Arşivle
          </button>
          <button type="button" class="m-btn m-btn--danger" :disabled="busy" @click="markNotMyEmployee">
            <UserX :size="16" /> Personelim Değil
          </button>
        </div>
      </template>
    </ManageSheet>
  </div>
</template>
