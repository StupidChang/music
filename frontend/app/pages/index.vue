<template>
  <div class="animate-fade-in">

    <!-- ============ Hero Section ============ -->
    <div class="relative min-h-[85vh] flex items-center justify-center overflow-hidden bg-charcoal">
      <!-- Background Image -->
      <img
        src="https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?q=80&w=2000&auto=format&fit=crop"
        class="absolute inset-0 w-full h-full object-cover opacity-20"
        alt="Music background"
      >
      <!-- Gradient Overlay -->
      <div class="absolute inset-0 bg-gradient-to-b from-charcoal/60 via-charcoal/40 to-charcoal/80"></div>

      <!-- Hero Content -->
      <div class="relative z-10 text-center px-4 max-w-4xl mx-auto">
        <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm text-gold text-xs font-semibold tracking-widest uppercase px-4 py-2 rounded-full mb-8 border border-white/10">
          <span class="w-1.5 h-1.5 rounded-full bg-sage inline-block"></span>
          台灣最大音樂人媒合平台
        </div>
        <h1 class="hero-title mb-6 text-almond">
          連結音樂人才<br>
          <span class="text-gold">成就音樂夢想</span>
        </h1>
        <p class="text-almond/70 text-base md:text-lg mb-10 max-w-2xl mx-auto leading-relaxed font-light">
          無論你是音樂人、製作人、混音師，還是尋求音樂合作的品牌客戶，<br class="hidden md:block">
          Mmatching 讓你快速找到理想的音樂夥伴。
        </p>

        <!-- Search Bar -->
        <div class="flex flex-col sm:flex-row gap-2 max-w-2xl mx-auto mb-10">
          <div class="flex-1 relative">
            <UIcon name="i-lucide-search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-stone-400 z-10" />
            <input
              v-model="searchQuery"
              type="text"
              placeholder="搜尋音樂人、技能或城市..."
              class="w-full pl-12 pr-4 py-3.5 rounded-lg text-sm font-medium outline-none bg-white shadow-lg border-0 text-charcoal placeholder-stone-400"
              @keydown.enter="doSearch"
              style="border-color: transparent !important; box-shadow: 0 4px 20px rgba(0,0,0,0.15) !important;"
            >
          </div>
          <button
            @click="doSearch"
            class="px-8 py-3.5 bg-brand text-white font-semibold text-sm rounded-lg hover:bg-brand-dark transition-colors whitespace-nowrap shadow-lg"
          >
            立即搜尋
          </button>
        </div>

        <!-- Quick Tags -->
        <div class="flex flex-wrap gap-2 justify-center text-xs">
          <span class="text-almond/50 self-center mr-1">熱門搜尋：</span>
          <button
            v-for="tag in quickTags"
            :key="tag"
            class="px-3 py-1.5 bg-white/10 hover:bg-white/20 text-almond/80 rounded-full transition border border-white/10 hover:border-white/30"
            @click="searchQuery = tag; doSearch()"
          >
            {{ tag }}
          </button>
        </div>
      </div>

      <!-- Scroll Indicator -->
      <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-almond/30 text-xs animate-bounce">
        <UIcon name="i-lucide-chevron-down" class="w-5 h-5" />
      </div>
    </div>

    <!-- ============ Stats Bar ============ -->
    <div class="bg-white border-b border-stone-300 py-5">
      <div class="max-w-5xl mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
          <div v-for="stat in platformStats" :key="stat.label" class="py-2">
            <div class="text-2xl md:text-3xl font-bold text-charcoal mb-1">{{ stat.value }}</div>
            <div class="text-xs text-stone-400 uppercase tracking-wider font-medium">{{ stat.label }}</div>
          </div>
        </div>
      </div>
    </div>

    <!-- ============ Featured Musicians ============ -->
    <div class="py-16 px-6 md:px-12 max-w-7xl mx-auto">
      <div class="flex justify-between items-end mb-10">
        <div>
          <p class="text-xs uppercase tracking-widest font-semibold text-brand mb-2">本週精選</p>
          <h2 class="text-3xl font-bold text-charcoal">推薦音樂人</h2>
        </div>
        <NuxtLink
          to="/find-musicians"
          class="flex items-center gap-2 text-xs font-semibold text-brand hover:text-brand-dark transition uppercase tracking-wider"
        >
          查看全部
          <UIcon name="i-lucide-arrow-right" class="w-4 h-4" />
        </NuxtLink>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        <div
          v-for="musician in featuredMusicians"
          :key="musician.id"
          class="musician-card cursor-pointer"
          @click="navigateTo('/profile')"
        >
          <!-- Card Header -->
          <div class="relative h-28 bg-gradient-to-br from-charcoal/80 to-leather/60 overflow-hidden">
            <img
              :src="musician.banner"
              class="w-full h-full object-cover opacity-50"
              :alt="musician.name"
            >
          </div>
          <!-- Avatar -->
          <div class="relative px-5 pb-5">
            <div class="-mt-8 mb-3 flex justify-between items-end">
              <img
                :src="musician.avatar"
                class="w-16 h-16 rounded-full border-3 border-white object-cover shadow-md"
                style="border-width: 3px;"
                :alt="musician.name"
              >
              <span
                class="text-xs font-semibold px-2.5 py-1 rounded-full mb-1"
                :class="musician.available
                  ? 'bg-sage text-white'
                  : 'bg-stone-200 text-stone-600'"
              >
                {{ musician.available ? '接案中' : '暫停接案' }}
              </span>
            </div>
            <!-- Info -->
            <div class="mb-3">
              <h3 class="font-bold text-charcoal text-base leading-tight">{{ musician.name }}</h3>
              <p class="text-xs text-stone-500 mt-0.5">@{{ musician.username }}</p>
              <p class="text-xs text-stone-500 mt-1">{{ musician.title }}</p>
            </div>
            <!-- Tags -->
            <div class="flex flex-wrap gap-1.5 mb-4">
              <span
                v-for="tag in musician.skills.slice(0, 3)"
                :key="tag"
                class="text-[10px] px-2 py-0.5 bg-stone-100 text-stone-600 rounded font-medium"
              >
                {{ tag }}
              </span>
            </div>
            <!-- Stats -->
            <div class="flex items-center justify-between pt-3 border-t border-stone-200 text-xs text-stone-400">
              <div class="flex items-center gap-3">
                <span class="flex items-center gap-1">
                  <UIcon name="i-lucide-music" class="w-3.5 h-3.5" />
                  {{ musician.tracks }} 作品
                </span>
                <span class="flex items-center gap-1">
                  <UIcon name="i-lucide-users" class="w-3.5 h-3.5" />
                  {{ musician.followers }} 追蹤
                </span>
              </div>
              <span class="font-medium text-brand">{{ musician.location }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ============ How It Works ============ -->
    <div class="bg-mist py-16 px-6">
      <div class="max-w-5xl mx-auto text-center">
        <p class="text-xs uppercase tracking-widest font-semibold text-brand mb-3">簡單三步驟</p>
        <h2 class="text-3xl font-bold text-charcoal mb-12">開始媒合，就這麼簡單</h2>

        <div class="grid md:grid-cols-3 gap-8 relative">
          <!-- Connector Line (Desktop) -->
          <div class="hidden md:block absolute top-10 left-1/6 right-1/6 h-px bg-stone-200 z-0" style="left: 16.66%; right: 16.66%;"></div>

          <div v-for="(step, idx) in howItWorks" :key="idx" class="relative z-10 flex flex-col items-center">
            <div class="w-20 h-20 rounded-2xl flex items-center justify-center mb-5 shadow-sm"
              :style="{ backgroundColor: step.bgColor }">
              <UIcon :name="step.icon" class="w-9 h-9" :style="{ color: step.iconColor }" />
            </div>
            <div class="text-xs font-bold text-brand uppercase tracking-widest mb-2">STEP {{ idx + 1 }}</div>
            <h3 class="text-lg font-bold text-charcoal mb-2">{{ step.title }}</h3>
            <p class="text-sm text-stone-500 leading-relaxed max-w-xs">{{ step.desc }}</p>
          </div>
        </div>

        <div class="mt-12 flex flex-col sm:flex-row gap-4 justify-center">
          <NuxtLink
            to="/find-musicians"
            class="px-8 py-3.5 bg-brand text-white font-semibold text-sm rounded-lg hover:bg-brand-dark transition-colors"
          >
            我要找音樂人
          </NuxtLink>
          <NuxtLink
            to="/find-clients"
            class="px-8 py-3.5 border border-brand text-brand font-semibold text-sm rounded-lg hover:bg-brand/5 transition-colors"
          >
            我要接案
          </NuxtLink>
        </div>
      </div>
    </div>

    <!-- ============ Latest News ============ -->
    <div class="py-16 px-6 md:px-12 max-w-7xl mx-auto">
      <div class="flex justify-between items-end mb-10">
        <div>
          <p class="text-xs uppercase tracking-widest font-semibold text-brand mb-2">平台動態</p>
          <h2 class="text-3xl font-bold text-charcoal">最新消息</h2>
        </div>
        <NuxtLink
          to="/news"
          class="flex items-center gap-2 text-xs font-semibold text-brand hover:text-brand-dark transition uppercase tracking-wider"
        >
          全部消息
          <UIcon name="i-lucide-arrow-right" class="w-4 h-4" />
        </NuxtLink>
      </div>

      <div class="grid md:grid-cols-3 gap-6">
        <!-- Featured News (Large) -->
        <div
          class="md:col-span-1 bg-white rounded-xl overflow-hidden border border-stone-300 shadow-sm hover:shadow-lg transition-all duration-300 cursor-pointer group"
          @click="navigateTo('/news')"
        >
          <div class="h-52 overflow-hidden bg-charcoal">
            <img
              src="https://images.unsplash.com/photo-1611339555312-e607c8352fd7?q=80&w=800&auto=format&fit=crop"
              class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all duration-500"
              alt="News"
            >
          </div>
          <div class="p-5">
            <div class="flex items-center gap-2 mb-3">
              <span class="text-[10px] uppercase tracking-wider font-bold px-2 py-0.5 rounded bg-brand/20 text-brand-dark">網站公告</span>
              <span class="text-[10px] text-stone-400">2025-11-28</span>
            </div>
            <h3 class="text-base font-bold text-charcoal mb-2 group-hover:text-brand transition line-clamp-2">
              Mmatching 正式上線，開啟音樂人媒合新時代
            </h3>
            <p class="text-xs text-stone-500 line-clamp-3 leading-relaxed">
              我們很高興宣布 Mmatching 正式上線！這裡將成為音樂創作者尋找合作夥伴的最佳平台，立即建立您的個人檔案。
            </p>
          </div>
        </div>

        <!-- News List -->
        <div class="md:col-span-2 bg-white rounded-xl border border-stone-300 overflow-hidden">
          <div
            v-for="(news, idx) in sideNews"
            :key="idx"
            class="flex items-start gap-4 p-4 hover:bg-stone-100 transition-colors cursor-pointer group border-b border-stone-200 last:border-b-0"
            @click="navigateTo('/news')"
          >
            <div class="w-16 h-16 flex-shrink-0 rounded-lg overflow-hidden bg-charcoal">
              <img :src="news.image" :alt="news.title" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity">
            </div>
            <div class="flex-1 min-w-0">
              <div class="flex items-center gap-2 mb-1">
                <span class="text-[10px] uppercase tracking-wider font-bold"
                  :class="news.category === '網站公告' ? 'text-brand' : news.category === '產品更新' ? 'text-leather' : 'text-stone-500'"
                >
                  {{ news.category }}
                </span>
                <span class="text-[10px] text-stone-300">·</span>
                <span class="text-[10px] text-stone-400">{{ news.date }}</span>
              </div>
              <h3 class="text-sm font-semibold text-charcoal group-hover:text-brand transition line-clamp-1 mb-1">{{ news.title }}</h3>
              <p class="text-xs text-stone-400 line-clamp-1">{{ news.description }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ============ CTA Banner ============ -->
    <div class="relative overflow-hidden bg-charcoal py-20 px-6 text-center">
      <div class="absolute inset-0 bg-gradient-to-br from-brand-dark/30 to-charcoal"></div>
      <div class="relative z-10 max-w-3xl mx-auto">
        <h2 class="text-3xl md:text-4xl font-bold text-almond mb-4">
          準備好開始了嗎？
        </h2>
        <p class="text-almond/60 mb-8 text-sm md:text-base leading-relaxed">
          免費建立個人檔案，展示您的音樂作品與專業技能，<br class="hidden md:block">
          讓正確的機會主動找上門。
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
          <NuxtLink
            to="/login?tab=register"
            class="px-10 py-4 bg-white text-charcoal font-bold text-sm rounded-lg hover:bg-almond transition-colors"
          >
            免費建立檔案
          </NuxtLink>
          <NuxtLink
            to="/find-musicians"
            class="px-10 py-4 border border-white/30 text-almond font-bold text-sm rounded-lg hover:bg-white/10 transition-colors"
          >
            瀏覽音樂人
          </NuxtLink>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup lang="ts">
useHead({ title: 'Mmatching - 音樂人才媒合平台' })

const config = useRuntimeConfig()
const apiBase = config.public.apiBase as string

const searchQuery = ref('')
const quickTags = ['製作人', '混音師', '吉他手', '鋼琴', '錄音室', '台北']

const doSearch = () => {
  if (searchQuery.value.trim()) {
    navigateTo(`/find-musicians?q=${encodeURIComponent(searchQuery.value)}`)
  } else {
    navigateTo('/find-musicians')
  }
}

const platformStats = [
  { value: '3,200+', label: '音樂人' },
  { value: '1,800+', label: '客戶與品牌' },
  { value: '9,500+', label: '完成合作' },
  { value: '98%', label: '好評率' }
]

// --- Featured musicians from API, fallback to static data ---
const fallbackMusicians = [
  { id: 1, name: 'Sarah Lin', username: 'sarahlin_music', title: '作曲家 / 音樂製作人', avatar: 'https://i.pravatar.cc/200?u=101', banner: 'https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?q=80&w=400&auto=format&fit=crop', tags: ['作曲', '編曲', 'Piano'], tracks_count: 34, location: '台北', available: true },
  { id: 2, name: 'Mike Ross', username: 'mikeross_beat', title: '嘻哈製作人 / Beatmaker', avatar: 'https://i.pravatar.cc/200?u=202', banner: 'https://images.unsplash.com/photo-1598653222000-6b7b7a552625?q=80&w=400&auto=format&fit=crop', tags: ['Beatmaking', 'Logic Pro', 'Hip-Hop'], tracks_count: 89, location: '台中', available: true },
  { id: 3, name: 'Yuki T', username: 'yuki_sound', title: '混音工程師 / 母帶處理', avatar: 'https://i.pravatar.cc/200?u=303', banner: 'https://images.unsplash.com/photo-1571330735066-03aaa9429d89?q=80&w=400&auto=format&fit=crop', tags: ['混音', '母帶', 'Pro Tools'], tracks_count: 120, location: '高雄', available: false },
  { id: 4, name: 'Alex Chen', username: 'alexc_music', title: '聲音設計師 / 配樂', avatar: 'https://i.pravatar.cc/200?u=404', banner: 'https://images.unsplash.com/photo-1550985543-f4423c9d7481?q=80&w=400&auto=format&fit=crop', tags: ['聲音設計', 'Ambient', '合成器'], tracks_count: 56, location: '台北', available: true },
  { id: 5, name: 'Emma Wu', username: 'emmawu_beats', title: '電子音樂製作人', avatar: 'https://i.pravatar.cc/200?u=505', banner: 'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?q=80&w=400&auto=format&fit=crop', tags: ['電子樂', 'EDM', 'FL Studio'], tracks_count: 43, location: '新竹', available: true },
  { id: 6, name: 'David Kim', username: 'davidkim_audio', title: '錄音師 / 現場音響', avatar: 'https://i.pravatar.cc/200?u=606', banner: 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?q=80&w=400&auto=format&fit=crop', tags: ['錄音', '現場音響', 'Reaper'], tracks_count: 28, location: '台南', available: false },
]

const { data: featuredData } = await useFetch<{ success: boolean; data: any[] }>(
  `${apiBase}/featured`,
  { default: () => null }
)
const featuredMusicians = computed(() => {
  const list = featuredData.value?.data
  if (list?.length) return list.slice(0, 6).map((u: any) => ({
    ...u,
    skills: u.tags ?? [],
    tracks: u.tracks_count ?? 0,
    followers: u.followers_count ?? 0,
  }))
  return fallbackMusicians.map(u => ({ ...u, skills: u.tags, tracks: u.tracks_count, followers: 0 }))
})

// --- News from API, fallback to static data ---
const fallbackNews = [
  { title: '精選音樂人計劃正式啟動', category: '網站公告', published_at: '2025-11-25', cover_image: 'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?q=80&w=200&auto=format&fit=crop', excerpt: '每月精選優秀音樂人，曝光機會大幅提升！' },
  { title: '新功能：音樂作品播放器上線', category: '產品更新', published_at: '2025-11-20', cover_image: 'https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?q=80&w=200&auto=format&fit=crop', excerpt: '在個人檔案直接播放音樂作品，讓合作更直觀。' },
  { title: '線上工作坊：如何建立吸引人的音樂人檔案', category: '社群活動', published_at: '2025-11-15', cover_image: 'https://images.unsplash.com/photo-1571330735066-03aaa9429d89?q=80&w=200&auto=format&fit=crop', excerpt: '專業顧問教你打造最吸引客戶的個人檔案。' },
  { title: 'Pro 方案限時優惠，享受更多媒合機會', category: '產品更新', published_at: '2025-11-10', cover_image: 'https://images.unsplash.com/photo-1550985543-f4423c9d7481?q=80&w=200&auto=format&fit=crop', excerpt: '升級 Pro 方案享受更多曝光、無限作品上傳等特權。' },
]

const { data: newsData } = await useFetch<{ success: boolean; data: any }>(
  `${apiBase}/news?per_page=5`,
  { default: () => null }
)
const sideNews = computed(() => {
  const list = newsData.value?.data?.data ?? newsData.value?.data
  if (Array.isArray(list) && list.length) {
    return list.slice(0, 4).map((n: any) => ({
      title: n.title,
      category: n.category,
      date: (n.published_at ?? '').slice(0, 10),
      image: n.cover_image ?? n.image ?? '',
      description: n.excerpt ?? n.content?.slice(0, 80) ?? '',
    }))
  }
  return fallbackNews.map(n => ({ ...n, date: n.published_at, image: n.cover_image, description: n.excerpt }))
})

const howItWorks = [
  { icon: 'i-lucide-user-plus', bgColor: 'rgba(61, 90, 110, 0.08)', iconColor: '#3d5a6e', title: '建立個人檔案', desc: '上傳作品、介紹技能與使用器材，打造專屬的音樂人履歷。' },
  { icon: 'i-lucide-search', bgColor: 'rgba(122, 158, 142, 0.08)', iconColor: '#7a9e8e', title: '搜尋或被發掘', desc: '透過篩選器找到理想的音樂人，或讓客戶主動聯繫你。' },
  { icon: 'i-lucide-handshake', bgColor: 'rgba(203, 187, 174, 0.15)', iconColor: '#8d7b6b', title: '開始音樂合作', desc: '直接聯繫、議定合作細節，展開一段新的音樂旅程。' },
]
</script>

<style scoped>
.text-brand { color: var(--color-brand); }
.bg-brand { background-color: var(--color-brand); }
.bg-brand-dark { background-color: var(--color-brand-dark); }
.hover\:bg-brand-dark:hover { background-color: var(--color-brand-dark); }
.text-brand-dark { color: var(--color-brand-dark); }
.hover\:text-brand-dark:hover { color: var(--color-brand-dark); }
.bg-mist { background-color: var(--color-mist); }
.bg-brand\/5 { background-color: rgba(61, 90, 110, 0.05); }
.bg-brand\/10 { background-color: rgba(61, 90, 110, 0.1); }
.bg-brand\/15 { background-color: rgba(61, 90, 110, 0.15); }
.bg-brand\/20 { background-color: rgba(61, 90, 110, 0.2); }
.text-brand-dark { color: var(--color-brand-dark); }
.hover\:bg-brand\/5:hover { background-color: rgba(61, 90, 110, 0.05); }
.border-brand { border-color: var(--color-brand); }
.text-sage { color: var(--color-sage); }
.bg-sage { background-color: var(--color-sage); }
.bg-brand-dark\/30 { background-color: rgba(42, 61, 77, 0.3); }
</style>
