export function useHaptics() {
  const vibrate = (ms) => {
    try {
      if (typeof navigator !== 'undefined' && typeof navigator.vibrate === 'function') {
        navigator.vibrate(ms)
      }
    } catch {
      // ignore
    }
  }
  return {
    tap: () => vibrate(10),
    medium: () => vibrate(18),
    success: () => vibrate([12, 30, 16]),
  }
}
