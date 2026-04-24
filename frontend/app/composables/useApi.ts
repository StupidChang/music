// Thin wrapper around $fetch — auto-injects auth token and base URL
export const useApi = () => {
  const config = useRuntimeConfig()
  const apiBase = config.public.apiBase as string

  const getToken = () =>
    typeof window !== 'undefined' ? localStorage.getItem('auth_token') : null

  const apiFetch = <T = unknown>(path: string, options: Parameters<typeof $fetch>[1] = {}) => {
    const token = getToken()

    return $fetch<T>(`${apiBase}${path}`, {
      ...options,
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        ...(token ? { Authorization: `Bearer ${token}` } : {}),
        ...(options.headers as Record<string, string> ?? {}),
      },
      onResponseError({ response }) {
        if (response.status === 401) {
          if (typeof window !== 'undefined') localStorage.removeItem('auth_token')
          navigateTo('/')
        }
      }
    })
  }

  return { apiFetch }
}
