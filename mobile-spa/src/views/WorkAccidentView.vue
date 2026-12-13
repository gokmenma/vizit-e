<script setup>
import { onMounted, ref } from 'vue'
import { CheckCircle2, Search, ShieldAlert } from '@lucide/vue'
import TopBar from '../components/TopBar.vue'
import { apiGet, apiPost } from '../services/api.js'
import { useToast } from '../composables/useToast.js'

const toast = useToast()
const loading = ref(false)
const error = ref('')
const items = ref([])
const tc = ref('')

const today = new Date()
const monthAgo = new Date(today.getTime() - 30 * 86400000)
const start = ref(monthAgo.toISOString().slice(0, 10))
const end = ref(today.toISOString().slice(0, 10))

async function load() {
  loading.value = true
  error.value = ''
  try {
    const res = await apiGet('notifications.php', { type: 'iskazasi', start: start.value, end: end.value, tc: tc.value })
    items.value = res.items || []
  } catch (err) {
    error.value = err.message || 'İş kazası bildirimleri alınamadı.'
    items.value = []
  } finally {
    loading.value = false
  }
}

async function closeAccident(item) {
  try {
    const res = await apiPost('notifications.php', {
      action: 'iskazasi_close',
      bildirim_id: item.bildirim_id,
    })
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
    <TopBar eyebrow="BİLDİRİMLER" title="İş Kazası Bildirimi" @firma-changed="load" />

    <main class="m-main">
      <div class="m-two">
        <label class="m-field"><span>Başlangıç</span><input v-model="start" type="date" @change="load" /></label>
        <label class="m-field"><span>Bitiş</span><input v-model="end" type="date" @change="load" /></label>
      </div>

      <form class="m-two" @submit.prevent="load">
        <label class="m-search">
          <Search :size="18" />
          <input v-model.trim="tc" type="tel" maxlength="11" placeholder="Opsiyonel TC No..." />
        </label>
        <button type="submit" class="m-btn m-btn--primary">Sorgula</button>
      </form>

      <div v-if="error" class="m-notice"><span>{{ error }}</span><button type="button" @click="load">Yenile</button></div>

      <div v-if="loading" class="m-skeletons"><i v-for="n in 3" :key="n" /></div>

      <div v-else-if="!items.length" class="m-empty">
        <ShieldAlert :size="28" />
        <p>Seçilen kriterlerde iş kazası bildirimi bulunamadı.</p>
      </div>

      <ul v-else class="m-list">
        <li v-for="item in items" :key="item.bildirim_id">
          <div class="m-row" style="cursor:default;">
            <span class="m-avatar" style="background:#e11d48;"><ShieldAlert :size="18" /></span>
            <span class="m-row__text">
              <strong>{{ item.name }}</strong>
              <small>{{ item.tc_masked }} · Kaza: {{ item.kaza_tarihi }}</small>
              <small v-if="item.durum">Durum: {{ item.durum }}</small>
            </span>
            <button type="button" class="m-icon-btn m-icon-btn--ok" @click="closeAccident(item)">
              <CheckCircle2 :size="15" /> Kapat
            </button>
          </div>
        </li>
      </ul>
    </main>
  </div>
</template>
