<template>
  <div class="min-h-screen bg-almond animate-fade-in">
    <!-- Hero Header -->
    <div class="bg-charcoal pt-24 pb-10 px-6">
      <div class="max-w-7xl mx-auto">
        <p class="text-xs uppercase tracking-widest font-semibold text-gold/60 mb-3">平台動態</p>
        <h1 class="text-3xl md:text-4xl font-bold text-almond mb-3">最新消息</h1>
        <p class="text-gold/60 text-sm">掌握 Mmatching 最新功能與音樂產業動態</p>
      </div>
    </div>

    <!-- Filter & View Toggle -->
    <div class="py-6 px-6 max-w-7xl mx-auto">
      <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <!-- Category Filter -->
        <div class="flex gap-2 flex-wrap">
          <button
            v-for="cat in ['全部', '網站公告', '產品更新', '社群活動']"
            :key="cat"
            @click="activeCategory = cat"
            class="px-4 py-1.5 text-xs font-semibold rounded-full border transition-all"
            :class="activeCategory === cat
              ? 'bg-brand text-white border-brand'
              : 'border-stone-300 text-stone-500 hover:border-brand hover:text-brand'"
          >
            {{ cat }}
          </button>
        </div>

        <!-- View Mode -->
        <div class="flex gap-1 bg-white rounded-lg p-1 border border-stone-300">
          <button
            @click="viewMode = 'card'"
            class="px-4 py-1.5 rounded text-xs font-semibold transition-all"
            :class="viewMode === 'card' ? 'bg-charcoal text-almond shadow-sm' : 'text-stone-400 hover:text-stone-600'"
          >
            卡片
          </button>
          <button
            @click="viewMode = 'list'"
            class="px-4 py-1.5 rounded text-xs font-semibold transition-all"
            :class="viewMode === 'list' ? 'bg-charcoal text-almond shadow-sm' : 'text-stone-400 hover:text-stone-600'"
          >
            列表
          </button>
        </div>
      </div>
    </div>

    <!-- Card Mode -->
    <div v-if="viewMode === 'card'" class="pb-16 px-6 max-w-7xl mx-auto">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        <div
          v-for="(news, index) in filteredNews"
          :key="'card-' + index"
          class="bg-white border border-stone-300 rounded-xl overflow-hidden hover:shadow-lg hover:border-stone-400 transition-all duration-300 group cursor-pointer"
        >
          <div class="h-44 overflow-hidden bg-charcoal">
            <img
              :src="news.image"
              :alt="news.title"
              class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all duration-500"
            >
          </div>
          <div class="p-5">
            <div class="flex items-center gap-2 mb-3">
              <span
                class="text-[10px] uppercase tracking-wider font-bold px-2 py-0.5 rounded-full"
                :class="getCategoryClass(news.category)"
              >
                {{ news.category }}
              </span>
              <span class="text-[10px] text-stone-400">{{ news.date }}</span>
            </div>
            <h3 class="text-base font-bold text-charcoal mb-2 group-hover:text-brand transition line-clamp-2">
              {{ news.title }}
            </h3>
            <p class="text-xs text-stone-500 line-clamp-3 leading-relaxed">{{ news.description }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- List Mode -->
    <div v-if="viewMode === 'list'" class="pb-16 px-6 max-w-7xl mx-auto">
      <div class="bg-white rounded-xl border border-stone-300 overflow-hidden">
        <div
          v-for="(news, index) in filteredNews"
          :key="'list-' + index"
          class="flex items-center gap-4 p-4 border-b border-stone-200 last:border-b-0 hover:bg-stone-50 transition-colors cursor-pointer group"
        >
          <div class="w-20 h-20 flex-shrink-0 rounded-lg overflow-hidden bg-charcoal">
            <img :src="news.image" :alt="news.title" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity">
          </div>
          <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 mb-1.5">
              <span class="text-[10px] uppercase tracking-wider font-bold px-2 py-0.5 rounded-full" :class="getCategoryClass(news.category)">{{ news.category }}</span>
              <span class="text-[10px] text-stone-400">{{ news.date }}</span>
            </div>
            <h3 class="text-sm font-semibold text-charcoal group-hover:text-brand transition line-clamp-1 mb-0.5">{{ news.title }}</h3>
            <p class="text-xs text-stone-400 line-clamp-1">{{ news.description }}</p>
          </div>
          <UIcon name="i-lucide-chevron-right" class="w-4 h-4 text-stone-300 group-hover:text-brand flex-shrink-0 transition" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
useHead({ title: '最新消息 - Mmatching' })

const viewMode = ref('card')
const activeCategory = ref('全部')

const getCategoryClass = (cat: string) => {
  if (cat === '網站公告') return 'bg-brand/20 text-brand-dark'
  if (cat === '產品更新') return 'bg-leather/20 text-leather'
  return 'bg-stone-200 text-stone-600'
}

const newsList = [
  { title: 'Mmatching 正式上線，開啟音樂人媒合新時代', category: '網站公告', date: '2025-11-28', image: 'https://images.unsplash.com/photo-1611339555312-e607c8352fd7?q=80&w=800&auto=format&fit=crop', description: '我們很高興宣布 Mmatching 正式上線！這裡將成為音樂創作者尋找合作夥伴的最佳平台，立即建立您的個人檔案。' },
  { title: '新功能：音樂作品播放器上線', category: '產品更新', date: '2025-11-25', image: 'https://images.unsplash.com/photo-1598653222000-6b7b7a552625?q=80&w=800&auto=format&fit=crop', description: '在個人檔案直接播放音樂作品，讓合作夥伴更快了解你的音樂風格。' },
  { title: '精選音樂人計劃正式啟動', category: '網站公告', date: '2025-11-20', image: 'https://images.unsplash.com/photo-1571330735066-03aaa9429d89?q=80&w=800&auto=format&fit=crop', description: '每月精選 12 位優秀音樂人，首頁曝光助你獲得更多合作機會！' },
  { title: '案件媒合平台全面開放', category: '產品更新', date: '2025-11-15', image: 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?q=80&w=800&auto=format&fit=crop', description: '客戶發案功能正式開放，音樂人可在「尋找客戶」頁面瀏覽並應徵案件。' },
  { title: '線上工作坊：如何建立吸引人的音樂人檔案', category: '社群活動', date: '2025-11-10', image: 'https://images.unsplash.com/photo-1550985543-f4423c9d7481?q=80&w=800&auto=format&fit=crop', description: '專業顧問線上分享如何打造最吸引客戶注目的個人檔案，免費報名中。' },
  { title: 'Pro 方案正式上線，解鎖更多媒合機會', category: '產品更新', date: '2025-11-08', image: 'https://images.unsplash.com/photo-1621617260736-231cb548e658?q=80&w=800&auto=format&fit=crop', description: '升級 Pro 方案，享受首頁精選曝光、無限作品上傳、專屬客服等多項特權。' },
  { title: '音樂創業者交流會 - 台北場', category: '社群活動', date: '2025-11-05', image: 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?q=80&w=800&auto=format&fit=crop', description: '邀請在 Mmatching 完成首次合作的音樂人分享經驗，互相交流媒合心得。' },
  { title: '搜尋篩選功能大幅升級', category: '產品更新', date: '2025-11-01', image: 'https://images.unsplash.com/photo-1464375117522-1311d6a5b81f?q=80&w=800&auto=format&fit=crop', description: '全新篩選介面上線，支援按技能、地區、接案狀態、預算等多維度搜尋。' },
  { title: '加入我們的 Discord 音樂社群', category: '社群活動', date: '2025-10-28', image: 'https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?q=80&w=800&auto=format&fit=crop', description: '歡迎加入 Mmatching 官方 Discord 社群，與其他音樂人交流、分享作品。' }
]

const filteredNews = computed(() => {
  if (activeCategory.value === '全部') return newsList
  return newsList.filter(n => n.category === activeCategory.value)
})
</script>

<style scoped>
.text-brand { color: var(--color-brand); }
.bg-brand { background-color: var(--color-brand); }
.border-brand { border-color: var(--color-brand); }
.bg-brand\/20 { background-color: rgba(61, 90, 110, 0.2); }
.bg-leather\/20 { background-color: rgba(94, 63, 45, 0.2); }
.text-brand-dark { color: var(--color-brand-dark); }
.hover\:border-brand:hover { border-color: var(--color-brand); }
.hover\:text-brand:hover { color: var(--color-brand); }
.group-hover\:text-brand { color: inherit; }
.group:hover .group-hover\:text-brand { color: var(--color-brand); }
</style>
