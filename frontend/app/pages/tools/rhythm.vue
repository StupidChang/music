<template>
  <div class="min-h-screen bg-almond animate-fade-in">
    <div class="bg-white border-b border-stone-300 pt-20 pb-6 px-6">
      <div class="max-w-2xl mx-auto flex items-center gap-4">
        <NuxtLink to="/tools" class="p-2 rounded-lg hover:bg-stone-100 transition text-stone-500">
          <UIcon name="i-lucide-arrow-left" class="w-5 h-5" />
        </NuxtLink>
        <div class="w-10 h-10 rounded-xl bg-leather flex items-center justify-center">
          <UIcon name="i-lucide-drum" class="w-5 h-5 text-white" />
        </div>
        <div>
          <h1 class="text-xl font-bold text-charcoal">節奏型態練習</h1>
          <p class="text-xs text-stone-400">聆聽節奏型態，跟著敲打，訓練你的節奏感</p>
        </div>
      </div>
    </div>

    <div class="max-w-2xl mx-auto px-6 py-8 space-y-5">

      <!-- Score Bar -->
      <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-5 flex items-center gap-6">
        <div class="text-center">
          <div class="text-2xl font-bold text-charcoal">{{ stats.attempts }}</div>
          <div class="text-xs text-stone-400">次練習</div>
        </div>
        <div class="text-center">
          <div class="text-2xl font-bold" :class="avgAccuracy >= 80 ? 'text-sage-dark' : avgAccuracy >= 60 ? 'text-brand' : 'text-red-400'">
            {{ avgAccuracy ? avgAccuracy + '%' : '—' }}
          </div>
          <div class="text-xs text-stone-400">平均準確率</div>
        </div>
        <div class="flex-1 bg-stone-100 rounded-full h-2.5 overflow-hidden">
          <div
            class="h-full rounded-full transition-all duration-700"
            :class="avgAccuracy >= 80 ? 'bg-sage' : avgAccuracy >= 60 ? 'bg-brand' : 'bg-red-400'"
            :style="{ width: avgAccuracy ? `${avgAccuracy}%` : '0%' }"
          ></div>
        </div>
        <button @click="resetStats" class="text-xs text-stone-400 hover:text-red-500 transition font-semibold">重置</button>
      </div>

      <!-- Settings -->
      <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-5 flex flex-wrap items-center gap-5">
        <div class="flex items-center gap-3">
          <label class="text-xs font-bold text-stone-500 uppercase tracking-wider">BPM</label>
          <button @click="bpm = Math.max(40, bpm - 5)" class="w-7 h-7 rounded border border-stone-300 text-stone-500 hover:border-stone-400 transition font-bold">−</button>
          <span class="text-xl font-bold text-charcoal w-12 text-center tabular-nums">{{ bpm }}</span>
          <button @click="bpm = Math.min(200, bpm + 5)" class="w-7 h-7 rounded border border-stone-300 text-stone-500 hover:border-stone-400 transition font-bold">+</button>
        </div>
        <div class="flex items-center gap-2">
          <label class="text-xs font-bold text-stone-500 uppercase tracking-wider">難度</label>
          <div class="flex gap-1">
            <button v-for="d in DIFFICULTIES" :key="d.key" @click="difficulty = d.key"
              class="px-3 py-1 text-xs font-bold rounded border transition"
              :class="difficulty === d.key ? 'bg-brand text-white border-brand' : 'border-stone-300 text-stone-500 hover:border-brand'"
            >{{ d.label }}</button>
          </div>
        </div>
      </div>

      <!-- Main Game Card -->
      <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-7">

        <!-- Pattern Display -->
        <div class="mb-6">
          <div class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-3">節奏型態（{{ currentPattern?.name }}）</div>
          <div class="flex items-end gap-2 justify-center min-h-[72px] bg-stone-100 rounded-xl p-4">
            <template v-if="currentPattern">
              <div
                v-for="(beat, i) in currentPattern.beats" :key="i"
                class="flex flex-col items-center gap-1"
              >
                <!-- Note symbol -->
                <div
                  class="rounded transition-all duration-100 flex items-center justify-center text-white text-xs font-bold"
                  :class="[
                    beat.rest ? 'bg-stone-200 text-stone-400' : (activeBeatIdx === i ? 'bg-brand scale-110 shadow-md' : 'bg-brand/60'),
                    beat.duration === 0.5 ? 'w-5 h-8' : beat.duration === 1 ? 'w-7 h-10' : 'w-9 h-12'
                  ]"
                >
                  <span v-if="beat.rest" class="text-stone-400">—</span>
                  <span v-else>♩</span>
                </div>
                <!-- Beat number (show for quarter note positions) -->
                <div class="text-[9px] text-stone-400 font-mono">{{ beat.label }}</div>
              </div>
            </template>
          </div>
        </div>

        <!-- Tap Zone -->
        <div class="mb-6 text-center">
          <div class="text-xs text-stone-400 mb-3">
            <span v-if="phase === 'idle'">選擇題目後點「出題」</span>
            <span v-else-if="phase === 'listening'">聆聽中... {{ countdownBeats > 0 ? `(${countdownBeats})` : '' }}</span>
            <span v-else-if="phase === 'ready'">現在敲！跟著節奏點擊下方按鈕（或按空白鍵）</span>
            <span v-else-if="phase === 'done'">完成！查看結果</span>
          </div>

          <button
            @click="handleTap"
            :disabled="phase !== 'ready'"
            class="w-32 h-32 rounded-full mx-auto flex items-center justify-center text-white font-bold text-lg transition-all select-none"
            :class="[
              phase === 'ready'
                ? 'bg-brand hover:bg-brand-dark active:scale-95 shadow-lg cursor-pointer'
                : 'bg-stone-200 text-stone-400 cursor-not-allowed'
            ]"
          >
            <span v-if="phase === 'ready'">TAP</span>
            <UIcon v-else-if="phase === 'listening'" name="i-lucide-ear" class="w-8 h-8 text-stone-400" />
            <UIcon v-else name="i-lucide-circle-dot" class="w-8 h-8 text-stone-400" />
          </button>
        </div>

        <!-- Tap Result Dots -->
        <div v-if="tapResults.length" class="mb-5">
          <div class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-2">你的敲打</div>
          <div class="flex gap-1.5 flex-wrap justify-center">
            <div
              v-for="(r, i) in tapResults" :key="i"
              class="w-8 h-8 rounded-full flex items-center justify-center text-[10px] font-bold text-white"
              :class="r.score >= 80 ? 'bg-sage' : r.score >= 50 ? 'bg-gold' : 'bg-red-400'"
              :title="`誤差 ${r.errorMs}ms`"
            >{{ r.score }}</div>
          </div>
        </div>

        <!-- Result Panel -->
        <Transition name="fade">
          <div v-if="phase === 'done'" class="bg-stone-100 rounded-xl p-5 text-center mb-5">
            <div class="text-3xl font-bold mb-1" :class="roundAccuracy >= 80 ? 'text-sage-dark' : roundAccuracy >= 60 ? 'text-brand' : 'text-red-400'">
              {{ roundAccuracy }}%
            </div>
            <div class="text-sm text-stone-500 mb-1">本輪準確率</div>
            <div class="text-xs text-stone-400">平均誤差 {{ avgErrorMs }}ms</div>
          </div>
        </Transition>

        <!-- Buttons -->
        <div class="flex gap-3 justify-center">
          <button
            v-if="phase === 'idle' || phase === 'done'"
            @click="startRound"
            class="px-6 py-3 bg-brand text-white font-bold rounded-xl hover:bg-brand-dark transition flex items-center gap-2"
          >
            <UIcon name="i-lucide-shuffle" class="w-4 h-4" />
            {{ phase === 'done' ? '下一題' : '出題' }}
          </button>
          <button
            v-if="phase === 'listening' || phase === 'ready'"
            @click="cancelRound"
            class="px-6 py-3 border border-stone-300 text-stone-500 font-bold rounded-xl hover:bg-stone-100 transition"
          >取消</button>
        </div>
      </div>

      <!-- Pattern Library -->
      <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-5">
        <div class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-3">可用節奏型態</div>
        <div class="space-y-2">
          <div
            v-for="p in filteredPatterns" :key="p.name"
            class="flex items-center gap-3 p-2.5 rounded-lg hover:bg-almond transition cursor-pointer"
            :class="currentPattern?.name === p.name ? 'bg-almond' : ''"
            @click="selectPattern(p)"
          >
            <span class="text-xs font-mono text-stone-400 w-12 flex-shrink-0">{{ p.difficulty }}</span>
            <span class="text-sm font-semibold text-charcoal flex-1">{{ p.name }}</span>
            <div class="flex gap-0.5">
              <span v-for="(b, i) in p.beats" :key="i"
                class="w-3 h-5 rounded-sm"
                :class="b.rest ? 'bg-stone-200' : 'bg-brand/60'"
              ></span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup lang="ts">
useHead({ title: '節奏型態練習 - 音樂小工具 - Mmatching' })

// ── Types ──────────────────────────────────────────────────────────────────────
interface Beat { duration: number; rest: boolean; label: string }
interface Pattern { name: string; difficulty: '初級' | '中級' | '進階'; beats: Beat[] }

// ── Constants ─────────────────────────────────────────────────────────────────
const DIFFICULTIES = [
  { key: '初級', label: '初級' },
  { key: '中級', label: '中級' },
  { key: '進階', label: '進階' },
] as const

// Quarter note = 1, Eighth = 0.5, Half = 2
// label: beat position label for display
const PATTERNS: Pattern[] = [
  {
    name: '四四拍基本',
    difficulty: '初級',
    beats: [
      { duration: 1, rest: false, label: '1' },
      { duration: 1, rest: false, label: '2' },
      { duration: 1, rest: false, label: '3' },
      { duration: 1, rest: false, label: '4' },
    ],
  },
  {
    name: '二拍切分',
    difficulty: '初級',
    beats: [
      { duration: 1, rest: false, label: '1' },
      { duration: 1, rest: true,  label: '2' },
      { duration: 1, rest: false, label: '3' },
      { duration: 1, rest: true,  label: '4' },
    ],
  },
  {
    name: '強拍休止',
    difficulty: '初級',
    beats: [
      { duration: 1, rest: true,  label: '1' },
      { duration: 1, rest: false, label: '2' },
      { duration: 1, rest: true,  label: '3' },
      { duration: 1, rest: false, label: '4' },
    ],
  },
  {
    name: '八分音符跑',
    difficulty: '中級',
    beats: [
      { duration: 0.5, rest: false, label: '1' },
      { duration: 0.5, rest: false, label: 'e' },
      { duration: 0.5, rest: false, label: '2' },
      { duration: 0.5, rest: false, label: 'e' },
      { duration: 0.5, rest: false, label: '3' },
      { duration: 0.5, rest: false, label: 'e' },
      { duration: 0.5, rest: false, label: '4' },
      { duration: 0.5, rest: false, label: 'e' },
    ],
  },
  {
    name: '切分八分音符',
    difficulty: '中級',
    beats: [
      { duration: 0.5, rest: false, label: '1' },
      { duration: 0.5, rest: true,  label: 'e' },
      { duration: 0.5, rest: false, label: '2' },
      { duration: 0.5, rest: false, label: 'e' },
      { duration: 0.5, rest: false, label: '3' },
      { duration: 0.5, rest: true,  label: 'e' },
      { duration: 0.5, rest: false, label: '4' },
      { duration: 0.5, rest: false, label: 'e' },
    ],
  },
  {
    name: '反拍切分',
    difficulty: '中級',
    beats: [
      { duration: 0.5, rest: true,  label: '1' },
      { duration: 0.5, rest: false, label: 'e' },
      { duration: 0.5, rest: true,  label: '2' },
      { duration: 0.5, rest: false, label: 'e' },
      { duration: 0.5, rest: true,  label: '3' },
      { duration: 0.5, rest: false, label: 'e' },
      { duration: 0.5, rest: true,  label: '4' },
      { duration: 0.5, rest: false, label: 'e' },
    ],
  },
  {
    name: '三連音基礎',
    difficulty: '進階',
    beats: [
      { duration: 0.5, rest: false, label: '1' },
      { duration: 0.5, rest: false, label: '+' },
      { duration: 0.5, rest: false, label: 'a' },
      { duration: 0.5, rest: false, label: '2' },
      { duration: 0.5, rest: false, label: '+' },
      { duration: 0.5, rest: false, label: 'a' },
    ],
  },
  {
    name: '混合節奏',
    difficulty: '進階',
    beats: [
      { duration: 1,   rest: false, label: '1' },
      { duration: 0.5, rest: false, label: '2' },
      { duration: 0.5, rest: false, label: 'e' },
      { duration: 0.5, rest: true,  label: '3' },
      { duration: 0.5, rest: false, label: 'e' },
      { duration: 1,   rest: false, label: '4' },
    ],
  },
]

// ── State ─────────────────────────────────────────────────────────────────────
const bpm = ref(80)
const difficulty = ref<'初級' | '中級' | '進階'>('初級')
const phase = ref<'idle' | 'listening' | 'ready' | 'done'>('idle')
const currentPattern = ref<Pattern | null>(null)
const activeBeatIdx = ref(-1)
const countdownBeats = ref(0)

// Tap scoring
const tapResults = ref<{ score: number; errorMs: number }[]>([])
const expectedTapTimes = ref<number[]>([])  // absolute ms timestamps
const tapIdx = ref(0)

// Stats
const stats = ref({ attempts: 0, totalAccuracy: 0 })
const roundAccuracy = ref(0)
const avgErrorMs = ref(0)

let audioCtx: AudioContext | null = null
let scheduleTimer: ReturnType<typeof setTimeout> | null = null
let beatTimers: ReturnType<typeof setTimeout>[] = []

// ── Computed ──────────────────────────────────────────────────────────────────
const filteredPatterns = computed(() =>
  PATTERNS.filter(p => p.difficulty === difficulty.value)
)

const avgAccuracy = computed(() => {
  if (!stats.value.attempts) return 0
  return Math.round(stats.value.totalAccuracy / stats.value.attempts)
})

// ── Audio ─────────────────────────────────────────────────────────────────────
function getCtx() {
  if (!audioCtx) audioCtx = new AudioContext()
  return audioCtx
}

function playClick(time: number, accent = false) {
  const ctx = getCtx()
  const osc = ctx.createOscillator()
  const gain = ctx.createGain()
  osc.connect(gain); gain.connect(ctx.destination)
  osc.frequency.value = accent ? 1000 : 700
  gain.gain.setValueAtTime(0, time)
  gain.gain.linearRampToValueAtTime(accent ? 0.4 : 0.2, time + 0.005)
  gain.gain.exponentialRampToValueAtTime(0.001, time + 0.06)
  osc.start(time); osc.stop(time + 0.07)
}

// ── Pattern Management ────────────────────────────────────────────────────────
function selectPattern(p: Pattern) {
  if (phase.value !== 'idle' && phase.value !== 'done') return
  currentPattern.value = p
  phase.value = 'idle'
  tapResults.value = []
}

function getRandomPattern(): Pattern {
  const pool = filteredPatterns.value
  return pool[Math.floor(Math.random() * pool.length)]
}

// ── Game Flow ─────────────────────────────────────────────────────────────────
function startRound() {
  clearTimers()
  if (!currentPattern.value || filteredPatterns.value.every(p => p !== currentPattern.value)) {
    currentPattern.value = getRandomPattern()
  } else if (phase.value === 'done') {
    currentPattern.value = getRandomPattern()
  }

  tapResults.value = []
  tapIdx.value = 0
  expectedTapTimes.value = []
  activeBeatIdx.value = -1
  roundAccuracy.value = 0
  avgErrorMs.value = 0

  phase.value = 'listening'
  countdownBeats.value = 4

  const ctx = getCtx()
  if (ctx.state === 'suspended') ctx.resume()

  const beatDuration = 60 / bpm.value  // seconds per quarter note
  const now = ctx.currentTime

  // Countdown: 4 click beats
  for (let i = 0; i < 4; i++) {
    const beatTime = now + i * beatDuration
    playClick(beatTime, i === 0)

    const ms = i * beatDuration * 1000
    const t = setTimeout(() => {
      countdownBeats.value = 3 - i
    }, ms)
    beatTimers.push(t)
  }

  // After countdown, play the actual pattern (also listen for taps)
  const patternStart = now + 4 * beatDuration
  const patternStartMs = 4 * beatDuration * 1000

  // Build beat schedule
  let offset = 0  // in beats
  const pattern = currentPattern.value!
  pattern.beats.forEach((beat, idx) => {
    const beatTimeAbs = patternStart + offset * beatDuration
    const beatTimeMs = patternStartMs + offset * beatDuration * 1000

    if (!beat.rest) {
      playClick(beatTimeAbs, offset === 0)
      expectedTapTimes.value.push(Date.now() + beatTimeMs)
    }

    // Animate active beat
    const t = setTimeout(() => {
      activeBeatIdx.value = idx
    }, beatTimeMs)
    beatTimers.push(t)

    offset += beat.duration
  })

  // Switch to 'ready' phase when pattern starts
  const readyTimer = setTimeout(() => {
    phase.value = 'ready'
  }, patternStartMs)
  beatTimers.push(readyTimer)

  // Auto-end after pattern completes
  const totalBeats = pattern.beats.reduce((sum, b) => sum + b.duration, 0)
  const endMs = patternStartMs + totalBeats * beatDuration * 1000 + 600

  const endTimer = setTimeout(() => {
    finishRound()
  }, endMs)
  beatTimers.push(endTimer)
}

function handleTap() {
  if (phase.value !== 'ready') return
  const now = Date.now()

  // Find closest expected tap
  const nonRestExpected = expectedTapTimes.value
  if (tapIdx.value >= nonRestExpected.length) return

  const expectedTime = nonRestExpected[tapIdx.value]
  const errorMs = Math.abs(now - expectedTime)
  const score = Math.max(0, Math.round(100 - errorMs / 5))

  tapResults.value.push({ score, errorMs })
  tapIdx.value++

  // If all taps done, finish early
  if (tapIdx.value >= nonRestExpected.length) {
    setTimeout(finishRound, 300)
  }
}

function finishRound() {
  phase.value = 'done'
  activeBeatIdx.value = -1
  clearTimers()

  const results = tapResults.value
  if (!results.length) {
    roundAccuracy.value = 0
    avgErrorMs.value = 0
    return
  }

  const accuracy = Math.round(results.reduce((sum, r) => sum + r.score, 0) / results.length)
  const avgErr = Math.round(results.reduce((sum, r) => sum + r.errorMs, 0) / results.length)
  roundAccuracy.value = accuracy
  avgErrorMs.value = avgErr

  stats.value.attempts++
  stats.value.totalAccuracy += accuracy
}

function cancelRound() {
  clearTimers()
  phase.value = 'idle'
  activeBeatIdx.value = -1
  tapResults.value = []
}

function clearTimers() {
  beatTimers.forEach(clearTimeout)
  beatTimers = []
  if (scheduleTimer) { clearTimeout(scheduleTimer); scheduleTimer = null }
}

function resetStats() {
  stats.value = { attempts: 0, totalAccuracy: 0 }
}

// ── Keyboard ──────────────────────────────────────────────────────────────────
function onKeyDown(e: KeyboardEvent) {
  if (e.code === 'Space') {
    e.preventDefault()
    handleTap()
  }
}

onMounted(() => {
  window.addEventListener('keydown', onKeyDown)
  currentPattern.value = filteredPatterns.value[0] ?? null
})

onUnmounted(() => {
  window.removeEventListener('keydown', onKeyDown)
  clearTimers()
  audioCtx?.close()
})

// Reset pattern when difficulty changes
watch(difficulty, () => {
  if (phase.value !== 'idle' && phase.value !== 'done') cancelRound()
  currentPattern.value = filteredPatterns.value[0] ?? null
})
</script>

<style scoped>
.text-charcoal { color: var(--color-charcoal); }
.bg-almond { background-color: var(--color-almond); }
.bg-brand { background-color: var(--color-brand); }
.bg-brand-dark { background-color: var(--color-brand-dark); }
.hover\:bg-brand-dark:hover { background-color: var(--color-brand-dark); }
.border-brand { border-color: var(--color-brand); }
.hover\:border-brand:hover { border-color: var(--color-brand); }
.bg-brand\/60 { background-color: rgba(61,90,110,0.6); }
.bg-brand\/5 { background-color: rgba(61,90,110,0.05); }
.text-brand { color: var(--color-brand); }
.bg-sage { background-color: var(--color-sage); }
.text-sage-dark { color: #4a7a68; }
.bg-leather { background-color: var(--color-leather); }
.bg-gold { background-color: var(--color-gold); }
.fade-enter-active, .fade-leave-active { transition: opacity 0.3s; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
