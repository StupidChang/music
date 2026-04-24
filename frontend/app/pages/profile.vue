<template>
  <div class="min-h-screen bg-almond flex items-center justify-center">
    <div class="text-stone-400 text-sm">載入中...</div>
  </div>
</template>

<script setup lang="ts">
const { user } = useAuth()

onMounted(() => {
  if (user.value.isLoggedIn && user.value.username) {
    navigateTo(`/profile/${user.value.username}`, { replace: true })
  } else {
    navigateTo('/login', { replace: true })
  }
})
</script>
