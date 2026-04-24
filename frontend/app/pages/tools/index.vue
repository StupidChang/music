<template>
  <div class="min-h-screen bg-almond animate-fade-in">
    <div class="bg-white border-b border-stone-300 pt-20 pb-8 px-6">
      <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold text-charcoal mb-1">音樂小工具</h1>
        <p class="text-stone-500">{{ filteredTools.length }} 款工具，選擇分類或直接點擊開始</p>
      </div>
    </div>

    <div class="max-w-6xl mx-auto px-6 py-8">
      <!-- Category Filter -->
      <div class="flex flex-wrap gap-2 mb-8">
        <button
          v-for="cat in categories" :key="cat.value"
          @click="activeCategory = cat.value"
          class="px-4 py-2 text-xs font-bold rounded-full border-2 transition-all"
          :class="activeCategory === cat.value
            ? 'bg-charcoal text-white border-charcoal'
            : 'border-stone-300 text-stone-500 bg-white hover:border-stone-500 hover:text-charcoal'"
        >
          {{ cat.label }}
          <span class="ml-1 opacity-60">{{ cat.count }}</span>
        </button>
      </div>

      <!-- Tool Grid -->
      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
        <NuxtLink
          v-for="tool in filteredTools"
          :key="tool.id"
          :to="tool.path"
          class="tool-card group bg-white border-2 border-stone-200 rounded-2xl p-6 transition-all duration-300 cursor-pointer hover:shadow-xl hover:-translate-y-0.5"
          :style="{ '--tc': tool.hex }"
        >
          <div class="flex items-start justify-between mb-4">
            <!-- Icon -->
            <div
              class="tool-icon w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform duration-300"
              :style="{ backgroundColor: tool.hex }"
            >
              <UIcon :name="tool.icon" class="w-6 h-6 text-white" />
            </div>
            <!-- Tags -->
            <div class="flex flex-wrap gap-1 justify-end">
              <span
                v-for="tag in tool.tags" :key="tag"
                class="text-[10px] font-bold px-2 py-0.5 rounded-full text-white"
                :style="{ backgroundColor: tagColor(tag) }"
              >{{ tag }}</span>
            </div>
          </div>

          <h2 class="tool-title text-base font-bold text-charcoal mb-1.5 transition-colors duration-200">
            {{ tool.title }}
          </h2>
          <p class="text-xs text-stone-500 leading-relaxed">{{ tool.desc }}</p>
        </NuxtLink>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
useHead({ title: '音樂小工具 - Mmatching' })

const activeCategory = ref('全部')

const allTools = [
  // ── 表演 ──────────────────────────────────────────────────────
  {
    id: 'tuner', title: '調音器', path: '/tools/tuner',
    desc: '麥克風即時偵測音高，顯示音名、八度與音分偏差，支援所有樂器',
    icon: 'i-lucide-mic', hex: '#3d5a6e',
    tags: ['表演', '練習'],
  },
  {
    id: 'metronome', title: '節拍器', path: '/tools/metronome',
    desc: '精準 Web Audio 排程，支援單人練習與多人 WebSocket 同步',
    icon: 'i-lucide-timer', hex: '#3d5a6e',
    tags: ['表演', '練習'],
  },
  {
    id: 'setlist', title: '演出歌單', path: '/tools/setlist',
    desc: '管理曲目順序、調性、BPM，自動計算總時長，演出前必備',
    icon: 'i-lucide-list-ordered', hex: '#5e3f2d',
    tags: ['表演'],
  },
  {
    id: 'capo', title: 'Capo 移調計算', path: '/tools/capo',
    desc: '夾 Capo 後的和弦換算，支援「想要什麼音」與「彈什麼 shape」雙向計算',
    icon: 'i-lucide-arrow-up-down', hex: '#cbbbae',
    tags: ['表演', '工具'],
  },
  // ── 編曲 ──────────────────────────────────────────────────────
  {
    id: 'circle', title: '五度圈', path: '/tools/circle',
    desc: '互動式五度圈，點擊任一調性即顯示調內和弦、平行調與轉調路徑',
    icon: 'i-lucide-disc-3', hex: '#7a9e8e',
    tags: ['編曲', '學習'],
  },
  {
    id: 'progression', title: '和弦進行播放器', path: '/tools/progression',
    desc: '排列和弦順序並即時合成播放，快速驗證編曲想法，支援循環',
    icon: 'i-lucide-layers', hex: '#5e3f2d',
    tags: ['編曲'],
  },
  {
    id: 'chord', title: '和弦生成器', path: '/tools/chord',
    desc: '選擇根音與類型，查看 SVG 指法圖、組成音與各弦按法',
    icon: 'i-lucide-grid-3x3', hex: '#7a9e8e',
    tags: ['編曲', '學習'],
  },
  // ── 練習 / 學習 ──────────────────────────────────────────────
  {
    id: 'ear-training', title: '音程耳訓練', path: '/tools/ear-training',
    desc: '聆聽兩個音辨別音程，漸進難度，計分追蹤，訓練相對音感',
    icon: 'i-lucide-headphones', hex: '#3d5a6e',
    tags: ['練習', '學習'],
  },
  {
    id: 'rhythm', title: '節奏型態練習', path: '/tools/rhythm',
    desc: '依照視覺節奏型態點擊跟拍，計算時間精準度，訓練節奏感',
    icon: 'i-lucide-activity', hex: '#5e3f2d',
    tags: ['練習', '學習'],
  },
  {
    id: 'fretboard', title: '指板瀏覽器', path: '/tools/fretboard',
    desc: '吉他與 Bass 互動指板，點擊格位查看音名，再次點擊取消選取',
    icon: 'i-lucide-music', hex: '#5e3f2d',
    tags: ['學習', '工具'],
  },
  {
    id: 'guitar-voicing', title: '吉他和弦配置', path: '/tools/guitar-voicing',
    desc: '輸入和弦進行，依主吉他（1-4弦）或副吉他（5-6弦低音）角色，自動推算多組指法與 SVG 指法圖',
    icon: 'i-lucide-music-2', hex: '#7a6652',
    tags: ['編曲', '工具'],
  },
]

const TAG_COLORS: Record<string, string> = {
  '表演': '#e11d48',  // rose-600
  '編曲': '#3d5a6e',  // brand
  '練習': '#7a9e8e',  // sage
  '學習': '#d97706',  // amber-600
  '工具': '#57534e',  // stone-600
}

function tagColor(tag: string) {
  return TAG_COLORS[tag] ?? '#57534e'
}

const allTags = ['全部', '表演', '編曲', '練習', '學習', '工具']

const categories = computed(() => allTags.map(tag => ({
  value: tag,
  label: tag,
  count: tag === '全部'
    ? allTools.length
    : allTools.filter(t => t.tags.includes(tag)).length
})))

const filteredTools = computed(() =>
  activeCategory.value === '全部'
    ? allTools
    : allTools.filter(t => t.tags.includes(activeCategory.value))
)
</script>

<style scoped>
.text-charcoal { color: var(--color-charcoal); }
.bg-charcoal { background-color: var(--color-charcoal); }
.border-charcoal { border-color: var(--color-charcoal); }

.tool-card:hover {
  border-color: var(--tc) !important;
}
.tool-card:hover .tool-title {
  color: var(--tc);
}
</style>
