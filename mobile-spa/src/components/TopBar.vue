<script setup>
import { computed, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ArrowLeft, Check, ChevronDown } from '@lucide/vue'
import { auth } from '../services/auth.js'
import { useToast } from '../composables/useToast.js'
import ManageSheet from './ManageSheet.vue'

const props = defineProps({
  eyebrow: { type: String, default: '' },
  title: { type: String, default: '' },
  subtitle: { type: String, default: '' },
  back: { type: Boolean, default: null },
})

const emit = defineEmits(['firmaChanged'])
const router = useRouter()
const route = useRoute()
const toast = useToast()

const firmaSheetOpen = ref(false)
const switching = ref(false)

const showBack = computed(() => (props.back !== null ? props.back : route.path !== '/'))
const username = computed(() => auth.state.user?.name || auth.state.user?.username || 'Kullanıcı')
const initials = computed(() => {
  const parts = username.value.trim().split(/\s+/).filter(Boolean)
  const letters = parts.length > 1 ? parts[0][0] + parts[parts.length - 1][0] : username.value.slice(0, 2)
  return letters.toLocaleUpperCase('tr-TR')
})
const heading = computed(() => props.title || `Merhaba, ${username.value.split(' ')[0]}`)

function goBack() {
  if (window.history.state?.back) router.back()
  else router.push('/')
}

async function selectFirma(firma) {
  if (switching.value || firma.id === auth.state.firma?.id) {
    firmaSheetOpen.value = false
    return
  }
  switching.value = true
  try {
    await auth.switchFirma(firma.id)
    firmaSheetOpen.value = false
    toast.success(`Aktif işyeri: ${firma.firma_adi}`)
    emit('firmaChanged', firma)
  } catch (err) {
    toast.error(err.message || 'İşyeri değiştirilemedi.')
  } finally {
    switching.value = false
  }
}
</script>

<template>
  <header class="topbar">
    <div class="topbar__row">
      <div class="topbar__lead">
        <button v-if="showBack" type="button" class="circle-btn" aria-label="Geri dön" @click="goBack">
          <ArrowLeft :size="20" />
        </button>
        <button
          v-else
          type="button"
          class="tenant-chip"
          aria-label="Aktif işyerini değiştir"
          @click="auth.state.firmalar.length > 0 && (firmaSheetOpen = true)"
        >
          <img src="/pwa-icons/icon-192.png?v=1" alt="" class="tenant-chip__logo" />
          <span class="tenant-chip__name">{{ auth.state.firma?.firma_adi || 'İşyeri Seçin' }}</span>
          <ChevronDown v-if="auth.state.firmalar.length > 0" :size="14" />
        </button>
        <div v-if="showBack" class="topbar__titles">
          <span v-if="eyebrow" class="topbar__eyebrow">{{ eyebrow }}</span>
          <h1 class="topbar__title">{{ heading }}</h1>
        </div>
      </div>

      <div class="topbar__actions">
        <button type="button" class="circle-btn circle-btn--dark" aria-label="Profil" @click="router.push('/profil')">
          {{ initials }}
        </button>
      </div>
    </div>

    <div v-if="!showBack" class="topbar__page">
      <span v-if="eyebrow" class="topbar__eyebrow">{{ eyebrow }}</span>
      <h1 class="topbar__page-title">{{ heading }}</h1>
      <p v-if="subtitle" class="topbar__subtitle">{{ subtitle }}</p>
    </div>

    <ManageSheet :open="firmaSheetOpen" title="Aktif İşyeri Seçimi" @close="firmaSheetOpen = false">
      <div class="sube-list">
        <button
          v-for="f in auth.state.firmalar"
          :key="f.id"
          type="button"
          class="sube-item"
          :class="{ 'is-active': f.id === auth.state.firma?.id }"
          :disabled="switching"
          @click="selectFirma(f)"
        >
          <div>
            <strong>{{ f.firma_adi }}</strong>
            <span>Kod: {{ f.isyeri_kodu }}</span>
          </div>
          <Check v-if="f.id === auth.state.firma?.id" :size="18" />
        </button>
      </div>
    </ManageSheet>
  </header>
</template>

<style scoped>
.topbar { padding: calc(14px + var(--ds-safe-top)) 18px 6px; display: grid; gap: 18px; }
.topbar__row { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
.topbar__lead { display: flex; align-items: center; gap: 12px; min-width: 0; }
.topbar__actions { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
.tenant-chip {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  min-height: 44px;
  max-width: 100%;
  padding: 6px 12px 6px 6px;
  border: 0;
  border-radius: var(--ds-radius-pill);
  background: var(--ds-surface);
  box-shadow: var(--ds-shadow-pill);
  color: var(--ds-ink);
  cursor: pointer;
}
.tenant-chip__logo { width: 32px; height: 32px; border-radius: 10px; object-fit: contain; background: #fff; flex-shrink: 0; }
.tenant-chip__name { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 13px; font-weight: 700; }
.tenant-chip svg { flex-shrink: 0; color: var(--ds-muted); }
.circle-btn {
  position: relative;
  display: grid;
  place-items: center;
  width: 44px;
  height: 44px;
  border: 0;
  border-radius: 50%;
  background: var(--ds-surface);
  color: var(--ds-ink);
  box-shadow: var(--ds-shadow-pill);
  cursor: pointer;
  font-size: 14px;
  font-weight: 800;
  transition: transform .15s ease;
}
.circle-btn:active { transform: scale(.93); }
.circle-btn--dark { background: var(--ds-surface-dark); color: var(--ds-ink-light); }
.topbar__titles { display: grid; gap: 2px; min-width: 0; }
.topbar__eyebrow { font-size: 11px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; color: var(--ds-muted); }
.topbar__title { margin: 0; font-size: 18px; font-weight: 800; letter-spacing: -.02em; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.topbar__page { display: grid; gap: 4px; }
.topbar__page-title { margin: 0; font-size: 28px; font-weight: 800; letter-spacing: -.03em; line-height: 1.05; }
.topbar__subtitle { margin: 0; font-size: 14px; color: var(--ds-muted); }
.sube-list { display: grid; gap: 8px; }
.sube-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  width: 100%;
  padding: 14px;
  border: 1px solid var(--ds-border-subtle);
  border-radius: 16px;
  background: var(--ds-surface-subtle);
  text-align: left;
  cursor: pointer;
}
.sube-item.is-active { background: var(--ds-surface-dark); color: #fff; border-color: var(--ds-surface-dark); }
.sube-item strong { display: block; font-size: 14px; font-weight: 800; }
.sube-item span { font-size: 12px; opacity: 0.75; }
</style>
