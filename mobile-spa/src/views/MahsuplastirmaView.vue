<script setup>
import { onMounted, ref } from 'vue'
import { CheckCircle2, Receipt, Search } from '@lucide/vue'
import TopBar from '../components/TopBar.vue'
import { apiGet, apiPost } from '../services/api.js'
import { useToast } from '../composables/useToast.js'

const toast = useToast()
const tab = ref('pending')
const loading = ref(true)
const error = ref('')
const items = ref([])
const q = ref('')

const today = new Date()
const monthAgo = new Date(today.getTime() - 30 * 86400000)
const start = ref(monthAgo.toISOString().slice(0, 10))
const end = ref(today.toISOString().slice(0, 10))

function formatMoney(val) {
  return new Intl.NumberFormat('tr-TR', { style: 'currency', currency: 'TRY' }).format(Number(val || 0))
}

async function load() {
  loading.value = true
  error.value = ''
  try {
    const res = await apiGet('mahsuplastirma.php', { type: tab.value, start: start.value, end: end.value, q: q.value })
    items.value = res.items || []
  } catch (err) {
    error.value = err.message || 'Mahsuplaştırma verileri alınamadı.'
    items.value = []
  } finally {
    loading.value = false
  }
}

function setTab(next) {
  tab.value = next
  load()
}

async function approve(item) {
  try {
    const res = await apiPost('mahsuplastirma.php', { action: 'approve', rapor: item.raw })
    toast.success(res.message)
    await load()
  } catch (err) {
    toast.error(err.message)
  }
}

onMounted(load)
</script>

<template>
  <div class="m-page">
    <TopBar eyebrow="FİNANS & SGK" title="Mahsuplaştırma" @firma-changed="load" />

    <main class="m-main">
      <div class="m-chips">
        <button type="button" class="m-chip" :class="{ 'is-active': tab === 'pending' }" @click="setTab('pending')">
          Mahsuplaştırılacak
        </button>
        <button type="button" class="m-chip" :class="{ 'is-active': tab === 'approved' }" @click="setTab('approved')">
          Mahsuplaştırılan
        </button>
        <button type="button" class="m-chip" :class="{ 'is-active': tab === 'deducted' }" @click="setTab('deducted')">
          Prim Borcuna Mahsup
        </button>
      </div>

      <div class="m-two">
        <label class="m-field"><span>Başlangıç</span><input v-model="start" type="date" @change="load" /></label>
        <label class="m-field"><span>Bitiş</span><input v-model="end" type="date" @change="load" /></label>
      </div>

      <label class="m-search">
        <Search :size="18" />
        <input v-model.trim="q" type="search" placeholder="Ad veya TC ara..." @input="load" />
      </label>

      <div v-if="error" class="m-notice"><span>{{ error }}</span><button type="button" @click="load">Yenile</button></div>

      <div v-if="loading" class="m-skeletons"><i v-for="n in 4" :key="n" /></div>

      <div v-else-if="!items.length" class="m-empty">
        <Receipt :size="28" />
        <p>Bu sekmede mahsup kaydı bulunamadı.</p>
      </div>

      <ul v-else class="m-list">
        <li v-for="(item, idx) in items" :key="item.medula_id || idx">
          <div class="m-row" style="cursor:default;">
            <span class="m-avatar" style="background:#059669;"><Receipt :size="18" /></span>
            <span class="m-row__text">
              <strong>{{ item.name }}</strong>
              <small>{{ item.tc_masked }} · {{ formatMoney(item.tutar) }}</small>
              <small v-if="item.baslangic || item.donem">{{ item.baslangic }} {{ item.bitis }} {{ item.donem }}</small>
            </span>
            <button v-if="tab === 'pending'" type="button" class="m-icon-btn m-icon-btn--ok" @click="approve(item)">
              <CheckCircle2 :size="15" /> Onayla
            </button>
            <span v-else class="m-badge m-tone-emerald">{{ formatMoney(item.tutar) }}</span>
          </div>
        </li>
      </ul>
    </main>
  </div>
</template>
