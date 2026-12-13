<script setup>
import { onMounted, ref } from 'vue'
import { Search, XCircle } from '@lucide/vue'
import TopBar from '../components/TopBar.vue'
import { apiGet } from '../services/api.js'

const loading = ref(true)
const error = ref('')
const items = ref([])
const q = ref('')

const today = new Date()
const monthAgo = new Date(today.getTime() - 30 * 86400000)
const start = ref(monthAgo.toISOString().slice(0, 10))
const end = ref(today.toISOString().slice(0, 10))

async function load() {
  loading.value = true
  error.value = ''
  try {
    const res = await apiGet('reports.php', { type: 'cancelled', start: start.value, end: end.value, q: q.value })
    items.value = res.items || []
  } catch (err) {
    error.value = err.message || 'İptal edilen raporlar alınamadı.'
    items.value = []
  } finally {
    loading.value = false
  }
}

onMounted(load)
</script>

<template>
  <div class="m-page">
    <TopBar eyebrow="RAPORLAR" title="İptal Edilenler" @firma-changed="load" />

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
        <XCircle :size="28" />
        <p>İptal edilen rapor bulunamadı.</p>
      </div>

      <ul v-else class="m-list">
        <li v-for="item in items" :key="item.id">
          <div class="m-row" style="cursor:default;">
            <span class="m-avatar" style="background:#b91c1c;"><XCircle :size="18" /></span>
            <span class="m-row__text">
              <strong>{{ item.name }}</strong>
              <small>{{ item.tc_masked }} · Takip: {{ item.takip_no }}</small>
              <small>{{ item.baslangic }} → {{ item.bitis }}</small>
            </span>
            <span class="m-badge m-tone-red">İptal</span>
          </div>
        </li>
      </ul>
    </main>
  </div>
</template>
