<template>
  <div class="min-h-screen bg-almond animate-fade-in">
    <div class="bg-white border-b border-stone-300 pt-20 pb-6 px-6">
      <div class="max-w-4xl mx-auto flex items-center gap-4">
        <NuxtLink to="/tools" class="p-2 rounded-lg hover:bg-stone-100 transition text-stone-500">
          <UIcon name="i-lucide-arrow-left" class="w-5 h-5" />
        </NuxtLink>
        <div class="w-10 h-10 rounded-xl bg-sage flex items-center justify-center">
          <UIcon name="i-lucide-disc-3" class="w-5 h-5 text-white" />
        </div>
        <div>
          <h1 class="text-xl font-bold text-charcoal">五度圈</h1>
          <p class="text-xs text-stone-400">點擊任一調性查看調內和弦與相關調</p>
        </div>
      </div>
    </div>

    <div class="max-w-4xl mx-auto px-6 py-8">
      <div class="grid md:grid-cols-2 gap-8 items-start">

        <!-- SVG Circle -->
        <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-4 flex items-center justify-center">
          <svg :width="SVG_SIZE" :height="SVG_SIZE" :viewBox="`0 0 ${SVG_SIZE} ${SVG_SIZE}`">
            <!-- Major key sectors (outer) -->
            <path
              v-for="(key, i) in MAJOR_KEYS" :key="'maj-' + i"
              :d="sectorPath(CX, CY, R_INNER, R_OUTER, i * 30 - 15, i * 30 + 15)"
              :fill="selectedKey === key ? 'var(--color-brand)' : '#f5f0ec'"
              stroke="white"
              stroke-width="2"
              class="cursor-pointer transition-colors duration-150"
              @click="selectKey(key)"
            />
            <!-- Major key labels -->
            <text
              v-for="(key, i) in MAJOR_KEYS" :key="'maj-txt-' + i"
              :x="textPos(CX, CY, (R_INNER + R_OUTER) / 2, i * 30).x"
              :y="textPos(CX, CY, (R_INNER + R_OUTER) / 2, i * 30).y"
              text-anchor="middle" dominant-baseline="central"
              font-size="13" font-weight="700"
              :fill="selectedKey === key ? 'white' : '#3a332d'"
              class="cursor-pointer select-none pointer-events-none"
            >{{ key }}</text>

            <!-- Minor key sectors (inner) -->
            <path
              v-for="(key, i) in MINOR_KEYS" :key="'min-' + i"
              :d="sectorPath(CX, CY, R_CENTER, R_INNER, i * 30 - 15, i * 30 + 15)"
              :fill="selectedKey === MAJOR_KEYS[i] ? '#7a9e8e' : '#ede8e4'"
              stroke="white"
              stroke-width="2"
              class="cursor-pointer transition-colors duration-150"
              @click="selectKey(MAJOR_KEYS[i])"
            />
            <!-- Minor key labels -->
            <text
              v-for="(key, i) in MINOR_KEYS" :key="'min-txt-' + i"
              :x="textPos(CX, CY, (R_CENTER + R_INNER) / 2, i * 30).x"
              :y="textPos(CX, CY, (R_CENTER + R_INNER) / 2, i * 30).y"
              text-anchor="middle" dominant-baseline="central"
              font-size="10" font-weight="600"
              :fill="selectedKey === MAJOR_KEYS[i] ? 'white' : '#5e3f2d'"
              class="cursor-pointer select-none pointer-events-none"
            >{{ key }}</text>

            <!-- Center -->
            <circle :cx="CX" :cy="CY" :r="R_CENTER" fill="white" stroke="#e7e5e4" stroke-width="2"/>
            <text :x="CX" :y="CY - 8" text-anchor="middle" font-size="14" font-weight="700" fill="#3a332d">五度圈</text>
            <text :x="CX" :y="CY + 10" text-anchor="middle" font-size="10" fill="#a8a29e">Circle of Fifths</text>
          </svg>
        </div>

        <!-- Key Info Panel -->
        <div class="space-y-5">
          <div v-if="selectedKey" class="bg-white rounded-2xl border border-stone-300 shadow-sm p-6">
            <div class="flex items-center gap-3 mb-5">
              <div class="w-10 h-10 rounded-xl bg-brand flex items-center justify-center text-white font-bold text-lg">
                {{ selectedKey }}
              </div>
              <div>
                <h3 class="font-bold text-charcoal text-lg">{{ selectedKey }} 大調</h3>
                <p class="text-xs text-stone-400">相對小調：{{ relativeMinor }}</p>
              </div>
            </div>

            <!-- Diatonic Chords -->
            <div class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-3">調內和弦</div>
            <div class="grid grid-cols-7 gap-1.5 mb-5">
              <div v-for="(chord, i) in diatonicChords" :key="i" class="text-center">
                <div class="text-[10px] text-stone-400 mb-1 font-mono">{{ ROMAN[i] }}</div>
                <div
                  class="py-2 rounded-lg text-xs font-bold text-center"
                  :class="i === 0 || i === 3 || i === 4 ? 'bg-brand text-white' :
                           i === 6 ? 'bg-stone-200 text-stone-600' : 'bg-sage/20 text-sage-dark'"
                >{{ chord }}</div>
              </div>
            </div>

            <!-- Related Keys -->
            <div class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-3">鄰近調（轉調常用）</div>
            <div class="flex flex-wrap gap-2">
              <span
                v-for="rk in relatedKeys" :key="rk"
                @click="selectKey(rk)"
                class="px-3 py-1.5 rounded-lg text-xs font-bold cursor-pointer transition-colors border border-stone-300 hover:border-brand hover:text-brand text-stone-600"
              >{{ rk }}</span>
            </div>
          </div>

          <div v-else class="bg-white rounded-2xl border border-stone-300 shadow-sm p-8 text-center text-stone-400 text-sm">
            點擊圓圈上的調性<br>查看調內和弦與轉調資訊
          </div>

          <!-- Legend -->
          <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-4">
            <div class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-3">說明</div>
            <div class="space-y-2 text-xs text-stone-500">
              <div class="flex items-center gap-2">
                <span class="w-5 h-5 rounded bg-brand inline-block flex-shrink-0"></span>
                外圈 = 大調（Major）
              </div>
              <div class="flex items-center gap-2">
                <span class="w-5 h-5 rounded bg-sage inline-block flex-shrink-0"></span>
                內圈 = 相對小調（Relative Minor）
              </div>
              <div class="flex items-center gap-2">
                <span class="w-5 h-5 rounded bg-brand inline-block flex-shrink-0"></span>
                I / IV / V = 主要和弦
              </div>
              <div class="flex items-center gap-2">
                <span class="w-5 h-5 rounded bg-sage/30 border border-sage/20 inline-block flex-shrink-0"></span>
                ii / iii / vi = 次要和弦
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
useHead({ title: '五度圈 - 音樂小工具 - Mmatching' })

const SVG_SIZE = 320
const CX = SVG_SIZE / 2
const CY = SVG_SIZE / 2
const R_OUTER = 148
const R_INNER = 100
const R_CENTER = 58

const MAJOR_KEYS = ['C','G','D','A','E','B','F#','Db','Ab','Eb','Bb','F']
const MINOR_KEYS = ['Am','Em','Bm','F#m','C#m','G#m','D#m','Bbm','Fm','Cm','Gm','Dm']
const ROMAN = ['I','ii','iii','IV','V','vi','vii°']

// Diatonic chord intervals from root
const DIATONIC_INTERVALS = [
  [0, 4, 7], [2, 5, 9], [4, 7, 11], [5, 9, 0],
  [7, 11, 2], [9, 0, 4], [11, 2, 5],
]
const CHORD_SUFFIXES = ['', 'm', 'm', '', '', 'm', '°']
const ALL_NOTES = ['C','C#','D','D#','E','F','F#','G','G#','A','A#','B']
const ENHARMONIC: Record<string, string> = {
  'C#': 'Db', 'D#': 'Eb', 'F#': 'Gb', 'G#': 'Ab', 'A#': 'Bb',
  'Db': 'C#', 'Eb': 'D#', 'Gb': 'F#', 'Ab': 'G#', 'Bb': 'A#',
}

function toSharp(note: string) {
  return ENHARMONIC[note] && !ALL_NOTES.includes(note) ? ENHARMONIC[note] : note
}

function rootIdx(note: string) {
  const idx = ALL_NOTES.indexOf(note)
  if (idx !== -1) return idx
  const sharp = ENHARMONIC[note]
  return sharp ? ALL_NOTES.indexOf(sharp) : 0
}

const selectedKey = ref<string | null>(null)

const relativeMinor = computed(() => {
  if (!selectedKey.value) return ''
  const i = MAJOR_KEYS.indexOf(selectedKey.value)
  return i !== -1 ? MINOR_KEYS[i] : ''
})

const diatonicChords = computed(() => {
  if (!selectedKey.value) return []
  const root = rootIdx(selectedKey.value)
  return DIATONIC_INTERVALS.map((_, degree) => {
    const noteIdx = (root + [0, 2, 4, 5, 7, 9, 11][degree]) % 12
    return ALL_NOTES[noteIdx] + CHORD_SUFFIXES[degree]
  })
})

const relatedKeys = computed(() => {
  if (!selectedKey.value) return []
  const i = MAJOR_KEYS.indexOf(selectedKey.value)
  const result = []
  const prev = MAJOR_KEYS[(i + 11) % 12]
  const next = MAJOR_KEYS[(i + 1) % 12]
  const parallel = selectedKey.value + 'm'
  result.push(prev, next, parallel)
  return result
})

function selectKey(key: string) {
  selectedKey.value = selectedKey.value === key ? null : key
}

function sectorPath(cx: number, cy: number, r1: number, r2: number, startDeg: number, endDeg: number) {
  const s = (startDeg - 90) * Math.PI / 180
  const e = (endDeg - 90) * Math.PI / 180
  const x1s = cx + r1 * Math.cos(s), y1s = cy + r1 * Math.sin(s)
  const x2s = cx + r2 * Math.cos(s), y2s = cy + r2 * Math.sin(s)
  const x2e = cx + r2 * Math.cos(e), y2e = cy + r2 * Math.sin(e)
  const x1e = cx + r1 * Math.cos(e), y1e = cy + r1 * Math.sin(e)
  return `M ${x1s} ${y1s} L ${x2s} ${y2s} A ${r2} ${r2} 0 0 1 ${x2e} ${y2e} L ${x1e} ${y1e} A ${r1} ${r1} 0 0 0 ${x1s} ${y1s} Z`
}

function textPos(cx: number, cy: number, r: number, angleDeg: number) {
  const rad = (angleDeg - 90) * Math.PI / 180
  return { x: cx + r * Math.cos(rad), y: cy + r * Math.sin(rad) }
}
</script>

<style scoped>
.text-charcoal { color: var(--color-charcoal); }
.bg-brand { background-color: var(--color-brand); }
.text-brand { color: var(--color-brand); }
.hover\:text-brand:hover { color: var(--color-brand); }
.hover\:border-brand:hover { border-color: var(--color-brand); }
.bg-sage { background-color: var(--color-sage); }
.bg-sage\/20 { background-color: rgba(122, 158, 142, 0.2); }
.bg-sage\/30 { background-color: rgba(122, 158, 142, 0.3); }
.border-sage\/20 { border-color: rgba(122, 158, 142, 0.2); }
.text-sage-dark { color: #4a7a68; }
.text-leather { color: var(--color-leather); }
</style>
