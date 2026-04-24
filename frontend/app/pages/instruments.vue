<template>
  <div class="min-h-screen pt-24 animate-fade-in">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-4xl font-sans text-leather mb-4">
          樂器圖鑑
        </h1>
        <p class="text-leather/80 text-lg">
          探索各大樂器品牌，找到最適合你的選擇
        </p>
      </div>

      <!-- Filters and View Toggle -->
      <div class="flex flex-col md:flex-row justify-between gap-4 mb-8">
        <div class="flex flex-wrap gap-3">
          <USelectMenu
            v-model="selectedBrand"
            :options="brands"
            placeholder="所有品牌"
            class="w-48"
          />
          <USelectMenu
            v-model="selectedCategory"
            :options="categories"
            placeholder="所有類型"
            class="w-48"
          />
          <UInput
            v-model="searchQuery"
            icon="i-lucide-search"
            placeholder="搜尋樂器..."
            class="w-64"
          />
        </div>

        <div class="flex items-center gap-2">
          <UButton
            :color="viewMode === 'card' ? 'primary' : 'gray'"
            :variant="viewMode === 'card' ? 'solid' : 'ghost'"
            icon="i-lucide-layout-grid"
            @click="viewMode = 'card'"
          />
          <UButton
            :color="viewMode === 'table' ? 'primary' : 'gray'"
            :variant="viewMode === 'table' ? 'solid' : 'ghost'"
            icon="i-lucide-table"
            @click="viewMode = 'table'"
          />
        </div>
      </div>

      <!-- Card View -->
      <div v-if="viewMode === 'card'" class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
        <NuxtLink
          v-for="instrument in filteredInstruments"
          :key="instrument.id"
          :to="`/instruments/${instrument.id}`"
          class="group cursor-pointer border border-stone-300 hover:border-gold hover:shadow-xl transition-all duration-300 rounded-lg overflow-hidden bg-white"
        >
          <!-- 圖片容器 - 減少padding -->
          <div class="p-2">
            <div class="overflow-hidden rounded-lg bg-black">
              <img
                v-if="instrument.image"
                :src="instrument.image"
                :alt="instrument.name"
                class="w-full h-40 object-cover grayscale-hover opacity-80 group-hover:opacity-100"
              >
              <div v-else class="w-full aspect-[4/3] flex items-center justify-center text-6xl">
                {{ instrument.icon }}
              </div>
            </div>
          </div>

          <!-- 文字資訊 -->
          <div class="px-4 pb-4">
            <div class="bg-leather text-almond px-2 py-1 text-[10px] uppercase font-bold inline-block mb-3">
              {{ instrument.brand }}
            </div>
            <h3 class="text-lg font-sans font-bold text-charcoal group-hover:text-leather transition">
              {{ instrument.name }}
            </h3>
            <p class="text-xs text-leather/50 uppercase mt-1">{{ instrument.category }}</p>
            <div class="flex items-center gap-3 mt-2 text-xs text-leather/80">
              <span class="flex items-center gap-1">
                <UIcon name="i-lucide-star" class="text-gold" />
                4.8
              </span>
              <span class="flex items-center gap-1">
                <UIcon name="i-lucide-thumbs-up" />
                {{ instrument.likes }}
              </span>
              <span class="flex items-center gap-1">
                <UIcon name="i-lucide-message-circle" />
                {{ instrument.comments }}
              </span>
            </div>
          </div>
        </NuxtLink>
      </div>

      <!-- Table View -->
      <div v-else class="border border-stone-300 rounded-lg overflow-hidden bg-white shadow-sm">
        <table class="w-full">
          <thead class="bg-charcoal border-b border-stone-300">
            <tr>
              <th class="px-6 py-4 text-left text-sm font-semibold text-almond">名稱</th>
              <th class="px-6 py-4 text-left text-sm font-semibold text-almond">品牌</th>
              <th class="px-6 py-4 text-left text-sm font-semibold text-almond">類型</th>
              <th class="px-6 py-4 text-left text-sm font-semibold text-almond">描述</th>
              <th class="px-6 py-4 text-center text-sm font-semibold text-almond">評分</th>
              <th class="px-6 py-4 text-center text-sm font-semibold text-almond">評價</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="instrument in filteredInstruments"
              :key="instrument.id"
              class="border-b border-stone-200 hover:bg-almond/30 cursor-pointer transition-colors"
              @click="navigateTo(`/instruments/${instrument.id}`)"
            >
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <span class="text-2xl">{{ instrument.icon }}</span>
                  <span class="font-sans font-medium text-charcoal">
                    {{ instrument.name }}
                  </span>
                </div>
              </td>
              <td class="px-6 py-4 text-leather/80">{{ instrument.brand }}</td>
              <td class="px-6 py-4">
                <UBadge :label="instrument.category" size="xs" color="gray" />
              </td>
              <td class="px-6 py-4 text-sm max-w-md truncate text-leather/80">
                {{ instrument.description }}
              </td>
              <td class="px-6 py-4 text-center text-leather/80">
                <div class="flex items-center justify-center gap-1">
                  <UIcon name="i-lucide-star" class="text-gold text-xs" />
                  4.8
                </div>
              </td>
              <td class="px-6 py-4 text-center text-leather/80">
                {{ instrument.likes }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
useHead({
  title: '樂器總覽'
})

const viewMode = ref<'card' | 'table'>('card')
const searchQuery = ref('')
const selectedBrand = ref(null)
const selectedCategory = ref(null)

const brands = [
  'Fender',
  'Gibson',
  'Yamaha',
  'Roland',
  'Korg',
  'Moog',
  'Native Instruments'
]

const categories = [
  '吉他',
  '貝斯',
  '鍵盤',
  '合成器',
  '鼓組',
  '管樂',
  '弦樂'
]

// Mock data - 實際應該從API獲取
const instruments = ref([
  {
    id: 1,
    name: 'Stratocaster',
    brand: 'Fender',
    category: '吉他',
    description: '經典電吉他，擁有清晰明亮的音色，適合多種音樂風格',
    icon: '🎸',
    image: '/images/instruments/picture/116767804_p0.jpg',
    likes: 245,
    comments: 67
  },
  {
    id: 2,
    name: 'Les Paul Standard',
    brand: 'Gibson',
    category: '吉他',
    description: '標誌性搖滾吉他，溫暖渾厚的音色深受專業樂手喜愛',
    icon: '🎸',
    image: '/images/instruments/picture/alice.jpg',
    likes: 312,
    comments: 89
  },
  {
    id: 3,
    name: 'Precision Bass',
    brand: 'Fender',
    category: '貝斯',
    description: '標準電貝斯，清晰有力的低頻，樂團必備',
    icon: '🎸',
    image: '/images/instruments/picture/122436164_p0.png',
    likes: 189,
    comments: 45
  },
  {
    id: 4,
    name: 'Juno-106',
    brand: 'Roland',
    category: '合成器',
    description: '經典類比合成器，溫暖的音色和簡單的操作介面',
    icon: '🎹',
    image: '/images/instruments/picture/3qwd.png',
    likes: 456,
    comments: 123
  },
  {
    id: 5,
    name: 'Minimoog',
    brand: 'Moog',
    category: '合成器',
    description: '傳奇合成器，厚重有力的音色定義了合成器聲音',
    icon: '🎹',
    image: '/images/instruments/picture/FaceTidyup.png',
    likes: 523,
    comments: 156
  },
  {
    id: 6,
    name: 'CFX Concert Grand',
    brand: 'Yamaha',
    category: '鍵盤',
    description: '頂級演奏用平台鋼琴，豐富的音色和卓越的表現力',
    icon: '🎹',
    image: '/images/instruments/picture/118406810_p0_master1200.jpg',
    likes: 378,
    comments: 92
  },
  {
    id: 7,
    name: 'TR-808',
    brand: 'Roland',
    category: '鼓組',
    description: '傳奇鼓機，定義了電子音樂的節奏聲音',
    icon: '🥁',
    image: '/images/instruments/picture/v2-8aa7cc7275b14f9b99ad1a79a58a551b_r.jpg',
    likes: 689,
    comments: 201
  },
  {
    id: 8,
    name: 'Maschine MK3',
    brand: 'Native Instruments',
    category: '鼓組',
    description: '現代音樂製作工作站，整合硬體控制器和軟體',
    icon: '🎛️',
    image: '/images/instruments/picture/喜多川海夢.jpg',
    likes: 412,
    comments: 134
  }
])

const filteredInstruments = computed(() => {
  let result = instruments.value

  if (searchQuery.value) {
    result = result.filter(i =>
      i.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
      i.description.toLowerCase().includes(searchQuery.value.toLowerCase())
    )
  }

  if (selectedBrand.value) {
    result = result.filter(i => i.brand === selectedBrand.value)
  }

  if (selectedCategory.value) {
    result = result.filter(i => i.category === selectedCategory.value)
  }

  return result
})
</script>
