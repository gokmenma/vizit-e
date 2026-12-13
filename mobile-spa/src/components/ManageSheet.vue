<script setup>
import { X } from '@lucide/vue'

defineProps({
  open: Boolean,
  title: { type: String, default: '' },
})

const emit = defineEmits(['close'])
</script>

<template>
  <div v-if="open" class="msheet-backdrop" @click.self="emit('close')">
    <section class="msheet" role="dialog" aria-modal="true">
      <div class="msheet__handle" />
      <header class="msheet__head">
        <h2 class="msheet__title">{{ title }}</h2>
        <button type="button" class="msheet__close" aria-label="Kapat" @click="emit('close')">
          <X :size="18" />
        </button>
      </header>
      <div class="msheet__body">
        <slot />
      </div>
    </section>
  </div>
</template>

<style scoped>
.msheet-backdrop {
  position: fixed;
  inset: 0;
  z-index: 110;
  display: flex;
  align-items: flex-end;
  justify-content: center;
  background: rgba(9, 13, 24, 0.52);
  backdrop-filter: blur(5px);
}
.msheet {
  width: 100%;
  max-width: 540px;
  max-height: 88svh;
  display: flex;
  flex-direction: column;
  padding: 10px 18px calc(22px + var(--ds-safe-bottom));
  border-radius: 28px 28px 0 0;
  background: var(--ds-surface);
  box-shadow: var(--ds-shadow-float);
}
.msheet__handle {
  width: 42px;
  height: 4px;
  margin: 0 auto 12px;
  border-radius: 999px;
  background: #cbd5e1;
}
.msheet__head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 14px;
}
.msheet__title { margin: 0; font-size: 18px; font-weight: 800; }
.msheet__close {
  width: 36px;
  height: 36px;
  border: 0;
  border-radius: 50%;
  background: var(--ds-surface-subtle);
  color: var(--ds-ink);
  display: grid;
  place-items: center;
  cursor: pointer;
}
.msheet__body {
  overflow-y: auto;
  display: grid;
  gap: 14px;
  padding-bottom: 8px;
}
</style>
