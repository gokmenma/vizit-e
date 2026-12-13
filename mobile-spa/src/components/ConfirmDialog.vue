<script setup>
defineProps({
  open: Boolean,
  title: { type: String, default: 'Emin misiniz?' },
  message: { type: String, default: '' },
  confirmText: { type: String, default: 'Onayla' },
  danger: Boolean,
  busy: Boolean,
})
const emit = defineEmits(['close', 'confirm'])
</script>

<template>
  <div v-if="open" class="m-layer" @click.self="emit('close')">
    <section class="m-sheet" role="alertdialog" aria-modal="true">
      <div class="m-sheet__head">
        <h2>{{ title }}</h2>
      </div>
      <p v-if="message" style="margin: 0; color: var(--ds-muted); font-size: 14px; line-height: 1.45">
        {{ message }}
      </p>
      <div class="m-actions" style="margin-top: 6px">
        <button type="button" class="m-btn m-btn--light" :disabled="busy" @click="emit('close')">Vazgeç</button>
        <button
          type="button"
          class="m-btn"
          :class="danger ? 'm-btn--danger-solid' : 'm-btn--primary'"
          :disabled="busy"
          @click="emit('confirm')"
        >
          {{ busy ? 'İşleniyor...' : confirmText }}
        </button>
      </div>
    </section>
  </div>
</template>
