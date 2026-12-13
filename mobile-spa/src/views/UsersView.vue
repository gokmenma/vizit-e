<script setup>
import { onMounted, ref } from 'vue'
import { Pencil, Plus, Power, Users } from '@lucide/vue'
import TopBar from '../components/TopBar.vue'
import ManageSheet from '../components/ManageSheet.vue'
import { apiGet, apiPost } from '../services/api.js'
import { useToast } from '../composables/useToast.js'

const toast = useToast()
const loading = ref(true)
const error = ref('')
const items = ref([])
const workplaces = ref([])

const sheetOpen = ref(false)
const busy = ref(false)
const form = ref({
  enc_id: '',
  username: '',
  name: '',
  email: '',
  phone: '',
  password: '',
  status: 'Aktif',
  workplace_ids: [],
})

async function load() {
  loading.value = true
  error.value = ''
  try {
    const res = await apiGet('users.php')
    items.value = res.items || []
    workplaces.value = res.workplaces || []
  } catch (err) {
    error.value = err.message || 'Kullanıcılar alınamadı.'
  } finally {
    loading.value = false
  }
}

function openCreate() {
  form.value = {
    enc_id: '',
    username: '',
    name: '',
    email: '',
    phone: '',
    password: '',
    status: 'Aktif',
    workplace_ids: [],
  }
  sheetOpen.value = true
}

function openEdit(item) {
  form.value = {
    enc_id: item.enc_id,
    username: item.username,
    name: item.name,
    email: item.email,
    phone: item.phone,
    password: '',
    status: item.status,
    workplace_ids: [...(item.workplace_ids || [])],
  }
  sheetOpen.value = true
}

function toggleWorkplace(id) {
  const idx = form.value.workplace_ids.indexOf(id)
  if (idx >= 0) form.value.workplace_ids.splice(idx, 1)
  else form.value.workplace_ids.push(id)
}

async function save() {
  if (busy.value) return
  busy.value = true
  try {
    const res = await apiPost('users.php', { action: 'save', ...form.value })
    toast.success(res.message)
    sheetOpen.value = false
    await load()
  } catch (err) {
    toast.error(err.message)
  } finally {
    busy.value = false
  }
}

async function toggleStatus(item) {
  try {
    const res = await apiPost('users.php', { action: 'toggle_status', enc_id: item.enc_id })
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
    <TopBar eyebrow="YÖNETİM" title="Alt Kullanıcılar" />

    <main class="m-main">
      <div v-if="error" class="m-notice"><span>{{ error }}</span><button type="button" @click="load">Yenile</button></div>

      <div v-if="loading" class="m-skeletons"><i v-for="n in 3" :key="n" /></div>

      <div v-else-if="!items.length" class="m-empty">
        <Users :size="28" />
        <p>Tanımlı alt kullanıcı bulunmuyor.</p>
      </div>

      <div v-else class="list-stack">
        <div v-for="item in items" :key="item.id" class="m-card">
          <div class="m-card__top">
            <div class="m-card__id">
              <span class="m-avatar">{{ (item.name || item.username).slice(0, 2).toUpperCase() }}</span>
              <div>
                <strong>{{ item.name }}</strong>
                <small>@{{ item.username }} · {{ item.email || item.phone || '-' }}</small>
              </div>
            </div>
            <span class="m-badge" :class="item.status === 'Aktif' ? 'm-tone-emerald' : 'm-tone-red'">
              {{ item.status }}
            </span>
          </div>

          <div class="sub-card__actions">
            <button type="button" class="m-icon-btn" @click="openEdit(item)">
              <Pencil :size="15" /> Düzenle
            </button>
            <button type="button" class="m-icon-btn" @click="toggleStatus(item)">
              <Power :size="15" /> {{ item.status === 'Aktif' ? 'Pasif Yap' : 'Aktif Yap' }}
            </button>
          </div>
        </div>
      </div>
    </main>

    <button type="button" class="m-fab" @click="openCreate">
      <Plus :size="20" /> Kullanıcı Ekle
    </button>

    <ManageSheet :open="sheetOpen" :title="form.enc_id ? 'Kullanıcıyı Düzenle' : 'Yeni Alt Kullanıcı'" @close="sheetOpen = false">
      <form style="display:grid;gap:12px;" @submit.prevent="save">
        <label class="m-field">
          <span>Kullanıcı Adı</span>
          <input v-model.trim="form.username" type="text" :readonly="Boolean(form.enc_id)" required />
        </label>
        <label class="m-field">
          <span>Ad Soyad</span>
          <input v-model.trim="form.name" type="text" required />
        </label>
        <div class="m-two">
          <label class="m-field">
            <span>E-posta</span>
            <input v-model.trim="form.email" type="email" />
          </label>
          <label class="m-field">
            <span>Telefon</span>
            <input v-model.trim="form.phone" type="tel" />
          </label>
        </div>
        <label class="m-field">
          <span>Şifre {{ form.enc_id ? '(Değiştirmek için girin)' : '' }}</span>
          <input v-model="form.password" type="password" :required="!form.enc_id" minlength="6" />
        </label>

        <div class="m-section">
          <p class="m-section__title">Yetkili Olduğu İşyerleri</p>
          <label v-for="wp in workplaces" :key="wp.id" class="m-check">
            <input
              type="checkbox"
              :checked="form.workplace_ids.includes(wp.id)"
              @change="toggleWorkplace(wp.id)"
            />
            <span>{{ wp.firma_adi }}</span>
          </label>
          <small v-if="!workplaces.length" style="color:var(--ds-muted);">Kayıtlı işyeri yok.</small>
        </div>

        <button type="submit" class="m-btn m-btn--primary" :disabled="busy">
          {{ busy ? 'Kaydediliyor...' : 'Kaydet' }}
        </button>
      </form>
    </ManageSheet>
  </div>
</template>
