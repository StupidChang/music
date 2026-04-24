// 全局認證狀態 — 已串接後端 Laravel Sanctum API
export const useAuth = () => {
  const config = useRuntimeConfig()
  const apiBase = config.public.apiBase as string

  const user = useState('auth_user', () => ({
    id: null as number | null,
    name: '',
    username: '',
    email: '',
    avatar: 'https://images.unsplash.com/photo-1570295999919-56ceb5ecca61?q=80&w=200&auto=format&fit=crop',
    role: 'musician' as 'musician' | 'client' | 'admin',
    isAdmin: false,
    isLoggedIn: false,
    plan: 'free' as 'free' | 'pro',
  }))

  const isLoggedIn = computed(() => user.value.isLoggedIn)
  const isAdmin = computed(() => user.value.isAdmin)

  const getToken = () => (typeof window !== 'undefined' ? localStorage.getItem('auth_token') : null)

  const authHeaders = () => {
    const token = getToken()
    return token ? { Authorization: `Bearer ${token}` } : {}
  }

  // Login: POST /api/auth/login → save token → fetch profile
  const login = async (email: string, password: string) => {
    try {
      const res = await $fetch<{ success: boolean; data: { token: string; user: any } }>(
        `${apiBase}/auth/login`,
        {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          body: { email, password },
        }
      )
      if (res.success && res.data?.token) {
        localStorage.setItem('auth_token', res.data.token)
        await fetchProfile()
      }
      return res
    } catch (err: any) {
      throw err?.data ?? err
    }
  }

  // Logout: POST /api/auth/logout → clear token
  const logout = async () => {
    try {
      await $fetch(`${apiBase}/auth/logout`, {
        method: 'POST',
        headers: { Accept: 'application/json', ...authHeaders() },
      })
    } catch {}
    localStorage.removeItem('auth_token')
    user.value = { ...user.value, isLoggedIn: false, id: null, name: '', username: '' }
    navigateTo('/')
  }

  // Fetch current user profile from GET /api/users/profile
  const fetchProfile = async () => {
    const token = getToken()
    if (!token) return
    try {
      const res = await $fetch<{ success: boolean; data: any }>(
        `${apiBase}/users/profile`,
        { headers: { Accept: 'application/json', Authorization: `Bearer ${token}` } }
      )
      if (res?.data) {
        const u = res.data
        user.value = {
          id: u.id,
          name: u.name,
          username: u.username ?? '',
          email: u.email,
          avatar: u.avatar ?? user.value.avatar,
          role: u.role ?? 'musician',
          isAdmin: !!u.is_admin,
          isLoggedIn: true,
          plan: u.subscription?.plan ?? (u.is_pro ? 'pro' : 'free'),
        }
      }
    } catch {
      localStorage.removeItem('auth_token')
    }
  }

  // Auto-restore session on app start
  const initAuth = async () => {
    if (!user.value.isLoggedIn && getToken()) {
      await fetchProfile()
    }
  }

  return { user, isLoggedIn, isAdmin, login, logout, fetchProfile, initAuth }
}
