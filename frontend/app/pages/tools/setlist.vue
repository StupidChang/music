<template>
  <div class="min-h-screen bg-almond animate-fade-in">
    <div class="bg-white border-b border-stone-300 pt-20 pb-6 px-6">
      <div class="max-w-3xl mx-auto flex items-center gap-4">
        <NuxtLink to="/tools" class="p-2 rounded-lg hover:bg-stone-100 transition text-stone-500">
          <UIcon name="i-lucide-arrow-left" class="w-5 h-5" />
        </NuxtLink>
        <div class="w-10 h-10 rounded-xl bg-leather flex items-center justify-center">
          <UIcon name="i-lucide-list-ordered" class="w-5 h-5 text-white" />
        </div>
        <div>
          <h1 class="text-xl font-bold text-charcoal">演出歌單</h1>
          <p class="text-xs text-stone-400">管理曲目順序、調性與 BPM，計算總時長</p>
        </div>
      </div>
    </div>

    <div class="max-w-3xl mx-auto px-6 py-8 space-y-5">

      <!-- Stats Bar -->
      <div class="grid grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-stone-300 shadow-sm p-4 text-center">
          <div class="text-2xl font-bold text-charcoal">{{ songs.length }}</div>
          <div class="text-xs text-stone-400 mt-0.5">首歌曲</div>
        </div>
        <div class="bg-white rounded-xl border border-stone-300 shadow-sm p-4 text-center">
          <div class="text-2xl font-bold text-charcoal">{{ totalDuration }}</div>
          <div class="text-xs text-stone-400 mt-0.5">總時長</div>
        </div>
        <div class="bg-white rounded-xl border border-stone-300 shadow-sm p-4 text-center">
          <div class="text-2xl font-bold text-charcoal">{{ avgBpm || '—' }}</div>
          <div class="text-xs text-stone-400 mt-0.5">平均 BPM</div>
        </div>
      </div>

      <!-- Add Song Form -->
      <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-6">
        <h3 class="text-sm font-bold text-charcoal mb-4">新增歌曲</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-3">
          <div class="md:col-span-2">
            <label class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-1 block">歌曲名稱 *</label>
            <input v-model="form.title" placeholder="歌名..." type="text"
              class="w-full px-3 py-2 border border-stone-300 rounded-lg text-sm outline-none focus:border-brand transition"
              style="color:var(--color-charcoal);"
              @keydown.enter="addSong"
            >
          </div>
          <div>
            <label class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-1 block">調性</label>
            <select v-model="form.key"
              class="w-full px-3 py-2 border border-stone-300 rounded-lg text-sm outline-none focus:border-brand transition"
              style="color:var(--color-charcoal);"
            >
              <option v-for="k in ALL_KEYS" :key="k" :value="k">{{ k }}</option>
            </select>
          </div>
          <div>
            <label class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-1 block">BPM</label>
            <input v-model.number="form.bpm" type="number" min="40" max="240" placeholder="120"
              class="w-full px-3 py-2 border border-stone-300 rounded-lg text-sm outline-none focus:border-brand transition"
              style="color:var(--color-charcoal);"
            >
          </div>
        </div>
        <div class="grid grid-cols-2 gap-3 mb-4">
          <div>
            <label class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-1 block">時長（分:秒）</label>
            <div class="flex gap-2 items-center">
              <input v-model.number="form.minutes" type="number" min="0" max="30" placeholder="3"
                class="w-full px-3 py-2 border border-stone-300 rounded-lg text-sm outline-none focus:border-brand transition"
                style="color:var(--color-charcoal);"
              >
              <span class="text-stone-400 font-bold">:</span>
              <input v-model.number="form.seconds" type="number" min="0" max="59" placeholder="30"
                class="w-full px-3 py-2 border border-stone-300 rounded-lg text-sm outline-none focus:border-brand transition"
                style="color:var(--color-charcoal);"
              >
            </div>
          </div>
          <div>
            <label class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-1 block">備註</label>
            <input v-model="form.notes" type="text" placeholder="Capo 2、intro repeat..."
              class="w-full px-3 py-2 border border-stone-300 rounded-lg text-sm outline-none focus:border-brand transition"
              style="color:var(--color-charcoal);"
            >
          </div>
        </div>
        <button @click="addSong"
          :disabled="!form.title.trim()"
          class="px-5 py-2.5 bg-brand text-white text-sm font-bold rounded-xl hover:bg-brand-dark transition disabled:opacity-40 flex items-center gap-2"
        >
          <UIcon name="i-lucide-plus" class="w-4 h-4" />
          加入歌單
        </button>
      </div>

      <!-- Song List -->
      <div class="bg-white rounded-2xl border border-stone-300 shadow-sm overflow-hidden">
        <div class="px-5 py-3 border-b border-stone-200 flex items-center justify-between">
          <h3 class="text-sm font-bold text-charcoal">歌單（{{ songs.length }} 首）</h3>
          <button v-if="songs.length" @click="clearAll"
            class="text-xs text-stone-400 hover:text-red-500 font-semibold transition"
          >清空</button>
        </div>

        <div v-if="!songs.length" class="py-12 text-center text-stone-400 text-sm">
          尚未加入任何歌曲
        </div>

        <div v-else>
          <div
            v-for="(song, i) in songs" :key="song.id"
            class="flex items-center gap-3 px-5 py-3.5 border-b border-stone-200 last:border-b-0 hover:bg-stone-100 transition group"
          >
            <!-- Order -->
            <div class="w-6 text-center text-xs font-bold text-stone-400 flex-shrink-0">{{ i + 1 }}</div>

            <!-- Up/Down -->
            <div class="flex flex-col gap-0.5 flex-shrink-0">
              <button @click="moveUp(i)" :disabled="i === 0"
                class="w-5 h-5 flex items-center justify-center text-stone-300 hover:text-brand disabled:opacity-20 transition"
              ><UIcon name="i-lucide-chevron-up" class="w-3.5 h-3.5" /></button>
              <button @click="moveDown(i)" :disabled="i === songs.length - 1"
                class="w-5 h-5 flex items-center justify-center text-stone-300 hover:text-brand disabled:opacity-20 transition"
              ><UIcon name="i-lucide-chevron-down" class="w-3.5 h-3.5" /></button>
            </div>

            <!-- Info -->
            <div class="flex-1 min-w-0">
              <div class="font-semibold text-sm text-charcoal truncate">{{ song.title }}</div>
              <div class="flex flex-wrap items-center gap-2 mt-0.5">
                <span v-if="song.key" class="text-[10px] font-bold bg-brand/10 text-brand px-1.5 py-0.5 rounded">{{ song.key }}</span>
                <span v-if="song.bpm" class="text-[10px] text-stone-400">{{ song.bpm }} BPM</span>
                <span v-if="song.notes" class="text-[10px] text-stone-400 truncate max-w-[150px]">{{ song.notes }}</span>
              </div>
            </div>

            <!-- Duration -->
            <div v-if="song.durationSecs" class="text-xs font-mono text-stone-500 flex-shrink-0">
              {{ formatDuration(song.durationSecs) }}
            </div>

            <!-- Remove -->
            <button @click="removeSong(i)"
              class="opacity-0 group-hover:opacity-100 p-1.5 text-stone-300 hover:text-red-500 transition rounded-lg hover:bg-red-50"
            >
              <UIcon name="i-lucide-trash-2" class="w-3.5 h-3.5" />
            </button>
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup lang="ts">
useHead({ title: '演出歌單 - 音樂小工具 - Mmatching' })

const ALL_KEYS = ['C','C#/Db','D','D#/Eb','E','F','F#/Gb','G','G#/Ab','A','A#/Bb','B',
  'Am','Bm','Cm','Dm','Em','Fm','Gm']

interface Song {
  id: number; title: string; key: string; bpm: number | null
  durationSecs: number; notes: string
}

const songs = ref<Song[]>([])
const form = ref({ title: '', key: 'C', bpm: 120 as number | null, minutes: 3, seconds: 30, notes: '' })
let nextId = 1

const totalDuration = computed(() => {
  const total = songs.value.reduce((sum, s) => sum + (s.durationSecs || 0), 0)
  if (!total) return '0:00'
  const m = Math.floor(total / 60)
  const s = total % 60
  return `${m}:${String(s).padStart(2, '0')}`
})

const avgBpm = computed(() => {
  const bpms = songs.value.filter(s => s.bpm).map(s => s.bpm!)
  if (!bpms.length) return null
  return Math.round(bpms.reduce((a, b) => a + b, 0) / bpms.length)
})

function formatDuration(secs: number) {
  const m = Math.floor(secs / 60)
  const s = secs % 60
  return `${m}:${String(s).padStart(2, '0')}`
}

function addSong() {
  if (!form.value.title.trim()) return
  const durationSecs = (form.value.minutes || 0) * 60 + (form.value.seconds || 0)
  songs.value.push({
    id: nextId++,
    title: form.value.title.trim(),
    key: form.value.key,
    bpm: form.value.bpm,
    durationSecs,
    notes: form.value.notes,
  })
  form.value = { title: '', key: 'C', bpm: 120, minutes: 3, seconds: 30, notes: '' }
  save()
}

function removeSong(i: number) { songs.value.splice(i, 1); save() }
function clearAll() { songs.value = []; save() }
function moveUp(i: number) {
  if (i === 0) return
  ;[songs.value[i - 1], songs.value[i]] = [songs.value[i], songs.value[i - 1]]; save()
}
function moveDown(i: number) {
  if (i >= songs.value.length - 1) return
  ;[songs.value[i], songs.value[i + 1]] = [songs.value[i + 1], songs.value[i]]; save()
}

function save() {
  if (typeof window !== 'undefined')
    localStorage.setItem('mmatching_setlist', JSON.stringify(songs.value))
}

onMounted(() => {
  const saved = localStorage.getItem('mmatching_setlist')
  if (saved) {
    try {
      songs.value = JSON.parse(saved)
      nextId = Math.max(...songs.value.map(s => s.id), 0) + 1
    } catch {}
  }
})
</script>

<style scoped>
.text-charcoal { color: var(--color-charcoal); }
.bg-brand { background-color: var(--color-brand); }
.bg-brand-dark { background-color: var(--color-brand-dark); }
.hover\:bg-brand-dark:hover { background-color: var(--color-brand-dark); }
.bg-brand\/10 { background-color: rgba(61,90,110,0.1); }
.text-brand { color: var(--color-brand); }
.hover\:text-brand:hover { color: var(--color-brand); }
.border-brand { border-color: var(--color-brand); }
.focus\:border-brand:focus { border-color: var(--color-brand); }
.bg-leather { background-color: var(--color-leather); }
</style>
