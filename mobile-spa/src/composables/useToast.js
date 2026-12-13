import { reactive, readonly } from 'vue'

const state = reactive({
  visible: false,
  message: '',
  tone: 'ok',
})

let timer = null

function show(message, tone = 'ok', duration = 2800) {
  clearTimeout(timer)
  state.message = message
  state.tone = tone
  state.visible = true
  timer = setTimeout(() => {
    state.visible = false
  }, duration)
}

export function useToast() {
  return {
    state: readonly(state),
    success: (msg) => show(msg, 'ok'),
    error: (msg) => show(msg, 'err', 3600),
    info: (msg) => show(msg, 'info'),
    hide: () => {
      clearTimeout(timer)
      state.visible = false
    },
  }
}
