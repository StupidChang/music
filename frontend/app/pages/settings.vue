<template>
  <div class="min-h-screen pt-24 pb-12 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 bg-almond animate-fade-in">
    <div class="mb-8 flex items-baseline gap-4">
      <h1 class="text-3xl font-bold text-leather tracking-tight">帳號設定</h1>
      <span class="text-sm text-stone-500 hidden md:inline-block">管理您的個人資料與偏好</span>
    </div>
    
    <div class="bg-white rounded-xl border border-stone-300 shadow-sm overflow-hidden min-h-[calc(100vh-10rem)]">
      <div class="grid md:grid-cols-[260px_1fr] min-h-[calc(100vh-10rem)]">
        <!-- Sidebar -->
        <div class="bg-[#FAF9F6] border-r border-stone-300">
          <nav class="flex overflow-x-auto md:flex-col md:overflow-visible p-2 md:p-4 gap-1 md:gap-2">
            <button
              v-for="tab in tabs"
              :key="tab.id"
              @click="activeTab = tab.id"
              class="flex items-center gap-3 flex-1 md:flex-none px-4 py-3 text-left text-sm font-bold tracking-wider transition-all duration-200 rounded-lg whitespace-nowrap"
              :class="activeTab === tab.id ? 'bg-white text-leather shadow-sm border border-stone-200' : 'text-stone-500 hover:text-leather hover:bg-white/60 border border-transparent'"
            >
              <UIcon :name="tab.icon" class="w-4 h-4" />
              {{ tab.label }}
            </button>
          </nav>
        </div>

        <!-- Content -->
        <div class="p-6 md:p-10 bg-white">
          <Transition name="fade" mode="out-in">
            <!-- General Settings -->
            <div v-if="activeTab === 'general'" key="general" class="space-y-8 max-w-2xl">
              <div>
                <h2 class="text-lg font-bold text-leather border-b border-stone-200 pb-2 mb-6 flex items-center gap-2">
                  <UIcon name="i-lucide-globe" class="w-5 h-5 text-gold" />
                  一般設定
                </h2>
                <div class="space-y-6">
                  <div class="grid md:grid-cols-2 gap-6">
                    <UFormField label="顯示語言" class="font-medium text-stone-700">
                      <USelectMenu
                        v-model="language"
                        :options="['繁體中文', 'English', '日本語']"
                        size="lg"
                        :ui="{ rounded: 'rounded-lg', color: { gray: { outline: 'bg-stone-50 ring-stone-200 focus:ring-leather' } } }"
                      />
                    </UFormField>
                    <UFormField label="地區 / 時區" class="font-medium text-stone-700">
                      <USelectMenu
                        v-model="timezone"
                        :options="['(GMT+08:00) Taipei', '(GMT+09:00) Tokyo', '(GMT-08:00) Pacific Time']"
                        size="lg"
                        :ui="{ rounded: 'rounded-lg', color: { gray: { outline: 'bg-stone-50 ring-stone-200 focus:ring-leather' } } }"
                      />
                    </UFormField>
                  </div>

                  <div class="pt-6 flex justify-end">
                    <UButton color="black" variant="solid" class="px-8" @click="saveGeneralSettings">
                      儲存變更
                    </UButton>
                  </div>
                </div>
              </div>
            </div>

            <!-- Account Security -->
            <div v-else-if="activeTab === 'account'" key="account" class="space-y-8 max-w-2xl">
              <div>
                <h2 class="text-lg font-bold text-leather border-b border-stone-200 pb-2 mb-6 flex items-center gap-2">
                  <UIcon name="i-lucide-shield" class="w-5 h-5 text-gold" />
                  帳號安全
                </h2>
                
                <div class="space-y-6">
                  <UFormField label="電子郵件地址" class="font-medium text-stone-700">
                    <div class="flex gap-4">
                      <UInput 
                        model-value="alex@example.com" 
                        disabled 
                        icon="i-lucide-mail" 
                        class="flex-1"
                        :ui="{ rounded: 'rounded-lg', color: { gray: { outline: 'bg-stone-50 text-stone-500' } } }" 
                      />
                      <UButton color="gray" variant="ghost" size="sm">驗證狀態: 已驗證</UButton>
                    </div>
                  </UFormField>

                  <div class="pt-6 border-t border-stone-200">
                    <h3 class="text-sm font-bold text-leather mb-4">登入與密碼</h3>
                    <div class="bg-stone-100 rounded-lg p-4 border border-stone-200 flex items-center justify-between">
                      <div>
                        <p class="text-sm font-bold text-stone-700">密碼</p>
                        <p class="text-xs text-stone-500 mt-1">上次變更於 3 個月前</p>
                      </div>
                      <UButton color="white" variant="solid" class="border border-stone-200 text-stone-600 hover:text-leather">
                        變更密碼
                      </UButton>
                    </div>
                  </div>

                  <div class="pt-6">
                    <div class="rounded-lg border border-red-100 bg-red-50/30 p-6">
                      <h3 class="text-sm font-bold text-red-800 mb-2 flex items-center gap-2">
                        <UIcon name="i-lucide-alert-triangle" class="w-4 h-4" />
                        危險區域
                      </h3>
                      <p class="text-xs text-red-600/80 mb-4">刪除帳號後，您的所有作品、播放清單與個人資料將無法復原。</p>
                      <UButton color="red" variant="soft" size="sm" class="hover:bg-red-100 transition-colors">
                        刪除我的帳號
                      </UButton>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Notifications -->
            <div v-else-if="activeTab === 'notifications'" key="notifications" class="space-y-8 max-w-2xl">
               <div>
                <h2 class="text-lg font-bold text-leather border-b border-stone-200 pb-2 mb-6 flex items-center gap-2">
                  <UIcon name="i-lucide-bell" class="w-5 h-5 text-gold" />
                  通知設定
                </h2>

                <div class="space-y-1">
                  <div class="flex items-center justify-between py-4 px-4 hover:bg-stone-50 rounded-lg transition-colors">
                    <div class="flex gap-3 flex-1">
                      <div class="mt-1">
                         <UIcon name="i-lucide-mail" class="w-5 h-5 text-stone-400" />
                      </div>
                      <div>
                        <h3 class="text-sm font-bold text-stone-700">Email 通知</h3>
                        <p class="text-xs text-stone-500 mt-0.5">接收關於帳號安全與重要更新的信件</p>
                      </div>
                    </div>
                    <div class="flex-shrink-0 ml-4">
                      <UToggle v-model="notifications.email" />
                    </div>
                  </div>

                  <div class="flex items-center justify-between py-4 px-4 hover:bg-stone-50 rounded-lg transition-colors">
                    <div class="flex gap-3 flex-1">
                      <div class="mt-1">
                         <UIcon name="i-lucide-music" class="w-5 h-5 text-stone-400" />
                      </div>
                      <div>
                        <h3 class="text-sm font-bold text-stone-700">創作者更新</h3>
                        <p class="text-xs text-stone-500 mt-0.5">當您追蹤的創作者發布新作品時通知</p>
                      </div>
                    </div>
                    <div class="flex-shrink-0 ml-4">
                      <UToggle v-model="notifications.newUploads" />
                    </div>
                  </div>

                  <div class="flex items-center justify-between py-4 px-4 hover:bg-stone-50 rounded-lg transition-colors">
                    <div class="flex gap-3 flex-1">
                      <div class="mt-1">
                         <UIcon name="i-lucide-tag" class="w-5 h-5 text-stone-400" />
                      </div>
                      <div>
                        <h3 class="text-sm font-bold text-stone-700">行銷與優惠</h3>
                        <p class="text-xs text-stone-500 mt-0.5">接收精選產品優惠與平台活動資訊</p>
                      </div>
                    </div>
                    <div class="flex-shrink-0 ml-4">
                      <UToggle v-model="notifications.marketing" />
                    </div>
                  </div>

                  <div class="flex items-center justify-between py-4 px-4 hover:bg-stone-50 rounded-lg transition-colors">
                    <div class="flex gap-3 flex-1">
                      <div class="mt-1">
                         <UIcon name="i-lucide-folder-edit" class="w-5 h-5 text-stone-400" />
                      </div>
                      <div>
                        <h3 class="text-sm font-bold text-stone-700">作品管理</h3>
                        <p class="text-xs text-stone-500 mt-0.5">收到關於作品狀態、評論與互動的通知</p>
                      </div>
                    </div>
                    <div class="flex-shrink-0 ml-4">
                      <UToggle v-model="notifications.workManagement" />
                    </div>
                  </div>
                </div>

                <div class="pt-6 flex justify-end">
                  <UButton color="black" variant="solid" class="px-8" @click="saveNotifications">
                    儲存變更
                  </UButton>
                </div>
              </div>
            </div>

            <!-- Work Management -->
            <div v-else-if="activeTab === 'works'" key="works" class="space-y-8 max-w-4xl">
              <div>
                <h2 class="text-lg font-bold text-leather border-b border-stone-200 pb-2 mb-6 flex items-center gap-2">
                  <UIcon name="i-lucide-folder-open" class="w-5 h-5 text-gold" />
                  作品管理
                </h2>

                <div class="space-y-4">
                  <!-- Work Item 1 -->
                  <div class="bg-white border border-stone-300 rounded-lg p-4 hover:border-gold transition-all duration-300 group">
                    <div class="flex items-center gap-4">
                      <div class="w-20 h-20 bg-charcoal rounded-lg overflow-hidden flex-shrink-0">
                        <img
                          src="https://images.unsplash.com/photo-1511379938547-c1f69419868d?q=80&w=800&auto=format&fit=crop"
                          alt="作品封面"
                          class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity"
                        >
                      </div>
                      <div class="flex-1 min-w-0">
                        <h3 class="text-base font-sans font-bold text-charcoal group-hover:text-leather transition">
                          Minimoog Model D 評測
                        </h3>
                        <p class="text-xs text-leather/80 mt-1">發布於 2025-11-20</p>
                        <div class="flex items-center gap-4 mt-2 text-xs text-leather/80">
                          <span class="flex items-center gap-1">
                            <UIcon name="i-lucide-eye" class="w-3 h-3" />
                            1,234 次觀看
                          </span>
                          <span class="flex items-center gap-1">
                            <UIcon name="i-lucide-thumbs-up" class="w-3 h-3" />
                            89 個讚
                          </span>
                          <span class="flex items-center gap-1">
                            <UIcon name="i-lucide-message-circle" class="w-3 h-3" />
                            23 則留言
                          </span>
                        </div>
                      </div>
                      <div class="flex items-center gap-2 flex-shrink-0">
                        <UButton color="gray" variant="ghost" size="sm" icon="i-lucide-pencil">
                          編輯
                        </UButton>
                        <UButton color="red" variant="ghost" size="sm" icon="i-lucide-trash-2">
                          刪除
                        </UButton>
                      </div>
                    </div>
                  </div>

                  <!-- Work Item 2 -->
                  <div class="bg-white border border-stone-300 rounded-lg p-4 hover:border-gold transition-all duration-300 group">
                    <div class="flex items-center gap-4">
                      <div class="w-20 h-20 bg-charcoal rounded-lg overflow-hidden flex-shrink-0">
                        <img
                          src="https://images.unsplash.com/photo-1598653222000-6b7b7a552625?q=80&w=800&auto=format&fit=crop"
                          alt="作品封面"
                          class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity"
                        >
                      </div>
                      <div class="flex-1 min-w-0">
                        <h3 class="text-base font-sans font-bold text-charcoal group-hover:text-leather transition">
                          TR-808 鼓機使用心得
                        </h3>
                        <p class="text-xs text-leather/80 mt-1">發布於 2025-11-15</p>
                        <div class="flex items-center gap-4 mt-2 text-xs text-leather/80">
                          <span class="flex items-center gap-1">
                            <UIcon name="i-lucide-eye" class="w-3 h-3" />
                            2,567 次觀看
                          </span>
                          <span class="flex items-center gap-1">
                            <UIcon name="i-lucide-thumbs-up" class="w-3 h-3" />
                            156 個讚
                          </span>
                          <span class="flex items-center gap-1">
                            <UIcon name="i-lucide-message-circle" class="w-3 h-3" />
                            45 則留言
                          </span>
                        </div>
                      </div>
                      <div class="flex items-center gap-2 flex-shrink-0">
                        <UButton color="gray" variant="ghost" size="sm" icon="i-lucide-pencil">
                          編輯
                        </UButton>
                        <UButton color="red" variant="ghost" size="sm" icon="i-lucide-trash-2">
                          刪除
                        </UButton>
                      </div>
                    </div>
                  </div>

                  <!-- Work Item 3 -->
                  <div class="bg-white border border-stone-300 rounded-lg p-4 hover:border-gold transition-all duration-300 group">
                    <div class="flex items-center gap-4">
                      <div class="w-20 h-20 bg-charcoal rounded-lg overflow-hidden flex-shrink-0">
                        <img
                          src="https://images.unsplash.com/photo-1550985543-f4423c9d7481?q=80&w=800&auto=format&fit=crop"
                          alt="作品封面"
                          class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity"
                        >
                      </div>
                      <div class="flex-1 min-w-0">
                        <h3 class="text-base font-sans font-bold text-charcoal group-hover:text-leather transition">
                          Prophet-6 合成器音色探索
                        </h3>
                        <p class="text-xs text-leather/80 mt-1">發布於 2025-11-10</p>
                        <div class="flex items-center gap-4 mt-2 text-xs text-leather/80">
                          <span class="flex items-center gap-1">
                            <UIcon name="i-lucide-eye" class="w-3 h-3" />
                            987 次觀看
                          </span>
                          <span class="flex items-center gap-1">
                            <UIcon name="i-lucide-thumbs-up" class="w-3 h-3" />
                            67 個讚
                          </span>
                          <span class="flex items-center gap-1">
                            <UIcon name="i-lucide-message-circle" class="w-3 h-3" />
                            12 則留言
                          </span>
                        </div>
                      </div>
                      <div class="flex items-center gap-2 flex-shrink-0">
                        <UButton color="gray" variant="ghost" size="sm" icon="i-lucide-pencil">
                          編輯
                        </UButton>
                        <UButton color="red" variant="ghost" size="sm" icon="i-lucide-trash-2">
                          刪除
                        </UButton>
                      </div>
                    </div>
                  </div>

                  <!-- Add New Work Button -->
                  <div class="pt-4">
                    <UButton color="black" variant="solid" icon="i-lucide-plus" class="w-full md:w-auto">
                      新增作品
                    </UButton>
                  </div>
                </div>
              </div>
            </div>
          </Transition>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
useHead({
  title: '帳號設定 - Mmatching'
})

const toast = useToast()
const activeTab = ref('general')

const tabs = [
  { id: 'general', label: '一般設定', icon: 'i-lucide-settings' },
  { id: 'account', label: '帳號安全', icon: 'i-lucide-shield' },
  { id: 'notifications', label: '通知設定', icon: 'i-lucide-bell' },
  { id: 'works', label: '作品管理', icon: 'i-lucide-folder-open' }
]

// General settings
const language = ref('繁體中文')
const timezone = ref('(GMT+08:00) Taipei')

// Notifications
const notifications = ref({
  email: true,
  newUploads: true,
  marketing: false,
  workManagement: true
})

// Save general settings
const saveGeneralSettings = () => {
  toast.add({
    title: '設定已儲存',
    description: '您的一般設定已成功更新',
    color: 'green',
    icon: 'i-lucide-check-circle'
  })
}

// Save notification settings
const saveNotifications = () => {
  toast.add({
    title: '通知設定已更新',
    description: '您的通知偏好已成功儲存',
    color: 'green',
    icon: 'i-lucide-bell'
  })
}
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease;
  transition-property: opacity, transform;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(5px);
}
</style>