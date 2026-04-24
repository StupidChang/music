<template>
  <div class="min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-4xl font-bold mb-4 text-primary">
          音源總覽
        </h1>
        <p class="text-secondary text-lg">
          探索專業音源插件，找到你需要的聲音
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
            placeholder="搜尋音源..."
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
      <div v-if="viewMode === 'card'" class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <NuxtLink
          v-for="plugin in filteredPlugins"
          :key="plugin.id"
          :to="`/plugins/${plugin.id}`"
          class="card-almond group rounded-lg p-6 hover-scale"
        >
          <div class="aspect-video bg-darker rounded-lg mb-4 flex items-center justify-center overflow-hidden">
            <img
              v-if="plugin.image"
              :src="plugin.image"
              :alt="plugin.name"
              class="w-full h-full object-cover group-hover:scale-110 transition-transform"
            >
            <span v-else class="text-4xl">{{ plugin.icon }}</span>
          </div>

          <div class="flex items-start justify-between mb-2">
            <h3 class="text-xl font-semibold hover-almond transition-colors text-primary">
              {{ plugin.name }}
            </h3>
            <UBadge :label="plugin.brand" color="gray" variant="subtle" />
          </div>

          <p class="text-sm mb-4 line-clamp-2 text-secondary">
            {{ plugin.description }}
          </p>

          <div class="flex items-center justify-between pt-4 border-t border-almond">
            <div class="flex items-center gap-4 text-sm text-secondary">
              <span class="flex items-center gap-1">
                <UIcon name="i-lucide-thumbs-up" />
                {{ plugin.likes }}
              </span>
              <span class="flex items-center gap-1">
                <UIcon name="i-lucide-message-circle" />
                {{ plugin.comments }}
              </span>
            </div>
            <UBadge :label="plugin.category" size="xs" color="gray" />
          </div>
        </NuxtLink>
      </div>

      <!-- Table View -->
      <div v-else class="border border-almond rounded-lg overflow-hidden bg-dark">
        <table class="w-full">
          <thead class="bg-darker border-b border-almond">
            <tr>
              <th class="px-6 py-4 text-left text-sm font-semibold" style="color: var(--color-almond-300)">名稱</th>
              <th class="px-6 py-4 text-left text-sm font-semibold" style="color: var(--color-almond-300)">品牌</th>
              <th class="px-6 py-4 text-left text-sm font-semibold" style="color: var(--color-almond-300)">類型</th>
              <th class="px-6 py-4 text-left text-sm font-semibold" style="color: var(--color-almond-300)">描述</th>
              <th class="px-6 py-4 text-center text-sm font-semibold" style="color: var(--color-almond-300)">評價</th>
              <th class="px-6 py-4 text-center text-sm font-semibold" style="color: var(--color-almond-300)">留言</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="plugin in filteredPlugins"
              :key="plugin.id"
              class="border-b border-almond hover:bg-darker transition-colors cursor-pointer"
              @click="navigateTo(`/plugins/${plugin.id}`)"
            >
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <span class="text-2xl">{{ plugin.icon }}</span>
                  <span class="font-medium" style="color: var(--color-almond-300)">
                    {{ plugin.name }}
                  </span>
                </div>
              </td>
              <td class="px-6 py-4" style="color: var(--color-almond-400)">{{ plugin.brand }}</td>
              <td class="px-6 py-4">
                <UBadge :label="plugin.category" size="xs" color="gray" />
              </td>
              <td class="px-6 py-4 text-sm max-w-md truncate" style="color: var(--color-almond-400)">
                {{ plugin.description }}
              </td>
              <td class="px-6 py-4 text-center" style="color: var(--color-almond-500)">
                {{ plugin.likes }}
              </td>
              <td class="px-6 py-4 text-center" style="color: var(--color-almond-500)">
                {{ plugin.comments }}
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
  title: '音源總覽'
})

const viewMode = ref<'card' | 'table'>('card')
const searchQuery = ref('')
const selectedBrand = ref(null)
const selectedCategory = ref(null)

const brands = [
  'Native Instruments',
  'Spectrasonics',
  'Arturia',
  'FabFilter',
  'Waves',
  'iZotope',
  'Spitfire Audio'
]

const categories = [
  '合成器',
  '取樣器',
  '效果器',
  '管弦樂',
  '鼓組',
  '混音工具',
  '母帶處理'
]

// Mock data - 實際應該從API獲取
const plugins = ref([
  {
    id: 1,
    name: 'Kontakt 7',
    brand: 'Native Instruments',
    category: '取樣器',
    description: '業界標準取樣器，擁有龐大的音色庫和強大的腳本引擎',
    icon: '🎹',
    image: '',
    likes: 892,
    comments: 234
  },
  {
    id: 2,
    name: 'Omnisphere',
    brand: 'Spectrasonics',
    category: '合成器',
    description: '終極合成器，結合合成與取樣，聲音設計的夢幻工具',
    icon: '🎛️',
    image: '',
    likes: 1024,
    comments: 312
  },
  {
    id: 3,
    name: 'V Collection',
    brand: 'Arturia',
    category: '合成器',
    description: '經典類比合成器與鍵盤的完整復刻合集',
    icon: '🎹',
    image: '',
    likes: 756,
    comments: 189
  },
  {
    id: 4,
    name: 'Pro-Q 3',
    brand: 'FabFilter',
    category: '效果器',
    description: '專業EQ插件，直覺的介面和精準的聲音處理',
    icon: '🎚️',
    image: '',
    likes: 1245,
    comments: 456
  },
  {
    id: 5,
    name: 'BBC Symphony Orchestra',
    brand: 'Spitfire Audio',
    category: '管弦樂',
    description: '完整的交響樂團音色庫，錄製於倫敦著名錄音室',
    icon: '🎻',
    image: '',
    likes: 634,
    comments: 178
  },
  {
    id: 6,
    name: 'Superior Drummer 3',
    brand: 'Toontrack',
    category: '鼓組',
    description: '專業鼓組音源，真實的錄音和豐富的調整選項',
    icon: '🥁',
    image: '',
    likes: 823,
    comments: 267
  },
  {
    id: 7,
    name: 'Ozone 10',
    brand: 'iZotope',
    category: '母帶處理',
    description: 'AI輔助母帶處理套件，快速達到專業級音質',
    icon: '🎚️',
    image: '',
    likes: 945,
    comments: 301
  },
  {
    id: 8,
    name: 'H-Reverb',
    brand: 'Waves',
    category: '效果器',
    description: '混合殘響處理器，結合經典與現代的殘響技術',
    icon: '🌊',
    image: '',
    likes: 567,
    comments: 145
  }
])

const filteredPlugins = computed(() => {
  let result = plugins.value

  if (searchQuery.value) {
    result = result.filter(p =>
      p.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
      p.description.toLowerCase().includes(searchQuery.value.toLowerCase())
    )
  }

  if (selectedBrand.value) {
    result = result.filter(p => p.brand === selectedBrand.value)
  }

  if (selectedCategory.value) {
    result = result.filter(p => p.category === selectedCategory.value)
  }

  return result
})
</script>
