<script setup>
import { onMounted, ref } from 'vue'
import { Archive, Search } from '@lucide/vue'
import TopBar from '../components/TopBar.vue'
import ManageSheet from '../components/ManageSheet.vue'
import { apiGet } from '../services/api.js'

const loading = ref(true)
const error = ref('')
const items = ref([])
const q = ref('')
const selected = ref(null)

const today = new Date()
const monthAgo = new Date(today.getTime() - 30 * 86400000)
const start = ref(monthAgo.toISOString().slice(0, 10))
const end = ref(today.toISOString().slice(0, 10))

async function load() {
  loading.value = true
  error.value = ''
  try {
    const res = await apiGet('reports.php', { type: 'archived', start: start.value, end: end.value, q: q.value })
    items.value = res.items || []
  } catch (err) {
    error.value = err.message || 'Arşivlenen raporlar alınamadı.'
    items.value = []
  } finally {
    loading.value = false
  }
}

onMounted(load)
</script>

<template>
  <div class="m-page">
    <TopBar eyebrow="RAPORLAR" title="Arşivlenmiş Raporlar" @firma-changed="load" />

    <main class="m-main">
      <div class="m-two">
        <label class="m-field"><span>Başlangıç</span><input v-model="start" type="date" @change="load" /></label>
        <label class="m-field"><span>Bitiş</span><input v-model="end" type="date" @change="load" /></label>
      </div>

      <label class="m-search">
        <Search :size="18" />
        <input v-model.trim="q" type="search" placeholder="Ad, TC veya Takip No ara..." @input="load" />
      </label>

      <div v-if="error" class="m-notice">
        <span>{{ error }}</span>
        <button type="button" @click="load">Yenile</button>
      </div>

      <div v-if="loading" class="m-skeletons"><i v-for="n in 4" :key="n" /></div>

      <div v-else-if="!items.length" class="m-empty">
        <Archive :size="28" />
        <p>Arşivlenmiş rapor bulunamadı.</p>
      </div>

      <ul v-else class="m-list">
        <li v-for="item in items" :key="item.medula_id">
          <button type="button" class="m-row" @click="selected = item">
            <span class="m-avatar" style="background:#1f2a44;"><Archive :size="18" /></span>
            <span class="m-row__text">
              <strong>{{ item.name }}</strong>
              <small>{{ item.tc_masked }} · {{ item.vaka_adi || 'Hastalık' }} · Takip: {{ item.takip_no }}</small>
            </span>
            <span class="m-badge m-tone-blue">Arşiv</span>
          </button>
        </li>
      </ul>
    </main>

    <ManageSheet :open="Boolean(selected)" title="Arşiv Rapor Detayı" @close="selected = null">
      <template v-if="selected">
        <div class="m-card" style="background:var(--ds-surface-subtle);box-shadow:none;">
          <div class="detail-row"><span>Sigortalı</span><strong>{{ selected.name }}</strong></div>
          <div class="detail-row"><span>TC Kimlik</span><strong>{{ selected.tc_masked }}</strong></div>
          <div class="detail-row"><span>Medula ID</span><strong>{{ selected.medula_id }}</strong></div>
          <div class="detail-row"><span>Takip No</span><strong>{{ selected.takip_no }}</strong></div>
          <div class="detail-row"><span>Poliklinik Tarihi</span><strong>{{ selected.poliklinik_tar || '-' }}</strong></div>
          <div class="detail-row"><span>Rapor Tarihleri</span><strong>{{ selected.baslangic }} - {{ selected.bitis }}</strong></div>
        </div>
      </template>
    </ManageSheet>
  </div>
</template>
