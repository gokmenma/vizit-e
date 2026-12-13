import { auth } from './auth.js'

export async function apiGet(endpoint, params = {}) {
  const qs = new URLSearchParams()
  Object.entries(params).forEach(([k, v]) => {
    if (v !== undefined && v !== null && v !== '') qs.set(k, String(v))
  })
  const query = qs.toString()
  const url = `/api/${endpoint}${query ? (endpoint.includes('?') ? '&' : '?') + query : ''}`

  const res = await fetch(url, {
    credentials: 'same-origin',
    headers: { Accept: 'application/json' },
  })
  if (res.status === 401) {
    auth.expire()
  }
  const data = await res.json().catch(() => ({ success: false, message: 'Sunucu yanıtı okunamadı.' }))
  if (!res.ok || data.success === false) {
    const err = new Error(data.message || 'İstek başarısız.')
    err.status = res.status
    err.code = data.code || ''
    throw err
  }
  return data
}

export async function apiPost(endpoint, body = {}) {
  if (!auth.state.csrfToken) {
    await auth.bootstrap(true)
  }
  const res = await fetch(`/api/${endpoint}`, {
    method: 'POST',
    credentials: 'same-origin',
    headers: {
      Accept: 'application/json',
      'Content-Type': 'application/json',
      'X-CSRF-Token': auth.state.csrfToken,
    },
    body: JSON.stringify(body),
  })
  if (res.status === 401) {
    auth.expire()
  }
  const data = await res.json().catch(() => ({ success: false, message: 'Sunucu yanıtı okunamadı.' }))
  if (data.csrf_token) {
    await auth.bootstrap(true)
  }
  if (!res.ok || data.success === false) {
    const err = new Error(data.message || 'İşlem başarısız.')
    err.status = res.status
    err.code = data.code || ''
    throw err
  }
  return data
}
