<template>
  <div class="min-h-screen bg-almond animate-fade-in">
    <div class="bg-white border-b border-stone-300 pt-20 pb-6 px-6">
      <div class="max-w-4xl mx-auto flex items-center gap-4">
        <NuxtLink to="/tools" class="p-2 rounded-lg hover:bg-stone-100 transition text-stone-500">
          <UIcon name="i-lucide-arrow-left" class="w-5 h-5" />
        </NuxtLink>
        <div class="w-10 h-10 rounded-xl bg-leather flex items-center justify-center">
          <UIcon name="i-lucide-layers" class="w-5 h-5 text-white" />
        </div>
        <div>
          <h1 class="text-xl font-bold text-charcoal">和弦進行播放器</h1>
          <p class="text-xs text-stone-400">排列和弦、即時合成播放，驗證你的編曲想法</p>
        </div>
      </div>
    </div>

    <div class="max-w-4xl mx-auto px-6 py-8 space-y-6">

      <!-- BPM + Controls -->
      <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-5 flex flex-wrap items-center gap-5">
        <div class="flex items-center gap-3">
          <label class="text-xs font-bold text-stone-500 uppercase tracking-wider">BPM</label>
          <button @click="bpm = Math.max(40, bpm - 1)" class="w-7 h-7 rounded border border-stone-300 text-stone-500 hover:border-stone-400 transition font-bold">−</button>
          <span class="text-xl font-bold text-charcoal w-12 text-center tabular-nums">{{ bpm }}</span>
          <button @click="bpm = Math.min(200, bpm + 1)" class="w-7 h-7 rounded border border-stone-300 text-stone-500 hover:border-stone-400 transition font-bold">+</button>
        </div>
        <div class="flex items-center gap-3">
          <label class="text-xs font-bold text-stone-500 uppercase tracking-wider">每格拍數</label>
          <div class="flex gap-1">
            <button v-for="n in [1,2,4]" :key="n" @click="beatsPerChord = n"
              class="px-3 py-1 text-xs font-bold rounded border transition"
              :class="beatsPerChord === n ? 'bg-brand text-white border-brand' : 'border-stone-300 text-stone-500 hover:border-brand'"
            >{{ n }}拍</button>
          </div>
        </div>
        <div class="flex items-center gap-2 ml-auto">
          <label class="flex items-center gap-2 text-xs font-semibold text-stone-500 cursor-pointer">
            <input type="checkbox" v-model="loopMode" class="rounded"> 循環
          </label>
          <button @click="clearAll" class="px-3 py-1.5 text-xs font-semibold text-stone-400 hover:text-red-500 border border-stone-300 rounded-lg transition">
            清空
          </button>
        </div>
      </div>

      <!-- Chord Slots -->
      <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-6">
        <div class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-4">和弦序列（最多 8 格）</div>
        <div class="grid grid-cols-4 md:grid-cols-8 gap-3 mb-5">
          <div
            v-for="(slot, i) in slots" :key="i"
            class="relative"
          >
            <!-- Active indicator -->
            <div
              v-if="isPlaying && currentSlot === i"
              class="absolute -top-1 -left-1 -right-1 -bottom-1 rounded-xl border-2 border-brand animate-pulse"
            ></div>

            <!-- Slot -->
            <div
              class="rounded-xl border-2 p-2 text-center cursor-pointer transition-all min-h-[72px] flex flex-col items-center justify-center"
              :class="slot.root
                ? 'border-brand/30 bg-brand/5 hover:border-brand'
                : 'border-dashed border-stone-200 hover:border-stone-400'"
              @click="openEditor(i)"
            >
              <div v-if="slot.root" class="text-base font-bold text-charcoal leading-tight">
                {{ slot.root }}{{ slot.suffix }}
              </div>
              <div v-else class="text-stone-300 text-lg">+</div>
            </div>

            <!-- Remove -->
            <button
              v-if="slot.root"
              @click.stop="removeSlot(i)"
              class="absolute -top-1.5 -right-1.5 w-4 h-4 bg-stone-300 hover:bg-red-400 text-white rounded-full flex items-center justify-center text-[9px] font-bold transition"
            >×</button>
          </div>
        </div>

        <!-- Play/Stop -->
        <div class="flex gap-3">
          <button
            @click="togglePlay"
            class="flex-1 py-3 font-bold rounded-xl transition-all flex items-center justify-center gap-2"
            :class="isPlaying ? 'bg-red-500 text-white hover:bg-red-600' : 'bg-brand text-white hover:bg-brand-dark'"
            :disabled="!hasChords"
          >
            <UIcon :name="isPlaying ? 'i-lucide-square' : 'i-lucide-play'" class="w-4 h-4" />
            {{ isPlaying ? '停止' : '播放' }}
          </button>
        </div>
      </div>

      <!-- Chord Editor Modal -->
      <div v-if="editingIdx !== null" class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4" @click.self="editingIdx = null">
        <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-sm">
          <h3 class="font-bold text-charcoal mb-5">選擇和弦</h3>

          <div class="mb-4">
            <label class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-2 block">根音</label>
            <div class="flex flex-wrap gap-1.5">
              <button v-for="note in ALL_NOTES" :key="note"
                @click="editRoot = note"
                class="px-2.5 py-1.5 text-xs font-bold rounded border transition"
                :class="editRoot === note ? 'bg-brand text-white border-brand' : 'border-stone-200 text-stone-600 hover:border-brand'"
              >{{ note }}</button>
            </div>
          </div>

          <div class="mb-6">
            <label class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-2 block">類型</label>
            <div class="flex flex-wrap gap-1.5">
              <button v-for="q in QUALITIES" :key="q.key"
                @click="editQuality = q.key"
                class="px-2.5 py-1.5 text-xs font-bold rounded border transition"
                :class="editQuality === q.key ? 'bg-sage text-white border-sage' : 'border-stone-200 text-stone-600 hover:border-sage'"
              >{{ q.label }}</button>
            </div>
          </div>

          <div class="flex gap-3">
            <button @click="editingIdx = null" class="flex-1 py-2.5 border border-stone-300 rounded-xl text-stone-500 text-sm font-semibold hover:bg-stone-50 transition">取消</button>
            <button @click="confirmEdit" class="flex-1 py-2.5 bg-brand text-white rounded-xl text-sm font-semibold hover:bg-brand-dark transition" :disabled="!editRoot">確認</button>
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup lang="ts">
useHead({ title: '和弦進行播放器 - 音樂小工具 - Mmatching' })

const ALL_NOTES = ['C','C#','D','D#','E','F','F#','G','G#','A','A#','B']
const QUALITIES = [
  { key: 'major', label: 'Major', suffix: '', intervals: [0,4,7,12] },
  { key: 'minor', label: 'Minor', suffix: 'm', intervals: [0,3,7,12] },
  { key: '7', label: '7th', suffix: '7', intervals: [0,4,7,10] },
  { key: 'm7', label: 'm7', suffix: 'm7', intervals: [0,3,7,10] },
  { key: 'maj7', label: 'maj7', suffix: 'maj7', intervals: [0,4,7,11] },
  { key: 'sus4', label: 'sus4', suffix: 'sus4', intervals: [0,5,7] },
  { key: 'dim', label: 'dim', suffix: '°', intervals: [0,3,6] },
  { key: 'aug', label: 'aug', suffix: '+', intervals: [0,4,8] },
]

interface ChordSlot { root: string; quality: string; suffix: string }

const bpm = ref(100)
const beatsPerChord = ref(2)
const loopMode = ref(false)
const isPlaying = ref(false)
const currentSlot = ref(0)
const editingIdx = ref<number | null>(null)
const editRoot = ref('C')
const editQuality = ref('major')

const slots = ref<ChordSlot[]>(Array(8).fill(null).map(() => ({ root: '', quality: 'major', suffix: '' })))
const hasChords = computed(() => slots.value.some(s => s.root))

function openEditor(i: number) {
  editingIdx.value = i
  editRoot.value = slots.value[i].root || 'C'
  editQuality.value = slots.value[i].quality || 'major'
}

function confirmEdit() {
  if (editingIdx.value === null || !editRoot.value) return
  const q = QUALITIES.find(q => q.key === editQuality.value)!
  slots.value[editingIdx.value] = { root: editRoot.value, quality: editQuality.value, suffix: q.suffix }
  editingIdx.value = null
}

function removeSlot(i: number) {
  slots.value[i] = { root: '', quality: 'major', suffix: '' }
}

function clearAll() {
  slots.value = Array(8).fill(null).map(() => ({ root: '', quality: 'major', suffix: '' }))
  if (isPlaying.value) stopPlay()
}

// ── Audio ─────────────────────────────────────────────────────────────────────
let audioCtx: AudioContext | null = null
let playTimer: ReturnType<typeof setTimeout> | null = null

function getCtx() {
  if (!audioCtx) audioCtx = new AudioContext()
  return audioCtx
}

function noteFreq(midiNote: number) {
  return 440 * Math.pow(2, (midiNote - 69) / 12)
}

function playChord(slot: ChordSlot, duration: number) {
  const ctx = getCtx()
  const q = QUALITIES.find(q => q.key === slot.quality)!
  const rootMidi = 48 + ALL_NOTES.indexOf(slot.root) // C3 = 48
  const now = ctx.currentTime

  q.intervals.forEach(interval => {
    const osc = ctx.createOscillator()
    const gain = ctx.createGain()
    osc.connect(gain); gain.connect(ctx.destination)
    osc.type = 'triangle'
    osc.frequency.value = noteFreq(rootMidi + interval)
    gain.gain.setValueAtTime(0, now)
    gain.gain.linearRampToValueAtTime(0.12, now + 0.02)
    gain.gain.setValueAtTime(0.08, now + duration - 0.05)
    gain.gain.exponentialRampToValueAtTime(0.001, now + duration)
    osc.start(now); osc.stop(now + duration + 0.05)
  })
}

function playSequence(startIdx = 0) {
  const filledSlots = slots.value
    .map((s, i) => ({ ...s, i }))
    .filter(s => s.root)

  if (!filledSlots.length) { stopPlay(); return }

  const beatDuration = 60 / bpm.value
  const chordDuration = beatDuration * beatsPerChord.value

  let idx = filledSlots.findIndex(s => s.i >= startIdx)
  if (idx === -1) idx = 0

  const slot = filledSlots[idx]
  currentSlot.value = slot.i
  playChord(slot, chordDuration - 0.05)

  const nextIdx = idx + 1
  if (nextIdx < filledSlots.length || loopMode.value) {
    playTimer = setTimeout(() => {
      playSequence(nextIdx >= filledSlots.length ? 0 : filledSlots[nextIdx].i)
    }, chordDuration * 1000)
  } else {
    playTimer = setTimeout(stopPlay, chordDuration * 1000)
  }
}

function togglePlay() {
  if (isPlaying.value) { stopPlay() } else { startPlay() }
}

function startPlay() {
  isPlaying.value = true
  currentSlot.value = 0
  playSequence()
}

function stopPlay() {
  isPlaying.value = false
  currentSlot.value = -1
  if (playTimer) { clearTimeout(playTimer); playTimer = null }
}

onUnmounted(() => {
  stopPlay()
  audioCtx?.close()
})
</script>

<style scoped>
.text-charcoal { color: var(--color-charcoal); }
.bg-brand { background-color: var(--color-brand); }
.bg-brand-dark { background-color: var(--color-brand-dark); }
.hover\:bg-brand-dark:hover { background-color: var(--color-brand-dark); }
.bg-brand\/5 { background-color: rgba(61,90,110,0.05); }
.border-brand { border-color: var(--color-brand); }
.border-brand\/30 { border-color: rgba(61,90,110,0.3); }
.hover\:border-brand:hover { border-color: var(--color-brand); }
.text-brand { color: var(--color-brand); }
.bg-sage { background-color: var(--color-sage); }
.border-sage { border-color: var(--color-sage); }
.hover\:border-sage:hover { border-color: var(--color-sage); }
.bg-leather { background-color: var(--color-leather); }
</style>
