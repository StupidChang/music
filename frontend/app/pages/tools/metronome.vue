<template>
  <div class="min-h-screen bg-almond animate-fade-in">
    <!-- Header -->
    <div class="bg-white border-b border-stone-300 pt-20 pb-6 px-6">
      <div class="max-w-3xl mx-auto flex items-center gap-4">
        <NuxtLink to="/tools" class="p-2 rounded-lg hover:bg-stone-100 transition text-stone-500 hover:text-charcoal">
          <UIcon name="i-lucide-arrow-left" class="w-5 h-5" />
        </NuxtLink>
        <div class="w-10 h-10 rounded-xl bg-brand flex items-center justify-center">
          <UIcon name="i-lucide-timer" class="w-5 h-5 text-white" />
        </div>
        <div>
          <h1 class="text-xl font-bold text-charcoal">節拍器</h1>
          <p class="text-xs text-stone-400">精準 Web Audio API 排程，支援單人練習與多人同步</p>
        </div>
      </div>
    </div>

    <div class="max-w-3xl mx-auto px-6 py-8 space-y-6">

      <!-- Mode Toggle -->
      <div class="flex gap-1 bg-stone-100 rounded-xl p-1 w-fit">
        <button
          @click="mode = 'solo'"
          class="px-5 py-2 text-sm font-bold rounded-lg transition-all"
          :class="mode === 'solo' ? 'bg-white text-charcoal shadow-sm' : 'text-stone-500 hover:text-charcoal'"
        >
          <span class="flex items-center gap-2">
            <UIcon name="i-lucide-user" class="w-4 h-4" />
            單人練習
          </span>
        </button>
        <button
          @click="mode = 'multi'"
          class="px-5 py-2 text-sm font-bold rounded-lg transition-all"
          :class="mode === 'multi' ? 'bg-white text-charcoal shadow-sm' : 'text-stone-500 hover:text-charcoal'"
        >
          <span class="flex items-center gap-2">
            <UIcon name="i-lucide-users" class="w-4 h-4" />
            多人同步
          </span>
        </button>
      </div>

      <!-- Controls Card -->
      <div class="bg-white rounded-2xl border border-stone-300 p-7 shadow-sm">

        <!-- BPM -->
        <div class="mb-6 pb-6 border-b border-stone-200">
          <div class="flex items-center justify-between mb-3">
            <label class="text-xs font-bold text-stone-500 uppercase tracking-wider">速度 (BPM)</label>
            <div class="flex items-center gap-2">
              <button
                @click="bpm = Math.max(40, bpm - 1)"
                class="w-8 h-8 rounded-lg border border-stone-300 flex items-center justify-center text-stone-500 hover:text-charcoal hover:border-stone-500 transition font-bold"
              >−</button>
              <span class="text-3xl font-bold text-charcoal w-16 text-center tabular-nums">{{ bpm }}</span>
              <button
                @click="bpm = Math.min(240, bpm + 1)"
                class="w-8 h-8 rounded-lg border border-stone-300 flex items-center justify-center text-stone-500 hover:text-charcoal hover:border-stone-500 transition font-bold"
              >+</button>
              <!-- Tap Tempo -->
              <button
                @click="tapTempo"
                class="ml-1 px-3 py-1.5 text-xs font-bold rounded-lg border border-stone-300 text-stone-500 hover:border-brand hover:text-brand transition active:scale-95 select-none"
                title="連續點擊設定速度"
              >Tap</button>
            </div>
          </div>
          <input
            type="range"
            v-model.number="bpm"
            min="40" max="240"
            class="w-full h-2 rounded-full appearance-none cursor-pointer"
            style="accent-color: var(--color-brand);"
            :disabled="mode === 'multi' && !isOwner && isPlaying"
            @input="onBpmChange"
          >
          <div class="flex justify-between text-[10px] text-stone-400 mt-1.5">
            <span>40 慢板</span><span>120 中板</span><span>240 急板</span>
          </div>
        </div>

        <!-- Beat Pattern Editor -->
        <div class="mb-4 pb-5 border-b border-stone-200">
          <div class="flex items-center justify-between mb-3">
            <label class="text-xs font-bold text-stone-500 uppercase tracking-wider">節拍音型</label>
            <div class="flex gap-1.5">
              <button @click="presetDefault" class="text-[10px] px-2.5 py-1 rounded-md border border-stone-300 text-stone-500 hover:border-brand hover:text-brand transition">重置</button>
              <button @click="presetAlternate" class="text-[10px] px-2.5 py-1 rounded-md border border-stone-300 text-stone-500 hover:border-brand hover:text-brand transition">強弱交替</button>
              <button @click="presetDownbeatOnly" class="text-[10px] px-2.5 py-1 rounded-md border border-stone-300 text-stone-500 hover:border-brand hover:text-brand transition">只打強拍</button>
            </div>
          </div>
          <div class="flex gap-2">
            <div
              v-for="(bMode, i) in beatModes"
              :key="i"
              class="flex-1 flex flex-col rounded-xl cursor-pointer select-none border-2 overflow-hidden"
              :class="beatModeCardClass(bMode, i)"
            >
              <!-- 點擊上方區塊切換 accent/normal/soft/mute -->
              <div
                @click="cycleBeatMode(i)"
                class="flex-1 flex items-center justify-center py-4"
              >
                <UIcon :name="beatModeIcon(bMode)" class="w-5 h-5" />
              </div>
              <!-- 點擊下方標籤切換此拍的音色 -->
              <div
                @click.stop="cycleBeatSound(i)"
                class="w-full text-center py-1 text-[9px] font-bold leading-none tracking-widest border-t border-white/20"
                :class="beatSoundBadgeClass(bMode)"
                :title="beatSoundLabel(beatSounds[i] ?? soundStyle)"
              >
                {{ beatSoundAbbrev(beatSounds[i] ?? soundStyle) }}
              </div>
            </div>
          </div>
        </div>

        <!-- Time Sig + Sound Settings Row -->
        <div class="mb-7 flex gap-4 bg-stone-100 rounded-xl p-4 border border-stone-200">
          <!-- Left: Time Signature -->
          <div class="flex-1">
            <label class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-2 block">拍號</label>
            <select
              v-model="timeSig"
              class="w-full px-3 py-2.5 text-sm bg-white border border-stone-300 rounded-lg outline-none focus:border-brand transition cursor-pointer"
              style="color: var(--color-charcoal);"
              :disabled="mode === 'multi' && !isOwner && isPlaying"
            >
              <optgroup label="簡單拍子">
                <option>2/4</option>
                <option>3/4</option>
                <option>4/4</option>
                <option>5/4</option>
                <option>6/4</option>
                <option>7/4</option>
              </optgroup>
              <optgroup label="複合拍子">
                <option>6/8</option>
                <option>7/8</option>
                <option>9/8</option>
                <option>12/8</option>
              </optgroup>
            </select>
          </div>
          <!-- Divider -->
          <div class="w-px bg-stone-300 self-stretch"></div>
          <!-- Right: Sound Settings -->
          <div class="flex-1 flex flex-col gap-2">
            <label class="text-xs font-bold text-stone-500 uppercase tracking-wider">音色設定</label>
            <select
              v-model="soundStyle"
              class="w-full px-3 py-2.5 text-sm bg-white border border-stone-300 rounded-lg outline-none focus:border-brand transition cursor-pointer"
              style="color: var(--color-charcoal);"
            >
              <option v-for="s in soundStyleOptions" :key="s.id" :value="s.id">{{ s.label }}</option>
            </select>
            <div class="flex items-center gap-2">
              <UIcon name="i-lucide-volume-2" class="w-3.5 h-3.5 text-stone-500 shrink-0" />
              <input
                type="range"
                v-model.number="masterVolume"
                min="0" max="1" step="0.05"
                class="flex-1 h-1.5 rounded-full appearance-none cursor-pointer"
                style="accent-color: var(--color-brand);"
              >
              <span class="text-[10px] text-stone-500 w-7 text-right tabular-nums">{{ Math.round(masterVolume * 100) }}%</span>
            </div>
          </div>
        </div>

        <!-- Start / Stop Button -->
        <div v-if="mode === 'solo'">
          <button
            @click="toggleSolo"
            class="w-full py-4 font-bold text-base rounded-xl transition-all"
            :class="isPlaying ? 'bg-red-500 text-white hover:bg-red-600' : 'bg-brand text-white hover:bg-brand-dark'"
          >
            <span class="flex items-center justify-center gap-2">
              <UIcon :name="isPlaying ? 'i-lucide-square' : 'i-lucide-play'" class="w-5 h-5" />
              {{ isPlaying ? '停止' : '開始' }}
              <span class="ml-1 text-xs font-normal opacity-60">Space</span>
            </span>
          </button>
        </div>

        <!-- Multi mode start/stop -->
        <div v-else>
          <button
            @click="toggleMulti"
            class="w-full py-4 font-bold text-base rounded-xl transition-all"
            :class="[
              !roomCode ? 'bg-stone-100 text-stone-400 cursor-not-allowed' :
              isPlaying ? 'bg-red-500 text-white hover:bg-red-600' :
              isOwner ? 'bg-brand text-white hover:bg-brand-dark' :
              'bg-stone-100 text-stone-500 cursor-not-allowed'
            ]"
            :disabled="!roomCode || (!isOwner && !isPlaying)"
          >
            <span class="flex items-center justify-center gap-2">
              <UIcon :name="isPlaying ? 'i-lucide-square' : 'i-lucide-play'" class="w-5 h-5" />
              <span v-if="!roomCode">請先建立或加入房間</span>
              <span v-else-if="isPlaying">停止</span>
              <span v-else-if="isOwner">開始（同步所有成員）</span>
              <span v-else>等待房主開始...</span>
            </span>
          </button>
        </div>
      </div>

      <!-- Multi-player Room Panel (only in multi mode) -->
      <div v-if="mode === 'multi'" class="grid md:grid-cols-2 gap-5">

        <!-- Connection + Room Actions -->
        <div class="bg-white rounded-2xl border border-stone-300 p-6 space-y-5 shadow-sm">

          <!-- WS Status -->
          <div class="flex items-center gap-2 pb-4 border-b border-stone-200">
            <span
              class="w-2.5 h-2.5 rounded-full transition-colors"
              :class="wsStatus === 'connected' ? 'bg-sage' : wsStatus === 'connecting' ? 'bg-amber-400 animate-pulse' : 'bg-stone-300'"
            ></span>
            <span class="text-sm font-semibold text-stone-600">
              {{ wsStatus === 'connected' ? '已連線至伺服器' : wsStatus === 'connecting' ? '連線中...' : '未連線' }}
            </span>
            <span v-if="clockOffset !== null" class="ml-auto text-[10px] text-stone-400 font-mono">±{{ Math.abs(clockOffset) }}ms</span>
          </div>

          <!-- Create Room -->
          <div>
            <label class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-2 block">建立新房間</label>
            <div class="flex gap-2">
              <input
                v-model="newRoomCode"
                placeholder="房間代碼（4-8字元）"
                maxlength="8"
                class="flex-1 px-3 py-2.5 text-sm border border-stone-300 rounded-lg outline-none focus:border-brand transition"
                style="color: var(--color-charcoal);"
                @keydown.enter="createRoom"
              >
              <button
                @click="createRoom"
                :disabled="wsStatus !== 'connected' || !newRoomCode"
                class="px-4 py-2.5 bg-brand text-white text-sm font-bold rounded-lg hover:bg-brand-dark transition disabled:opacity-40"
              >建立</button>
            </div>
          </div>

          <!-- Join Room -->
          <div>
            <label class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-2 block">加入現有房間</label>
            <div class="flex gap-2">
              <input
                v-model="joinRoomCode"
                placeholder="輸入房間代碼"
                maxlength="8"
                class="flex-1 px-3 py-2.5 text-sm border border-stone-300 rounded-lg outline-none focus:border-brand transition"
                style="color: var(--color-charcoal);"
                @keydown.enter="joinRoom"
              >
              <button
                @click="joinRoom"
                :disabled="wsStatus !== 'connected' || !joinRoomCode"
                class="px-4 py-2.5 border-2 border-brand text-brand text-sm font-bold rounded-lg hover:bg-brand hover:text-white transition disabled:opacity-40"
              >加入</button>
            </div>
          </div>

          <!-- Display Name -->
          <div>
            <label class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-2 block">我的顯示名稱</label>
            <input
              v-model="username"
              placeholder="輸入名稱"
              class="w-full px-3 py-2.5 text-sm border border-stone-300 rounded-lg outline-none focus:border-brand transition"
              style="color: var(--color-charcoal);"
            >
          </div>
        </div>

        <!-- Room Info + Log -->
        <div class="bg-white rounded-2xl border border-stone-300 p-6 flex flex-col gap-4 shadow-sm">

          <!-- Current Room -->
          <div v-if="roomCode" class="bg-stone-100 rounded-xl p-4 border border-stone-300">
            <div class="flex items-center justify-between mb-2">
              <div>
                <p class="text-[10px] text-stone-400 uppercase tracking-wider font-bold mb-0.5">目前房間</p>
                <div class="flex items-center gap-2">
                  <span class="text-xl font-bold text-charcoal tracking-widest">{{ roomCode }}</span>
                  <span v-if="isOwner" class="text-[10px] bg-brand text-white px-2 py-0.5 rounded-full font-bold">房主</span>
                </div>
              </div>
              <button @click="leaveRoom" class="text-xs text-red-500 hover:text-red-700 font-bold transition">離開</button>
            </div>
            <div>
              <p class="text-[10px] text-stone-400 uppercase tracking-wider font-bold mb-1.5">成員 {{ roomUsers.length }} 人</p>
              <div class="flex flex-wrap gap-1.5">
                <span
                  v-for="u in roomUsers" :key="u"
                  class="text-xs px-2 py-0.5 bg-white border border-stone-200 rounded-full text-stone-600"
                >{{ u }}</span>
              </div>
            </div>
          </div>

          <div v-else class="bg-stone-100 rounded-xl p-4 border border-stone-300 text-center text-sm text-stone-400">
            尚未加入任何房間
          </div>

          <!-- Log -->
          <div>
            <p class="text-[10px] text-stone-400 uppercase tracking-wider font-bold mb-1.5">事件記錄</p>
            <div class="bg-stone-100 rounded-lg p-3 border border-stone-300 text-[11px] text-stone-600 font-mono max-h-36 overflow-y-auto space-y-0.5">
              <div v-for="(log, i) in wsLog.slice(-10)" :key="i">{{ log }}</div>
              <div v-if="wsLog.length === 0" class="text-stone-300">尚無訊息...</div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup lang="ts">
useHead({ title: '節拍器 - 音樂小工具 - Mmatching' })

const config = useRuntimeConfig()

// ── Mode ──────────────────────────────────────────────────────────────────────
const mode = ref<'solo' | 'multi'>('solo')

// ── Metronome shared state ────────────────────────────────────────────────────
const bpm = ref(120)
const timeSig = ref('4/4')
const isPlaying = ref(false)
const currentBeat = ref(-1)

const beatsPerBar = computed(() => {
  const [num] = timeSig.value.split('/').map(Number)
  return num
})

// ── Beat pattern (per-beat sound mode) ───────────────────────────────────────
type BeatMode = 'accent' | 'normal' | 'soft' | 'mute'

const beatModes = ref<BeatMode[]>(['accent', 'normal', 'normal', 'normal'])

// ── Sound settings ────────────────────────────────────────────────────────────
const masterVolume = ref(0.7)
const soundStyle = ref<'tone' | 'beep' | 'wood' | 'rim' | 'hihat' | 'cowbell' | 'click'>('tone')
const soundStyleOptions = [
  { id: 'tone',    label: '音調 Tone' },
  { id: 'beep',    label: '電子音 Beep' },
  { id: 'wood',    label: '木魚 Wood' },
  { id: 'rim',     label: '邊擊 Rim' },
  { id: 'hihat',   label: '踩鈸 Hi-hat' },
  { id: 'cowbell', label: '牛鈴 Cowbell' },
  { id: 'click',   label: '點擊 Click' },
]

// ── Per-beat sound style ──────────────────────────────────────────────────────
type SoundStyleId = 'tone' | 'beep' | 'wood' | 'rim' | 'hihat' | 'cowbell' | 'click'
const beatSounds = ref<SoundStyleId[]>([])

watch(beatsPerBar, (n) => {
  beatModes.value = Array(n).fill(0).map((_, idx): BeatMode => idx === 0 ? 'accent' : 'normal')
  beatSounds.value = Array(n).fill(soundStyle.value as SoundStyleId)
}, { immediate: true })

function cycleBeatSound(i: number) {
  const ids = soundStyleOptions.map(s => s.id) as SoundStyleId[]
  const cur: SoundStyleId = beatSounds.value[i] ?? (soundStyle.value as SoundStyleId)
  const next: SoundStyleId = ids[(ids.indexOf(cur) + 1) % ids.length] as SoundStyleId
  const arr = [...beatSounds.value]
  arr[i] = next
  beatSounds.value = arr
}

const soundAbbrevMap: Record<string, string> = {
  tone: '音', beep: '電', wood: '木', rim: '邊', hihat: '鈸', cowbell: '鈴', click: '點',
}
function beatSoundAbbrev(s: string) { return soundAbbrevMap[s] ?? s }
function beatSoundLabel(s: string) { return soundStyleOptions.find(o => o.id === s)?.label ?? s }
function beatSoundBadgeClass(bMode: BeatMode) {
  switch (bMode) {
    case 'accent': return 'bg-amber-700/30 text-amber-100'
    case 'normal': return 'bg-black/15 text-white/80'
    case 'soft':   return 'bg-stone-400/30 text-stone-600'
    case 'mute':   return 'bg-stone-100 text-stone-300'
  }
}

const BEAT_MODE_CYCLE: BeatMode[] = ['accent', 'normal', 'soft', 'mute']

function cycleBeatMode(i: number) {
  const cur: BeatMode = beatModes.value[i] ?? 'normal'
  const next: BeatMode = BEAT_MODE_CYCLE[(BEAT_MODE_CYCLE.indexOf(cur) + 1) % BEAT_MODE_CYCLE.length] as BeatMode
  const arr = [...beatModes.value]
  arr[i] = next
  beatModes.value = arr
}

function presetDefault() {
  beatModes.value = Array(beatsPerBar.value).fill(0).map((_, idx): BeatMode => idx === 0 ? 'accent' : 'normal')
}
function presetAlternate() {
  beatModes.value = Array(beatsPerBar.value).fill(0).map((_, idx): BeatMode => idx % 2 === 0 ? 'accent' : 'soft')
}
function presetDownbeatOnly() {
  beatModes.value = Array(beatsPerBar.value).fill(0).map((_, idx): BeatMode => idx === 0 ? 'accent' : 'mute')
}

function beatModeCardClass(bMode: BeatMode, i: number) {
  const isActive = currentBeat.value === i && isPlaying.value
  const isDimmed = isPlaying.value && currentBeat.value !== i
  let base = 'transition-all duration-75 '
  if (isActive)  base += 'ring-2 ring-offset-2 scale-110 shadow-xl brightness-125 '
  if (isDimmed)  base += 'opacity-35 '
  switch (bMode) {
    case 'accent': return base + 'bg-amber-500 border-amber-500 text-white ring-amber-400'
    case 'normal': return base + 'bg-brand border-brand text-white ring-brand'
    case 'soft':   return base + 'bg-stone-200 border-stone-300 text-stone-500 ring-stone-300'
    case 'mute':   return base + 'bg-stone-50 border-dashed border-stone-200 text-stone-300 ring-stone-200'
  }
}

function beatModeIcon(bMode: BeatMode) {
  switch (bMode) {
    case 'accent': return 'i-lucide-chevrons-up'
    case 'normal': return 'i-lucide-circle'
    case 'soft':   return 'i-lucide-chevron-down'
    case 'mute':   return 'i-lucide-volume-x'
  }
}

function beatModeLabel(bMode: BeatMode) {
  switch (bMode) {
    case 'accent': return '強拍'
    case 'normal': return '正常'
    case 'soft':   return '弱拍'
    case 'mute':   return '靜音'
  }
}

// ── Tap Tempo ─────────────────────────────────────────────────────────────────
const tapTimes = ref<number[]>([])

function tapTempo() {
  const now = Date.now()
  if (tapTimes.value.length > 0 && now - (tapTimes.value[tapTimes.value.length - 1] ?? 0) > 3000) {
    tapTimes.value = []
  }
  tapTimes.value.push(now)
  if (tapTimes.value.length > 8) tapTimes.value.shift()
  if (tapTimes.value.length >= 2) {
    let total = 0
    for (let i = 1; i < tapTimes.value.length; i++) {
      total += (tapTimes.value[i] ?? 0) - (tapTimes.value[i - 1] ?? 0)
    }
    const avg = total / (tapTimes.value.length - 1)
    bpm.value = Math.round(Math.min(240, Math.max(40, 60000 / avg)))
  }
}

// ── Web Audio API scheduler ───────────────────────────────────────────────────
let audioCtx: AudioContext | null = null
let nextBeatTime = 0
let schedulerTimer: ReturnType<typeof setTimeout> | null = null
let beatCount = 0

function getAudioCtx() {
  if (!audioCtx) audioCtx = new AudioContext()
  return audioCtx
}

function scheduleBeat(time: number, bMode: BeatMode, style?: string) {
  if (bMode === 'mute') return
  const ctx = getAudioCtx()
  const vol = masterVolume.value
  const effectiveStyle = style ?? soundStyle.value

  const cfgMap = {
    accent: { freq: 1400, vol: vol * 1.2,  decay: 0.07 },
    normal: { freq: 1000, vol: vol * 0.75, decay: 0.05 },
    soft:   { freq: 740,  vol: vol * 0.45, decay: 0.04 },
  }
  const cfg = cfgMap[bMode as keyof typeof cfgMap] ?? cfgMap.normal

  if (effectiveStyle === 'tone') {
    // Smooth sine tone
    const osc = ctx.createOscillator()
    const gain = ctx.createGain()
    osc.type = 'sine'
    osc.connect(gain)
    gain.connect(ctx.destination)
    osc.frequency.value = cfg.freq
    gain.gain.setValueAtTime(cfg.vol, time)
    gain.gain.exponentialRampToValueAtTime(0.001, time + cfg.decay)
    osc.start(time)
    osc.stop(time + cfg.decay + 0.02)

  } else if (effectiveStyle === 'beep') {
    // Electronic beep: clean triangle wave, short & punchy
    const osc = ctx.createOscillator()
    const gain = ctx.createGain()
    osc.type = 'triangle'
    osc.frequency.value = cfg.freq * 0.75
    osc.connect(gain)
    gain.connect(ctx.destination)
    gain.gain.setValueAtTime(cfg.vol, time)
    gain.gain.setValueAtTime(cfg.vol, time + 0.015)
    gain.gain.exponentialRampToValueAtTime(0.001, time + 0.08)
    osc.start(time)
    osc.stop(time + 0.09)

  } else if (effectiveStyle === 'wood') {
    // Wood block: two detuned sines + click transient
    for (const detune of [0, 7]) {
      const osc = ctx.createOscillator()
      const gain = ctx.createGain()
      osc.type = 'sine'
      osc.frequency.value = cfg.freq * 0.6 + detune
      osc.connect(gain)
      gain.connect(ctx.destination)
      gain.gain.setValueAtTime(cfg.vol * 0.5, time)
      gain.gain.exponentialRampToValueAtTime(0.001, time + 0.06)
      osc.start(time)
      osc.stop(time + 0.07)
    }
    const osc2 = ctx.createOscillator()
    const g2 = ctx.createGain()
    osc2.type = 'square'
    osc2.frequency.value = cfg.freq * 2.5
    osc2.connect(g2)
    g2.connect(ctx.destination)
    g2.gain.setValueAtTime(cfg.vol * 0.4, time)
    g2.gain.exponentialRampToValueAtTime(0.001, time + 0.012)
    osc2.start(time)
    osc2.stop(time + 0.015)

  } else if (effectiveStyle === 'rim') {
    // Rim shot: triangle with pitch drop + brief sine ring
    const osc = ctx.createOscillator()
    const gain = ctx.createGain()
    osc.type = 'triangle'
    osc.frequency.setValueAtTime(cfg.freq * 2.2, time)
    osc.frequency.exponentialRampToValueAtTime(cfg.freq * 0.9, time + 0.02)
    osc.connect(gain)
    gain.connect(ctx.destination)
    gain.gain.setValueAtTime(cfg.vol * 1.1, time)
    gain.gain.exponentialRampToValueAtTime(0.001, time + 0.055)
    osc.start(time)
    osc.stop(time + 0.06)
    // thin ring
    const osc2 = ctx.createOscillator()
    const g2 = ctx.createGain()
    osc2.type = 'sine'
    osc2.frequency.value = cfg.freq * 1.5
    osc2.connect(g2)
    g2.connect(ctx.destination)
    g2.gain.setValueAtTime(cfg.vol * 0.25, time)
    g2.gain.exponentialRampToValueAtTime(0.001, time + 0.09)
    osc2.start(time)
    osc2.stop(time + 0.1)

  } else if (effectiveStyle === 'hihat') {
    // Hi-hat: filtered noise burst
    const bufferSize = Math.ceil(ctx.sampleRate * 0.06)
    const buffer = ctx.createBuffer(1, bufferSize, ctx.sampleRate)
    const data = buffer.getChannelData(0)
    for (let i = 0; i < bufferSize; i++) data[i] = Math.random() * 2 - 1
    const source = ctx.createBufferSource()
    source.buffer = buffer
    const hpf = ctx.createBiquadFilter()
    hpf.type = 'highpass'
    hpf.frequency.value = 7000
    const gain = ctx.createGain()
    gain.gain.setValueAtTime(cfg.vol * 0.9, time)
    gain.gain.exponentialRampToValueAtTime(0.001, time + 0.045)
    source.connect(hpf)
    hpf.connect(gain)
    gain.connect(ctx.destination)
    source.start(time)
    source.stop(time + 0.06)

  } else if (effectiveStyle === 'cowbell') {
    // Cowbell: two square waves at classic 808 intervals
    for (const freq of [cfg.freq * 0.39, cfg.freq * 0.31]) {
      const osc = ctx.createOscillator()
      const gain = ctx.createGain()
      osc.type = 'square'
      osc.frequency.value = freq
      osc.connect(gain)
      gain.connect(ctx.destination)
      gain.gain.setValueAtTime(cfg.vol * 0.35, time)
      gain.gain.exponentialRampToValueAtTime(0.001, time + 0.18)
      osc.start(time)
      osc.stop(time + 0.2)
    }

  } else {
    // Click: sharp square wave pitch sweep
    const osc = ctx.createOscillator()
    const gain = ctx.createGain()
    osc.type = 'square'
    osc.connect(gain)
    gain.connect(ctx.destination)
    osc.frequency.setValueAtTime(cfg.freq * 1.6, time)
    osc.frequency.exponentialRampToValueAtTime(cfg.freq * 0.5, time + 0.018)
    gain.gain.setValueAtTime(cfg.vol, time)
    gain.gain.exponentialRampToValueAtTime(0.001, time + 0.032)
    osc.start(time)
    osc.stop(time + 0.04)
  }
}

function runScheduler() {
  if (!isPlaying.value) return
  const ctx = getAudioCtx()
  const spb = 60 / bpm.value

  while (nextBeatTime < ctx.currentTime + 0.1) {
    const beatInBar = beatCount % (beatsPerBar.value ?? 4)
    scheduleBeat(nextBeatTime, beatModes.value[beatInBar] ?? 'normal', beatSounds.value[beatInBar])
    const delayMs = (nextBeatTime - ctx.currentTime) * 1000
    const b = beatInBar
    setTimeout(() => { if (isPlaying.value) currentBeat.value = b }, Math.max(0, delayMs))
    beatCount++
    nextBeatTime += spb
  }
  schedulerTimer = setTimeout(runScheduler, 25)
}

function startMetronome(syncStartTimeMs?: number) {
  const ctx = getAudioCtx()
  if (ctx.state === 'suspended') ctx.resume()

  if (syncStartTimeMs != null) {
    const offset = clockOffset.value ?? 0
    const delayMs = syncStartTimeMs - (Date.now() + offset)
    nextBeatTime = ctx.currentTime + Math.max(0, delayMs) / 1000
  } else {
    nextBeatTime = ctx.currentTime + 0.05
  }

  beatCount = 0
  isPlaying.value = true
  runScheduler()
}

function stopMetronome() {
  isPlaying.value = false
  currentBeat.value = -1
  if (schedulerTimer) { clearTimeout(schedulerTimer); schedulerTimer = null }
}

// ── Keyboard shortcut (Space = start/stop in solo mode) ───────────────────────
function handleKeydown(e: KeyboardEvent) {
  if (e.code === 'Space' && (e.target as HTMLElement).tagName !== 'INPUT' && (e.target as HTMLElement).tagName !== 'BUTTON') {
    e.preventDefault()
    if (mode.value === 'solo') toggleSolo()
  }
}

// ── Solo mode ─────────────────────────────────────────────────────────────────
function toggleSolo() {
  if (isPlaying.value) stopMetronome()
  else startMetronome()
}

// ── Multi-player WebSocket ────────────────────────────────────────────────────
const wsStatus = ref<'disconnected' | 'connecting' | 'connected'>('disconnected')
const ws = ref<WebSocket | null>(null)
const wsLog = ref<string[]>([])
const roomCode = ref('')
const newRoomCode = ref('')
const joinRoomCode = ref('')
const isOwner = ref(false)
const roomUsers = ref<string[]>([])
const clockOffset = ref<number | null>(null)
const username = ref('音樂人_' + Math.floor(Math.random() * 9000 + 1000))

function syncClock() {
  if (!ws.value) return
  const t0 = Date.now()
  ws.value.send(JSON.stringify({ action: 'getServerTime', _t0: t0 }))
}

function connectWS() {
  wsStatus.value = 'connecting'
  ws.value = new WebSocket(config.public.wsUrl as string)

  ws.value.onopen = () => {
    wsStatus.value = 'connected'
    wsLog.value.push('[已連線]')
    syncClock()
  }
  ws.value.onclose = () => {
    wsStatus.value = 'disconnected'
    wsLog.value.push('[已斷線]')
    stopMetronome()
  }
  ws.value.onerror = () => wsLog.value.push('[連線錯誤]')

  ws.value.onmessage = (event) => {
    const msg = JSON.parse(event.data)

    if (msg.type === 'serverTime') {
      const t1 = Date.now()
      clockOffset.value = msg.server_time - Math.round((t1 + (msg._t0 || t1)) / 2)
      wsLog.value.push(`[時鐘同步] 偏移 ${clockOffset.value}ms`)
      return
    }

    switch (msg.type) {
      case 'createSuccess':
        roomCode.value = msg.room; isOwner.value = true; roomUsers.value = [username.value]
        wsLog.value.push(`[建立] 房間 ${msg.room}`); break
      case 'createFail':
        wsLog.value.push(`[失敗] ${msg.message}`); break
      case 'joinSuccess':
        roomCode.value = msg.room; isOwner.value = msg.isOwner
        wsLog.value.push(`[加入] 房間 ${msg.room}`); break
      case 'currentUsers':
        roomUsers.value = msg.users; break
      case 'userJoined':
        roomUsers.value.push(msg.username); wsLog.value.push(`[進入] ${msg.username}`); break
      case 'userLeft':
        roomUsers.value = roomUsers.value.filter(u => u !== msg.username)
        wsLog.value.push(`[離開] ${msg.username}`); break
      case 'syncStart':
        startMetronome(msg.sync_start_time); wsLog.value.push('[開始] 節拍同步'); break
      case 'syncStop':
        stopMetronome(); wsLog.value.push('[停止]'); break
      case 'syncBPM':
        bpm.value = msg.bpm; wsLog.value.push(`[BPM] → ${msg.bpm}`); break
      case 'leaveSuccess':
        roomCode.value = ''; isOwner.value = false; roomUsers.value = []
        stopMetronome(); wsLog.value.push('[離開房間]'); break
      case 'error':
        wsLog.value.push(`[錯誤] ${msg.message}`); break
    }
  }
}

function toggleMulti() {
  if (!ws.value || wsStatus.value !== 'connected' || !roomCode.value) return
  if (isPlaying.value) {
    ws.value.send(JSON.stringify({ action: 'syncStop', room: roomCode.value }))
  } else if (isOwner.value) {
    ws.value.send(JSON.stringify({ action: 'syncStart', room: roomCode.value, bpm: bpm.value }))
  }
}

function onBpmChange() {
  if (mode.value !== 'multi' || !ws.value || !roomCode.value || !isOwner.value) return
  ws.value.send(JSON.stringify({ action: 'syncBPM', room: roomCode.value, bpm: bpm.value }))
}

function createRoom() {
  if (!ws.value || !newRoomCode.value) return
  ws.value.send(JSON.stringify({ action: 'createRoom', room: newRoomCode.value, username: username.value }))
  newRoomCode.value = ''
}

function joinRoom() {
  if (!ws.value || !joinRoomCode.value) return
  ws.value.send(JSON.stringify({ action: 'joinRoom', room: joinRoomCode.value, username: username.value }))
  joinRoomCode.value = ''
}

function leaveRoom() {
  if (!ws.value || !roomCode.value) return
  ws.value.send(JSON.stringify({ action: 'leaveRoom', room: roomCode.value }))
}

// 切換到多人模式時才連線 WS
watch(mode, (newMode) => {
  if (newMode === 'multi' && wsStatus.value === 'disconnected') {
    connectWS()
  }
  if (newMode === 'solo' && isPlaying.value) {
    stopMetronome()
  }
})

onMounted(() => window.addEventListener('keydown', handleKeydown))
onUnmounted(() => {
  stopMetronome()
  if (ws.value) ws.value.close()
  window.removeEventListener('keydown', handleKeydown)
})
</script>

<style scoped>
.text-brand { color: var(--color-brand); }
.bg-brand { background-color: var(--color-brand); }
.bg-brand-dark { background-color: var(--color-brand-dark); }
.hover\:bg-brand-dark:hover { background-color: var(--color-brand-dark); }
.border-brand { border-color: var(--color-brand); }
.hover\:bg-brand:hover { background-color: var(--color-brand); }
.hover\:border-brand:hover { border-color: var(--color-brand); }
.hover\:text-brand:hover { color: var(--color-brand); }
.focus\:border-brand:focus { border-color: var(--color-brand); }
.bg-sage { background-color: var(--color-sage); }
.text-charcoal { color: var(--color-charcoal); }
.bg-almond { background-color: var(--color-almond); }
.ring-brand { --tw-ring-color: var(--color-brand); }
</style>
