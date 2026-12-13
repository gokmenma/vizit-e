import { reactive } from 'vue'

export const navState = reactive({
  loading: false,
  slow: false,
})

let slowTimer = null

export function startNavigation() {
  navState.loading = true
  navState.slow = false
  clearTimeout(slowTimer)
  slowTimer = setTimeout(() => {
    if (navState.loading) navState.slow = true
  }, 450)
}

export function finishNavigation() {
  clearTimeout(slowTimer)
  navState.loading = false
  navState.slow = false
}
