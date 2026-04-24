<template>
  <div class="min-h-screen bg-almond animate-fade-in">
    <!-- Page Header -->
    <div class="bg-white border-b border-stone-300 pt-20 pb-6 px-6">
      <div class="max-w-7xl mx-auto">
        <h1 class="text-2xl font-bold text-charcoal mb-1">尋找音樂人</h1>
        <p class="text-sm text-stone-500">探索 3,200+ 位專業音樂人，找到最適合你的合作夥伴</p>

        <!-- Search Bar -->
        <div class="flex gap-3 mt-5">
          <div class="flex-1 relative">
            <UIcon name="i-lucide-search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-stone-400" />
            <input
              v-model="searchQuery"
              type="text"
              placeholder="搜尋名稱、技能、城市..."
              class="w-full pl-10 pr-4 py-2.5 rounded-lg text-sm outline-none border border-stone-300 focus:border-brand bg-white transition"
              style="color: #3a332d;"
            >
          </div>
          <button
            class="px-6 py-2.5 bg-brand text-white text-sm font-semibold rounded-lg hover:bg-brand-dark transition-colors whitespace-nowrap"
            @click="applyFilters"
          >
            搜尋
          </button>
        </div>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-8 flex flex-col lg:flex-row gap-8">
      <!-- ============ Filters Sidebar ============ -->
      <aside class="w-full lg:w-64 flex-shrink-0">
        <div class="bg-white rounded-xl border border-stone-300 shadow-sm p-5 sticky top-24">
          <div class="flex items-center justify-between mb-5">
            <h3 class="font-bold text-charcoal text-sm">篩選條件</h3>
            <button class="text-xs text-brand hover:underline" @click="clearFilters">清除全部</button>
          </div>

          <!-- Category -->
          <div class="mb-5 pb-5 border-b border-stone-200">
            <h4 class="text-xs font-bold uppercase tracking-wider text-stone-400 mb-3">專業類別</h4>
            <div class="space-y-2">
              <label
                v-for="cat in categories"
                :key="cat.value"
                class="flex items-center gap-2.5 cursor-pointer group"
              >
                <input
                  type="checkbox"
                  v-model="filters.categories"
                  :value="cat.value"
                  class="rounded border-stone-300 text-brand"
                  style="accent-color: var(--color-brand); border-color: #d1d5db !important;"
                >
                <span class="text-sm text-stone-600 group-hover:text-charcoal transition">{{ cat.label }}</span>
                <span class="ml-auto text-xs text-stone-300">{{ cat.count }}</span>
              </label>
            </div>
          </div>

          <!-- Skills -->
          <div class="mb-5 pb-5 border-b border-stone-200">
            <h4 class="text-xs font-bold uppercase tracking-wider text-stone-400 mb-3">技能 / 風格</h4>
            <div class="flex flex-wrap gap-2">
              <button
                v-for="skill in popularSkills"
                :key="skill"
                @click="toggleSkill(skill)"
                class="px-2.5 py-1 text-xs rounded-full border transition-all"
                :class="filters.skills.includes(skill)
                  ? 'bg-brand text-white border-brand'
                  : 'border-stone-300 text-stone-500 hover:border-brand hover:text-brand'"
              >
                {{ skill }}
              </button>
            </div>
          </div>

          <!-- Location -->
          <div class="mb-5 pb-5 border-b border-stone-200">
            <h4 class="text-xs font-bold uppercase tracking-wider text-stone-400 mb-3">地區</h4>
            <div class="space-y-2">
              <label
                v-for="loc in locations"
                :key="loc"
                class="flex items-center gap-2.5 cursor-pointer group"
              >
                <input
                  type="radio"
                  v-model="filters.location"
                  :value="loc"
                  style="accent-color: var(--color-brand);"
                >
                <span class="text-sm text-stone-600 group-hover:text-charcoal transition">{{ loc }}</span>
              </label>
            </div>
          </div>

          <!-- Availability -->
          <div class="mb-5">
            <h4 class="text-xs font-bold uppercase tracking-wider text-stone-400 mb-3">接案狀態</h4>
            <label class="flex items-center gap-2.5 cursor-pointer">
              <input
                type="checkbox"
                v-model="filters.availableOnly"
                style="accent-color: var(--color-brand); border-color: #d1d5db !important;"
              >
              <span class="text-sm text-stone-600">僅顯示接案中</span>
            </label>
          </div>
        </div>
      </aside>

      <!-- ============ Main Content ============ -->
      <div class="flex-1">
        <!-- Sort & Results Count -->
        <div class="flex items-center justify-between mb-5">
          <p class="text-sm text-stone-500">
            共找到 <span class="font-bold text-charcoal">{{ filteredMusicians.length }}</span> 位音樂人
          </p>
          <div class="flex items-center gap-2">
            <span class="text-xs text-stone-400">排序：</span>
            <select
              v-model="sortBy"
              class="text-xs border border-stone-200 rounded-md px-3 py-1.5 bg-white text-stone-600"
              style="border-color: #e5e7eb !important;"
            >
              <option value="featured">精選推薦</option>
              <option value="followers">追蹤數</option>
              <option value="tracks">作品數</option>
              <option value="newest">最新加入</option>
            </select>
          </div>
        </div>

        <!-- Loading skeleton -->
        <div v-if="pending" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
          <div v-for="i in 6" :key="i" class="musician-card animate-pulse">
            <div class="h-24 bg-stone-200 rounded-t-xl"></div>
            <div class="p-4 space-y-2">
              <div class="h-4 bg-stone-100 rounded w-3/4"></div>
              <div class="h-3 bg-stone-100 rounded w-1/2"></div>
            </div>
          </div>
        </div>

        <!-- Musician Cards Grid -->
        <div v-else class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
          <div
            v-for="musician in filteredMusicians"
            :key="musician.id"
            class="musician-card cursor-pointer"
            @click="navigateTo('/profile')"
          >
            <!-- Banner -->
            <div class="relative h-24 overflow-hidden bg-gradient-to-br from-charcoal/80 to-leather/60">
              <img
                :src="musician.banner"
                class="w-full h-full object-cover opacity-40"
                :alt="musician.name"
              >
            </div>
            <!-- Content -->
            <div class="relative px-4 pb-4">
              <div class="-mt-7 mb-3 flex justify-between items-end">
                <img
                  :src="musician.avatar"
                  class="w-14 h-14 rounded-full object-cover shadow-md"
                  style="border: 3px solid white;"
                  :alt="musician.name"
                >
                <span
                  class="text-[10px] font-bold px-2 py-1 rounded-full mb-0.5"
                  :class="musician.available ? 'bg-sage text-white' : 'bg-stone-200 text-stone-600'"
                >
                  {{ musician.available ? '接案中' : '暫停接案' }}
                </span>
              </div>
              <h3 class="font-bold text-charcoal text-sm leading-tight">{{ musician.name }}</h3>
              <p class="text-xs text-stone-400 mt-0.5 mb-1">{{ musician.title }}</p>
              <div class="flex flex-wrap gap-1 mb-3">
                <span
                  v-for="skill in musician.skills.slice(0, 3)"
                  :key="skill"
                  class="text-[10px] px-2 py-0.5 bg-stone-200 text-stone-600 rounded"
                >
                  {{ skill }}
                </span>
              </div>
              <div class="flex items-center justify-between pt-3 border-t border-stone-200 text-xs text-stone-400">
                <div class="flex gap-3">
                  <span class="flex items-center gap-1">
                    <UIcon name="i-lucide-music" class="w-3 h-3" />{{ musician.tracks }}
                  </span>
                  <span class="flex items-center gap-1">
                    <UIcon name="i-lucide-users" class="w-3 h-3" />{{ musician.followers }}
                  </span>
                </div>
                <span class="text-brand font-medium">{{ musician.location }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Load More -->
        <div class="mt-10 text-center">
          <button class="px-8 py-3 border border-stone-300 text-stone-600 text-sm font-semibold rounded-lg hover:bg-white hover:border-brand hover:text-brand transition-all">
            載入更多
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
useHead({ title: '尋找音樂人 - Mmatching' })

const searchQuery = ref('')
const sortBy = ref('featured')
const filters = ref({
  categories: [] as string[],
  skills: [] as string[],
  location: '全部地區',
  availableOnly: false
})

const categories = [
  { value: 'producer', label: '音樂製作人', count: 423 },
  { value: 'composer', label: '作曲 / 編曲', count: 289 },
  { value: 'mixing', label: '混音 / 母帶', count: 187 },
  { value: 'recording', label: '錄音工程師', count: 156 },
  { value: 'sound-design', label: '聲音設計', count: 98 },
  { value: 'musician', label: '樂手', count: 634 },
  { value: 'vocalist', label: '歌手 / 人聲', count: 312 },
  { value: 'session', label: 'Session 樂手', count: 145 }
]

const popularSkills = [
  'Piano', 'Guitar', '混音', 'Ableton', 'Logic', 'Hip-Hop',
  'Jazz', 'Pop', 'EDM', '弦樂', '配樂', '人聲製作'
]

const locations = ['全部地區', '台北', '新北', '台中', '台南', '高雄', '新竹', '宜蘭']

const toggleSkill = (skill: string) => {
  const idx = filters.value.skills.indexOf(skill)
  if (idx >= 0) {
    filters.value.skills.splice(idx, 1)
  } else {
    filters.value.skills.push(skill)
  }
}

const clearFilters = () => {
  filters.value = { categories: [], skills: [], location: '全部地區', availableOnly: false }
  searchQuery.value = ''
}

const config = useRuntimeConfig()
const apiBase = config.public.apiBase as string

// Reactive query params for API
const apiQuery = computed(() => ({
  q: searchQuery.value || undefined,
  location: filters.value.location !== '全部地區' ? filters.value.location : undefined,
  available: filters.value.availableOnly ? 1 : undefined,
}))

const { data: musiciansData, refresh, pending } = await useFetch<{ success: boolean; data: any }>(
  `${apiBase}/musicians`,
  {
    query: apiQuery,
    default: () => null,
    watch: false,
  }
)

const applyFilters = () => refresh()

// Normalise API response → card shape; fallback to empty while loading
const filteredMusicians = computed(() => {
  const list = musiciansData.value?.data?.data ?? musiciansData.value?.data
  if (!Array.isArray(list)) return []

  let result = list.map((u: any) => ({
    id: u.id,
    name: u.name,
    username: u.username ?? '',
    title: u.bio?.slice(0, 40) ?? '',
    avatar: u.avatar ?? `https://i.pravatar.cc/200?u=${u.id}`,
    banner: u.banner ?? 'https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?q=80&w=400&auto=format&fit=crop',
    skills: u.tags ?? u.roles ?? [],
    tracks: u.tracks_count ?? 0,
    followers: u.followers_count ?? 0,
    location: u.location ?? '',
    available: !!u.available,
  }))

  if (filters.value.skills.length > 0) {
    result = result.filter((m: any) => filters.value.skills.some((s: string) => m.skills.includes(s)))
  }

  if (sortBy.value === 'followers') result.sort((a: any, b: any) => b.followers - a.followers)
  else if (sortBy.value === 'tracks') result.sort((a: any, b: any) => b.tracks - a.tracks)

  return result
})

// Watch filters for auto-refresh (debounced)
let debounceTimer: ReturnType<typeof setTimeout> | null = null
watch([searchQuery, () => filters.value.location, () => filters.value.availableOnly], () => {
  if (debounceTimer) clearTimeout(debounceTimer)
  debounceTimer = setTimeout(() => refresh(), 400)
})
</script>

<style scoped>
.text-brand { color: var(--color-brand); }
.bg-brand { background-color: var(--color-brand); }
.bg-brand-dark { background-color: var(--color-brand-dark); }
.hover\:bg-brand-dark:hover { background-color: var(--color-brand-dark); }
.border-brand { border-color: var(--color-brand); }
.hover\:border-brand:hover { border-color: var(--color-brand); }
.hover\:text-brand:hover { color: var(--color-brand); }
.focus\:border-brand:focus { border-color: var(--color-brand); }
.text-sage { color: var(--color-sage); }
.bg-sage { background-color: var(--color-sage); }
</style>
