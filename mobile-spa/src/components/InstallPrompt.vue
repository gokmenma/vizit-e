<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue'
import { Download, X } from '@lucide/vue'

const deferredPrompt = ref(null)
const visible = ref(false)

function onBeforeInstall(e) {
  e.preventDefault()
  if (localStorage.getItem('vizite_install_dismissed') === '1') return
  deferredPrompt.value = e
  visible.value = true
}

async function install() {
  if (!deferredPrompt.value) return
  deferredPrompt.value.prompt()
  await deferredPrompt.value.userChoice.catch(() => {})
  deferredPrompt.value = null
  visible.value = false
}

function dismiss() {
  localStorage.setItem('vizite_install_dismissed', '1')
  visible.value = false
}

onMounted(() => window.addEventListener('beforeinstallprompt', onBeforeInstall))
onBeforeUnmount(() => window.removeEventListener('beforeinstallprompt', onBeforeInstall))
</script>

<template>
  <div v-if="visible" class="install-banner">
    <div class="install-banner__text">
      <strong>Vizit-e Mobil Uygulaması</strong>
      <small>Ana ekrana ekleyerek tek dokunuşla erişin.</small>
    </div>
    <button type="button" class="install-banner__btn" @click="install">
      <Download :size="15" /> Yükle
    </button>
    <button type="button" class="install-banner__close" aria-label="Kapat" @click="dismiss">
      <X :size="16" />
    </button>
  </div>
</template>

<style scoped>
.install-banner {
  position: fixed;
  z-index: 95;
  left: 12px;
  right: 12px;
  top: calc(10px + var(--ds-safe-top));
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 12px;
  border-radius: 18px;
  background: var(--ds-surface-dark);
  color: #fff;
  box-shadow: var(--ds-shadow-float);
}
.install-banner__text { flex: 1; display: grid; gap: 1px; }
.install-banner__text strong { font-size: 13px; font-weight: 800; }
.install-banner__text small { font-size: 11px; color: var(--ds-muted-light); }
.install-banner__btn {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 8px 12px;
  border: 0;
  border-radius: 999px;
  background: #d70e1d;
  color: #fff;
  font-size: 12px;
  font-weight: 800;
  cursor: pointer;
}
.install-banner__close {
  width: 30px;
  height: 30px;
  border: 0;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.12);
  color: #fff;
  display: grid;
  place-items: center;
  cursor: pointer;
}
</style>
