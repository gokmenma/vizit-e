<script setup>
import { onMounted, ref } from 'vue'
import { ClipboardCheck, Search, XCircle } from '@lucide/vue'
import TopBar from '../components/TopBar.vue'
import ManageSheet from '../components/ManageSheet.vue'
import ConfirmDialog from '../components/ConfirmDialog.vue'
import { apiGet, apiPost } from '../services/api.js'
import { useToast } from '../composables/useToast.js'

const toast = useToast()
const loading = ref(true)
const error = ref('')
const items = ref([])
const q = ref('')

const today = new Date()
const monthAgo = new Date(today.getTime() - 30 * 86400000)
const start = ref(monthAgo.toISOString().slice(0, 10))
const end = ref(today.toISOString().slice(0, 10))

const selected = ref(null)
const confirmCancel = ref(false)
const busy = ref(false)

async function load() {
  loading.value = true
  error.value = ''
  try {
    const res = await apiGet('reports.php', { type: 'approved', start: start.value, end: end.value, q: q.value })
    items.value = res.items || []
  } catch (err) {
    error.value = err.message || 'Onaylı raporlar alınamadı.'
    items.value = []
  } finally {
    loading.value = false
  }
}

async function cancelApproval() {
  if (!selected.value || busy.value) return
  busy.value = true
  try {
    const res = await apiPost('reports.php', {
      action: 'cancel_approval',
      id: selected.value.id,
      medula_id: selected.value.medula_id,
    })
    toast.success(res.message)
    confirmCancel.value = false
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
    <TopBar eyebrow="RAPORLAR" title="Onaylı Raporlar" @firma-changed="load" />

    <main class="m-main">
      <div class="m-two">
        <label class="m-field">
          <span>Başlangıç</span>
          <input v-model="start" type="date" @change="load" />
        </label>
        <label class="m-field">
          <span>Bitiş</span>
          <input v-model="end" type="date" @change="load" />
        </label>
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
        <ClipboardCheck :size="28" />
        <p>Seçilen tarih aralığında onaylı rapor bulunamadı.</p>
      </div>

      <ul v-else class="m-list">
        <li v-for="item in items" :key="item.id">
          <button type="button" class="m-row" @click="selected = item">
            <span class="m-avatar" style="background:#059669;"><ClipboardCheck :size="18" /></span>
            <span class="m-row__text">
              <strong>{{ item.name }}</strong>
              <small>{{ item.tc_masked }} · {{ item.vaka_adi || 'Hastalık' }} · {{ item.days }} gün</small>
              <small>Takip: {{ item.takip_no }} · {{ item.baslangic }} → {{ item.bitis }}</small>
            </span>
            <span class="m-badge m-tone-emerald">Onaylı</span>
          </button>
        </li>
      </ul>
    </main>

    <ManageSheet :open="Boolean(selected)" title="Onaylı Rapor Detayı" @close="selected = null">
      <template v-if="selected">
        <div class="m-card" style="background:var(--ds-surface-subtle);box-shadow:none;">
          <div class="detail-row"><span>Sigortalı</span><strong>{{ selected.name }}</strong></div>
          <div class="detail-row"><span>TC Kimlik</span><strong>{{ selected.tc_masked }}</strong></div>
          <div class="detail-row"><span>Medula ID</span><strong>{{ selected.medula_id }}</strong></div>
          <div class="detail-row"><span>Takip / Sıra</span><strong>{{ selected.takip_no }} / {{ selected.sira_no }}</strong></div>
          <div class="detail-row"><span>Vaka</span><strong>{{ selected.vaka_adi || '-' }}</strong></div>
          <div class="detail-row"><span>Dönem</span><strong>{{ selected.baslangic }} - {{ selected.bitis }} ({{ selected.days }} gün)</strong></div>
          <div class="detail-row"><span>Durum</span><strong>{{ selected.status }}</strong></div>
          <div class="detail-row"><span>Onay Tarihi</span><strong>{{ selected.approved_at }}</strong></div>
        </div>

        <button type="button" class="m-btn m-btn--danger" @click="confirmCancel = true">
          <XCircle :size="18" />
          <span>SGK Onayını İptal Et</span>
        </button>
      </template>
    </ManageSheet>

    <ConfirmDialog
      :open="confirmCancel"
      title="Rapor Onayını İptal Et"
      message="Bu raporun SGK onayını iptal etmek istediğinize emin misiniz?"
      confirm-text="Evet, İptal Et"
      danger
      :busy="busy"
      @close="confirmCancel = false"
      @confirm="cancelApproval"
    />
  </div>
</template>
