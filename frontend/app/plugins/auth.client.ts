// Restore auth session on page load (client-side only)
export default defineNuxtPlugin(async () => {
  const { initAuth } = useAuth()
  await initAuth()
})
