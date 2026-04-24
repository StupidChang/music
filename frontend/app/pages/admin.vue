<template>
  <div class="min-h-screen bg-stone-50 animate-fade-in">
    <!-- Admin Header -->
    <div class="bg-white border-b border-stone-300 pt-20 pb-5 px-6">
      <div class="max-w-7xl mx-auto flex items-center justify-between">
        <div>
          <div class="flex items-center gap-2 mb-1">
            <UIcon name="i-lucide-shield" class="w-5 h-5 text-amber-500" />
            <h1 class="text-xl font-bold text-charcoal">後台管理</h1>
          </div>
          <p class="text-sm text-stone-400">Mmatching 管理控制台</p>
        </div>
        <div class="flex items-center gap-2 text-xs text-stone-400">
          <span class="w-2 h-2 rounded-full bg-green-400"></span>
          系統正常運行
        </div>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Stats Overview -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div
          v-for="stat in adminStats"
          :key="stat.label"
          class="bg-white rounded-xl p-5 border border-stone-300 shadow-sm hover:shadow-md transition-shadow"
        >
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-stone-400 uppercase tracking-wider">{{ stat.label }}</span>
            <div class="p-2 rounded-lg" :style="{ backgroundColor: stat.bgColor }">
              <UIcon :name="stat.icon" class="text-lg" :style="{ color: stat.iconColor }" />
            </div>
          </div>
          <div class="text-2xl font-bold text-charcoal mb-1">{{ stat.value }}</div>
          <div class="text-xs flex items-center gap-1" :class="stat.trend > 0 ? 'text-green-600' : 'text-stone-400'">
            <UIcon :name="stat.trend > 0 ? 'i-lucide-trending-up' : 'i-lucide-minus'" class="w-3.5 h-3.5" />
            {{ stat.trendText }}
          </div>
        </div>
      </div>

      <!-- Management Tabs -->
      <div class="bg-white rounded-xl border border-stone-300 shadow-sm overflow-hidden">
        <!-- Tab Bar -->
        <div class="flex border-b border-stone-200 overflow-x-auto">
          <button
            v-for="tab in adminTabs"
            :key="tab.id"
            @click="activeTab = tab.id"
            class="flex items-center gap-2 px-5 py-4 text-xs font-bold whitespace-nowrap border-b-2 transition-all"
            :class="activeTab === tab.id
              ? 'text-brand border-brand bg-brand/5'
              : 'text-stone-400 border-transparent hover:text-stone-600 hover:bg-stone-50'"
          >
            <UIcon :name="tab.icon" class="w-4 h-4" />
            {{ tab.label }}
          </button>
        </div>

        <div class="p-6">
          <Transition name="fade" mode="out-in">

            <!-- ===== 使用者管理 ===== -->
            <div v-if="activeTab === 'users'" key="users">
              <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                <div class="flex gap-3">
                  <div class="relative">
                    <UIcon name="i-lucide-search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-stone-400" />
                    <input type="text" placeholder="搜尋使用者..." class="pl-9 pr-4 py-2 text-sm border border-stone-200 rounded-lg bg-stone-50 w-60" style="border-color: #e5e7eb !important;">
                  </div>
                  <select class="text-xs border border-stone-200 rounded-lg px-3 py-2 bg-stone-50" style="border-color: #e5e7eb !important;">
                    <option>全部身份</option>
                    <option>音樂人</option>
                    <option>客戶</option>
                    <option>管理員</option>
                  </select>
                </div>
                <button class="flex items-center gap-2 px-4 py-2 bg-brand text-white text-xs font-bold rounded-lg hover:bg-brand-dark transition">
                  <UIcon name="i-lucide-plus" class="w-4 h-4" />
                  新增使用者
                </button>
              </div>

              <div class="border border-stone-300 rounded-xl overflow-hidden">
                <table class="w-full">
                  <thead class="bg-stone-100 border-b border-stone-300">
                    <tr>
                      <th class="px-5 py-3 text-left text-xs font-bold text-stone-500 uppercase tracking-wider">使用者</th>
                      <th class="px-5 py-3 text-left text-xs font-bold text-stone-500 uppercase tracking-wider">Email</th>
                      <th class="px-5 py-3 text-left text-xs font-bold text-stone-500 uppercase tracking-wider">身份</th>
                      <th class="px-5 py-3 text-left text-xs font-bold text-stone-500 uppercase tracking-wider">方案</th>
                      <th class="px-5 py-3 text-left text-xs font-bold text-stone-500 uppercase tracking-wider">精選</th>
                      <th class="px-5 py-3 text-left text-xs font-bold text-stone-500 uppercase tracking-wider">狀態</th>
                      <th class="px-5 py-3 text-right text-xs font-bold text-stone-500 uppercase tracking-wider">操作</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-stone-100">
                    <tr v-for="u in mockUsers" :key="u.id" class="hover:bg-stone-50 transition-colors">
                      <td class="px-5 py-3.5">
                        <div class="flex items-center gap-3">
                          <UAvatar :src="u.avatar" :alt="u.name" size="sm" />
                          <div>
                            <div class="text-sm font-semibold text-charcoal">{{ u.name }}</div>
                            <div class="text-xs text-stone-400">@{{ u.username }}</div>
                          </div>
                        </div>
                      </td>
                      <td class="px-5 py-3.5 text-sm text-stone-500">{{ u.email }}</td>
                      <td class="px-5 py-3.5">
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full"
                          :class="u.role === '管理員' ? 'bg-amber-100 text-amber-700' : u.role === '音樂人' ? 'bg-brand/20 text-brand-dark' : 'bg-stone-200 text-stone-600'"
                        >
                          {{ u.role }}
                        </span>
                      </td>
                      <td class="px-5 py-3.5">
                        <span class="text-xs font-semibold" :class="u.plan === 'Pro' ? 'text-brand font-bold' : 'text-stone-400'">
                          {{ u.plan }}
                        </span>
                      </td>
                      <td class="px-5 py-3.5">
                        <UToggle v-model="u.featured" size="xs" />
                      </td>
                      <td class="px-5 py-3.5">
                        <UBadge
                          :label="u.status"
                          :color="u.status === '活躍' ? 'green' : 'gray'"
                          variant="subtle"
                          size="xs"
                        />
                      </td>
                      <td class="px-5 py-3.5 text-right">
                        <div class="flex justify-end gap-1.5">
                          <UButton size="xs" color="gray" variant="ghost" icon="i-lucide-edit" />
                          <UButton size="xs" color="red" variant="ghost" icon="i-lucide-trash-2" />
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- ===== 精選音樂人 ===== -->
            <div v-else-if="activeTab === 'featured'" key="featured">
              <div class="flex justify-between items-center mb-6">
                <div>
                  <h3 class="font-bold text-charcoal">精選音樂人管理</h3>
                  <p class="text-xs text-stone-400 mt-1">管理首頁顯示的精選音樂人</p>
                </div>
                <button class="flex items-center gap-2 px-4 py-2 bg-brand text-white text-xs font-bold rounded-lg hover:bg-brand-dark transition">
                  <UIcon name="i-lucide-plus" class="w-4 h-4" />
                  新增精選
                </button>
              </div>

              <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div
                  v-for="musician in featuredMusicians"
                  :key="musician.id"
                  class="bg-stone-100 rounded-xl p-4 border border-stone-200 hover:border-brand/30 transition group"
                >
                  <div class="flex items-center gap-3 mb-3">
                    <img :src="musician.avatar" class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-sm" :alt="musician.name">
                    <div class="flex-1 min-w-0">
                      <h4 class="font-bold text-charcoal text-sm">{{ musician.name }}</h4>
                      <p class="text-xs text-stone-400">{{ musician.title }}</p>
                    </div>
                  </div>
                  <div class="flex items-center gap-2 text-xs text-stone-400 mb-3">
                    <UIcon name="i-lucide-map-pin" class="w-3.5 h-3.5" />
                    {{ musician.location }}
                    <span class="ml-auto font-medium" :class="musician.active ? 'text-green-600' : 'text-stone-400'">
                      {{ musician.active ? '顯示中' : '已隱藏' }}
                    </span>
                  </div>
                  <div class="flex items-center justify-between pt-3 border-t border-stone-200">
                    <div class="flex gap-1.5">
                      <button class="px-3 py-1 text-xs font-semibold rounded border border-stone-200 hover:border-brand hover:text-brand transition">
                        編輯排序
                      </button>
                      <button
                        class="px-3 py-1 text-xs font-semibold rounded border transition"
                        :class="musician.active ? 'border-stone-200 text-stone-500 hover:border-red-300 hover:text-red-500' : 'border-green-200 text-green-600 hover:bg-green-50'"
                        @click="musician.active = !musician.active"
                      >
                        {{ musician.active ? '隱藏' : '顯示' }}
                      </button>
                    </div>
                    <button class="text-red-400 hover:text-red-600 transition p-1">
                      <UIcon name="i-lucide-trash-2" class="w-3.5 h-3.5" />
                    </button>
                  </div>
                </div>

                <!-- Add New Slot -->
                <div class="border-2 border-dashed border-stone-300 rounded-xl p-4 flex flex-col items-center justify-center min-h-[140px] hover:border-brand hover:bg-brand/5 transition cursor-pointer group">
                  <UIcon name="i-lucide-plus-circle" class="text-3xl text-stone-300 group-hover:text-brand mb-2 transition" />
                  <span class="text-xs text-stone-400 group-hover:text-brand transition font-medium">新增精選音樂人</span>
                </div>
              </div>
            </div>

            <!-- ===== 消息管理 ===== -->
            <div v-else-if="activeTab === 'news'" key="news">
              <div class="flex justify-between items-center mb-6">
                <div>
                  <h3 class="font-bold text-charcoal">消息管理</h3>
                  <p class="text-xs text-stone-400 mt-1">管理網站公告與活動消息</p>
                </div>
                <button class="flex items-center gap-2 px-4 py-2 bg-brand text-white text-xs font-bold rounded-lg hover:bg-brand-dark transition" @click="showNewsModal = true">
                  <UIcon name="i-lucide-plus" class="w-4 h-4" />
                  新增消息
                </button>
              </div>

              <div class="space-y-3">
                <div
                  v-for="news in mockNews"
                  :key="news.id"
                  class="flex items-center gap-4 p-4 bg-stone-100 rounded-xl border border-stone-300 hover:border-stone-400 transition group"
                >
                  <div class="w-16 h-16 rounded-lg overflow-hidden flex-shrink-0 bg-stone-200">
                    <img :src="news.image" :alt="news.title" class="w-full h-full object-cover">
                  </div>
                  <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1">
                      <span class="text-[10px] font-bold px-2 py-0.5 rounded-full"
                        :class="news.category === '網站公告' ? 'bg-brand/20 text-brand-dark' : news.category === '產品更新' ? 'bg-leather/20 text-leather' : 'bg-stone-200 text-stone-600'"
                      >
                        {{ news.category }}
                      </span>
                      <span class="text-[10px] text-stone-400">{{ news.date }}</span>
                      <span class="text-[10px] font-semibold ml-1" :class="news.published ? 'text-green-600' : 'text-amber-500'">
                        {{ news.published ? '● 已發布' : '○ 草稿' }}
                      </span>
                    </div>
                    <h4 class="text-sm font-semibold text-charcoal line-clamp-1">{{ news.title }}</h4>
                    <p class="text-xs text-stone-400 line-clamp-1 mt-0.5">{{ news.description }}</p>
                  </div>
                  <div class="flex items-center gap-1.5 flex-shrink-0">
                    <UButton size="xs" color="gray" variant="ghost" icon="i-lucide-edit" />
                    <UButton size="xs" color="gray" variant="ghost" :icon="news.published ? 'i-lucide-eye-off' : 'i-lucide-eye'" @click="news.published = !news.published" />
                    <UButton size="xs" color="red" variant="ghost" icon="i-lucide-trash-2" />
                  </div>
                </div>
              </div>
            </div>

            <!-- ===== 評論管理 ===== -->
            <div v-else-if="activeTab === 'comments'" key="comments">
              <div class="flex justify-between items-center mb-6">
                <input type="text" placeholder="搜尋評論..." class="px-4 py-2 text-sm border border-stone-200 rounded-lg w-64 bg-stone-50" style="border-color: #e5e7eb !important;">
                <select class="text-xs border border-stone-200 rounded-lg px-3 py-2 bg-stone-50" style="border-color: #e5e7eb !important;">
                  <option>全部狀態</option>
                  <option>待審核</option>
                  <option>已通過</option>
                  <option>已隱藏</option>
                </select>
              </div>
              <div class="space-y-4">
                <div v-for="comment in mockComments" :key="comment.id" class="bg-stone-100 rounded-xl p-5 border border-stone-200">
                  <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center gap-3">
                      <UAvatar :src="comment.user.avatar" :alt="comment.user.name" size="sm" />
                      <div>
                        <div class="font-bold text-charcoal text-sm">{{ comment.user.name }}</div>
                        <div class="text-xs text-stone-400">{{ comment.date }}</div>
                      </div>
                    </div>
                    <UBadge :label="comment.status" :color="comment.status === '已通過' ? 'green' : 'yellow'" variant="subtle" size="xs" />
                  </div>
                  <p class="text-sm text-stone-600 mb-4 leading-relaxed">{{ comment.content }}</p>
                  <div class="flex items-center justify-between pt-3 border-t border-stone-200">
                    <div class="flex items-center gap-3 text-xs text-stone-400">
                      <span class="flex items-center gap-1"><UIcon name="i-lucide-thumbs-up" class="w-3 h-3" /> {{ comment.likes }}</span>
                      <span class="px-2 py-0.5 bg-stone-200 rounded text-xs">{{ comment.itemType }}: {{ comment.itemName }}</span>
                    </div>
                    <div class="flex gap-2">
                      <UButton size="xs" color="green" variant="soft" icon="i-lucide-check">通過</UButton>
                      <UButton size="xs" color="gray" variant="soft" icon="i-lucide-eye-off">隱藏</UButton>
                      <UButton size="xs" color="red" variant="ghost" icon="i-lucide-trash">刪除</UButton>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- ===== 訂閱管理 ===== -->
            <div v-else-if="activeTab === 'subscriptions'" key="subscriptions">
              <div class="grid grid-cols-3 gap-4 mb-6">
                <div class="bg-stone-100 rounded-xl p-5 border border-stone-200 text-center">
                  <div class="text-2xl font-bold text-charcoal">234</div>
                  <div class="text-xs text-stone-400 mt-1">免費會員</div>
                </div>
                <div class="bg-brand/5 rounded-xl p-5 border border-brand/20 text-center">
                  <div class="text-2xl font-bold text-brand">89</div>
                  <div class="text-xs text-brand/60 mt-1">Pro 會員</div>
                </div>
                <div class="bg-amber-50 rounded-xl p-5 border border-amber-100 text-center">
                  <div class="text-2xl font-bold text-amber-600">NT$ 89,100</div>
                  <div class="text-xs text-amber-400 mt-1">本月收入</div>
                </div>
              </div>

              <div class="border border-stone-300 rounded-xl overflow-hidden">
                <table class="w-full">
                  <thead class="bg-stone-100 border-b border-stone-300">
                    <tr>
                      <th class="px-5 py-3 text-left text-xs font-bold text-stone-500 uppercase">使用者</th>
                      <th class="px-5 py-3 text-left text-xs font-bold text-stone-500 uppercase">方案</th>
                      <th class="px-5 py-3 text-left text-xs font-bold text-stone-500 uppercase">訂閱日期</th>
                      <th class="px-5 py-3 text-left text-xs font-bold text-stone-500 uppercase">到期日</th>
                      <th class="px-5 py-3 text-left text-xs font-bold text-stone-500 uppercase">狀態</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-stone-100">
                    <tr v-for="sub in mockSubscriptions" :key="sub.id" class="hover:bg-stone-50 transition">
                      <td class="px-5 py-3.5">
                        <div class="flex items-center gap-3">
                          <UAvatar :src="sub.avatar" size="xs" />
                          <span class="text-sm font-medium text-charcoal">{{ sub.name }}</span>
                        </div>
                      </td>
                      <td class="px-5 py-3.5">
                        <span class="text-xs font-bold text-brand">{{ sub.plan }}</span>
                      </td>
                      <td class="px-5 py-3.5 text-sm text-stone-500">{{ sub.startDate }}</td>
                      <td class="px-5 py-3.5 text-sm text-stone-500">{{ sub.endDate }}</td>
                      <td class="px-5 py-3.5">
                        <UBadge :label="sub.status" :color="sub.status === '有效' ? 'green' : 'gray'" variant="subtle" size="xs" />
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

          </Transition>
        </div>
      </div>
    </div>

    <!-- Add News Modal -->
    <UModal v-model:open="showNewsModal">
      <template #content>
        <UCard>
          <template #header>
            <div class="flex items-center justify-between">
              <h3 class="text-base font-bold text-charcoal">新增消息</h3>
              <UButton color="gray" variant="ghost" icon="i-lucide-x" class="-my-1" @click="showNewsModal = false" />
            </div>
          </template>
          <div class="space-y-4">
            <UFormField label="標題" required>
              <UInput v-model="newNews.title" placeholder="消息標題..." />
            </UFormField>
            <UFormField label="分類">
              <USelectMenu v-model="newNews.category" :options="['網站公告', '產品更新', '社群活動']" />
            </UFormField>
            <UFormField label="內容">
              <UTextarea v-model="newNews.content" :rows="4" placeholder="消息內容..." />
            </UFormField>
            <UFormField label="封面圖片 URL">
              <UInput v-model="newNews.image" placeholder="https://..." icon="i-lucide-image" />
            </UFormField>
          </div>
          <template #footer>
            <div class="flex justify-end gap-3">
              <UButton color="gray" variant="ghost" @click="showNewsModal = false">取消</UButton>
              <button class="px-6 py-2 bg-brand text-white text-sm font-semibold rounded-lg hover:bg-brand-dark transition" @click="submitNews">
                發布消息
              </button>
            </div>
          </template>
        </UCard>
      </template>
    </UModal>
  </div>
</template>

<script setup lang="ts">
useHead({ title: '後台管理 - Mmatching' })

const config = useRuntimeConfig()
const apiBase = config.public.apiBase as string
const { apiFetch } = useApi()

const activeTab = ref('users')
const showNewsModal = ref(false)

const adminTabs = [
  { id: 'users', label: '使用者管理', icon: 'i-lucide-users' },
  { id: 'featured', label: '精選音樂人', icon: 'i-lucide-star' },
  { id: 'news', label: '消息管理', icon: 'i-lucide-newspaper' },
  { id: 'comments', label: '評論管理', icon: 'i-lucide-message-circle' },
  { id: 'subscriptions', label: '訂閱管理', icon: 'i-lucide-credit-card' }
]

// ---- Stats from API (with auth) ----
const { data: statsData, refresh: refreshStats } = await useAsyncData(
  'admin-stats',
  () => apiFetch<{ success: boolean; data: any }>('/admin/stats').catch(() => null),
  { default: () => null }
)

const adminStats = computed(() => {
  const s = (statsData.value as any)?.data
  return [
    { label: '總音樂人', value: s?.total_musicians?.toLocaleString() ?? '–', icon: 'i-lucide-music', bgColor: 'rgba(61,90,110,0.08)', iconColor: '#3d5a6e', trend: 1, trendText: s ? `共 ${s.total_users} 位用戶` : '載入中...' },
    { label: '客戶 / 品牌', value: s?.total_clients?.toLocaleString() ?? '–', icon: 'i-lucide-briefcase', bgColor: 'rgba(122,158,142,0.08)', iconColor: '#7a9e8e', trend: 1, trendText: '本月新增' },
    { label: 'Pro 會員', value: s?.total_pro?.toLocaleString() ?? '–', icon: 'i-lucide-crown', bgColor: 'rgba(203,187,174,0.15)', iconColor: '#8d7b6b', trend: 1, trendText: '+12 本月' },
    { label: '總評論', value: s?.total_comments?.toLocaleString() ?? '–', icon: 'i-lucide-message-circle', bgColor: 'rgba(58,51,45,0.05)', iconColor: '#3a332d', trend: 1, trendText: '+156 本週' }
  ]
})

// ---- Users from API (with auth) ----
const { data: usersData, refresh: refreshUsers } = await useAsyncData(
  'admin-users',
  () => apiFetch<{ success: boolean; data: any }>('/admin/users').catch(() => null),
  { default: () => null }
)

const mockUsers = computed(() => {
  const list = (usersData.value as any)?.data?.data ?? (usersData.value as any)?.data ?? []
  return list.map((u: any) => ({
    id: u.id,
    name: u.name,
    username: u.username ?? '',
    email: u.email,
    avatar: u.avatar ?? `https://api.dicebear.com/7.x/avataaars/svg?seed=${u.name}`,
    role: u.is_admin ? '管理員' : u.role === 'musician' ? '音樂人' : '客戶',
    plan: u.subscription?.plan === 'pro' || u.is_pro ? 'Pro' : '免費',
    featured: !!u.is_featured,
    status: u.status === 'active' || !u.status ? '活躍' : '停用',
  }))
})

// ---- Featured from API (with auth) ----
const { data: featuredData } = await useAsyncData(
  'admin-featured',
  () => apiFetch<{ success: boolean; data: any[] }>('/admin/featured').catch(() => null),
  { default: () => null }
)

const featuredMusicians = computed(() => {
  const list = (featuredData.value as any)?.data ?? []
  return list.map((u: any) => ({
    id: u.id,
    name: u.name,
    title: u.bio?.slice(0, 30) ?? '',
    avatar: u.avatar ?? `https://i.pravatar.cc/100?u=${u.id}`,
    location: u.location ?? '',
    active: !!u.is_featured,
  }))
})

// ---- News from API (with auth) ----
const { data: newsApiData, refresh: refreshNews } = await useAsyncData(
  'admin-news',
  () => apiFetch<{ success: boolean; data: any }>('/admin/news').catch(() => null),
  { default: () => null }
)

const mockNews = computed(() => {
  const list = (newsApiData.value as any)?.data?.data ?? (newsApiData.value as any)?.data ?? []
  return list.map((n: any) => ({
    id: n.id,
    title: n.title,
    category: n.category ?? '網站公告',
    date: (n.published_at ?? n.created_at ?? '').slice(0, 10),
    published: !!n.published,
    description: n.excerpt ?? n.content?.slice(0, 80) ?? '',
    image: n.cover_image ?? n.image ?? 'https://images.unsplash.com/photo-1611339555312-e607c8352fd7?q=80&w=200',
  }))
})

// ---- Fallback comment & subscription data (not yet in API) ----
const mockComments = ref([
  { id: 1, user: { name: 'John Doe', avatar: 'https://api.dicebear.com/7.x/avataaars/svg?seed=John' }, content: '這位音樂製作人的作品風格很獨特，非常適合我們的品牌。', date: '2天前', likes: 12, status: '已通過', itemType: '音樂人', itemName: 'Alex Chen' },
  { id: 2, user: { name: 'Jane Smith', avatar: 'https://api.dicebear.com/7.x/avataaars/svg?seed=Jane' }, content: '成功透過 Mmatching 找到了理想的錄音師！', date: '3天前', likes: 28, status: '待審核', itemType: '音樂人', itemName: 'David Kim' }
])

const mockSubscriptions = ref([
  { id: 1, name: 'Sarah Lin', avatar: 'https://i.pravatar.cc/50?u=101', plan: 'Pro', startDate: '2025-10-01', endDate: '2025-12-31', status: '有效' },
  { id: 2, name: 'Mike Ross', avatar: 'https://i.pravatar.cc/50?u=202', plan: 'Pro', startDate: '2025-09-15', endDate: '2025-12-14', status: '有效' },
  { id: 3, name: 'David Kim', avatar: 'https://i.pravatar.cc/50?u=606', plan: 'Pro', startDate: '2025-08-01', endDate: '2025-10-31', status: '已到期' }
])

// ---- Create news via API ----
const newNews = ref({ title: '', category: '網站公告', content: '', image: '' })

const submitNews = async () => {
  if (!newNews.value.title) return
  try {
    await apiFetch('/admin/news', {
      method: 'POST',
      body: {
        title: newNews.value.title,
        category: newNews.value.category,
        content: newNews.value.content,
        cover_image: newNews.value.image || undefined,
        published: false,
      }
    })
    await refreshNews()
  } catch {
    // API not reachable — local fallback removed; show modal stays open on error
    console.warn('Failed to create news via API')
  }
  showNewsModal.value = false
  newNews.value = { title: '', category: '網站公告', content: '', image: '' }
}
</script>

<style scoped>
.text-brand { color: var(--color-brand); }
.bg-brand { background-color: var(--color-brand); }
.bg-brand-dark { background-color: var(--color-brand-dark); }
.hover\:bg-brand-dark:hover { background-color: var(--color-brand-dark); }
.bg-brand\/5 { background-color: rgba(61, 90, 110, 0.05); }
.bg-brand\/10 { background-color: rgba(61, 90, 110, 0.1); }
.bg-brand\/20 { background-color: rgba(61, 90, 110, 0.2); }
.text-brand-dark { color: var(--color-brand-dark); }
.bg-leather\/20 { background-color: rgba(94, 63, 45, 0.2); }
.hover\:bg-brand\/5:hover { background-color: rgba(61, 90, 110, 0.05); }
.border-brand { border-color: var(--color-brand); }
.border-brand\/20 { border-color: rgba(61, 90, 110, 0.2); }
.border-brand\/30 { border-color: rgba(61, 90, 110, 0.3); }
.text-brand\/60 { color: rgba(61, 90, 110, 0.6); }
.hover\:border-brand\/30:hover { border-color: rgba(61, 90, 110, 0.3); }
</style>
