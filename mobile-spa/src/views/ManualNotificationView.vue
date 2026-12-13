<script setup>
import { ref } from 'vue'
import { FilePlus2, Plus, Search, Trash2 } from '@lucide/vue'
import TopBar from '../components/TopBar.vue'
import ManageSheet from '../components/ManageSheet.vue'
import { apiGet, apiPost } from '../services/api.js'
import { useToast } from '../composables/useToast.js'

const toast = useToast()
const tcQuery = ref('')
const loading = ref(false)
const error = ref('')
const items = ref([])

const sheetOpen = ref(false)
const busy = ref(false)
const form = ref({
  tc: '',
  baslangic: new Date().toISOString().slice(0, 10),
  ise_baslama: new Date().toISOString().slice(0, 10),
  nitelik: '1',
})

async function search() {
  const clean = tcQuery.value.replace(/\D+/g, '')
  if (clean.length !== 11) {
    toast.error('Sorgulamak için 11 haneli TC Kimlik No girin.')
    return
  }
  loading.value = true
  error.value = ''
  try {
    const res = await apiGet('notifications.php', { type: 'manuel', tc: clean })
    items.value = res.items || []
  } catch (err) {
    error.value = err.message || 'Manuel bildirimler alınamadı.'
    items.value = []
  } finally {
    loading.value = false
  }
}

async function createNotification() {
  if (busy.value) return
  busy.value = true
  try {
    const res = await apiPost('notifications.php', {
      action: 'manuel_create',
      ...form.value,
    })
    toast.success(res.message)
    sheetOpen.value = false
    if (form.value.tc) {
      tcQuery.value = form.value.tc
      await search()
    }
  } catch (err) {
    toast.error(err.message)
  } finally {
    busy.value = false
  }
}

async function deleteItem(item) {
  try {
    const res = await apiPost('notifications.php', {
      action: 'manuel_delete',
      bildirim_id: item.bildirim_id,
      tc: item.tc,
    })
    toast.success(res.message)
    await search()
  } catch (err) {
    toast.error(err.message)
  }
}
</script>

<template>
  <div class="m-page">
    <TopBar eyebrow="BİLDİRİMLER" title="Manuel Bildirim" />

    <main class="m-main">
      <form class="m-two" @submit.prevent="search">
        <label class="m-search" style="grid-column:span 1;">
          <Search :size="18" />
          <input v-model.trim="tcQuery" type="tel" maxlength="11" placeholder="11 haneli TC No..." />
        </label>
        <button type="submit" class="m-btn m-btn--primary" :disabled="loading">
          {{ loading ? 'Aranıyor...' : 'SGK Sorgula' }}
        </button>
      </form>

      <div v-if="error" class="m-notice"><span>{{ error }}</span></div>

      <div v-if="loading" class="m-skeletons"><i v-for="n in 3" :key="n" /></div>

      <div v-else-if="!items.length" class="m-empty">
        <FilePlus2 :size="28" />
        <p>TC Kimlik No ile sorgulayın veya "+" butonundan yeni manuel bildirim girin.</p>
      </div>

      <ul v-else class="m-list">
        <li v-for="item in items" :key="item.bildirim_id">
          <div class="m-row" style="cursor:default;">
            <span class="m-avatar" style="background:#7c3aed;"><FilePlus2 :size="18" /></span>
            <span class="m-row__text">
              <strong>{{ item.name }}</strong>
              <small>{{ item.tc_masked }} · {{ item.baslangic }} → {{ item.ise_baslama }}</small>
            </span>
            <button type="button" class="m-icon-btn m-icon-btn--danger" @click="deleteItem(item)">
              <Trash2 :size="15" /> Sil
            </button>
          </div>
        </li>
      </ul>
    </main>

    <button type="button" class="m-fab" @click="sheetOpen = true">
      <Plus :size="20" /> Yeni Bildirim
    </button>

    <ManageSheet :open="sheetOpen" title="Yeni Manuel Bildirim" @close="sheetOpen = false">
      <form class="m-form--sections" style="display:grid;gap:12px;" @submit.prevent="createNotification">
        <label class="m-field">
          <span>TC Kimlik No</span>
          <input v-model.trim="form.tc" type="tel" maxlength="11" placeholder="11 haneli TC" required />
        </label>
        <div class="m-two">
          <label class="m-field">
            <span>Rapor Başlangıç</span>
            <input v-model="form.baslangic" type="date" required />
          </label>
          <label class="m-field">
            <span>İşe Başlama</span>
            <input v-model="form.ise_baslama" type="date" required />
          </label>
        </div>
        <label class="m-field">
          <span>Çalışma Durumu</span>
          <select v-model="form.nitelik">
            <option value="1">1 - Çalışmamıştır</option>
            <option value="2">2 - Çalışmıştır</option>
          </select>
        </label>
        <button type="submit" class="m-btn m-btn--primary" :disabled="busy">
          {{ busy ? 'Gönderiliyor...' : 'SGK\'ya Bildir' }}
        </button>
      </form>
    </ManageSheet>
  </div>
</template>
