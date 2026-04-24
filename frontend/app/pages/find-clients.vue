<template>
  <div class="min-h-screen bg-almond animate-fade-in">
    <!-- Page Header -->
    <div class="bg-white border-b border-stone-300 pt-20 pb-6 px-6">
      <div class="max-w-7xl mx-auto">
        <div class="flex items-center gap-3 mb-1">
          <h1 class="text-2xl font-bold text-charcoal">尋找客戶</h1>
          <span class="text-xs font-bold px-2.5 py-1 bg-brand/10 text-brand rounded-full">接案機會</span>
        </div>
        <p class="text-sm text-stone-500">瀏覽 1,800+ 個音樂合作邀約，找到適合你的接案機會</p>

        <!-- Search -->
        <div class="flex gap-3 mt-5">
          <div class="flex-1 relative">
            <UIcon name="i-lucide-search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-stone-400" />
            <input
              v-model="searchQuery"
              type="text"
              placeholder="搜尋專案類型、技能需求..."
              class="w-full pl-10 pr-4 py-2.5 rounded-lg text-sm border border-stone-300 bg-white outline-none transition"
              style="color: #3a332d;"
            >
          </div>
          <button class="px-6 py-2.5 bg-brand text-white text-sm font-semibold rounded-lg hover:bg-brand-dark transition-colors whitespace-nowrap">
            搜尋
          </button>
        </div>
      </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-8 flex flex-col lg:flex-row gap-8">
      <!-- ============ Filters ============ -->
      <aside class="w-full lg:w-64 flex-shrink-0">
        <div class="bg-white rounded-xl border border-stone-300 shadow-sm p-5 sticky top-24">
          <div class="flex items-center justify-between mb-5">
            <h3 class="font-bold text-charcoal text-sm">篩選條件</h3>
            <button class="text-xs text-brand hover:underline" @click="clearFilters">清除</button>
          </div>

          <!-- Project Type -->
          <div class="mb-5 pb-5 border-b border-stone-200">
            <h4 class="text-xs font-bold uppercase tracking-wider text-stone-400 mb-3">專案類型</h4>
            <div class="space-y-2">
              <label v-for="type in projectTypes" :key="type.value" class="flex items-center gap-2.5 cursor-pointer group">
                <input type="checkbox" v-model="filters.types" :value="type.value" style="accent-color: var(--color-brand);">
                <span class="text-sm text-stone-600 group-hover:text-charcoal transition">{{ type.label }}</span>
                <span class="ml-auto text-xs text-stone-300">{{ type.count }}</span>
              </label>
            </div>
          </div>

          <!-- Budget -->
          <div class="mb-5 pb-5 border-b border-stone-200">
            <h4 class="text-xs font-bold uppercase tracking-wider text-stone-400 mb-3">預算範圍</h4>
            <div class="space-y-2">
              <label v-for="budget in budgetRanges" :key="budget.value" class="flex items-center gap-2.5 cursor-pointer group">
                <input type="radio" v-model="filters.budget" :value="budget.value" style="accent-color: var(--color-brand);">
                <span class="text-sm text-stone-600 group-hover:text-charcoal transition">{{ budget.label }}</span>
              </label>
            </div>
          </div>

          <!-- Timeline -->
          <div class="mb-5 pb-5 border-b border-stone-200">
            <h4 class="text-xs font-bold uppercase tracking-wider text-stone-400 mb-3">時間規劃</h4>
            <div class="space-y-2">
              <label v-for="tl in timelines" :key="tl.value" class="flex items-center gap-2.5 cursor-pointer group">
                <input type="radio" v-model="filters.timeline" :value="tl.value" style="accent-color: var(--color-brand);">
                <span class="text-sm text-stone-600 group-hover:text-charcoal transition">{{ tl.label }}</span>
              </label>
            </div>
          </div>

          <!-- Location -->
          <div>
            <h4 class="text-xs font-bold uppercase tracking-wider text-stone-400 mb-3">合作形式</h4>
            <div class="space-y-2">
              <label v-for="mode in workModes" :key="mode.value" class="flex items-center gap-2.5 cursor-pointer group">
                <input type="radio" v-model="filters.workMode" :value="mode.value" style="accent-color: var(--color-brand);">
                <span class="text-sm text-stone-600 group-hover:text-charcoal transition">{{ mode.label }}</span>
              </label>
            </div>
          </div>
        </div>
      </aside>

      <!-- ============ Job Listings ============ -->
      <div class="flex-1">
        <div class="flex items-center justify-between mb-5">
          <p class="text-sm text-stone-500">
            共找到 <span class="font-bold text-charcoal">{{ filteredJobs.length }}</span> 個案件
          </p>
          <select
            v-model="sortBy"
            class="text-xs border border-stone-200 rounded-md px-3 py-1.5 bg-white text-stone-600"
            style="border-color: #e5e7eb !important;"
          >
            <option value="latest">最新發布</option>
            <option value="budget-high">預算（高至低）</option>
            <option value="budget-low">預算（低至高）</option>
            <option value="deadline">截止日期</option>
          </select>
        </div>

        <!-- Job Cards -->
        <div class="space-y-4">
          <div
            v-for="job in filteredJobs"
            :key="job.id"
            class="bg-white rounded-xl border border-stone-300 p-5 hover:border-brand hover:shadow-md transition-all duration-300 cursor-pointer group"
            @click="showJobDetail(job)"
          >
            <div class="flex items-start gap-4">
              <!-- Client Avatar -->
              <div class="w-12 h-12 rounded-xl overflow-hidden flex-shrink-0 bg-stone-100">
                <img :src="job.client.avatar" :alt="job.client.name" class="w-full h-full object-cover">
              </div>

              <!-- Main Content -->
              <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-2 mb-1.5">
                  <h3 class="font-bold text-charcoal text-base group-hover:text-brand transition line-clamp-1">
                    {{ job.title }}
                  </h3>
                  <span
                    class="flex-shrink-0 text-xs font-bold px-2.5 py-1 rounded-full"
                    :class="job.urgent ? 'bg-red-50 text-red-600' : 'bg-stone-100 text-stone-500'"
                  >
                    {{ job.urgent ? '急徵' : '一般' }}
                  </span>
                </div>

                <div class="flex items-center gap-2 text-xs text-stone-400 mb-2">
                  <span class="font-medium text-stone-600">{{ job.client.name }}</span>
                  <span>·</span>
                  <span>{{ job.client.type }}</span>
                  <span>·</span>
                  <span>{{ job.location }}</span>
                </div>

                <p class="text-sm text-stone-500 line-clamp-2 mb-3 leading-relaxed">{{ job.description }}</p>

                <!-- Tags -->
                <div class="flex flex-wrap gap-2 mb-3">
                  <span
                    v-for="skill in job.skills"
                    :key="skill"
                    class="text-[10px] px-2 py-0.5 bg-brand/20 text-brand-dark rounded font-medium"
                  >
                    {{ skill }}
                  </span>
                </div>

                <!-- Footer Row -->
                <div class="flex items-center justify-between text-xs">
                  <div class="flex items-center gap-4 text-stone-400">
                    <span class="flex items-center gap-1">
                      <UIcon name="i-lucide-calendar" class="w-3.5 h-3.5" />
                      {{ job.deadline }}
                    </span>
                    <span class="flex items-center gap-1">
                      <UIcon name="i-lucide-clock" class="w-3.5 h-3.5" />
                      {{ job.duration }}
                    </span>
                    <span class="flex items-center gap-1">
                      <UIcon name="i-lucide-users" class="w-3.5 h-3.5" />
                      {{ job.applicants }} 人應徵
                    </span>
                  </div>
                  <div class="font-bold text-charcoal text-sm">
                    {{ job.budget }}
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Load More -->
        <div class="mt-10 text-center">
          <button class="px-8 py-3 border border-stone-300 text-stone-600 text-sm font-semibold rounded-lg hover:bg-white hover:border-brand hover:text-brand transition-all">
            載入更多案件
          </button>
        </div>
      </div>
    </div>

    <!-- Job Detail Modal -->
    <UModal v-model:open="showModal">
      <template #content>
        <UCard v-if="selectedJob">
          <template #header>
            <div class="flex items-start justify-between gap-4">
              <div>
                <h3 class="text-lg font-bold text-charcoal">{{ selectedJob.title }}</h3>
                <p class="text-sm text-stone-500 mt-1">{{ selectedJob.client.name }} · {{ selectedJob.client.type }}</p>
              </div>
              <UButton color="gray" variant="ghost" icon="i-lucide-x" @click="showModal = false" />
            </div>
          </template>

          <div class="space-y-5">
            <div class="grid grid-cols-3 gap-3 text-center">
              <div class="bg-stone-100 rounded-lg p-3">
                <div class="text-sm font-bold text-charcoal">{{ selectedJob.budget }}</div>
                <div class="text-xs text-stone-400 mt-0.5">預算</div>
              </div>
              <div class="bg-stone-100 rounded-lg p-3">
                <div class="text-sm font-bold text-charcoal">{{ selectedJob.duration }}</div>
                <div class="text-xs text-stone-400 mt-0.5">時長</div>
              </div>
              <div class="bg-stone-100 rounded-lg p-3">
                <div class="text-sm font-bold text-charcoal">{{ selectedJob.deadline }}</div>
                <div class="text-xs text-stone-400 mt-0.5">截止日</div>
              </div>
            </div>

            <div>
              <h4 class="text-sm font-bold text-charcoal mb-2">專案說明</h4>
              <p class="text-sm text-stone-600 leading-relaxed">{{ selectedJob.description }}</p>
            </div>

            <div>
              <h4 class="text-sm font-bold text-charcoal mb-2">需求技能</h4>
              <div class="flex flex-wrap gap-2">
                <span v-for="skill in selectedJob.skills" :key="skill" class="text-xs px-3 py-1 bg-brand/20 text-brand-dark rounded-full font-medium">
                  {{ skill }}
                </span>
              </div>
            </div>
          </div>

          <template #footer>
            <div class="flex justify-end gap-3">
              <UButton color="gray" variant="ghost" @click="showModal = false">關閉</UButton>
              <button class="px-6 py-2.5 bg-brand text-white text-sm font-semibold rounded-lg hover:bg-brand-dark transition-colors">
                立即應徵
              </button>
            </div>
          </template>
        </UCard>
      </template>
    </UModal>
  </div>
</template>

<script setup lang="ts">
useHead({ title: '尋找客戶 - Mmatching' })

const searchQuery = ref('')
const sortBy = ref('latest')
const showModal = ref(false)
const selectedJob = ref<any>(null)

const filters = ref({
  types: [] as string[],
  budget: 'all',
  timeline: 'all',
  workMode: 'all'
})

const projectTypes = [
  { value: 'original', label: '原創音樂製作', count: 234 },
  { value: 'mixing', label: '混音 / 母帶', count: 178 },
  { value: 'jingle', label: '廣告配樂', count: 145 },
  { value: 'game', label: '遊戲 / 影片配樂', count: 203 },
  { value: 'live', label: '現場音樂', count: 89 },
  { value: 'arrangement', label: '編曲 / 配器', count: 167 },
  { value: 'vocal', label: '人聲演唱', count: 134 },
  { value: 'teaching', label: '音樂教學', count: 76 }
]

const budgetRanges = [
  { value: 'all', label: '全部預算' },
  { value: 'under-5k', label: '5,000 以下' },
  { value: '5k-20k', label: '5,000 – 20,000' },
  { value: '20k-50k', label: '20,000 – 50,000' },
  { value: 'over-50k', label: '50,000 以上' }
]

const timelines = [
  { value: 'all', label: '不限' },
  { value: 'urgent', label: '7 天內' },
  { value: 'short', label: '2 週內' },
  { value: 'medium', label: '1 個月內' },
  { value: 'long', label: '1 個月以上' }
]

const workModes = [
  { value: 'all', label: '不限' },
  { value: 'remote', label: '遠端合作' },
  { value: 'onsite', label: '現場配合' },
  { value: 'hybrid', label: '混合模式' }
]

const clearFilters = () => {
  filters.value = { types: [], budget: 'all', timeline: 'all', workMode: 'all' }
  searchQuery.value = ''
}

const showJobDetail = (job: any) => {
  selectedJob.value = job
  showModal.value = true
}

const allJobs = [
  {
    id: 1,
    title: '廣告品牌影片原創配樂',
    description: '我們是一間新創品牌，正在製作 60 秒品牌形象影片，需要製作原創配樂。風格偏向溫暖、正向、有故事感，希望能傳遞品牌的核心精神。',
    skills: ['原創音樂', '配樂', '管絃樂', 'Orchestration'],
    budget: 'NT$ 30,000',
    duration: '2 週',
    deadline: '12/15',
    location: '台北（遠端）',
    urgent: true,
    applicants: 8,
    client: { name: 'Bloom Agency', type: '廣告公司', avatar: 'https://i.pravatar.cc/100?u=c1' }
  },
  {
    id: 2,
    title: '獨立遊戲 RPG 配樂（15 首）',
    description: '正在開發一款奇幻 RPG 獨立遊戲，需要製作背景音樂、戰鬥音樂、城鎮主題等共 15 首原創配樂，風格參考 FF 系列。',
    skills: ['遊戲配樂', 'Orchestral', 'Chiptune', 'MIDI'],
    budget: 'NT$ 80,000',
    duration: '2 個月',
    deadline: '01/31',
    location: '遠端',
    urgent: false,
    applicants: 23,
    client: { name: 'PixelForge Studio', type: '遊戲公司', avatar: 'https://i.pravatar.cc/100?u=c2' }
  },
  {
    id: 3,
    title: '人聲錄製 EP（6 首）',
    description: '個人創作歌手，計劃發行首張 EP，已完成編曲，需要專業錄音室錄製人聲並進行人聲混音與修音。',
    skills: ['人聲錄音', '人聲混音', 'Tuning', 'Pro Tools'],
    budget: 'NT$ 25,000',
    duration: '3 週',
    deadline: '12/20',
    location: '台北 / 新北',
    urgent: false,
    applicants: 12,
    client: { name: 'Cindy L.', type: '獨立音樂人', avatar: 'https://i.pravatar.cc/100?u=c3' }
  },
  {
    id: 4,
    title: 'Podcast 片頭片尾音樂 + 音效',
    description: '正在製作財經類 Podcast 節目，需要設計專屬的片頭片尾音樂（各約 30 秒）以及幾款音效素材，風格專業且有質感。',
    skills: ['音樂製作', '音效設計', 'Jingle', '音效'],
    budget: 'NT$ 8,000',
    duration: '1 週',
    deadline: '12/10',
    location: '遠端',
    urgent: true,
    applicants: 31,
    client: { name: 'MoneyWise Media', type: '媒體公司', avatar: 'https://i.pravatar.cc/100?u=c4' }
  },
  {
    id: 5,
    title: '婚禮現場樂隊（鋼琴 + 小提琴）',
    description: '計劃在台北舉辦婚禮，希望邀請小型樂隊於儀式及晚宴期間演奏，包含古典、流行及 Jazz 曲目，時長約 3 小時。',
    skills: ['Piano', 'Violin', '婚禮演奏', 'Jazz', '古典'],
    budget: 'NT$ 18,000',
    duration: '1 天',
    deadline: '03/15',
    location: '台北',
    urgent: false,
    applicants: 6,
    client: { name: 'Jason & Amy', type: '私人客戶', avatar: 'https://i.pravatar.cc/100?u=c5' }
  },
  {
    id: 6,
    title: '企業年會節目音樂統籌',
    description: '科技公司年度大會，需要音樂統籌服務，包含背景音樂選曲、頒獎典禮配樂、以及現場音響協調。',
    skills: ['現場音響', '音樂統籌', '活動策劃', 'PA'],
    budget: 'NT$ 45,000',
    duration: '1 個月規劃 + 1 天活動',
    deadline: '01/20',
    location: '台北 / 新竹',
    urgent: false,
    applicants: 9,
    client: { name: 'TechCore Inc.', type: '科技公司', avatar: 'https://i.pravatar.cc/100?u=c6' }
  }
]

const filteredJobs = computed(() => {
  let result = [...allJobs]
  if (searchQuery.value) {
    const q = searchQuery.value.toLowerCase()
    result = result.filter(j =>
      j.title.toLowerCase().includes(q) ||
      j.description.toLowerCase().includes(q) ||
      j.skills.some(s => s.toLowerCase().includes(q))
    )
  }
  return result
})
</script>

<style scoped>
.text-brand { color: var(--color-brand); }
.bg-brand { background-color: var(--color-brand); }
.bg-brand-dark { background-color: var(--color-brand-dark); }
.hover\:bg-brand-dark:hover { background-color: var(--color-brand-dark); }
.bg-brand\/20 { background-color: rgba(61, 90, 110, 0.2); }
.bg-brand\/10 { background-color: rgba(61, 90, 110, 0.1); }
.text-brand-dark { color: var(--color-brand-dark); }
.hover\:border-brand:hover { border-color: var(--color-brand); }
.hover\:text-brand:hover { color: var(--color-brand); }
.border-brand { border-color: var(--color-brand); }
</style>
