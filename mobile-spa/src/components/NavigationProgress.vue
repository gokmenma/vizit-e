<script setup>
import { navState } from '../services/navigation.js'
</script>

<template>
  <div class="nav-progress" :class="{ 'is-active': navState.loading }" aria-hidden="true">
    <div class="nav-progress__bar" />
  </div>
  <div v-if="navState.slow" class="nav-slow-hint" role="status">
    <span class="nav-slow-hint__spinner" />
    <span>Sayfa yükleniyor...</span>
  </div>
</template>
