<template>
  <div class="min-h-screen bg-almond pb-20 animate-fade-in">

    <!-- Loading -->
    <div v-if="loading" class="flex items-center justify-center min-h-screen">
      <div class="text-stone-400 text-sm">載入中...</div>
    </div>

    <!-- Not Found -->
    <div v-else-if="notFound" class="flex flex-col items-center justify-center min-h-screen gap-4">
      <UIcon name="i-lucide-user-x" class="w-12 h-12 text-stone-300" />
      <p class="text-stone-500 font-semibold">找不到此使用者</p>
      <NuxtLink to="/" class="text-brand text-sm hover:underline">返回首頁</NuxtLink>
    </div>

    <template v-else>
      <!-- Profile Banner & Header -->
      <div class="relative">
        <!-- Banner -->
        <div class="h-56 md:h-72 w-full overflow-hidden bg-charcoal relative group">
          <img
            :src="profile.banner || 'https://images.unsplash.com/photo-1614149162883-504ce4d13909?q=80&w=2000&auto=format&fit=crop'"
            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
            alt="Profile Banner"
          >
          <div class="absolute inset-0 bg-gradient-to-b from-black/20 to-black/40"></div>
          <button
            v-if="isOwner"
            class="absolute top-4 right-4 bg-black/50 text-white px-3 py-1.5 rounded-lg backdrop-blur-sm opacity-0 group-hover:opacity-100 transition-all hover:bg-black/70 text-xs font-semibold flex items-center gap-1.5"
            @click="triggerBannerUpload"
          >
            <UIcon name="i-lucide-image" class="w-3.5 h-3.5" />
            更換橫幅
          </button>
        </div>

        <!-- Profile Info -->
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative">
          <div class="flex flex-col md:flex-row gap-5 md:gap-8 -mt-16 md:-mt-20 mb-8">

            <!-- Avatar + Stats -->
            <div class="flex flex-col items-center md:items-start gap-4 shrink-0">
              <div class="relative group">
                <div class="w-28 h-28 md:w-36 md:h-36 rounded-full border-4 border-white bg-charcoal overflow-hidden shadow-xl relative z-10">
                  <img :src="profile.avatar" :alt="profile.name" class="w-full h-full object-cover">
                  <div
                    v-if="isOwner"
                    class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all cursor-pointer"
                    @click="triggerAvatarUpload"
                  >
                    <UIcon name="i-lucide-camera" class="text-2xl text-white" />
                  </div>
                </div>
                <div
                  class="absolute bottom-1 right-1 w-4 h-4 rounded-full border-2 border-white z-20"
                  :class="profile.available ? 'bg-sage' : 'bg-stone-400'"
                ></div>
              </div>

              <!-- Stats -->
              <div class="flex justify-center md:justify-start gap-6">
                <div class="text-center">
                  <div class="text-lg font-bold text-charcoal">{{ profile.stats.tracks }}</div>
                  <div class="text-[10px] text-stone-400 uppercase tracking-wider mt-0.5">作品</div>
                </div>
                <div class="text-center">
                  <div class="text-lg font-bold text-charcoal">{{ profile.stats.followers }}</div>
                  <div class="text-[10px] text-stone-400 uppercase tracking-wider mt-0.5">追蹤者</div>
                </div>
                <div class="text-center">
                  <div class="text-lg font-bold text-charcoal">{{ profile.stats.following }}</div>
                  <div class="text-[10px] text-stone-400 uppercase tracking-wider mt-0.5">追蹤中</div>
                </div>
              </div>
            </div>

            <!-- Info & Actions -->
            <div class="flex-1 pt-4 md:pt-20 text-center md:text-left">
              <div class="flex flex-col md:flex-row justify-between items-start gap-4 mb-4">
                <div>
                  <div class="flex flex-col md:flex-row items-center md:items-baseline gap-2 mb-2">
                    <h1 class="text-2xl md:text-3xl font-bold text-charcoal tracking-tight">{{ profile.name }}</h1>
                    <span class="text-sm text-brand font-medium">@{{ profile.username }}</span>
                  </div>
                  <div class="flex flex-wrap gap-2 justify-center md:justify-start mb-2">
                    <span
                      v-for="role in profile.roles"
                      :key="role"
                      class="text-xs font-bold px-2.5 py-1 bg-brand/10 text-brand rounded-full"
                    >{{ role }}</span>
                    <span
                      class="text-xs font-bold px-2.5 py-1 rounded-full flex items-center gap-1"
                      :class="profile.available ? 'bg-sage text-white' : 'bg-stone-200 text-stone-600'"
                    >
                      <span class="w-1.5 h-1.5 rounded-full inline-block" :class="profile.available ? 'bg-white' : 'bg-stone-400'"></span>
                      {{ profile.available ? '接案中' : '暫停接案' }}
                    </span>
                  </div>
                  <div class="flex items-center gap-1.5 justify-center md:justify-start text-xs text-stone-400">
                    <UIcon name="i-lucide-map-pin" class="w-3.5 h-3.5" />
                    {{ profile.location || '未填寫地區' }}
                  </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-2 justify-center md:justify-start w-full md:w-auto">
                  <UButton
                    v-if="isOwner"
                    variant="solid"
                    color="black"
                    class="px-5 rounded-lg"
                    @click="toggleEdit"
                  >
                    {{ isEditing ? '儲存設定' : '編輯檔案' }}
                  </UButton>
                  <template v-if="!isOwner">
                    <button class="px-5 py-2 bg-brand text-white text-sm font-semibold rounded-lg hover:bg-brand-dark transition">追蹤</button>
                    <button class="px-5 py-2 border border-stone-300 text-stone-600 text-sm font-semibold rounded-lg hover:bg-stone-50 transition">聯繫</button>
                  </template>
                </div>
              </div>

              <!-- View / Edit Mode -->
              <Transition name="fade" mode="out-in">
                <div v-if="!isEditing" key="view" class="space-y-3">
                  <p class="text-stone-600 text-sm leading-relaxed max-w-2xl mx-auto md:mx-0 whitespace-pre-line">
                    {{ profile.bio || '尚未填寫自我介紹' }}
                  </p>
                  <div class="flex flex-wrap gap-2 justify-center md:justify-start">
                    <span
                      v-for="tag in profile.tags"
                      :key="tag"
                      class="text-xs px-2.5 py-1 bg-stone-100 text-stone-600 rounded-full font-medium"
                    >#{{ tag }}</span>
                  </div>
                </div>

                <div v-else key="edit" class="bg-white p-6 rounded-xl border border-stone-300 shadow-sm text-left max-w-2xl">
                  <div class="grid gap-5">
                    <div class="grid md:grid-cols-2 gap-5">
                      <UFormField label="顯示名稱" name="name">
                        <UInput v-model="profile.name" size="lg" />
                      </UFormField>
                      <UFormField label="使用者名稱 (@)" name="username">
                        <UInput v-model="profile.username" size="lg" icon="i-lucide-at-sign" />
                      </UFormField>
                    </div>
                    <UFormField label="自我介紹" name="bio">
                      <UTextarea v-model="profile.bio" :rows="3" placeholder="介紹你的音樂背景與專長..." class="resize-none" />
                    </UFormField>
                    <div class="grid md:grid-cols-2 gap-5">
                      <UFormField label="地區" name="location">
                        <UInput v-model="profile.location" icon="i-lucide-map-pin" />
                      </UFormField>
                      <UFormField label="接案狀態" name="available">
                        <div class="flex items-center gap-3 mt-1">
                          <UToggle v-model="profile.available" />
                          <span class="text-sm" :class="profile.available ? 'text-sage font-medium' : 'text-stone-400'">
                            {{ profile.available ? '接案中' : '暫停接案' }}
                          </span>
                        </div>
                      </UFormField>
                    </div>
                    <UFormField label="專業標籤" name="tags">
                      <UInput
                        :model-value="(profile.tags || []).join(', ')"
                        @update:model-value="updateTags"
                        placeholder="例如: 製作人, 混音師, Beatmaker"
                        icon="i-lucide-hash"
                      />
                      <template #hint><span class="text-xs text-stone-400">用逗號分隔</span></template>
                    </UFormField>
                    <div v-if="saveError" class="text-xs text-red-500">{{ saveError }}</div>
                  </div>
                </div>
              </Transition>
            </div>
          </div>
        </div>
      </div>

      <!-- Tabs -->
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex gap-0 border-b border-stone-300 mb-8">
          <button
            v-for="tab in tabs"
            :key="tab.id"
            @click="activeTab = tab.id"
            class="px-5 py-3 text-sm font-semibold transition-all border-b-2 -mb-px"
            :class="activeTab === tab.id ? 'text-brand border-brand' : 'text-stone-400 border-transparent hover:text-stone-600'"
          >{{ tab.label }}</button>
          <div class="flex-1 flex justify-end items-center pb-1">
            <button
              v-if="isOwner && activeTab === 'tracks'"
              class="flex items-center gap-1.5 px-4 py-1.5 text-xs font-semibold text-brand border border-brand/30 rounded-lg hover:bg-brand/5 transition"
              @click="showUploadModal = true"
            >
              <UIcon name="i-lucide-plus" class="w-3.5 h-3.5" />新增作品
            </button>
          </div>
        </div>

        <Transition name="fade" mode="out-in">

          <!-- Tracks Tab -->
          <div v-if="activeTab === 'tracks'" key="tracks" class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
            <div
              v-if="isOwner"
              class="border-2 border-dashed border-stone-300 rounded-xl p-6 hover:border-brand hover:bg-brand/5 transition-all cursor-pointer flex flex-col items-center justify-center min-h-[240px] group"
              @click="showUploadModal = true"
            >
              <div class="w-14 h-14 rounded-full bg-brand/10 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                <UIcon name="i-lucide-upload" class="text-2xl text-brand" />
              </div>
              <h3 class="text-charcoal font-bold text-sm mb-1">上傳新作品</h3>
              <p class="text-stone-400 text-xs">支援 MP3, WAV, FLAC</p>
            </div>

            <div v-if="tracks.length === 0 && !isOwner" class="col-span-full text-center py-16 text-stone-400 text-sm">
              此使用者尚未上傳任何作品
            </div>

            <div
              v-for="track in tracks"
              :key="track.id"
              class="bg-white rounded-xl border border-stone-300 overflow-hidden hover:shadow-lg transition-all hover:-translate-y-1 group"
            >
              <div class="aspect-video bg-charcoal relative overflow-hidden">
                <img v-if="track.cover_url" :src="track.cover_url" :alt="track.title" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity">
                <div v-else class="w-full h-full bg-gradient-to-br from-charcoal to-leather/80 flex items-center justify-center">
                  <UIcon name="i-lucide-music" class="text-5xl text-almond/30" />
                </div>
                <button class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all backdrop-blur-[2px]">
                  <div class="w-11 h-11 rounded-full bg-white text-charcoal flex items-center justify-center pl-0.5 hover:scale-110 transition-transform shadow-lg">
                    <UIcon name="i-lucide-play" class="text-lg" />
                  </div>
                </button>
              </div>
              <div class="p-4">
                <div class="flex justify-between items-start mb-1.5">
                  <h3 class="text-sm font-bold text-charcoal line-clamp-1 flex-1">{{ track.title }}</h3>
                  <UDropdown
                    v-if="isOwner"
                    :items="[[{ label: '刪除', icon: 'i-lucide-trash', click: () => deleteTrack(track.id) }]]"
                  >
                    <UButton color="gray" variant="ghost" icon="i-lucide-more-vertical" size="xs" />
                  </UDropdown>
                </div>
                <p class="text-xs text-stone-400 mb-3 line-clamp-2 h-8">{{ track.description }}</p>
                <div class="flex items-center justify-between text-xs text-stone-400 pt-3 border-t border-stone-200">
                  <div class="flex items-center gap-3">
                    <span class="flex items-center gap-1"><UIcon name="i-lucide-play-circle" class="w-3.5 h-3.5" /> {{ track.plays ?? 0 }}</span>
                    <span class="flex items-center gap-1"><UIcon name="i-lucide-heart" class="w-3.5 h-3.5" /> {{ track.likes ?? 0 }}</span>
                  </div>
                  <span>{{ formatDate(track.created_at) }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- About Tab -->
          <div v-else-if="activeTab === 'about'" key="about" class="max-w-3xl space-y-5">
            <div class="bg-white p-6 rounded-xl border border-stone-300 shadow-sm">
              <h3 class="text-base font-bold text-charcoal mb-4 flex items-center gap-2">
                <UIcon name="i-lucide-user" class="w-4 h-4 text-brand" />關於我
              </h3>
              <p class="text-sm text-stone-600 leading-relaxed whitespace-pre-line">{{ profile.bio || '尚未填寫自我介紹' }}</p>
            </div>

            <div v-if="profile.gear && profile.gear.length" class="bg-white p-6 rounded-xl border border-stone-300 shadow-sm">
              <div class="flex justify-between items-center mb-4">
                <h3 class="text-base font-bold text-charcoal flex items-center gap-2">
                  <UIcon name="i-lucide-cpu" class="w-4 h-4 text-brand" />使用器材
                </h3>
                <button v-if="isOwner" class="text-xs text-brand hover:underline" @click="showGearEditor = !showGearEditor">
                  {{ showGearEditor ? '完成' : '編輯' }}
                </button>
              </div>
              <div v-if="showGearEditor && isOwner" class="mb-4 flex gap-2">
                <input
                  v-model="newGearItem"
                  type="text"
                  placeholder="輸入器材名稱"
                  class="flex-1 px-3 py-2 text-sm rounded-lg border border-stone-200"
                  @keydown.enter="addGear"
                >
                <button @click="addGear" class="px-4 py-2 bg-brand text-white text-xs font-semibold rounded-lg hover:bg-brand-dark transition">新增</button>
              </div>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div
                  v-for="(gear, idx) in profile.gear"
                  :key="idx"
                  class="flex items-center gap-3 p-3 bg-stone-100 rounded-lg group"
                >
                  <UIcon :name="gear.icon || 'i-lucide-music'" class="w-4 h-4 text-brand flex-shrink-0" />
                  <span class="text-sm text-stone-600 flex-1">{{ gear.name }}</span>
                  <button
                    v-if="showGearEditor && isOwner"
                    class="opacity-0 group-hover:opacity-100 text-red-400 hover:text-red-600 transition"
                    @click="removeGear(idx)"
                  >
                    <UIcon name="i-lucide-x" class="w-3.5 h-3.5" />
                  </button>
                </div>
              </div>
            </div>

            <div v-if="profile.socials && profile.socials.length" class="bg-white p-6 rounded-xl border border-stone-300 shadow-sm">
              <h3 class="text-base font-bold text-charcoal mb-4 flex items-center gap-2">
                <UIcon name="i-lucide-link" class="w-4 h-4 text-brand" />社群連結
              </h3>
              <div class="grid sm:grid-cols-2 gap-3">
                <a
                  v-for="social in profile.socials"
                  :key="social.platform"
                  :href="social.url"
                  target="_blank"
                  class="flex items-center gap-3 p-3 rounded-lg border border-stone-200 hover:border-brand hover:bg-brand/5 transition group"
                >
                  <UIcon :name="social.icon || 'i-lucide-link'" class="w-4 h-4 text-stone-400 group-hover:text-brand transition" />
                  <div>
                    <div class="text-xs font-bold text-charcoal">{{ social.platform }}</div>
                    <div class="text-xs text-stone-400">{{ social.handle }}</div>
                  </div>
                </a>
              </div>
            </div>

            <div v-if="!profile.bio && !profile.gear?.length && !profile.socials?.length" class="text-center py-16 text-stone-400 text-sm">
              此使用者尚未填寫個人資料
            </div>
          </div>

        </Transition>
      </div>
    </template>

    <!-- Hidden Inputs -->
    <input type="file" ref="bannerInput" class="hidden" accept="image/*" @change="handleBannerChange">
    <input type="file" ref="avatarInput" class="hidden" accept="image/*" @change="handleAvatarChange">

    <!-- Upload Track Modal -->
    <UModal v-model:open="showUploadModal">
      <template #content>
        <UCard>
          <template #header>
            <div class="flex items-center justify-between">
              <h3 class="text-base font-bold text-charcoal">上傳音樂作品</h3>
              <UButton color="gray" variant="ghost" icon="i-lucide-x" class="-my-1" @click="showUploadModal = false" />
            </div>
          </template>
          <div class="space-y-4">
            <UFormField label="作品名稱" required>
              <UInput v-model="newTrack.title" placeholder="例如: Midnight Tokyo" />
            </UFormField>
            <UFormField label="作品描述">
              <UTextarea v-model="newTrack.description" :rows="3" placeholder="描述這首作品的靈感、風格..." />
            </UFormField>
            <div class="flex gap-4">
              <div class="w-1/3 aspect-square bg-stone-50 rounded-lg flex items-center justify-center cursor-pointer border-2 border-dashed border-stone-300 hover:border-brand hover:bg-brand/5 transition-colors">
                <div class="text-center">
                  <UIcon name="i-lucide-image" class="text-2xl text-stone-400 mb-1" />
                  <span class="text-xs text-stone-400 block">封面圖片</span>
                </div>
              </div>
              <div class="flex-1 border-2 border-dashed border-stone-300 rounded-lg p-4 flex flex-col items-center justify-center bg-stone-50 hover:bg-brand/5 hover:border-brand transition-colors cursor-pointer">
                <UIcon name="i-lucide-music" class="text-3xl text-brand mb-2" />
                <p class="text-sm text-stone-600 font-semibold">選擇音訊檔案</p>
                <p class="text-xs text-stone-400 mt-1">MP3, WAV, FLAC（最大 50MB）</p>
              </div>
            </div>
          </div>
          <template #footer>
            <div class="flex justify-end gap-3">
              <UButton color="gray" variant="ghost" @click="showUploadModal = false">取消</UButton>
              <button class="px-6 py-2 bg-brand text-white text-sm font-semibold rounded-lg hover:bg-brand-dark transition" @click="submitTrack">確認上傳</button>
            </div>
          </template>
        </UCard>
      </template>
    </UModal>

    <!-- Avatar Modal -->
    <UModal v-model:open="showAvatarModal">
      <template #content>
        <UCard>
          <template #header>
            <div class="flex items-center justify-between">
              <h3 class="text-base font-bold text-charcoal">調整頭像</h3>
              <UButton color="gray" variant="ghost" icon="i-lucide-x" class="-my-1" @click="showAvatarModal = false" />
            </div>
          </template>
          <div class="p-4 flex flex-col items-center">
            <div class="w-56 h-56 rounded-full overflow-hidden border-4 border-brand shadow-inner relative mb-6">
              <img :src="tempAvatar" class="w-full h-full object-cover" :style="{ transform: `scale(${zoomLevel})` }">
            </div>
            <div class="w-full max-w-xs space-y-2">
              <label class="text-xs text-stone-400 font-bold uppercase">縮放</label>
              <URange v-model="zoomLevel" :min="1" :max="2" :step="0.1" />
            </div>
          </div>
          <template #footer>
            <div class="flex justify-end gap-3">
              <UButton color="gray" variant="ghost" @click="showAvatarModal = false">取消</UButton>
              <button class="px-6 py-2 bg-brand text-white text-sm font-semibold rounded-lg hover:bg-brand-dark transition" @click="confirmAvatar">套用</button>
            </div>
          </template>
        </UCard>
      </template>
    </UModal>
  </div>
</template>

<script setup lang="ts">
const route = useRoute()
const { user } = useAuth()
const { apiFetch } = useApi()
const config = useRuntimeConfig()
const apiBase = config.public.apiBase as string

const username = route.params.username as string

useHead({ title: `@${username} - Mmatching` })

// ─── State ───────────────────────────────────────
const loading = ref(true)
const notFound = ref(false)
const isEditing = ref(false)
const activeTab = ref('tracks')
const showUploadModal = ref(false)
const showAvatarModal = ref(false)
const showGearEditor = ref(false)
const saveError = ref('')
const newGearItem = ref('')
const bannerInput = ref<HTMLInputElement | null>(null)
const avatarInput = ref<HTMLInputElement | null>(null)
const tempAvatar = ref('')
const zoomLevel = ref(1)

const defaultAvatar = 'https://images.unsplash.com/photo-1570295999919-56ceb5ecca61?q=80&w=500&auto=format&fit=crop'

const profile = ref({
  id: 0,
  name: '',
  username: '',
  avatar: defaultAvatar,
  banner: '',
  bio: '',
  roles: [] as string[],
  tags: [] as string[],
  location: '',
  available: false,
  gear: [] as { name: string; icon?: string }[],
  socials: [] as { platform: string; handle: string; url: string; icon?: string }[],
  stats: { tracks: 0, followers: 0, following: 0 },
})

const tracks = ref<any[]>([])
const newTrack = ref({ title: '', description: '' })

const tabs = [
  { id: 'tracks', label: '作品展示' },
  { id: 'about', label: '關於我' },
]

// ─── Computed ────────────────────────────────────
const isOwner = computed(() =>
  user.value.isLoggedIn && user.value.username === username
)

// ─── Load Data ───────────────────────────────────
const loadProfile = async () => {
  loading.value = true
  notFound.value = false
  try {
    const res = await $fetch<{ success: boolean; data: any }>(`${apiBase}/users/by/${username}`)
    if (!res.success || !res.data) { notFound.value = true; return }
    const u = res.data
    profile.value = {
      id: u.id,
      name: u.name,
      username: u.username,
      avatar: u.avatar || defaultAvatar,
      banner: u.banner || '',
      bio: u.bio || '',
      roles: u.roles || [],
      tags: u.tags || [],
      location: u.location || '',
      available: !!u.available,
      gear: u.gear || [],
      socials: u.socials || [],
      stats: {
        tracks: u.track_count ?? 0,
        followers: u.follower_count ?? 0,
        following: u.following_count ?? 0,
      },
    }
    useHead({ title: `${u.name} (@${u.username}) - Mmatching` })

    // Load tracks
    const tRes = await $fetch<{ success: boolean; data: any[] }>(`${apiBase}/users/${u.id}/tracks`)
    tracks.value = tRes?.data ?? []
  } catch {
    notFound.value = true
  } finally {
    loading.value = false
  }
}

onMounted(loadProfile)

// ─── Edit & Save ─────────────────────────────────
const toggleEdit = async () => {
  if (isEditing.value) {
    saveError.value = ''
    try {
      await apiFetch(`/users/${profile.value.id}`, {
        method: 'PUT',
        body: {
          name: profile.value.name,
          bio: profile.value.bio,
          location: profile.value.location,
          available: profile.value.available,
          tags: profile.value.tags,
          roles: profile.value.roles,
          gear: profile.value.gear,
          socials: profile.value.socials,
        }
      })
    } catch (e: any) {
      saveError.value = e?.message ?? '儲存失敗'
      return
    }
  }
  isEditing.value = !isEditing.value
}

const updateTags = (value: string) => {
  profile.value.tags = value.split(',').map(t => t.trim()).filter(Boolean)
}

const addGear = () => {
  if (!newGearItem.value.trim()) return
  profile.value.gear.push({ name: newGearItem.value.trim(), icon: 'i-lucide-music' })
  newGearItem.value = ''
}

const removeGear = (idx: number) => { profile.value.gear.splice(idx, 1) }

// ─── Avatar / Banner ─────────────────────────────
const triggerAvatarUpload = () => avatarInput.value?.click()
const triggerBannerUpload = () => bannerInput.value?.click()

const handleAvatarChange = (event: Event) => {
  const file = (event.target as HTMLInputElement).files?.[0]
  if (!file) return
  const reader = new FileReader()
  reader.onload = (e) => {
    tempAvatar.value = e.target?.result as string
    zoomLevel.value = 1
    showAvatarModal.value = true
  }
  reader.readAsDataURL(file)
  if (avatarInput.value) avatarInput.value.value = ''
}

const confirmAvatar = () => {
  profile.value.avatar = tempAvatar.value
  showAvatarModal.value = false
}

const handleBannerChange = (event: Event) => {
  const file = (event.target as HTMLInputElement).files?.[0]
  if (!file) return
  const reader = new FileReader()
  reader.onload = (e) => { profile.value.banner = e.target?.result as string }
  reader.readAsDataURL(file)
}

// ─── Tracks ──────────────────────────────────────
const formatDate = (dateStr: string) => {
  if (!dateStr) return ''
  const d = new Date(dateStr)
  const now = new Date()
  const diff = Math.floor((now.getTime() - d.getTime()) / 1000)
  if (diff < 60) return '剛剛'
  if (diff < 3600) return `${Math.floor(diff / 60)} 分鐘前`
  if (diff < 86400) return `${Math.floor(diff / 3600)} 小時前`
  if (diff < 604800) return `${Math.floor(diff / 86400)} 天前`
  return d.toLocaleDateString('zh-TW')
}

const deleteTrack = async (id: number) => {
  try {
    await apiFetch(`/tracks/${id}`, { method: 'DELETE' })
    tracks.value = tracks.value.filter(t => t.id !== id)
    profile.value.stats.tracks = Math.max(0, profile.value.stats.tracks - 1)
  } catch {}
}

const submitTrack = () => {
  if (!newTrack.value.title) return
  // UI placeholder — real upload requires multipart form, to be wired separately
  tracks.value.unshift({
    id: Date.now(),
    title: newTrack.value.title,
    description: newTrack.value.description,
    cover_url: '',
    plays: 0,
    likes: 0,
    created_at: new Date().toISOString(),
  })
  profile.value.stats.tracks++
  showUploadModal.value = false
  newTrack.value = { title: '', description: '' }
}
</script>

<style scoped>
.text-brand { color: var(--color-brand); }
.bg-brand { background-color: var(--color-brand); }
.bg-brand-dark { background-color: var(--color-brand-dark); }
.hover\:bg-brand-dark:hover { background-color: var(--color-brand-dark); }
.bg-brand\/5 { background-color: rgba(61, 90, 110, 0.05); }
.bg-brand\/10 { background-color: rgba(61, 90, 110, 0.1); }
.hover\:bg-brand\/5:hover { background-color: rgba(61, 90, 110, 0.05); }
.hover\:border-brand:hover { border-color: var(--color-brand); }
.border-brand { border-color: var(--color-brand); }
.text-sage { color: var(--color-sage); }
.bg-sage { background-color: var(--color-sage); }
.hover\:text-brand:hover { color: var(--color-brand); }
</style>
