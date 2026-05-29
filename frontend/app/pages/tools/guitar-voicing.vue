<script setup lang="ts">
useHead({ title: '吉他和弦配置 - 音樂小工具 - Mmatching' })

type Mode    = 'rhythm' | 'lead'
type Quality = 'major' | 'minor' | '7' | 'm7' | 'maj7' | 'sus2' | 'sus4' | '9' | 'add9' | 'm9'

// Open string note (semitone from C=0)
const OPEN_NOTES = [4, 9, 2, 7, 11, 4] // str6(E) str5(A) str4(D) str3(G) str2(B) str1(e)

const NOTE_MAP: Record<string, number> = {
  C:0,'C#':1,Db:1,D:2,'D#':3,Eb:3,E:4,F:5,'F#':6,Gb:6,G:7,'G#':8,Ab:8,A:9,'A#':10,Bb:10,B:11,
}

const QUALITY_ALIASES: Record<string, Quality> = {
  '':'major', M:'major', maj:'major', major:'major',
  m:'minor', min:'minor', minor:'minor',
  '7':'7', dom7:'7',
  m7:'m7', min7:'m7',
  maj7:'maj7', M7:'maj7',
  sus2:'sus2',
  sus4:'sus4', sus:'sus4',
  '9':'9', dom9:'9',
  add9:'add9', add2:'add9',
  m9:'m9', min9:'m9',
}

interface ShapeDef {
  rootStr:  number
  label:    string
  category: 'rhythm' | 'lead' | 'both'
  offsets:  Partial<Record<Quality, (number | null)[]>>
}

// Offsets: index 0 = str6 (low E) … 5 = str1 (high e). null = mute.
// Offset value = frets above baseFret.
const SHAPES: Record<string, ShapeDef> = {
  E: {
    rootStr: 0, label: 'E 型（6弦根音）', category: 'rhythm',
    offsets: {
      major:  [0,  2,  2,  1,  0,  0],
      minor:  [0,  2,  2,  0,  0,  0],
      '7':    [0,  2,  0,  1,  0,  0],
      'm7':   [0,  2,  0,  0,  0,  0],
      'maj7': [0,  2,  1,  1,  0,  0],
      'sus2': [0,  2,  4,  4,  0,  0],
      'sus4': [0,  2,  2,  2,  0,  0],
      // 9th = root+2 always lands on str1+2 for E-shape
      '9':    [0,  2,  0,  1,  0,  2],
      'add9': [0,  2,  2,  1,  0,  2],
      'm9':   [0,  2,  0,  0,  0,  2],
    }
  },
  A: {
    rootStr: 1, label: 'A 型（5弦根音）', category: 'rhythm',
    offsets: {
      major:  [null, 0, 2, 2, 2, 0],
      minor:  [null, 0, 2, 2, 1, 0],
      '7':    [null, 0, 2, 0, 2, 0],
      'm7':   [null, 0, 2, 0, 1, 0],
      'maj7': [null, 0, 2, 1, 2, 0],
      'sus2': [null, 0, 2, 2, 0, 0],
      'sus4': [null, 0, 2, 2, 3, 0],
      // 9: root,5th,9th(str3+4),M3(str2+2),b7(str1+3)
      '9':    [null, 0, 2, 4, 2, 3],
      // add9: root,5th,9th(str3+4),M3(str2+2),5th
      'add9': [null, 0, 2, 4, 2, 0],
      // m9: root,5th,9th(str3+4),m3(str2+1),5th
      'm9':   [null, 0, 2, 4, 1, 0],
    }
  },
  D: {
    rootStr: 2, label: 'D 型（4弦根音）', category: 'both',
    offsets: {
      major:  [null, null, 0, 2, 3, 2],
      minor:  [null, null, 0, 2, 3, 1],
      '7':    [null, null, 0, 2, 1, 2],
      'm7':   [null, null, 0, 2, 1, 1],
      'maj7': [null, null, 0, 2, 2, 2],
      'sus2': [null, null, 0, 2, 3, 0],
      'sus4': [null, null, 0, 2, 3, 3],
      // str1 offset=0 always = root+2 = 9th for D-shape (e open=4, D open=2, diff=2)
      '9':    [null, null, 0, 2, 1, 0],
      'add9': [null, null, 0, 2, 3, 0],
      'm9':   [null, null, 0, 2, 1, 0],
    }
  },
  G: {
    rootStr: 3, label: '高把位三和弦（3-1弦）', category: 'lead',
    offsets: {
      major:  [null, null, null, 0,  0, -2],
      minor:  [null, null, null, 0, -1, -2],
      '7':    [null, null, null, 0,  0,  1],
      'm7':   [null, null, null, 0, -1,  1],
      'maj7': [null, null, null, 0,  0,  2],
      'sus2': [null, null, null, 0, -2, -2],
      'sus4': [null, null, null, 0,  1, -2],
      // 9/add9/m9 approximate as 7/major/m7 for G-shape (B-string interval math)
      '9':    [null, null, null, 0,  0,  1],
      'add9': [null, null, null, 0,  0, -2],
      'm9':   [null, null, null, 0, -1,  1],
    }
  },
}

// Quality fallback chain (for shapes that don't define a quality)
const QUALITY_FALLBACK: Partial<Record<Quality, Quality>> = {
  '9': '7', add9: 'major', m9: 'm7',
}

// Related chord suggestions per quality
const RELATED: Record<Quality, { label: string; quality: Quality }[]> = {
  major:  [{ label: 'maj7', quality: 'maj7' }, { label: '7', quality: '7' }, { label: 'add9', quality: 'add9' }, { label: 'sus2', quality: 'sus2' }, { label: 'sus4', quality: 'sus4' }],
  minor:  [{ label: 'm7',  quality: 'm7'   }, { label: 'm9', quality: 'm9' }, { label: 'sus2', quality: 'sus2' }, { label: 'sus4', quality: 'sus4' }],
  '7':    [{ label: '9',   quality: '9'    }, { label: 'maj7', quality: 'maj7' }, { label: 'sus4', quality: 'sus4' }],
  'm7':   [{ label: 'm9',  quality: 'm9'   }, { label: 'minor', quality: 'minor' }, { label: 'sus4', quality: 'sus4' }],
  'maj7': [{ label: 'add9', quality: 'add9' }, { label: 'major', quality: 'major' }],
  'sus2': [{ label: 'major', quality: 'major' }, { label: 'sus4', quality: 'sus4' }],
  'sus4': [{ label: 'major', quality: 'major' }, { label: '7', quality: '7' }, { label: 'sus2', quality: 'sus2' }],
  '9':    [{ label: '7',   quality: '7'    }, { label: 'add9', quality: 'add9' }],
  'add9': [{ label: 'major', quality: 'major' }, { label: 'maj7', quality: 'maj7' }],
  'm9':   [{ label: 'm7',  quality: 'm7'   }, { label: 'minor', quality: 'minor' }],
}

// ── SVG constants ─────────────────────────────────────────
const PAD    = 22
const FRET_H = 28
const STR_W  = 22
const FR_PAD = 26                           // extra right padding for "fr" label
const DIAG_W = PAD * 2 + 5 * STR_W + FR_PAD  // 198px total
const DIAG_H = PAD + 5 * FRET_H + 22
const FR_X   = PAD + 5 * STR_W + 6         // fr label left edge (well clear of barre)

// ── Types ─────────────────────────────────────────────────
interface Voicing {
  frets:      number[]
  baseFret:   number
  barre:      { fret: number; from: number; to: number } | null
  shapeLabel: string
  position:   string
  noteLabels: string[]
}

const NOTE_DISPLAY = ['C','C#','D','Eb','E','F','F#','G','Ab','A','Bb','B']

function noteAt(si: number, absFret: number) {
  return absFret < 0 ? '' : NOTE_DISPLAY[(OPEN_NOTES[si] + absFret) % 12]
}

function buildVoicing(noteIdx: number, quality: Quality, shapeKey: string): Voicing | null {
  const shape = SHAPES[shapeKey]
  if (!shape) return null

  // Resolve offsets with fallback
  const offsets: (number | null)[] =
    shape.offsets[quality] ??
    shape.offsets[QUALITY_FALLBACK[quality] as Quality ?? 'major'] ??
    shape.offsets.major!

  const openNote = OPEN_NOTES[shape.rootStr]
  let baseFret   = ((noteIdx - openNote) % 12 + 12) % 12

  // Adjust for negative offsets (G-shape high triads)
  const nums   = offsets.filter((o): o is number => o !== null)
  const minOff = nums.length ? Math.min(...nums) : 0
  if (baseFret + minOff < 0) baseFret += 12

  // Absolute frets
  const abs    = offsets.map(o => o === null ? -1 : baseFret + o)
  const played = abs.filter(f => f > 0)
  if (!played.length) return null
  if (baseFret > 14 || Math.max(...played) > 16) return null

  // Display window (lowest non-open fret = visual row 1)
  const dispBase = Math.min(...played)
  const frets    = abs.map(f => f === -1 ? -1 : f === 0 ? 0 : f - dispBase + 1)

  // Barre (multiple strings at offset 0 when baseFret > 0)
  let barre: Voicing['barre'] = null
  if (baseFret > 0) {
    const barreIdxs = offsets.map((o, i) => ({ o, i })).filter(x => x.o === 0).map(x => x.i)
    if (barreIdxs.length >= 2)
      barre = { fret: 1, from: Math.min(...barreIdxs), to: Math.max(...barreIdxs) }
  }

  return {
    frets,
    baseFret: dispBase,
    barre,
    shapeLabel: shape.label,
    position:   baseFret === 0 ? '開放把位' : `第 ${dispBase} 格`,
    noteLabels: abs.map((f, si) => noteAt(si, f)),
  }
}

// ── Parse ─────────────────────────────────────────────────
function parseChord(raw: string): { root: string; quality: Quality; display: string } | null {
  const m = raw.match(/^([A-G][#b]?)(.*)$/)
  if (!m) return null
  const enharmonic: Record<string, string> = { Db:'C#', Eb:'D#', Gb:'F#', Ab:'G#', Bb:'A#' }
  const root    = enharmonic[m[1]] ?? m[1]
  if (NOTE_MAP[root] === undefined) return null
  const quality = QUALITY_ALIASES[m[2].trim()] ?? 'major'
  return { root, quality, display: raw }
}

// ── State ─────────────────────────────────────────────────
const inputText  = ref('Am F C G')
const mode       = ref<Mode>('rhythm')
const parseError = ref('')

interface ChordEntry {
  key:      string
  display:  string
  root:     string
  quality:  Quality
  voicings: (Voicing | null)[]
}

const chords = ref<ChordEntry[]>([])

// expanded related chord per chord key
const expandedRelated = ref<Record<string, Quality | null>>({})

function getShapeKeys(): string[] {
  return mode.value === 'rhythm' ? ['E', 'A', 'D'] : ['D', 'G']
}

function getVoicings(noteIdx: number, quality: Quality) {
  return getShapeKeys().map(sk => buildVoicing(noteIdx, quality, sk))
}

function process() {
  parseError.value    = ''
  expandedRelated.value = {}
  const tokens = inputText.value.trim().split(/[\s\-|,\/]+/).filter(Boolean)
  if (!tokens.length) { chords.value = []; return }

  const results: ChordEntry[] = []
  for (const [i, token] of tokens.entries()) {
    const parsed = parseChord(token)
    if (!parsed) { parseError.value = `無法辨識和弦：${token}`; continue }
    const noteIdx = NOTE_MAP[parsed.root]
    results.push({
      key:      `${token}-${i}`,
      ...parsed,
      voicings: getVoicings(noteIdx, parsed.quality),
    })
  }
  chords.value = results
}

function toggleRelated(key: string, quality: Quality) {
  expandedRelated.value[key] = expandedRelated.value[key] === quality ? null : quality
}

function relatedVoicings(chord: ChordEntry, quality: Quality) {
  return getVoicings(NOTE_MAP[chord.root], quality)
}

watch([inputText, mode], process, { immediate: true })

const examples = [
  { label: '流行 I-V-vi-IV', value: 'C G Am F'   },
  { label: '爵士 ii-V-I',   value: 'Dm7 G7 Cmaj7' },
  { label: '藍調',          value: 'A7 D7 E7'     },
  { label: '小調進行',      value: 'Am G F E'     },
]

// Quality display name
function qLabel(q: Quality) {
  const map: Record<Quality, string> = {
    major:'Major', minor:'Minor', '7':'7th', m7:'m7', maj7:'maj7',
    sus2:'sus2', sus4:'sus4', '9':'9th', add9:'add9', m9:'m9',
  }
  return map[q] ?? q
}
</script>

<template>
  <div class="min-h-screen bg-almond animate-fade-in">

    <!-- Header -->
    <div class="bg-white border-b border-stone-300 pt-20 pb-6 px-6">
      <div class="max-w-5xl mx-auto flex items-center gap-4">
        <NuxtLink to="/tools" class="p-2 rounded-lg hover:bg-stone-100 transition text-stone-500 hover:text-charcoal">
          <UIcon name="i-lucide-arrow-left" class="w-5 h-5" />
        </NuxtLink>
        <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: var(--color-leather)">
          <UIcon name="i-lucide-music-2" class="w-5 h-5 text-white" />
        </div>
        <div>
          <h1 class="text-xl font-bold text-charcoal">吉他和弦配置</h1>
          <p class="text-xs text-stone-400">輸入和弦進行，依主 / 副吉他角色推算多組指法，並可快速試試相關變化和弦</p>
        </div>
      </div>
    </div>

    <div class="max-w-5xl mx-auto px-6 py-8 space-y-6">

      <!-- Controls -->
      <div class="bg-white rounded-2xl border border-stone-200 p-6 space-y-5">

        <div>
          <label class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-2 block">和弦進行</label>
          <input
            v-model="inputText"
            class="w-full px-4 py-3 rounded-xl border border-stone-200 text-charcoal font-mono text-base focus:outline-none focus:border-stone-400 transition"
            placeholder="例如：Am F C G"
          />
          <p v-if="parseError" class="text-xs text-red-500 mt-1.5">⚠ {{ parseError }}</p>
          <p class="text-xs text-stone-400 mt-1.5">
            空格 / - / 逗號分隔。支援：major · m · 7 · m7 · maj7 · sus2 · sus4 · 9 · add9 · m9
          </p>
        </div>

        <!-- Quick examples -->
        <div class="flex flex-wrap gap-2">
          <button
            v-for="ex in examples" :key="ex.label"
            class="px-3 py-1.5 text-xs font-medium rounded-lg border border-stone-200 text-stone-500 hover:border-stone-400 hover:text-charcoal transition"
            @click="inputText = ex.value"
          >{{ ex.label }}</button>
        </div>

        <!-- Mode -->
        <div>
          <label class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-2.5 block">吉他角色</label>
          <div class="flex rounded-xl overflow-hidden border border-stone-200 w-fit text-sm">
            <button
              v-for="opt in [
                { key: 'rhythm', label: '副吉他', desc: '3 種配置：6弦 / 5弦 / 4弦根音' },
                { key: 'lead',   label: '主吉他', desc: '2 種配置：4弦根音 / 高把位三和弦' },
              ]"
              :key="opt.key"
              class="px-6 py-3 font-semibold transition-all text-left"
              :class="mode === opt.key ? 'bg-charcoal text-almond' : 'bg-white text-stone-500 hover:bg-stone-50'"
              @click="mode = opt.key as Mode"
            >
              <div>{{ opt.label }}</div>
              <div class="text-[10px] font-normal mt-0.5" :class="mode === opt.key ? 'opacity-60' : 'opacity-40'">{{ opt.desc }}</div>
            </button>
          </div>
        </div>
      </div>

      <!-- Results -->
      <div v-if="chords.length" class="space-y-5">
        <div
          v-for="chord in chords"
          :key="chord.key"
          class="bg-white rounded-2xl border border-stone-200 overflow-hidden"
        >
          <!-- Chord header -->
          <div class="flex items-center gap-3 px-6 py-4 border-b border-stone-100 bg-stone-50">
            <span class="text-2xl font-bold text-charcoal tracking-tight">{{ chord.display }}</span>
            <span class="text-xs px-2 py-0.5 rounded-full bg-stone-200 text-stone-600 font-semibold">
              {{ qLabel(chord.quality) }}
            </span>
            <span class="text-xs text-stone-400 ml-auto">{{ chord.voicings.filter(Boolean).length }} 組</span>
          </div>

          <!-- Main voicings -->
          <div class="px-6 pt-6 pb-4 flex flex-wrap gap-7">
            <VoicingCard
              v-for="(voicing, vi) in chord.voicings"
              :key="vi"
              :voicing="voicing"
              :pad="PAD" :fret-h="FRET_H" :str-w="STR_W" :diag-w="DIAG_W" :diag-h="DIAG_H" :fr-x="FR_X"
            />
          </div>

          <!-- Related chord suggestions -->
          <div class="px-6 pb-5 border-t border-stone-100 pt-4">
            <span class="text-[10px] font-bold text-stone-400 uppercase tracking-wider mr-3">試試看</span>
            <span class="inline-flex flex-wrap gap-2">
              <button
                v-for="rel in RELATED[chord.quality]"
                :key="rel.quality"
                class="px-2.5 py-1 text-xs font-semibold rounded-lg border transition-all"
                :class="expandedRelated[chord.key] === rel.quality
                  ? 'bg-leather text-white border-leather'
                  : 'border-stone-200 text-stone-500 hover:border-stone-400 hover:text-charcoal'"
                @click="toggleRelated(chord.key, rel.quality)"
              >
                {{ chord.root }}{{ rel.label }}
              </button>
            </span>
          </div>

          <!-- Expanded related voicings -->
          <Transition
            enter-active-class="transition-all duration-200 ease-out"
            enter-from-class="opacity-0 -translate-y-1"
            enter-to-class="opacity-100 translate-y-0"
          >
            <div
              v-if="expandedRelated[chord.key]"
              class="border-t border-amber-100 bg-amber-50/40 px-6 py-5"
            >
              <div class="flex items-center gap-2 mb-4">
                <span class="text-sm font-bold text-charcoal">
                  {{ chord.root }}{{ expandedRelated[chord.key] }}
                </span>
                <span class="text-xs text-stone-400">{{ qLabel(expandedRelated[chord.key] as Quality) }}</span>
              </div>
              <div class="flex flex-wrap gap-7">
                <VoicingCard
                  v-for="(voicing, vi) in relatedVoicings(chord, expandedRelated[chord.key] as Quality)"
                  :key="'rel-' + vi"
                  :voicing="voicing"
                  :pad="PAD" :fret-h="FRET_H" :str-w="STR_W" :diag-w="DIAG_W" :diag-h="DIAG_H" :fr-x="FR_X"
                  accent
                />
              </div>
            </div>
          </Transition>
        </div>
      </div>

      <!-- Empty -->
      <div v-else-if="!parseError" class="text-center py-20 text-stone-300">
        <UIcon name="i-lucide-music-2" class="w-14 h-14 mx-auto mb-4" />
        <p class="text-sm">輸入和弦進行即可顯示配置</p>
      </div>

      <!-- Legend -->
      <div class="flex flex-wrap gap-x-6 gap-y-2 text-xs text-stone-400 pt-1">
        <span class="flex items-center gap-1.5"><span class="font-bold text-red-400">×</span>不撥</span>
        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full border border-stone-400 inline-block"/>開放弦</span>
        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-charcoal inline-block"/>按壓（格內顯示音名）</span>
        <span>5fr = 從第 5 格開始</span>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
// Inline child component for the SVG chord diagram
const VoicingCard = defineComponent({
  props: {
    voicing:  { type: Object, default: null },
    pad:      Number, fretH: Number, strW: Number,
    diagW:    Number, diagH: Number, frX: Number,
    accent:   { type: Boolean, default: false },
  },
  template: `
    <div class="flex flex-col items-center">
      <template v-if="voicing">
        <div class="text-xs font-bold mb-0.5" :class="accent ? 'text-leather' : 'text-stone-600'">{{ voicing.shapeLabel }}</div>
        <div class="text-[10px] mb-3 px-2 py-0.5 rounded-full" :class="accent ? 'bg-amber-100 text-amber-700' : 'bg-stone-100 text-stone-400'">{{ voicing.position }}</div>
        <svg :width="diagW" :height="diagH">
          <!-- fr label — positioned AFTER the last string, clear of barre -->
          <text v-if="voicing.baseFret > 1"
            :x="frX" :y="pad + fretH * 0.55"
            font-size="9" fill="#78716c" text-anchor="start"
          >{{ voicing.baseFret }}fr</text>

          <!-- Fret lines -->
          <line v-for="f in 6" :key="'fret-'+f"
            :x1="pad" :y1="pad + (f-1)*fretH"
            :x2="pad + 5*strW" :y2="pad + (f-1)*fretH"
            stroke="#d6d3d1" :stroke-width="f===1 ? 3 : 1"
          />
          <!-- String lines -->
          <line v-for="s in 6" :key="'str-'+s"
            :x1="pad+(s-1)*strW" :y1="pad"
            :x2="pad+(s-1)*strW" :y2="pad+5*fretH"
            :stroke="voicing.frets[s-1]===-1 ? '#e7e5e4' : '#a8a29e'"
            stroke-width="1"
          />

          <!-- Barre bar -->
          <rect v-if="voicing.barre"
            :x="pad + voicing.barre.from*strW - 9"
            :y="pad + (voicing.barre.fret-0.5)*fretH - 9"
            :width="(voicing.barre.to - voicing.barre.from)*strW + 18"
            height="18" rx="9"
            style="fill: var(--color-charcoal)"
          />

          <!-- Dots -->
          <g v-for="(fret, si) in voicing.frets" :key="'dot-'+si">
            <text v-if="fret===-1"
              :x="pad+si*strW" :y="pad-7"
              font-size="11" fill="#ef4444" text-anchor="middle" font-weight="bold">×</text>
            <circle v-else-if="fret===0"
              :cx="pad+si*strW" :cy="pad-9"
              r="5" fill="none" stroke="#78716c" stroke-width="1.5"/>
            <circle v-else
              :cx="pad+si*strW" :cy="pad+(fret-0.5)*fretH"
              r="9" style="fill: var(--color-charcoal)"/>
            <text v-if="fret>0"
              :x="pad+si*strW" :y="pad+(fret-0.5)*fretH+4"
              font-size="7" fill="white" text-anchor="middle">{{ voicing.noteLabels[si] }}</text>
          </g>

          <!-- String labels -->
          <text v-for="(name, si) in ['E','A','D','G','B','e']" :key="'sl-'+si"
            :x="pad+si*strW" :y="pad+5*fretH+14"
            font-size="9" fill="#a8a29e" text-anchor="middle">{{ name }}</text>
        </svg>

        <!-- Actual fret numbers -->
        <div class="flex mt-1" :style="{ gap: (strW-12)+'px' }">
          <span v-for="(fret, si) in voicing.frets" :key="'fn-'+si"
            class="w-3 text-center text-[9px] font-mono"
            :class="fret===-1 ? 'text-red-400' : 'text-stone-400'"
          >{{ fret===-1 ? '×' : fret===0 ? '0' : voicing.baseFret+fret-1 }}</span>
        </div>
      </template>
      <div v-else class="flex flex-col items-center justify-center w-28 h-28 text-stone-200">
        <span class="text-xs">無可用配置</span>
      </div>
    </div>
  `
})
</script>

<style scoped>
.bg-charcoal   { background-color: var(--color-charcoal); }
.text-charcoal { color: var(--color-charcoal); }
.text-almond   { color: var(--color-almond); }
.bg-almond     { background-color: var(--color-almond); }
.bg-leather    { background-color: var(--color-leather); }
.text-leather  { color: var(--color-leather); }
.border-leather{ border-color: var(--color-leather); }
</style>
