<template>
  <div class="min-h-screen bg-almond animate-fade-in">
    <!-- Redirect notice / simple listing -->
    <div class="pt-24 pb-16 px-6 max-w-7xl mx-auto">
      <div class="text-center mb-10">
        <p class="text-xs uppercase tracking-widest font-semibold text-brand mb-3">音樂人社群</p>
        <h1 class="text-3xl font-bold text-charcoal mb-3">探索創作者</h1>
        <p class="text-stone-500 text-sm max-w-xl mx-auto">
          發掘來自全台的優秀音樂創作者，找到你的下一位合作夥伴
        </p>
        <NuxtLink
          to="/find-musicians"
          class="inline-flex items-center gap-2 mt-5 px-6 py-3 bg-brand text-white text-sm font-semibold rounded-lg hover:bg-brand-dark transition"
        >
          <UIcon name="i-lucide-search" class="w-4 h-4" />
          進階搜尋音樂人
        </NuxtLink>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        <div
          v-for="creator in creators"
          :key="creator.id"
          class="musician-card cursor-pointer"
          @click="navigateTo('/profile')"
        >
          <div class="h-24 bg-gradient-to-br overflow-hidden"
            :style="{ background: `linear-gradient(135deg, ${creator.gradientFrom}, ${creator.gradientTo})` }">
          </div>
          <div class="p-5 relative">
            <div class="-mt-10 mb-3">
              <img
                :src="creator.avatar"
                class="w-16 h-16 rounded-full object-cover shadow-md"
                style="border: 3px solid white;"
                :alt="creator.name"
              >
            </div>
            <h3 class="font-bold text-charcoal text-base">{{ creator.name }}</h3>
            <p class="text-xs text-stone-400 mb-3">{{ creator.title }}</p>
            <p class="text-sm text-stone-500 leading-relaxed line-clamp-2 mb-4">{{ creator.bio }}</p>
            <div class="flex items-center justify-between pt-3 border-t border-stone-200">
              <div class="flex gap-4 text-xs text-stone-400">
                <span class="flex items-center gap-1"><UIcon name="i-lucide-music" class="w-3 h-3" />{{ creator.tracks }}</span>
                <span class="flex items-center gap-1"><UIcon name="i-lucide-users" class="w-3 h-3" />{{ creator.followers }}</span>
              </div>
              <span
                class="text-[10px] font-semibold px-2.5 py-1 rounded-full"
                :class="creator.available ? 'bg-sage text-white' : 'bg-stone-200 text-stone-600'"
              >
                {{ creator.available ? '接案中' : '暫停接案' }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
useHead({ title: '創作者 - Mmatching' })

const creators = ref([
  { id: 1, name: 'Sarah Lin', title: '作曲家 / 音樂製作人', avatar: 'https://i.pravatar.cc/150?u=101', bio: '為電影和遊戲創作音樂氛圍，擅長管弦樂編曲。', tracks: 34, followers: 1203, available: true, gradientFrom: '#3d5a6e20', gradientTo: '#3d5a6e40' },
  { id: 2, name: 'Mike Ross', title: '嘻哈製作人', avatar: 'https://i.pravatar.cc/150?u=202', bio: '嘻哈節拍和復古取樣專家，曾合作多位台灣知名藝人。', tracks: 89, followers: 4567, available: true, gradientFrom: '#3a332d20', gradientTo: '#5e3f2d40' },
  { id: 3, name: 'Yuki T', title: '混音工程師', avatar: 'https://i.pravatar.cc/150?u=303', bio: '專注混音與母帶處理，服務超過 200 位音樂人。', tracks: 120, followers: 892, available: false, gradientFrom: '#7a9e8e20', gradientTo: '#7a9e8e40' },
  { id: 4, name: 'Alex Chen', title: '聲音設計師', avatar: 'https://i.pravatar.cc/150?u=404', bio: '追求完美的類比溫暖感，Ambient 與電子音樂創作。', tracks: 56, followers: 2341, available: true, gradientFrom: '#cbbbae30', gradientTo: '#cbbbae50' },
  { id: 5, name: 'Emma Wu', title: '電子音樂製作人', avatar: 'https://i.pravatar.cc/150?u=505', bio: '電子音樂與實驗聲響，作品橫跨 EDM 與實驗音樂。', tracks: 43, followers: 1876, available: true, gradientFrom: '#3d5a6e30', gradientTo: '#7a9e8e30' },
  { id: 6, name: 'David Kim', title: '錄音師 / 現場音響', avatar: 'https://i.pravatar.cc/150?u=606', bio: '專注現場錄音和音場捕捉，擁有自己的移動錄音室。', tracks: 28, followers: 654, available: false, gradientFrom: '#3a332d30', gradientTo: '#3a332d50' }
])
</script>

<style scoped>
.text-brand { color: var(--color-brand); }
.bg-brand { background-color: var(--color-brand); }
.bg-brand-dark { background-color: var(--color-brand-dark); }
.hover\:bg-brand-dark:hover { background-color: var(--color-brand-dark); }
.text-sage { color: var(--color-sage); }
/* removed low-contrast bg-sage/15 */
</style>
