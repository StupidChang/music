<template>
  <nav class="fixed top-0 w-full z-50 h-16 px-6 flex justify-between items-center transition-all duration-300 bg-white border-b border-stone-300 shadow-sm" style="background-color: white;">
    <!-- Logo -->
    <NuxtLink
      to="/"
      class="text-xl font-bold tracking-tight text-charcoal cursor-pointer hover:opacity-80 transition flex items-center gap-1"
    >
      <span class="text-brand font-black">M</span><span>matching</span>
    </NuxtLink>

    <!-- Center Menu (Desktop) -->
    <div class="hidden md:flex h-full items-center gap-1 text-xs font-semibold tracking-wide text-stone-600">
      <NuxtLink
        to="/"
        class="px-4 py-2 rounded-md hover:bg-stone-100 hover:text-charcoal transition"
        :class="$route.path === '/' ? 'text-brand bg-brand/5' : ''"
      >
        首頁
      </NuxtLink>
      <NuxtLink
        to="/find-musicians"
        class="px-4 py-2 rounded-md hover:bg-stone-100 hover:text-charcoal transition"
        :class="$route.path === '/find-musicians' ? 'text-brand bg-brand/5' : ''"
      >
        尋找音樂人
      </NuxtLink>
      <NuxtLink
        to="/find-clients"
        class="px-4 py-2 rounded-md hover:bg-stone-100 hover:text-charcoal transition"
        :class="$route.path === '/find-clients' ? 'text-brand bg-brand/5' : ''"
      >
        尋找客戶
      </NuxtLink>
      <NuxtLink
        to="/news"
        class="px-4 py-2 rounded-md hover:bg-stone-100 hover:text-charcoal transition"
        :class="$route.path === '/news' ? 'text-brand bg-brand/5' : ''"
      >
        最新消息
      </NuxtLink>
      <NuxtLink
        to="/tools"
        class="px-4 py-2 rounded-md hover:bg-stone-100 hover:text-charcoal transition"
        :class="$route.path === '/tools' ? 'text-brand bg-brand/5' : ''"
      >
        小工具
      </NuxtLink>
    </div>

    <!-- Right: User & Actions -->
    <div class="flex items-center gap-3">

      <!-- 未登入：顯示登入/註冊按鈕 -->
      <template v-if="!user.isLoggedIn">
        <NuxtLink
          to="/login"
          class="px-4 py-2 text-xs font-semibold text-leather hover:text-charcoal transition"
        >
          登入
        </NuxtLink>
        <NuxtLink
          to="/login?tab=register"
          class="px-5 py-2 bg-brand text-white text-xs font-semibold rounded-md hover:bg-brand-dark transition"
        >
          免費加入
        </NuxtLink>
      </template>

      <!-- 已登入：顯示使用者選單 -->
      <template v-else>
        <!-- 通知鈴 -->
        <button class="relative p-2 text-stone-500 hover:text-charcoal hover:bg-stone-100 rounded-md transition">
          <UIcon name="i-lucide-bell" class="w-5 h-5" />
          <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>
        </button>

        <!-- 使用者下拉 -->
        <div class="relative group" tabindex="0">
          <div class="flex items-center gap-2.5 cursor-pointer px-2 py-1.5 rounded-lg hover:bg-stone-100 transition">
            <img
              :src="user.avatar"
              class="w-8 h-8 rounded-full object-cover border-2 border-stone-200"
              :alt="user.name"
            >
            <div class="hidden lg:block text-left">
              <p class="text-xs font-bold text-charcoal leading-tight">{{ user.name }}</p>
              <p class="text-[10px] text-stone-400">@{{ user.username }}</p>
            </div>
            <UIcon name="i-lucide-chevron-down" class="w-3.5 h-3.5 text-stone-400 hidden lg:block" />
          </div>

          <!-- Dropdown -->
          <div class="dropdown-content absolute right-0 top-full w-52 z-50">
            <div class="mt-2 bg-white text-stone-700 border border-stone-300 shadow-xl rounded-xl overflow-hidden">
              <!-- User Info Header -->
              <div class="px-4 py-3 border-b border-stone-200 bg-stone-100">
                <p class="text-sm font-bold text-charcoal">{{ user.name }}</p>
                <p class="text-xs text-stone-400">@{{ user.username }}</p>
                <div class="mt-2">
                  <span class="text-[10px] uppercase tracking-wider font-bold px-2 py-0.5 rounded-full"
                    :class="user.plan === 'pro' ? 'bg-brand text-white' : 'bg-stone-200 text-stone-600'"
                  >
                    {{ user.plan === 'pro' ? 'Pro 會員' : '免費會員' }}
                  </span>
                </div>
              </div>
              <!-- Menu Items -->
              <div class="py-1">
                <NuxtLink
                  to="/profile"
                  class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold hover:bg-stone-50 hover:text-brand transition-colors"
                >
                  <UIcon name="i-lucide-user" class="w-4 h-4 text-stone-400" />
                  個人檔案
                </NuxtLink>
                <NuxtLink
                  to="/settings"
                  class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold hover:bg-stone-50 hover:text-brand transition-colors"
                >
                  <UIcon name="i-lucide-settings" class="w-4 h-4 text-stone-400" />
                  帳號設定
                </NuxtLink>
                <a
                  href="#"
                  class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold hover:bg-stone-50 hover:text-brand transition-colors"
                  @click.prevent
                >
                  <UIcon name="i-lucide-heart" class="w-4 h-4 text-stone-400" />
                  收藏清單
                </a>
                <!-- 管理員入口 -->
                <NuxtLink
                  v-if="user.isAdmin"
                  to="/admin"
                  class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold hover:bg-amber-50 hover:text-amber-700 transition-colors border-t border-stone-200 mt-1"
                >
                  <UIcon name="i-lucide-shield" class="w-4 h-4 text-amber-500" />
                  後台管理
                </NuxtLink>
              </div>
              <!-- Logout -->
              <div class="border-t border-stone-200 py-1">
                <a
                  href="#"
                  class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-red-600 hover:bg-red-50 transition-colors"
                  @click.prevent="handleLogout"
                >
                  <UIcon name="i-lucide-log-out" class="w-4 h-4" />
                  登出
                </a>
              </div>
            </div>
          </div>
        </div>
      </template>

      <!-- Mobile Menu Button -->
      <button
        class="md:hidden p-2 text-stone-600 hover:text-charcoal hover:bg-stone-100 rounded-md transition"
        @click="mobileMenuOpen = !mobileMenuOpen"
      >
        <UIcon
          :name="mobileMenuOpen ? 'i-lucide-x' : 'i-lucide-menu'"
          class="w-5 h-5"
        />
      </button>
    </div>

    <!-- Mobile Menu -->
    <Transition name="slide-down">
      <div
        v-if="mobileMenuOpen"
        class="absolute top-16 left-0 w-full bg-white border-b border-stone-300 shadow-lg md:hidden"
      >
        <div class="flex flex-col py-2 text-stone-600">
          <NuxtLink
            to="/"
            class="flex items-center gap-3 px-6 py-3.5 hover:bg-stone-50 hover:text-brand transition text-sm font-semibold border-b border-stone-200"
            @click="mobileMenuOpen = false"
          >
            <UIcon name="i-lucide-home" class="w-4 h-4" />
            首頁
          </NuxtLink>
          <NuxtLink
            to="/find-musicians"
            class="flex items-center gap-3 px-6 py-3.5 hover:bg-stone-50 hover:text-brand transition text-sm font-semibold border-b border-stone-200"
            @click="mobileMenuOpen = false"
          >
            <UIcon name="i-lucide-music" class="w-4 h-4" />
            尋找音樂人
          </NuxtLink>
          <NuxtLink
            to="/find-clients"
            class="flex items-center gap-3 px-6 py-3.5 hover:bg-stone-50 hover:text-brand transition text-sm font-semibold border-b border-stone-200"
            @click="mobileMenuOpen = false"
          >
            <UIcon name="i-lucide-briefcase" class="w-4 h-4" />
            尋找客戶
          </NuxtLink>
          <NuxtLink
            to="/news"
            class="flex items-center gap-3 px-6 py-3.5 hover:bg-stone-50 hover:text-brand transition text-sm font-semibold border-b border-stone-200"
            @click="mobileMenuOpen = false"
          >
            <UIcon name="i-lucide-newspaper" class="w-4 h-4" />
            最新消息
          </NuxtLink>
          <NuxtLink
            to="/tools"
            class="flex items-center gap-3 px-6 py-3.5 hover:bg-stone-50 hover:text-brand transition text-sm font-semibold"
            @click="mobileMenuOpen = false"
          >
            <UIcon name="i-lucide-wrench" class="w-4 h-4" />
            小工具
          </NuxtLink>

          <!-- Mobile Auth -->
          <div class="px-6 py-4 border-t border-stone-200 mt-2 flex gap-3" v-if="!user.isLoggedIn">
            <NuxtLink to="/login" class="flex-1 py-2.5 text-center text-sm font-semibold border border-stone-300 rounded-lg text-charcoal hover:bg-stone-50 transition" @click="mobileMenuOpen = false">
              登入
            </NuxtLink>
            <NuxtLink to="/login?tab=register" class="flex-1 py-2.5 text-center text-sm font-semibold bg-brand text-white rounded-lg hover:bg-brand-dark transition" @click="mobileMenuOpen = false">
              免費加入
            </NuxtLink>
          </div>
        </div>
      </div>
    </Transition>
  </nav>
</template>

<script setup lang="ts">
const { user, logout } = useAuth()
const route = useRoute()
const mobileMenuOpen = ref(false)

const handleLogout = () => {
  logout()
  mobileMenuOpen.value = false
}

// 路由變更時關閉手機選單
watch(() => route.path, () => {
  mobileMenuOpen.value = false
})
</script>

<style scoped>
.text-brand { color: var(--color-brand); }
.bg-brand { background-color: var(--color-brand); }
.bg-brand\/5 { background-color: rgba(61, 90, 110, 0.05); }
.bg-brand\/10 { background-color: rgba(61, 90, 110, 0.1); }
.bg-brand-dark { background-color: var(--color-brand-dark); }
.hover\:bg-brand-dark:hover { background-color: var(--color-brand-dark); }

.slide-down-enter-active,
.slide-down-leave-active {
  transition: all 0.25s ease;
}

.slide-down-enter-from,
.slide-down-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}
</style>
