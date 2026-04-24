<template>
  <div class="min-h-screen bg-almond animate-fade-in">
    <div class="bg-white border-b border-stone-300 pt-20 pb-6 px-6">
      <div class="max-w-xl mx-auto flex items-center gap-4">
        <NuxtLink to="/tools" class="p-2 rounded-lg hover:bg-stone-100 transition text-stone-500">
          <UIcon name="i-lucide-arrow-left" class="w-5 h-5" />
        </NuxtLink>
        <div class="w-10 h-10 rounded-xl bg-brand flex items-center justify-center">
          <UIcon name="i-lucide-mic" class="w-5 h-5 text-white" />
        </div>
        <div>
          <h1 class="text-xl font-bold text-charcoal">調音器</h1>
          <p class="text-xs text-stone-400">支援麥克風、錄音介面及 MIDI 輸入</p>
        </div>
      </div>
    </div>

    <div class="max-w-xl mx-auto px-6 py-10">
      <!-- Main Display -->
      <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-8 text-center mb-5">

        <!-- Setup / Permission Screen -->
        <div v-if="!isActive" class="py-4">

          <!-- Input Mode Tabs -->
          <div class="flex bg-stone-100 rounded-xl p-1 mb-6 gap-1">
            <button
              v-for="m in inputModes"
              :key="m.id"
              @click="selectedMode = m.id"
              class="flex-1 flex items-center justify-center gap-1.5 py-2 px-3 rounded-lg text-sm font-semibold transition"
              :class="selectedMode === m.id ? 'bg-white text-charcoal shadow-sm' : 'text-stone-400 hover:text-stone-600'"
            >
              <UIcon :name="m.icon" class="w-4 h-4" />
              {{ m.label }}
            </button>
          </div>

          <!-- Audio Mode Setup -->
          <template v-if="selectedMode === 'audio'">
            <div class="w-16 h-16 rounded-full bg-brand/10 flex items-center justify-center mx-auto mb-4">
              <UIcon name="i-lucide-audio-lines" class="w-8 h-8 text-brand" />
            </div>
            <p class="text-stone-500 text-sm mb-4">選擇音訊輸入裝置，支援錄音介面與 DI 盒</p>

            <!-- Device selector -->
            <div class="mb-5 text-left">
              <label class="block text-xs font-semibold text-stone-500 mb-1.5 uppercase tracking-wide">音訊輸入裝置</label>
              <div class="relative">
                <select
                  v-model="selectedAudioDeviceId"
                  class="w-full px-4 py-2.5 pr-8 border border-stone-200 rounded-xl text-sm text-charcoal bg-stone-50 appearance-none focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand"
                >
                  <option value="">預設裝置（系統麥克風）</option>
                  <option v-for="d in audioDevices" :key="d.deviceId" :value="d.deviceId">
                    {{ d.label || `輸入 ${d.deviceId.slice(0,8)}…` }}
                  </option>
                </select>
                <UIcon name="i-lucide-chevron-down" class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-stone-400 pointer-events-none" />
              </div>
              <p v-if="audioDevices.length === 0" class="text-[11px] text-stone-400 mt-1.5">
                點擊「開始調音」後，系統將請求麥克風權限，屆時可再選擇裝置
              </p>
              <p v-else class="text-[11px] text-stone-400 mt-1.5">
                已偵測到 {{ audioDevices.length }} 個輸入裝置
              </p>
            </div>

            <button
              @click="startAudioTuner"
              class="w-full py-3 bg-brand text-white font-bold rounded-xl hover:bg-brand-dark transition"
            >開始調音</button>
          </template>

          <!-- MIDI Mode Setup -->
          <template v-else-if="selectedMode === 'midi'">
            <div class="w-16 h-16 rounded-full bg-amber-50 flex items-center justify-center mx-auto mb-4">
              <UIcon name="i-lucide-piano" class="w-8 h-8 text-amber-500" />
            </div>
            <p class="text-stone-500 text-sm mb-4">透過 MIDI 介面顯示音符資訊，適合鍵盤及 MIDI 控制器</p>

            <!-- MIDI Device selector -->
            <div class="mb-5 text-left">
              <label class="block text-xs font-semibold text-stone-500 mb-1.5 uppercase tracking-wide">MIDI 輸入裝置</label>
              <div v-if="!midiSupported" class="px-4 py-3 bg-red-50 border border-red-200 rounded-xl text-sm text-red-600">
                <UIcon name="i-lucide-alert-circle" class="w-4 h-4 inline mr-1" />
                此瀏覽器不支援 Web MIDI API（建議使用 Chrome / Edge）
              </div>
              <template v-else>
                <div class="relative">
                  <select
                    v-model="selectedMidiDeviceId"
                    class="w-full px-4 py-2.5 pr-8 border border-stone-200 rounded-xl text-sm text-charcoal bg-stone-50 appearance-none focus:outline-none focus:ring-2 focus:ring-amber-300 focus:border-amber-400"
                  >
                    <option value="">所有 MIDI 輸入（任一裝置）</option>
                    <option v-for="d in midiDevices" :key="d.id" :value="d.id">
                      {{ d.name }}
                    </option>
                  </select>
                  <UIcon name="i-lucide-chevron-down" class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-stone-400 pointer-events-none" />
                </div>
                <p v-if="midiDevices.length === 0" class="text-[11px] text-stone-400 mt-1.5">
                  未偵測到 MIDI 裝置，請先連接後再點擊開始
                </p>
                <p v-else class="text-[11px] text-stone-400 mt-1.5">
                  已偵測到 {{ midiDevices.length }} 個 MIDI 輸入裝置
                </p>
              </template>
            </div>

            <button
              @click="startMidiTuner"
              :disabled="!midiSupported"
              class="w-full py-3 font-bold rounded-xl transition"
              :class="midiSupported ? 'bg-amber-500 text-white hover:bg-amber-600' : 'bg-stone-200 text-stone-400 cursor-not-allowed'"
            >開始 MIDI 監聽</button>
          </template>

          <p v-if="errorMsg" class="text-red-500 text-xs mt-3">{{ errorMsg }}</p>
        </div>

        <!-- Active Tuner (Audio Mode) -->
        <div v-else-if="isActive && activeMode === 'audio'">
          <!-- Device badge -->
          <div class="flex justify-center mb-4">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-stone-100 rounded-full text-xs text-stone-500 font-medium">
              <UIcon name="i-lucide-audio-lines" class="w-3.5 h-3.5" />
              {{ activeDeviceLabel }}
            </span>
          </div>

          <!-- Note Name -->
          <div
            class="text-8xl font-bold mb-2 transition-colors duration-200"
            :class="tuneStatus === 'in-tune' ? 'text-sage' : 'text-charcoal'"
          >
            {{ detectedNote || '—' }}
          </div>
          <div class="text-lg text-stone-400 mb-1">{{ detectedOctave !== null ? `八度 ${detectedOctave}` : '' }}</div>
          <div class="text-sm text-stone-400 mb-8">{{ detectedFreq ? `${detectedFreq.toFixed(1)} Hz` : '' }}</div>

          <!-- Cents Meter -->
          <div class="relative mb-6">
            <div class="h-3 bg-stone-100 rounded-full relative overflow-hidden">
              <div class="absolute left-1/2 top-0 bottom-0 w-0.5 bg-stone-300 z-10"></div>
              <div
                class="absolute top-0 bottom-0 w-1 rounded-full transition-all duration-100"
                :class="tuneStatus === 'in-tune' ? 'bg-sage' : 'bg-brand'"
                :style="{ left: `calc(50% + ${centsOffset * 1.3}%)` }"
              ></div>
            </div>
            <div class="flex justify-between text-[10px] text-stone-400 mt-1.5">
              <span>−50¢</span><span>0¢</span><span>+50¢</span>
            </div>
          </div>

          <!-- Cents Value + Status -->
          <div class="text-2xl font-bold mb-2"
            :class="tuneStatus === 'in-tune' ? 'text-sage' : 'text-leather'"
          >
            {{ centsDisplay }}
          </div>
          <div class="text-sm font-semibold"
            :class="{
              'text-sage': tuneStatus === 'in-tune',
              'text-amber-500': tuneStatus === 'close',
              'text-leather': tuneStatus === 'off',
              'text-stone-300': tuneStatus === 'silent',
            }"
          >
            {{ statusLabel }}
          </div>

          <button
            @click="stopTuner"
            class="mt-8 px-6 py-2 border-2 border-stone-200 text-stone-500 text-sm font-semibold rounded-xl hover:border-red-300 hover:text-red-500 transition"
          >停止</button>
        </div>

        <!-- Active Tuner (MIDI Mode) -->
        <div v-else-if="isActive && activeMode === 'midi'">
          <!-- Device badge -->
          <div class="flex justify-center mb-4">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 rounded-full text-xs text-amber-600 font-medium">
              <UIcon name="i-lucide-piano" class="w-3.5 h-3.5" />
              {{ activeMidiDeviceLabel }}
            </span>
          </div>

          <!-- MIDI Note display -->
          <div
            class="text-8xl font-bold mb-2 transition-all duration-150"
            :class="midiNote ? 'text-amber-500' : 'text-stone-200'"
          >
            {{ midiNote?.name || '—' }}
          </div>
          <div class="text-lg text-stone-400 mb-1">
            {{ midiNote ? `八度 ${midiNote.octave}` : '' }}
          </div>
          <div class="text-sm text-stone-400 mb-6">
            {{ midiNote ? `${midiNote.freq.toFixed(1)} Hz` : '' }}
          </div>

          <!-- MIDI note number & velocity -->
          <div v-if="midiNote" class="flex justify-center gap-6 mb-6">
            <div class="text-center">
              <div class="text-xs text-stone-400 uppercase tracking-wide mb-0.5">MIDI 音符</div>
              <div class="text-xl font-bold text-charcoal">{{ midiNote.midi }}</div>
            </div>
            <div class="text-center">
              <div class="text-xs text-stone-400 uppercase tracking-wide mb-0.5">力度</div>
              <div class="text-xl font-bold text-charcoal">{{ midiNote.velocity }}</div>
            </div>
            <div class="text-center">
              <div class="text-xs text-stone-400 uppercase tracking-wide mb-0.5">通道</div>
              <div class="text-xl font-bold text-charcoal">{{ midiNote.channel }}</div>
            </div>
          </div>

          <!-- Velocity bar -->
          <div v-if="midiNote" class="mb-6">
            <div class="h-2 bg-stone-100 rounded-full overflow-hidden">
              <div
                class="h-full bg-amber-400 rounded-full transition-all duration-100"
                :style="{ width: `${(midiNote.velocity / 127) * 100}%` }"
              ></div>
            </div>
          </div>

          <div class="text-sm text-stone-400 mb-6">
            {{ midiNote ? '音符按下中' : '等待 MIDI 訊號...' }}
          </div>

          <button
            @click="stopTuner"
            class="mt-2 px-6 py-2 border-2 border-stone-200 text-stone-500 text-sm font-semibold rounded-xl hover:border-red-300 hover:text-red-500 transition"
          >停止</button>
        </div>

      </div>

      <!-- Reference table -->
      <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-5">
        <p class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-3">常用參考音高（A4 = 440 Hz）</p>
        <div class="grid grid-cols-4 gap-2">
          <div v-for="ref in referenceNotes" :key="ref.note"
            class="text-center p-2 rounded-lg"
            :class="highlightNote === ref.note ? 'bg-brand/10 border border-brand/20' : 'bg-stone-50'"
          >
            <div class="text-sm font-bold text-charcoal">{{ ref.note }}</div>
            <div class="text-[10px] text-stone-400">{{ ref.freq }} Hz</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
useHead({ title: '調音器 - 音樂小工具 - Mmatching' })

// ── Input mode ────────────────────────────────────────────────────────────────
const inputModes: Array<{ id: 'audio' | 'midi'; label: string; icon: string }> = [
  { id: 'audio', label: '音訊輸入', icon: 'i-lucide-audio-lines' },
  { id: 'midi',  label: 'MIDI 輸入', icon: 'i-lucide-piano' },
]
const selectedMode = ref<'audio' | 'midi'>('audio')
const activeMode = ref<'audio' | 'midi'>('audio')

// ── Shared state ──────────────────────────────────────────────────────────────
const isActive = ref(false)
const errorMsg = ref('')

// ── Audio state ───────────────────────────────────────────────────────────────
const audioDevices = ref<MediaDeviceInfo[]>([])
const selectedAudioDeviceId = ref('')
const activeDeviceLabel = ref('麥克風')

const detectedNote = ref<string | null>(null)
const detectedOctave = ref<number | null>(null)
const detectedFreq = ref<number | null>(null)
const centsOffset = ref(0)

// ── MIDI state ────────────────────────────────────────────────────────────────
const midiSupported = ref(false)
const midiDevices = ref<Array<{ id: string; name: string }>>([])
const selectedMidiDeviceId = ref('')
const activeMidiDeviceLabel = ref('MIDI 輸入')

interface MidiNoteInfo {
  name: string; octave: number; midi: number
  freq: number; velocity: number; channel: number
}
const midiNote = ref<MidiNoteInfo | null>(null)
let midiAccess: MIDIAccess | null = null

// ── Shared computed ───────────────────────────────────────────────────────────
const NOTE_NAMES = ['C','C#','D','D#','E','F','F#','G','G#','A','A#','B']

const referenceNotes = [
  { note: 'E', freq: 82.4 }, { note: 'A', freq: 110.0 },
  { note: 'D', freq: 146.8 }, { note: 'G', freq: 196.0 },
  { note: 'B', freq: 246.9 }, { note: 'e', freq: 329.6 },
  { note: 'A4', freq: 440.0 }, { note: 'C4', freq: 261.6 },
]

// highlight the current detected note in the reference table
const highlightNote = computed(() => {
  if (activeMode.value === 'midi' && midiNote.value) return midiNote.value.name
  return detectedNote.value
})

const tuneStatus = computed(() => {
  if (!detectedFreq.value) return 'silent'
  const abs = Math.abs(centsOffset.value)
  if (abs <= 5) return 'in-tune'
  if (abs <= 15) return 'close'
  return 'off'
})

const centsDisplay = computed(() => {
  if (!detectedFreq.value) return '—'
  const c = centsOffset.value
  return c === 0 ? '0 ¢' : `${c > 0 ? '+' : ''}${c} ¢`
})

const statusLabel = computed(() => {
  const s = tuneStatus.value
  if (s === 'silent') return '等待聲音輸入...'
  if (s === 'in-tune') return '✓ 準確'
  if (s === 'close') return centsOffset.value > 0 ? '▲ 稍微偏高' : '▼ 稍微偏低'
  return centsOffset.value > 0 ? '▲ 偏高' : '▼ 偏低'
})

// ── Audio device enumeration ──────────────────────────────────────────────────
async function loadAudioDevices() {
  if (!navigator.mediaDevices?.enumerateDevices) return
  try {
    const devices = await navigator.mediaDevices.enumerateDevices()
    audioDevices.value = devices.filter(d => d.kind === 'audioinput')
  } catch {}
}

// ── Pitch detection ───────────────────────────────────────────────────────────
let audioCtx: AudioContext | null = null
let analyser: AnalyserNode | null = null
let stream: MediaStream | null = null
let rafId: number | null = null
let buf: Float32Array | null = null

// eslint-disable-next-line @typescript-eslint/no-explicit-any
function autoCorrelate(buf: any, sampleRate: number): number {
  const SIZE = buf.length
  let rms = 0
  for (let i = 0; i < SIZE; i++) rms += (buf[i] as number) * (buf[i] as number)
  rms = Math.sqrt(rms / SIZE)
  if (rms < 0.006) return -1

  let r1 = 0, r2 = SIZE - 1
  for (let i = 0; i < SIZE / 2; i++) {
    if (Math.abs(buf[i] as number) < 0.2) { r1 = i; break }
  }
  for (let i = 1; i < SIZE / 2; i++) {
    if (Math.abs(buf[SIZE - i] as number) < 0.2) { r2 = SIZE - i; break }
  }

  const b = buf.slice(r1, r2)
  const N = b.length
  const c = new Float32Array(N)
  for (let i = 0; i < N; i++) {
    for (let j = 0; j < N - i; j++) (c[i] as any) += (b[j] as number) * (b[j + i] as number)
  }

  let d = 0
  while ((c[d] as number) > (c[d + 1] as number)) d++
  let maxval = -1, maxpos = -1
  for (let i = d; i < N; i++) {
    if ((c[i] as number) > maxval) { maxval = c[i] as number; maxpos = i }
  }

  let T0 = maxpos
  if (T0 > 1 && T0 < N - 1) {
    const x1 = c[T0 - 1] as number
    const x2 = c[T0] as number
    const x3 = c[T0 + 1] as number
    const a = (x1 + x3 - 2 * x2) / 2
    const b2 = (x3 - x1) / 2
    if (a) T0 -= b2 / (2 * a)
  }
  return sampleRate / T0
}

function updatePitch() {
  if (!analyser || !buf) return
  analyser.getFloatTimeDomainData(buf as Float32Array<ArrayBuffer>)
  const freq = autoCorrelate(buf, audioCtx!.sampleRate)

  if (freq > 50 && freq < 4200) {
    const noteNum = Math.round(12 * Math.log2(freq / 440) + 69)
    const targetFreq = 440 * Math.pow(2, (noteNum - 69) / 12)
    const cents = Math.round(1200 * Math.log2(freq / targetFreq))

    detectedNote.value = NOTE_NAMES[noteNum % 12] ?? null
    detectedOctave.value = Math.floor(noteNum / 12) - 1
    detectedFreq.value = freq
    centsOffset.value = Math.max(-50, Math.min(50, cents))
  } else {
    detectedFreq.value = null
  }

  rafId = requestAnimationFrame(updatePitch)
}

async function startAudioTuner() {
  errorMsg.value = ''
  try {
    const constraints: MediaStreamConstraints = {
      audio: selectedAudioDeviceId.value
        ? { deviceId: { exact: selectedAudioDeviceId.value } }
        : true,
      video: false,
    }
    stream = await navigator.mediaDevices.getUserMedia(constraints)

    // refresh device list with labels now that permission is granted
    await loadAudioDevices()

    // label the active device
    const track = stream.getAudioTracks()[0]
    activeDeviceLabel.value = track?.label || '音訊輸入'

    audioCtx = new AudioContext()
    analyser = audioCtx.createAnalyser()
    analyser.fftSize = 2048
    buf = new Float32Array(analyser.fftSize)
    const source = audioCtx.createMediaStreamSource(stream)
    source.connect(analyser)

    activeMode.value = 'audio'
    isActive.value = true
    updatePitch()
  } catch (e: any) {
    errorMsg.value = '無法存取音訊裝置，請確認瀏覽器權限設定'
  }
}

// ── MIDI ──────────────────────────────────────────────────────────────────────
async function initMidi() {
  if (!navigator.requestMIDIAccess) {
    midiSupported.value = false
    return
  }
  midiSupported.value = true
  try {
    midiAccess = await navigator.requestMIDIAccess()
    refreshMidiDevices()
    midiAccess.onstatechange = refreshMidiDevices
  } catch {
    midiSupported.value = false
  }
}

function refreshMidiDevices() {
  if (!midiAccess) return
  const inputs: Array<{ id: string; name: string }> = []
  midiAccess.inputs.forEach(input => {
    inputs.push({ id: input.id, name: input.name || `MIDI 輸入 ${input.id}` })
  })
  midiDevices.value = inputs
}

let midiNoteOffTimer: ReturnType<typeof setTimeout> | null = null

function onMidiMessage(event: MIDIMessageEvent) {
  if (!event.data) return
  const data = event.data
  const status = data[0] ?? 0
  const note = data[1] ?? 0
  const velocity = data[2] ?? 0
  const command = status & 0xf0
  const channel = (status & 0x0f) + 1

  // NoteOn (0x90) with velocity > 0
  if (command === 0x90 && velocity > 0) {
    const freq = 440 * Math.pow(2, (note - 69) / 12)
    const name = NOTE_NAMES[note % 12] ?? ''
    const octave = Math.floor(note / 12) - 1
    if (midiNoteOffTimer) clearTimeout(midiNoteOffTimer)
    midiNote.value = { name, octave, midi: note, freq, velocity, channel }
  }
  // NoteOff (0x80) or NoteOn with velocity 0
  if (command === 0x80 || (command === 0x90 && velocity === 0)) {
    // small delay so short notes remain visible briefly
    midiNoteOffTimer = setTimeout(() => { midiNote.value = null }, 300)
  }
}

async function startMidiTuner() {
  errorMsg.value = ''
  if (!midiAccess) {
    errorMsg.value = '無法取得 MIDI 存取權限'
    return
  }

  // bind message handler
  midiAccess.inputs.forEach(input => {
    if (!selectedMidiDeviceId.value || input.id === selectedMidiDeviceId.value) {
      input.onmidimessage = onMidiMessage
    }
  })

  activeMidiDeviceLabel.value = selectedMidiDeviceId.value
    ? midiDevices.value.find(d => d.id === selectedMidiDeviceId.value)?.name ?? 'MIDI 輸入'
    : '所有 MIDI 輸入'

  activeMode.value = 'midi'
  isActive.value = true
}

function stopTuner() {
  // stop audio
  if (rafId) cancelAnimationFrame(rafId)
  if (stream) stream.getTracks().forEach(t => t.stop())
  if (audioCtx) audioCtx.close()
  audioCtx = null; analyser = null; stream = null; rafId = null

  // stop midi listeners
  if (midiAccess) {
    midiAccess.inputs.forEach(input => { input.onmidimessage = null })
  }
  if (midiNoteOffTimer) clearTimeout(midiNoteOffTimer)

  isActive.value = false
  detectedNote.value = null; detectedOctave.value = null
  detectedFreq.value = null; centsOffset.value = 0
  midiNote.value = null
}

// ── Init ──────────────────────────────────────────────────────────────────────
onMounted(async () => {
  await loadAudioDevices()
  await initMidi()
})

onUnmounted(stopTuner)
</script>

<style scoped>
.text-brand { color: var(--color-brand); }
.bg-brand { background-color: var(--color-brand); }
.bg-brand-dark { background-color: var(--color-brand-dark); }
.hover\:bg-brand-dark:hover { background-color: var(--color-brand-dark); }
.bg-brand\/10 { background-color: rgba(61, 90, 110, 0.1); }
.border-brand\/20 { border-color: rgba(61, 90, 110, 0.2); }
.text-sage { color: var(--color-sage); }
.bg-sage { background-color: var(--color-sage); }
.text-leather { color: var(--color-leather); }
.text-charcoal { color: var(--color-charcoal); }
</style>
