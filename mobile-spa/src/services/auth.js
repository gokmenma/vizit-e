import { reactive, readonly } from 'vue'

const state = reactive({
  ready: false,
  authenticated: false,
  csrfToken: '',
  permissions: {},
  user: null,
  firma: null,
  firmalar: [],
})

function applySession(payload) {
  state.authenticated = Boolean(payload.authenticated)
  state.csrfToken = payload.csrf_token || ''
  state.permissions = payload.permissions || {}
  state.user = payload.user || null
  state.firma = payload.firma || null
  state.firmalar = payload.firmalar || []
}

async function request(action = 'session', options = {}) {
  const response = await fetch(`/api/auth.php?action=${encodeURIComponent(action)}`, {
    credentials: 'same-origin',
    headers: {
      Accept: 'application/json',
      ...(options.headers || {}),
    },
    ...options,
  })

  const payload = await response.json().catch(() => ({
    success: false,
    message: 'Sunucudan geçersiz yanıt alındı.',
  }))

  if (payload.csrf_token) {
    state.csrfToken = payload.csrf_token
  }

  if (!response.ok || payload.success === false) {
    const error = new Error(payload.message || 'İşlem tamamlanamadı.')
    error.status = response.status
    throw error
  }

  return payload
}

export const auth = {
  state: readonly(state),

  async bootstrap(force = false) {
    if (state.ready && !force) return state
    try {
      applySession(await request('session'))
    } catch {
      this.expire()
    } finally {
      state.ready = true
    }
    return state
  },

  expire() {
    state.authenticated = false
    state.user = null
    state.permissions = {}
    state.firma = null
    state.firmalar = []
  },

  async login({ username, password }) {
    if (!state.csrfToken) {
      await this.bootstrap(true)
    }
    const payload = await request('login', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': state.csrfToken,
      },
      body: JSON.stringify({ username, password }),
    })
    applySession(payload)
    return state
  },

  async switchFirma(isyeriId) {
    const payload = await request('switch_firma', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': state.csrfToken,
      },
      body: JSON.stringify({ isyeri_id: isyeriId }),
    })
    applySession(payload)
    return state
  },

  can(permission) {
    if (!permission) return true
    return Boolean(state.permissions?.[permission])
  },

  async logout() {
    if (!state.csrfToken) {
      await this.bootstrap(true)
    }
    try {
      const payload = await request('logout', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-Token': state.csrfToken,
        },
        body: JSON.stringify({}),
      })
      applySession(payload)
    } catch {
      this.expire()
    }
  },
}
