<template>
  <div class="min-h-screen bg-almond animate-fade-in">
    <!-- Header -->
    <div class="bg-white border-b border-stone-300 pt-20 pb-6 px-6">
      <div class="max-w-4xl mx-auto flex items-center gap-4">
        <NuxtLink to="/tools" class="p-2 rounded-lg hover:bg-stone-100 transition text-stone-500 hover:text-charcoal">
          <UIcon name="i-lucide-arrow-left" class="w-5 h-5" />
        </NuxtLink>
        <div class="w-10 h-10 rounded-xl bg-sage flex items-center justify-center">
          <UIcon name="i-lucide-grid-3x3" class="w-5 h-5 text-white" />
        </div>
        <div>
          <h1 class="text-xl font-bold text-charcoal">和弦生成器</h1>
          <p class="text-xs text-stone-400">選擇根音與和弦類型，查看指法圖與組成音</p>
        </div>
      </div>
    </div>

    <div class="max-w-4xl mx-auto px-6 py-8">
      <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-7">

        <!-- Selectors -->
        <div class="flex flex-col md:flex-row gap-6 mb-7">
          <!-- Root Note -->
          <div class="flex-1">
            <label class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-3 block">根音</label>
            <div class="flex flex-wrap gap-2">
              <button
                v-for="note in rootNotes" :key="note"
                @click="chordRoot = note"
                class="px-3.5 py-2 text-sm font-bold rounded-lg border transition"
                :class="chordRoot === note ? 'bg-brand text-white border-brand' : 'border-stone-200 text-stone-600 hover:border-brand hover:text-brand'"
              >{{ note }}</button>
            </div>
          </div>

          <!-- Quality -->
          <div>
            <label class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-3 block">和弦類型</label>
            <div class="flex flex-wrap gap-2">
              <button
                v-for="q in chordQualities" :key="q.key"
                @click="chordQuality = q.key"
                class="px-3.5 py-2 text-sm font-bold rounded-lg border transition"
                :class="chordQuality === q.key ? 'bg-sage text-white border-sage' : 'border-stone-200 text-stone-600 hover:border-sage hover:text-sage'"
              >{{ q.label }}</button>
            </div>
          </div>
        </div>

        <!-- Chord Display -->
        <div v-if="currentChord" class="border-t border-stone-200 pt-6 flex flex-col md:flex-row gap-8">

          <!-- SVG Diagram -->
          <div class="flex-shrink-0 text-center">
            <div class="mb-3">
              <span class="text-2xl font-bold text-charcoal">{{ chordRoot }}{{ currentChord.suffix }}</span>
              <span class="text-sm text-stone-400 ml-2">{{ currentChord.name }}</span>
            </div>
            <svg :width="chordDiagramW" :height="chordDiagramH" class="mx-auto">
              <text
                v-if="currentChord.baseFret > 1"
                :x="chordDiagramW - 8" :y="chordPad + chordFretH * 0.5"
                font-size="10" fill="#78716c" text-anchor="middle"
              >{{ currentChord.baseFret }}fr</text>

              <line v-for="f in 6" :key="'fret-' + f"
                :x1="chordPad" :y1="chordPad + (f - 1) * chordFretH"
                :x2="chordPad + 5 * chordStringW" :y2="chordPad + (f - 1) * chordFretH"
                stroke="#d6d3d1" :stroke-width="f === 1 ? 3 : 1"
              />
              <line v-for="s in 6" :key="'str-' + s"
                :x1="chordPad + (s - 1) * chordStringW" :y1="chordPad"
                :x2="chordPad + (s - 1) * chordStringW" :y2="chordPad + 5 * chordFretH"
                stroke="#a8a29e" stroke-width="1"
              />

              <g v-for="(fret, sIdx) in currentChord.frets" :key="'dot-' + sIdx">
                <text v-if="fret === -1"
                  :x="chordPad + sIdx * chordStringW" :y="chordPad - 8"
                  font-size="12" fill="#ef4444" text-anchor="middle" font-weight="bold"
                >×</text>
                <circle v-else-if="fret === 0"
                  :cx="chordPad + sIdx * chordStringW" :cy="chordPad - 9"
                  r="5" fill="none" stroke="#78716c" stroke-width="1.5"
                />
                <circle v-else
                  :cx="chordPad + sIdx * chordStringW"
                  :cy="chordPad + (fret - 0.5) * chordFretH"
                  r="9"
                  :fill="sIdx === currentChord.rootString ? 'var(--color-brand)' : 'var(--color-charcoal)'"
                />
                <text v-if="fret > 0"
                  :x="chordPad + sIdx * chordStringW"
                  :y="chordPad + (fret - 0.5) * chordFretH + 4"
                  font-size="9" fill="white" text-anchor="middle"
                >{{ currentChord.fingers ? currentChord.fingers[sIdx] || '' : '' }}</text>
              </g>

              <rect v-if="currentChord.barre"
                :x="chordPad + currentChord.barre.fromString * chordStringW - 9"
                :y="chordPad + (currentChord.barre.fret - 0.5) * chordFretH - 9"
                :width="(currentChord.barre.toString - currentChord.barre.fromString) * chordStringW + 18"
                height="18" rx="9" fill="var(--color-charcoal)"
              />

              <text v-for="(sName, sIdx) in ['E','A','D','G','B','e']" :key="'sl-' + sIdx"
                :x="chordPad + sIdx * chordStringW" :y="chordPad + 5 * chordFretH + 14"
                font-size="9" fill="#a8a29e" text-anchor="middle"
              >{{ sName }}</text>
            </svg>
          </div>

          <!-- Info Panel -->
          <div class="flex-1">
            <div class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-3">組成音</div>
            <div class="flex flex-wrap gap-2 mb-6">
              <span
                v-for="note in currentChord.notes" :key="note"
                class="px-4 py-2 rounded-full text-sm font-bold"
                :class="note === chordRoot ? 'bg-brand text-white' : 'bg-stone-100 text-stone-700'"
              >{{ note }}</span>
            </div>

            <div class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-3">各弦按法</div>
            <div class="grid grid-cols-6 gap-2">
              <div v-for="(fret, sIdx) in currentChord.frets" :key="'info-' + sIdx" class="text-center">
                <div class="text-[10px] text-stone-400 mb-1.5 font-bold">{{ ['E','A','D','G','B','e'][sIdx] }}</div>
                <div
                  class="w-9 h-9 rounded-full mx-auto flex items-center justify-center text-xs font-bold"
                  :class="fret === -1 ? 'bg-red-50 text-red-500 border border-red-100' : fret === 0 ? 'bg-stone-100 text-stone-600' : 'bg-charcoal text-almond'"
                >{{ fret === -1 ? '×' : fret === 0 ? 'O' : fret }}</div>
                <div class="text-[9px] text-stone-400 mt-1">
                  {{ fret > 0 ? getNoteAtFret(['E','A','D','G','B','E'][sIdx], fret + (currentChord.baseFret - 1)) : '' }}
                </div>
              </div>
            </div>
          </div>
        </div>

        <div v-else class="text-center py-10 text-stone-400 text-sm">
          選擇根音與和弦類型以顯示指法
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
useHead({ title: '和弦生成器 - 音樂小工具 - Mmatching' })

const NOTES = ['C','C#','D','D#','E','F','F#','G','G#','A','A#','B']
const rootNotes = NOTES
const chordRoot = ref('C')
const chordQuality = ref('major')

const chordQualities = [
  { key: 'major', label: 'Major' },
  { key: 'minor', label: 'Minor' },
  { key: '7', label: '7th' },
  { key: 'm7', label: 'm7' },
  { key: 'maj7', label: 'maj7' },
  { key: 'sus2', label: 'sus2' },
  { key: 'sus4', label: 'sus4' },
]

const chordPad = 20
const chordFretH = 26
const chordStringW = 22
const chordDiagramW = chordPad * 2 + 5 * chordStringW
const chordDiagramH = chordPad + 5 * chordFretH + 20

const chordDatabase: Record<string, Record<string, any>> = {
  C: {
    major: { frets: [-1,3,2,0,1,0], baseFret: 1, fingers: [null,3,2,null,1,null], notes: ['C','E','G'], rootString: 1, suffix: '', name: 'C Major' },
    minor: { frets: [-1,3,5,5,4,3], baseFret: 1, fingers: [null,1,3,4,2,1], notes: ['C','Eb','G'], barre: { fret: 1, fromString: 0, toString: 5 }, rootString: 1, suffix: 'm', name: 'C Minor' },
    '7': { frets: [-1,3,2,3,1,0], baseFret: 1, fingers: [null,3,2,4,1,null], notes: ['C','E','G','Bb'], rootString: 1, suffix: '7', name: 'C7' },
    'm7': { frets: [-1,3,5,3,4,3], baseFret: 1, fingers: [null,2,4,1,3,1], notes: ['C','Eb','G','Bb'], barre: { fret: 1, fromString: 0, toString: 5 }, rootString: 1, suffix: 'm7', name: 'Cm7' },
    'maj7': { frets: [-1,3,2,0,0,0], baseFret: 1, fingers: [null,3,2,null,null,null], notes: ['C','E','G','B'], rootString: 1, suffix: 'maj7', name: 'Cmaj7' },
    sus2: { frets: [-1,3,0,0,3,3], baseFret: 1, fingers: [null,2,null,null,3,4], notes: ['C','D','G'], rootString: 1, suffix: 'sus2', name: 'Csus2' },
    sus4: { frets: [-1,3,3,0,1,1], baseFret: 1, fingers: [null,3,4,null,1,1], notes: ['C','F','G'], rootString: 1, suffix: 'sus4', name: 'Csus4' },
  },
  G: {
    major: { frets: [3,2,0,0,0,3], baseFret: 1, fingers: [2,1,null,null,null,3], notes: ['G','B','D'], rootString: 0, suffix: '', name: 'G Major' },
    minor: { frets: [3,5,5,3,3,3], baseFret: 1, fingers: [1,3,4,1,1,1], notes: ['G','Bb','D'], barre: { fret: 1, fromString: 0, toString: 5 }, rootString: 0, suffix: 'm', name: 'G Minor' },
    '7': { frets: [3,2,0,0,0,1], baseFret: 1, fingers: [3,2,null,null,null,1], notes: ['G','B','D','F'], rootString: 0, suffix: '7', name: 'G7' },
    'm7': { frets: [3,5,3,3,3,3], baseFret: 1, fingers: [1,3,1,1,1,1], notes: ['G','Bb','D','F'], barre: { fret: 1, fromString: 0, toString: 5 }, rootString: 0, suffix: 'm7', name: 'Gm7' },
    'maj7': { frets: [3,2,0,0,0,2], baseFret: 1, fingers: [3,2,null,null,null,1], notes: ['G','B','D','F#'], rootString: 0, suffix: 'maj7', name: 'Gmaj7' },
    sus2: { frets: [3,0,0,0,3,3], baseFret: 1, fingers: [2,null,null,null,3,4], notes: ['G','A','D'], rootString: 0, suffix: 'sus2', name: 'Gsus2' },
    sus4: { frets: [3,3,0,0,1,3], baseFret: 1, fingers: [3,4,null,null,1,3], notes: ['G','C','D'], rootString: 0, suffix: 'sus4', name: 'Gsus4' },
  },
  D: {
    major: { frets: [-1,-1,0,2,3,2], baseFret: 1, fingers: [null,null,null,1,3,2], notes: ['D','F#','A'], rootString: 2, suffix: '', name: 'D Major' },
    minor: { frets: [-1,-1,0,2,3,1], baseFret: 1, fingers: [null,null,null,2,3,1], notes: ['D','F','A'], rootString: 2, suffix: 'm', name: 'D Minor' },
    '7': { frets: [-1,-1,0,2,1,2], baseFret: 1, fingers: [null,null,null,2,1,3], notes: ['D','F#','A','C'], rootString: 2, suffix: '7', name: 'D7' },
    'm7': { frets: [-1,-1,0,2,1,1], baseFret: 1, fingers: [null,null,null,2,1,1], notes: ['D','F','A','C'], rootString: 2, suffix: 'm7', name: 'Dm7' },
    'maj7': { frets: [-1,-1,0,2,2,2], baseFret: 1, fingers: [null,null,null,1,2,3], notes: ['D','F#','A','C#'], rootString: 2, suffix: 'maj7', name: 'Dmaj7' },
    sus2: { frets: [-1,-1,0,2,3,0], baseFret: 1, fingers: [null,null,null,1,2,null], notes: ['D','E','A'], rootString: 2, suffix: 'sus2', name: 'Dsus2' },
    sus4: { frets: [-1,-1,0,2,3,3], baseFret: 1, fingers: [null,null,null,1,2,3], notes: ['D','G','A'], rootString: 2, suffix: 'sus4', name: 'Dsus4' },
  },
  A: {
    major: { frets: [-1,0,2,2,2,0], baseFret: 1, fingers: [null,null,1,2,3,null], notes: ['A','C#','E'], rootString: 1, suffix: '', name: 'A Major' },
    minor: { frets: [-1,0,2,2,1,0], baseFret: 1, fingers: [null,null,2,3,1,null], notes: ['A','C','E'], rootString: 1, suffix: 'm', name: 'A Minor' },
    '7': { frets: [-1,0,2,0,2,0], baseFret: 1, fingers: [null,null,2,null,3,null], notes: ['A','C#','E','G'], rootString: 1, suffix: '7', name: 'A7' },
    'm7': { frets: [-1,0,2,0,1,0], baseFret: 1, fingers: [null,null,2,null,1,null], notes: ['A','C','E','G'], rootString: 1, suffix: 'm7', name: 'Am7' },
    'maj7': { frets: [-1,0,2,1,2,0], baseFret: 1, fingers: [null,null,2,1,3,null], notes: ['A','C#','E','G#'], rootString: 1, suffix: 'maj7', name: 'Amaj7' },
    sus2: { frets: [-1,0,2,2,0,0], baseFret: 1, fingers: [null,null,1,2,null,null], notes: ['A','B','E'], rootString: 1, suffix: 'sus2', name: 'Asus2' },
    sus4: { frets: [-1,0,2,2,3,0], baseFret: 1, fingers: [null,null,1,2,3,null], notes: ['A','D','E'], rootString: 1, suffix: 'sus4', name: 'Asus4' },
  },
  E: {
    major: { frets: [0,2,2,1,0,0], baseFret: 1, fingers: [null,2,3,1,null,null], notes: ['E','G#','B'], rootString: 0, suffix: '', name: 'E Major' },
    minor: { frets: [0,2,2,0,0,0], baseFret: 1, fingers: [null,2,3,null,null,null], notes: ['E','G','B'], rootString: 0, suffix: 'm', name: 'E Minor' },
    '7': { frets: [0,2,0,1,0,0], baseFret: 1, fingers: [null,2,null,1,null,null], notes: ['E','G#','B','D'], rootString: 0, suffix: '7', name: 'E7' },
    'm7': { frets: [0,2,0,0,0,0], baseFret: 1, fingers: [null,2,null,null,null,null], notes: ['E','G','B','D'], rootString: 0, suffix: 'm7', name: 'Em7' },
    'maj7': { frets: [0,2,1,1,0,0], baseFret: 1, fingers: [null,3,1,2,null,null], notes: ['E','G#','B','D#'], rootString: 0, suffix: 'maj7', name: 'Emaj7' },
    sus2: { frets: [0,2,4,4,0,0], baseFret: 1, fingers: [null,1,3,4,null,null], notes: ['E','F#','B'], rootString: 0, suffix: 'sus2', name: 'Esus2' },
    sus4: { frets: [0,2,2,2,0,0], baseFret: 1, fingers: [null,1,2,3,null,null], notes: ['E','A','B'], rootString: 0, suffix: 'sus4', name: 'Esus4' },
  },
  F: {
    major: { frets: [1,3,3,2,1,1], baseFret: 1, fingers: [1,3,4,2,1,1], notes: ['F','A','C'], barre: { fret: 1, fromString: 0, toString: 5 }, rootString: 0, suffix: '', name: 'F Major' },
    minor: { frets: [1,3,3,1,1,1], baseFret: 1, fingers: [1,3,4,1,1,1], notes: ['F','Ab','C'], barre: { fret: 1, fromString: 0, toString: 5 }, rootString: 0, suffix: 'm', name: 'F Minor' },
    '7': { frets: [1,3,1,2,1,1], baseFret: 1, fingers: [1,3,1,2,1,1], notes: ['F','A','C','Eb'], barre: { fret: 1, fromString: 0, toString: 5 }, rootString: 0, suffix: '7', name: 'F7' },
    'm7': { frets: [1,3,1,1,1,1], baseFret: 1, fingers: [1,3,1,1,1,1], notes: ['F','Ab','C','Eb'], barre: { fret: 1, fromString: 0, toString: 5 }, rootString: 0, suffix: 'm7', name: 'Fm7' },
    'maj7': { frets: [-1,-1,3,2,1,0], baseFret: 1, fingers: [null,null,3,2,1,null], notes: ['F','A','C','E'], rootString: 2, suffix: 'maj7', name: 'Fmaj7' },
    sus2: { frets: [1,3,3,0,1,1], baseFret: 1, fingers: [1,3,4,null,1,1], notes: ['F','G','C'], barre: { fret: 1, fromString: 0, toString: 5 }, rootString: 0, suffix: 'sus2', name: 'Fsus2' },
    sus4: { frets: [1,3,3,3,1,1], baseFret: 1, fingers: [1,2,3,4,1,1], notes: ['F','Bb','C'], barre: { fret: 1, fromString: 0, toString: 5 }, rootString: 0, suffix: 'sus4', name: 'Fsus4' },
  },
}

const barreShapes: Record<string, Record<string, number[]>> = {
  Eshape: {
    major: [1,3,3,2,1,1], minor: [1,3,3,1,1,1], '7': [1,3,1,2,1,1],
    'm7': [1,3,1,1,1,1], 'maj7': [1,3,2,1,1,0], sus2: [1,3,3,0,1,1], sus4: [1,3,3,3,1,1],
  },
  Ashape: {
    major: [-1,1,3,3,3,1], minor: [-1,1,3,3,2,1], '7': [-1,1,3,1,3,1],
    'm7': [-1,1,3,1,2,1], 'maj7': [-1,1,3,2,3,0], sus2: [-1,1,3,3,1,1], sus4: [-1,1,3,3,4,1],
  },
}

function getChordNotes(root: string, quality: string): string[] {
  const rootIdx = NOTES.indexOf(root)
  const intervals: Record<string, number[]> = {
    major: [0,4,7], minor: [0,3,7], '7': [0,4,7,10], 'm7': [0,3,7,10],
    'maj7': [0,4,7,11], sus2: [0,2,7], sus4: [0,5,7],
  }
  return (intervals[quality] ?? intervals.major).map(i => NOTES[(rootIdx + i) % 12])
}

function getChordForRoot(root: string, quality: string): any {
  if (chordDatabase[root]?.[quality]) return chordDatabase[root][quality]

  const rootIdx = NOTES.indexOf(root)
  const eRoots = ['E','F','F#','G','G#','A']
  if (eRoots.includes(root)) {
    const baseFret = (rootIdx - NOTES.indexOf('E') + 12) % 12
    const frets = barreShapes.Eshape[quality] ?? barreShapes.Eshape.major
    return {
      frets, baseFret: baseFret === 0 ? 1 : baseFret,
      notes: getChordNotes(root, quality),
      barre: baseFret > 0 ? { fret: 1, fromString: 0, toString: 5 } : undefined,
      rootString: 0,
      suffix: quality === 'major' ? '' : quality === 'minor' ? 'm' : quality,
      name: `${root} ${chordQualities.find(q => q.key === quality)?.label ?? quality}`,
    }
  } else {
    const baseFret = (rootIdx - NOTES.indexOf('A') + 12) % 12
    const frets = barreShapes.Ashape[quality] ?? barreShapes.Ashape.major
    return {
      frets, baseFret: baseFret === 0 ? 1 : baseFret,
      notes: getChordNotes(root, quality),
      barre: baseFret > 0 ? { fret: 1, fromString: 1, toString: 5 } : undefined,
      rootString: 1,
      suffix: quality === 'major' ? '' : quality === 'minor' ? 'm' : quality,
      name: `${root} ${chordQualities.find(q => q.key === quality)?.label ?? quality}`,
    }
  }
}

const currentChord = computed(() => getChordForRoot(chordRoot.value, chordQuality.value))

function getNoteAtFret(openNote: string, fret: number) {
  const idx = NOTES.indexOf(openNote)
  return idx === -1 ? '' : NOTES[(idx + fret) % 12]
}
</script>

<style scoped>
.bg-brand { background-color: var(--color-brand); }
.border-brand { border-color: var(--color-brand); }
.hover\:border-brand:hover { border-color: var(--color-brand); }
.hover\:text-brand:hover { color: var(--color-brand); }
.bg-sage { background-color: var(--color-sage); }
.text-sage { color: var(--color-sage); }
.border-sage { border-color: var(--color-sage); }
.hover\:border-sage:hover { border-color: var(--color-sage); }
.hover\:text-sage:hover { color: var(--color-sage); }
.bg-charcoal { background-color: var(--color-charcoal); }
.text-almond { color: var(--color-almond); }
.text-charcoal { color: var(--color-charcoal); }
.bg-leather { background-color: var(--color-leather); }
.hover\:text-charcoal:hover { color: var(--color-charcoal); }
</style>
