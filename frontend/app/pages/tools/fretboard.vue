<template>
  <div class="min-h-screen bg-almond animate-fade-in">
    <!-- Header -->
    <div class="bg-white border-b border-stone-300 pt-20 pb-6 px-6">
      <div class="max-w-5xl mx-auto flex items-center gap-4">
        <NuxtLink to="/tools" class="p-2 rounded-lg hover:bg-stone-100 transition text-stone-500 hover:text-charcoal">
          <UIcon name="i-lucide-arrow-left" class="w-5 h-5" />
        </NuxtLink>
        <div class="w-10 h-10 rounded-xl bg-leather flex items-center justify-center">
          <UIcon name="i-lucide-music" class="w-5 h-5 text-white" />
        </div>
        <div>
          <h1 class="text-xl font-bold text-charcoal">{{ instrument === 'guitar' ? '吉他' : 'Bass' }}指板</h1>
          <p class="text-xs text-stone-400">
            點擊格位查看音名，再次點擊取消 ·
            {{ instrument === 'guitar' ? '標準調音 E A D G B e（高→低）' : '標準調音 E A D G（低→高）' }}
          </p>
        </div>
      </div>
    </div>

    <div class="max-w-5xl mx-auto px-6 py-8">

      <!-- Instrument Toggle -->
      <div class="flex gap-1 bg-stone-100 rounded-xl p-1 w-fit mb-6">
        <button
          @click="switchInstrument('guitar')"
          class="px-5 py-2 text-sm font-bold rounded-lg transition-all flex items-center gap-2"
          :class="instrument === 'guitar' ? 'bg-white text-charcoal shadow-sm' : 'text-stone-500 hover:text-charcoal'"
        >
          <span>🎸</span> 吉他
        </button>
        <button
          @click="switchInstrument('bass')"
          class="px-5 py-2 text-sm font-bold rounded-lg transition-all flex items-center gap-2"
          :class="instrument === 'bass' ? 'bg-white text-charcoal shadow-sm' : 'text-stone-500 hover:text-charcoal'"
        >
          <span>🎸</span> Bass
        </button>
      </div>

      <!-- Fretboard -->
      <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-6 overflow-x-auto">
        <div :class="instrument === 'guitar' ? 'min-w-[620px]' : 'min-w-[580px]'">

          <!-- Fret number header -->
          <div class="flex gap-0 mb-1">
            <div class="w-10 text-right pr-2 text-[10px] font-bold text-stone-400">弦</div>
            <div v-for="fret in FRETS" :key="fret" class="flex-1 text-center text-[9px] text-stone-400 font-mono">
              {{ fret - 1 === 0 ? 'Open' : fret - 1 }}
            </div>
          </div>

          <!-- Fretboard rows -->
          <div
            v-for="(string, sIdx) in currentStrings"
            :key="string.name + sIdx"
            class="flex items-center"
          >
            <div class="w-10 text-right pr-2 text-xs font-bold text-stone-600">{{ string.name }}</div>
            <div
              v-for="fret in FRETS"
              :key="fret"
              class="flex-1 flex items-center justify-center cursor-pointer relative select-none"
              :class="[
                instrument === 'guitar' ? 'h-11' : 'h-12',
                'border-l border-stone-300',
                fret === FRETS ? 'border-r border-stone-300' : '',
                sIdx === 0 ? 'border-t-2 border-t-stone-700' : '',
                sIdx === currentStrings.length - 1 ? 'border-b-2 border-b-stone-700' : '',
              ]"
              style="background: linear-gradient(to bottom, transparent 47%, #d6d3d1 47%, #d6d3d1 53%, transparent 53%);"
              @click="toggleNote(sIdx, fret - 1)"
            >
              <!-- Nut -->
              <div v-if="fret === 1" class="absolute left-0 top-0 bottom-0 w-1.5 bg-stone-800 rounded-sm z-10"></div>

              <!-- Fret markers -->
              <div
                v-if="isMarkerDot(sIdx, fret - 1)"
                class="absolute w-3.5 h-3.5 rounded-full bg-stone-200 pointer-events-none"
              ></div>

              <!-- Note dot -->
              <div
                v-if="isNoteSelected(sIdx, fret - 1)"
                class="w-8 h-8 rounded-full flex items-center justify-center z-10 shadow-lg transition-all text-[9px] font-bold"
                :class="lastClickedNote?.string === sIdx && lastClickedNote?.fret === fret - 1
                  ? 'bg-brand text-white scale-110'
                  : 'bg-sage text-white'"
              >
                {{ getNoteAt(sIdx, fret - 1) }}
              </div>
            </div>
          </div>
        </div>

        <!-- Info bar -->
        <div class="mt-5 pt-5 border-t border-stone-200 flex items-center gap-4 min-h-[56px]">
          <template v-if="lastClickedNote">
            <div class="w-12 h-12 rounded-full bg-brand flex items-center justify-center text-white font-bold text-lg">
              {{ lastClickedNote.note }}
            </div>
            <div>
              <div class="text-base font-bold text-charcoal">{{ lastClickedNote.note }}</div>
              <div class="text-xs text-stone-400">
                第 {{ lastClickedNote.string + 1 }} 弦（{{ currentStrings[lastClickedNote.string].name }}弦）·
                {{ lastClickedNote.fret === 0 ? '空弦' : `第 ${lastClickedNote.fret} 格` }}
              </div>
            </div>
            <button
              @click="clearAll"
              class="ml-auto text-xs font-semibold text-stone-400 hover:text-red-500 transition flex items-center gap-1"
            >
              <UIcon name="i-lucide-x" class="w-3.5 h-3.5" />
              全部清除
            </button>
          </template>
          <p v-else class="text-sm text-stone-400">點擊格位查看音名，再次點擊同一格可取消選取</p>
        </div>
      </div>

      <!-- Legend -->
      <div class="mt-4 flex flex-wrap gap-5 text-xs text-stone-400">
        <span class="flex items-center gap-1.5">
          <span class="w-4 h-4 rounded-full inline-block bg-brand"></span> 最近點擊
        </span>
        <span class="flex items-center gap-1.5">
          <span class="w-4 h-4 rounded-full inline-block bg-sage"></span> 已選格位
        </span>
        <span class="flex items-center gap-1.5">
          <span class="w-4 h-4 rounded-full inline-block bg-stone-200"></span> 指板記號點
        </span>
        <span class="text-stone-300">· 點擊已選格位可取消選取</span>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
useHead({
  title: computed(() => `${instrument.value === 'guitar' ? '吉他' : 'Bass'}指板 - 音樂小工具 - Mmatching`)
})

const NOTES = ['C','C#','D','D#','E','F','F#','G','G#','A','A#','B']
const FRETS = 16

// ── Instrument ────────────────────────────────────────────────────────────────
const instrument = ref<'guitar' | 'bass'>('guitar')

const guitarStrings = [
  { name: 'e', midiBase: 64 }, // high e
  { name: 'B', midiBase: 59 },
  { name: 'G', midiBase: 55 },
  { name: 'D', midiBase: 50 },
  { name: 'A', midiBase: 45 },
  { name: 'E', midiBase: 40 }, // low E
]

// Bass standard tuning: G D A E (high to low, displayed top to bottom)
const bassStrings = [
  { name: 'G', midiBase: 43 }, // highest (G2)
  { name: 'D', midiBase: 38 }, // D2
  { name: 'A', midiBase: 33 }, // A1
  { name: 'E', midiBase: 28 }, // lowest (E1)
]

const currentStrings = computed(() => instrument.value === 'guitar' ? guitarStrings : bassStrings)

// Fret position dot markers (same positions for both guitar and bass)
// Single dot: 3, 5, 7, 9, 15  |  Double dot: 12
function isMarkerDot(sIdx: number, fret: number): boolean {
  if (fret === 0 || fret >= FRETS) return false
  const strings = currentStrings.value
  const lastIdx = strings.length - 1
  const midIdx = instrument.value === 'guitar' ? 2 : 1 // G string for guitar, D string for bass

  // Double dot at 12: top-quarter and bottom-quarter strings
  if (fret === 12) {
    return instrument.value === 'guitar'
      ? (sIdx === 1 || sIdx === 3)
      : (sIdx === 0 || sIdx === 2)
  }
  // Single dots at 3, 5, 7, 9, 15: middle string
  return [3, 5, 7, 9, 15].includes(fret) && sIdx === midIdx
}

// ── Note selection with toggle ────────────────────────────────────────────────
const selectedNotes = ref<Record<string, number>>({}) // `${instrument}:${sIdx}` → fret
const lastClickedNote = ref<{ note: string; string: number; fret: number } | null>(null)

function key(sIdx: number) {
  return `${instrument.value}:${sIdx}`
}

function getNoteAt(sIdx: number, fret: number) {
  return NOTES[(currentStrings.value[sIdx].midiBase + fret) % 12]
}

function isNoteSelected(sIdx: number, fret: number) {
  return selectedNotes.value[key(sIdx)] === fret
}

function toggleNote(sIdx: number, fret: number) {
  const k = key(sIdx)
  if (selectedNotes.value[k] === fret) {
    // Same note clicked again → deselect
    const updated = { ...selectedNotes.value }
    delete updated[k]
    selectedNotes.value = updated
    // If this was the lastClickedNote, clear it
    if (lastClickedNote.value?.string === sIdx && lastClickedNote.value?.fret === fret) {
      lastClickedNote.value = null
    }
  } else {
    // New note → select
    selectedNotes.value = { ...selectedNotes.value, [k]: fret }
    lastClickedNote.value = { note: getNoteAt(sIdx, fret), string: sIdx, fret }
  }
}

function clearAll() {
  // Only clear notes for the current instrument
  const updated = { ...selectedNotes.value }
  currentStrings.value.forEach((_, sIdx) => delete updated[key(sIdx)])
  selectedNotes.value = updated
  lastClickedNote.value = null
}

function switchInstrument(inst: 'guitar' | 'bass') {
  instrument.value = inst
  lastClickedNote.value = null
}
</script>

<style scoped>
.bg-brand { background-color: var(--color-brand); }
.bg-sage { background-color: var(--color-sage); }
.bg-leather { background-color: var(--color-leather); }
.text-charcoal { color: var(--color-charcoal); }
.text-leather { color: var(--color-leather); }
.hover\:text-charcoal:hover { color: var(--color-charcoal); }
</style>
