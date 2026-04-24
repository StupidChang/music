<template>
  <div class="min-h-screen bg-almond animate-fade-in">
    <div class="bg-white border-b border-stone-300 pt-20 pb-6 px-6">
      <div class="max-w-2xl mx-auto flex items-center gap-4">
        <NuxtLink to="/tools" class="p-2 rounded-lg hover:bg-stone-100 transition text-stone-500">
          <UIcon name="i-lucide-arrow-left" class="w-5 h-5" />
        </NuxtLink>
        <div class="w-10 h-10 rounded-xl bg-brand flex items-center justify-center">
          <UIcon name="i-lucide-headphones" class="w-5 h-5 text-white" />
        </div>
        <div>
          <h1 class="text-xl font-bold text-charcoal">音程耳訓練</h1>
          <p class="text-xs text-stone-400">聆聽兩個音，辨別音程距離</p>
        </div>
      </div>
    </div>

    <div class="max-w-2xl mx-auto px-6 py-8 space-y-5">

      <!-- Score Bar -->
      <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-5 flex items-center gap-6">
        <div class="text-center">
          <div class="text-2xl font-bold text-charcoal">{{ score.correct }}</div>
          <div class="text-xs text-stone-400">正確</div>
        </div>
        <div class="text-center">
          <div class="text-2xl font-bold text-red-400">{{ score.wrong }}</div>
          <div class="text-xs text-stone-400">錯誤</div>
        </div>
        <div class="flex-1 bg-stone-100 rounded-full h-2.5 overflow-hidden">
          <div
            class="h-full bg-sage rounded-full transition-all duration-500"
            :style="{ width: score.total ? `${(score.correct / score.total * 100)}%` : '0%' }"
          ></div>
        </div>
        <div class="text-center">
          <div class="text-xl font-bold text-charcoal">{{ accuracy }}</div>
          <div class="text-xs text-stone-400">正確率</div>
        </div>
        <button @click="resetScore" class="text-xs text-stone-400 hover:text-red-500 transition font-semibold">重置</button>
      </div>

      <!-- Main Game Card -->
      <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-7 text-center">

        <!-- Mode selector -->
        <div class="flex justify-center gap-1 bg-stone-100 rounded-xl p-1 w-fit mx-auto mb-6">
          <button @click="mode = 'ascending'"
            class="px-4 py-1.5 text-xs font-bold rounded-lg transition"
            :class="mode === 'ascending' ? 'bg-white text-charcoal shadow-sm' : 'text-stone-500'"
          >上行</button>
          <button @click="mode = 'harmonic'"
            class="px-4 py-1.5 text-xs font-bold rounded-lg transition"
            :class="mode === 'harmonic' ? 'bg-white text-charcoal shadow-sm' : 'text-stone-500'"
          >和聲</button>
          <button @click="mode = 'descending'"
            class="px-4 py-1.5 text-xs font-bold rounded-lg transition"
            :class="mode === 'descending' ? 'bg-white text-charcoal shadow-sm' : 'text-stone-500'"
          >下行</button>
        </div>

        <!-- Feedback -->
        <Transition name="fade">
          <div v-if="feedback" class="mb-5 py-3 px-4 rounded-xl text-sm font-bold"
            :class="feedback.correct ? 'bg-sage/20 text-sage-dark' : 'bg-red-50 text-red-500'"
          >
            {{ feedback.correct ? '✓ 正確！' : `✗ 錯了，正確答案是「${feedback.answer}」` }}
          </div>
        </Transition>

        <!-- Question status -->
        <div class="text-sm text-stone-400 mb-5">
          <span v-if="!questionReady">點擊「出題」開始</span>
          <span v-else-if="answered">已作答，點擊「下一題」繼續</span>
          <span v-else>聆聽後選擇音程</span>
        </div>

        <!-- Buttons -->
        <div class="flex gap-3 justify-center mb-7">
          <button
            v-if="!questionReady || answered"
            @click="nextQuestion"
            class="px-6 py-3 bg-brand text-white font-bold rounded-xl hover:bg-brand-dark transition flex items-center gap-2"
          >
            <UIcon name="i-lucide-shuffle" class="w-4 h-4" />
            {{ questionReady ? '下一題' : '出題' }}
          </button>
          <button
            v-if="questionReady && !answered"
            @click="playInterval"
            class="px-6 py-3 border-2 border-brand text-brand font-bold rounded-xl hover:bg-brand/5 transition flex items-center gap-2"
          >
            <UIcon name="i-lucide-play" class="w-4 h-4" />
            再聽一次
          </button>
        </div>

        <!-- Answer Choices -->
        <div v-if="questionReady && !answered" class="grid grid-cols-3 sm:grid-cols-4 gap-2">
          <button
            v-for="interval in INTERVALS" :key="interval.semitones"
            @click="guess(interval)"
            class="py-3 text-xs font-bold rounded-xl border-2 transition-all"
            :class="'border-stone-300 text-stone-600 hover:border-brand hover:text-brand hover:bg-brand/5'"
          >
            <div>{{ interval.name }}</div>
            <div class="text-[10px] opacity-60 mt-0.5 font-mono">{{ interval.abbr }}</div>
          </button>
        </div>

        <div v-if="answered" class="mt-4 text-center">
          <div class="text-4xl font-bold text-charcoal mb-1">{{ currentIntervalName }}</div>
          <div class="text-sm text-stone-400">{{ currentSemitones }} 個半音</div>
        </div>
      </div>

      <!-- Interval Reference -->
      <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-5">
        <div class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-3">音程對照表</div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
          <div v-for="iv in INTERVALS" :key="iv.semitones"
            class="flex items-center gap-2 p-2 rounded-lg bg-stone-100 text-xs"
          >
            <span class="font-mono text-stone-400 w-5 text-right flex-shrink-0">{{ iv.semitones }}</span>
            <span class="text-stone-600 font-semibold">{{ iv.name }}</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup lang="ts">
useHead({ title: '音程耳訓練 - 音樂小工具 - Mmatching' })

const INTERVALS = [
  { semitones: 1, name: '小二度', abbr: 'm2' },
  { semitones: 2, name: '大二度', abbr: 'M2' },
  { semitones: 3, name: '小三度', abbr: 'm3' },
  { semitones: 4, name: '大三度', abbr: 'M3' },
  { semitones: 5, name: '完全四度', abbr: 'P4' },
  { semitones: 6, name: '三全音', abbr: 'TT' },
  { semitones: 7, name: '完全五度', abbr: 'P5' },
  { semitones: 8, name: '小六度', abbr: 'm6' },
  { semitones: 9, name: '大六度', abbr: 'M6' },
  { semitones: 10, name: '小七度', abbr: 'm7' },
  { semitones: 11, name: '大七度', abbr: 'M7' },
  { semitones: 12, name: '八度', abbr: 'P8' },
]

const mode = ref<'ascending'|'harmonic'|'descending'>('ascending')
const questionReady = ref(false)
const answered = ref(false)
const currentSemitones = ref(0)
const feedback = ref<{ correct: boolean; answer: string } | null>(null)
const score = ref({ correct: 0, wrong: 0, total: 0 })

const currentIntervalName = computed(() =>
  INTERVALS.find(i => i.semitones === currentSemitones.value)?.name ?? ''
)
const accuracy = computed(() =>
  score.value.total ? `${Math.round(score.value.correct / score.value.total * 100)}%` : '—'
)

let audioCtx: AudioContext | null = null
let baseNote = 60

function getCtx() {
  if (!audioCtx) audioCtx = new AudioContext()
  return audioCtx
}

function playNote(midi: number, startTime: number, dur = 0.6) {
  const ctx = getCtx()
  const freq = 440 * Math.pow(2, (midi - 69) / 12)
  const osc = ctx.createOscillator()
  const gain = ctx.createGain()
  osc.connect(gain); gain.connect(ctx.destination)
  osc.type = 'sine'
  osc.frequency.value = freq
  gain.gain.setValueAtTime(0, startTime)
  gain.gain.linearRampToValueAtTime(0.25, startTime + 0.02)
  gain.gain.exponentialRampToValueAtTime(0.001, startTime + dur)
  osc.start(startTime); osc.stop(startTime + dur + 0.05)
}

function playInterval() {
  const ctx = getCtx()
  if (ctx.state === 'suspended') ctx.resume()
  const now = ctx.currentTime
  const topNote = baseNote + currentSemitones.value

  if (mode.value === 'ascending') {
    playNote(baseNote, now)
    playNote(topNote, now + 0.7)
  } else if (mode.value === 'descending') {
    playNote(topNote, now)
    playNote(baseNote, now + 0.7)
  } else {
    playNote(baseNote, now)
    playNote(topNote, now)
  }
}

function nextQuestion() {
  baseNote = 48 + Math.floor(Math.random() * 13) // C3 to C4
  currentSemitones.value = INTERVALS[Math.floor(Math.random() * INTERVALS.length)].semitones
  questionReady.value = true
  answered.value = false
  feedback.value = null
  setTimeout(playInterval, 100)
}

function guess(interval: typeof INTERVALS[0]) {
  if (answered.value) return
  const correct = interval.semitones === currentSemitones.value
  feedback.value = {
    correct,
    answer: INTERVALS.find(i => i.semitones === currentSemitones.value)?.name ?? ''
  }
  score.value.total++
  if (correct) score.value.correct++
  else score.value.wrong++
  answered.value = true
}

function resetScore() {
  score.value = { correct: 0, wrong: 0, total: 0 }
}
</script>

<style scoped>
.text-charcoal { color: var(--color-charcoal); }
.bg-brand { background-color: var(--color-brand); }
.bg-brand\/5 { background-color: rgba(61,90,110,0.05); }
.bg-brand-dark { background-color: var(--color-brand-dark); }
.hover\:bg-brand-dark:hover { background-color: var(--color-brand-dark); }
.hover\:bg-brand\/5:hover { background-color: rgba(61,90,110,0.05); }
.border-brand { border-color: var(--color-brand); }
.hover\:border-brand:hover { border-color: var(--color-brand); }
.text-brand { color: var(--color-brand); }
.hover\:text-brand:hover { color: var(--color-brand); }
.bg-sage { background-color: var(--color-sage); }
.bg-sage\/20 { background-color: rgba(122,158,142,0.2); }
.text-sage-dark { color: #4a7a68; }
.fade-enter-active, .fade-leave-active { transition: opacity 0.2s; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>
