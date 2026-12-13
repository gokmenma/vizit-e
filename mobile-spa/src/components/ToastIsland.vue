<script setup>
import { AlertCircle, CheckCircle2, Info } from '@lucide/vue'
import { useToast } from '../composables/useToast.js'

const toast = useToast()
</script>

<template>
  <Transition name="m-island">
    <div v-if="toast.state.visible" class="m-island" role="status" @click="toast.hide()">
      <AlertCircle v-if="toast.state.tone === 'err'" :size="18" style="color: #f87171" />
      <Info v-else-if="toast.state.tone === 'info'" :size="18" style="color: #60a5fa" />
      <CheckCircle2 v-else :size="18" />
      <span>{{ toast.state.message }}</span>
    </div>
  </Transition>
</template>
