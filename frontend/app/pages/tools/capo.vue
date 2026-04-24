<template>
  <div class="min-h-screen bg-almond animate-fade-in">
    <div class="bg-white border-b border-stone-300 pt-20 pb-6 px-6">
      <div class="max-w-2xl mx-auto flex items-center gap-4">
        <NuxtLink to="/tools" class="p-2 rounded-lg hover:bg-stone-100 transition text-stone-500">
          <UIcon name="i-lucide-arrow-left" class="w-5 h-5" />
        </NuxtLink>
        <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background-color: var(--color-gold)">
          <UIcon name="i-lucide-arrow-up-down" class="w-5 h-5 text-white" />
        </div>
        <div>
          <h1 class="text-xl font-bold text-charcoal">Capo 移調計算</h1>
          <p class="text-xs text-stone-400">夾 Capo 後的和弦換算，支援雙向計算</p>
        </div>
      </div>
    </div>

    <div class="max-w-2xl mx-auto px-6 py-8 space-y-6">

      <!-- Mode Toggle -->
      <div class="flex gap-1 bg-stone-100 rounded-xl p-1 w-fit">
        <button @click="mode = 'shape-to-sound'"
          class="px-4 py-2 text-xs font-bold rounded-lg transition-all"
          :class="mode === 'shape-to-sound' ? 'bg-white text-charcoal shadow-sm' : 'text-stone-500 hover:text-charcoal'"
        >彈什麼 Shape → 發什麼音</button>
        <button @click="mode = 'sound-to-shape'"
          class="px-4 py-2 text-xs font-bold rounded-lg transition-all"
          :class="mode === 'sound-to-shape' ? 'bg-white text-charcoal shadow-sm' : 'text-stone-500 hover:text-charcoal'"
        >想要什麼音 → 彈什麼 Shape</button>
      </div>

      <!-- Mode A: Shape → Sound -->
      <div v-if="mode === 'shape-to-sound'" class="bg-white rounded-2xl border border-stone-300 shadow-sm p-7 space-y-6">
        <div class="text-sm text-stone-500 bg-almond rounded-xl p-4 border border-stone-200">
          <strong class="text-charcoal">情境：</strong>我在彈 <strong>{{ shapeChord || '?' }}</strong> 的 chord shape，Capo 夾在第 <strong>{{ capoFretA }}</strong> 格，實際聽起來是哪個和弦？
        </div>

        <div class="grid grid-cols-2 gap-5">
          <div>
            <label class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-2 block">彈的 Chord Shape（根音）</label>
            <div class="flex flex-wrap gap-1.5">
              <button v-for="note in ALL_NOTES" :key="note"
                @click="shapeChord = note"
                class="px-3 py-1.5 text-xs font-bold rounded border transition"
                :class="shapeChord === note ? 'bg-brand text-white border-brand' : 'border-stone-200 text-stone-600 hover:border-brand'"
              >{{ note }}</button>
            </div>
          </div>
          <div>
            <label class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-2 block">Capo 位置（格）</label>
            <div class="flex flex-wrap gap-1.5">
              <button v-for="f in 12" :key="f"
                @click="capoFretA = f"
                class="w-9 h-9 text-xs font-bold rounded border transition"
                :class="capoFretA === f ? 'bg-brand text-white border-brand' : 'border-stone-200 text-stone-600 hover:border-brand'"
              >{{ f }}</button>
            </div>
          </div>
        </div>

        <!-- Result A -->
        <div v-if="shapeChord" class="bg-almond rounded-xl border border-stone-200 p-6 text-center">
          <div class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-3">實際發出的音（聽起來像）</div>
          <div class="text-5xl font-bold text-brand mb-2">{{ resultSoundFromShape }}</div>
          <div class="text-sm text-stone-400">
            {{ shapeChord }} shape + Capo {{ capoFretA }} = <strong>{{ resultSoundFromShape }}</strong>
          </div>
        </div>
      </div>

      <!-- Mode B: Sound → Shape -->
      <div v-else class="bg-white rounded-2xl border border-stone-300 shadow-sm p-7 space-y-6">
        <div class="text-sm text-stone-500 bg-almond rounded-xl p-4 border border-stone-200">
          <strong class="text-charcoal">情境：</strong>我想要彈 <strong>{{ wantedSound || '?' }}</strong> 這個調，Capo 夾在第 <strong>{{ capoFretB }}</strong> 格，應該彈什麼 shape？
        </div>

        <div class="grid grid-cols-2 gap-5">
          <div>
            <label class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-2 block">想要的音（調性根音）</label>
            <div class="flex flex-wrap gap-1.5">
              <button v-for="note in ALL_NOTES" :key="note"
                @click="wantedSound = note"
                class="px-3 py-1.5 text-xs font-bold rounded border transition"
                :class="wantedSound === note ? 'bg-sage text-white border-sage' : 'border-stone-200 text-stone-600 hover:border-sage'"
              >{{ note }}</button>
            </div>
          </div>
          <div>
            <label class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-2 block">Capo 位置（格）</label>
            <div class="flex flex-wrap gap-1.5">
              <button v-for="f in 12" :key="f"
                @click="capoFretB = f"
                class="w-9 h-9 text-xs font-bold rounded border transition"
                :class="capoFretB === f ? 'bg-sage text-white border-sage' : 'border-stone-200 text-stone-600 hover:border-sage'"
              >{{ f }}</button>
            </div>
          </div>
        </div>

        <!-- Result B -->
        <div v-if="wantedSound" class="bg-almond rounded-xl border border-stone-200 p-6 text-center">
          <div class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-3">應該彈的 Chord Shape</div>
          <div class="text-5xl font-bold text-sage mb-2">{{ resultShapeFromSound }}</div>
          <div class="text-sm text-stone-400">
            想要 {{ wantedSound }} + Capo {{ capoFretB }} → 彈 <strong>{{ resultShapeFromSound }}</strong> shape
          </div>
        </div>
      </div>

      <!-- Full Reference Table -->
      <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-5">
        <div class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-4">
          完整對照表（Capo {{ activeCapoFret }} 格）
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-xs">
            <thead>
              <tr class="border-b border-stone-200">
                <th class="py-2 px-3 text-left text-stone-500 font-bold">彈的 Shape</th>
                <th class="py-2 px-3 text-left text-stone-500 font-bold">實際聽到的音</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(row, i) in referenceTable" :key="i"
                class="border-b border-stone-50 hover:bg-almond transition"
                :class="(mode === 'shape-to-sound' && row.shape === shapeChord) ||
                         (mode === 'sound-to-shape' && row.sound === wantedSound)
                  ? 'bg-brand/5 font-bold' : ''"
              >
                <td class="py-2 px-3 font-bold text-charcoal">{{ row.shape }}</td>
                <td class="py-2 px-3 text-brand font-bold">{{ row.sound }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Explanation -->
      <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-5">
        <div class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-3">原理說明</div>
        <div class="text-xs text-stone-500 space-y-2 leading-relaxed">
          <p>Capo 夾在第 N 格，相當於所有弦的音高整體上移 N 個半音。</p>
          <p><strong class="text-charcoal">Shape → Sound：</strong>彈的 Shape 根音 + N 半音 = 實際聽到的音</p>
          <p><strong class="text-charcoal">Sound → Shape：</strong>想要的音 − N 半音 = 需要彈的 Shape（若為負值則 +12）</p>
          <p class="text-stone-400">例：Capo 2，彈 C shape → 聽到 D；想要 F → 彈 Eb shape</p>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup lang="ts">
useHead({ title: 'Capo 移調計算 - 音樂小工具 - Mmatching' })

const ALL_NOTES = ['C','C#','D','D#','E','F','F#','G','G#','A','A#','B']

const mode = ref<'shape-to-sound' | 'sound-to-shape'>('shape-to-sound')
const shapeChord = ref('C')
const capoFretA = ref(2)
const wantedSound = ref('D')
const capoFretB = ref(2)

const activeCapoFret = computed(() =>
  mode.value === 'shape-to-sound' ? capoFretA.value : capoFretB.value
)

function transposeUp(note: string, semitones: number) {
  const idx = ALL_NOTES.indexOf(note)
  if (idx === -1) return note
  return ALL_NOTES[(idx + semitones) % 12]
}

function transposeDown(note: string, semitones: number) {
  const idx = ALL_NOTES.indexOf(note)
  if (idx === -1) return note
  return ALL_NOTES[((idx - semitones) % 12 + 12) % 12]
}

const resultSoundFromShape = computed(() =>
  shapeChord.value ? transposeUp(shapeChord.value, capoFretA.value) : '—'
)

const resultShapeFromSound = computed(() =>
  wantedSound.value ? transposeDown(wantedSound.value, capoFretB.value) : '—'
)

const referenceTable = computed(() =>
  ALL_NOTES.map(note => ({
    shape: note,
    sound: transposeUp(note, activeCapoFret.value),
  }))
)
</script>

<style scoped>
.text-charcoal { color: var(--color-charcoal); }
.bg-almond { background-color: var(--color-almond); }
.bg-brand { background-color: var(--color-brand); }
.bg-brand\/5 { background-color: rgba(61,90,110,0.05); }
.text-brand { color: var(--color-brand); }
.border-brand { border-color: var(--color-brand); }
.hover\:border-brand:hover { border-color: var(--color-brand); }
.bg-sage { background-color: var(--color-sage); }
.text-sage { color: var(--color-sage); }
.border-sage { border-color: var(--color-sage); }
.hover\:border-sage:hover { border-color: var(--color-sage); }
</style>
