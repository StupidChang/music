<script setup lang="ts">
useHead({ title: '吉他和弦配置 - 音樂小工具 - Mmatching' })

type Quality = 'major' | 'minor' | '7' | 'm7' | 'maj7' | 'sus2' | 'sus4' | '9' | 'add9' | 'm9'

// Open string note (semitone from C=0). index 0 = str6(E) … 5 = str1(e)
const OPEN_NOTES = [4, 9, 2, 7, 11, 4]

const NOTE_MAP: Record<string, number> = {
  C:0,'C#':1,Db:1,D:2,'D#':3,Eb:3,E:4,F:5,'F#':6,Gb:6,G:7,'G#':8,Ab:8,A:9,'A#':10,Bb:10,B:11,
}

const QUALITY_ALIASES: Record<string, Quality> = {
  '':'major', M:'major', maj:'major', major:'major',
  m:'minor', min:'minor', minor:'minor', '-':'minor',
  '7':'7', dom7:'7',
  m7:'m7', min7:'m7',
  maj7:'maj7', M7:'maj7',
  sus2:'sus2',
  sus4:'sus4', sus:'sus4',
  '9':'9', dom9:'9',
  add9:'add9', add2:'add9',
  m9:'m9', min9:'m9',
}

// ── Full-chord shapes (used for 開放 / 高把位封閉) ──────────────
// Offsets: index 0 = str6 (low E) … 5 = str1 (high e). null = mute.
interface ShapeDef { rootStr: number; offsets: Partial<Record<Quality, (number | null)[]>> }
const SHAPES: Record<string, ShapeDef> = {
  E: {
    rootStr: 0,
    offsets: {
      major:  [0, 2, 2, 1, 0, 0],
      minor:  [0, 2, 2, 0, 0, 0],
      '7':    [0, 2, 0, 1, 0, 0],
      'm7':   [0, 2, 0, 0, 0, 0],
      'maj7': [0, 2, 1, 1, 0, 0],
      'sus2': [0, 2, 4, 4, 0, 0],
      'sus4': [0, 2, 2, 2, 0, 0],
      '9':    [0, 2, 0, 1, 0, 2],
      'add9': [0, 2, 2, 1, 0, 2],
      'm9':   [0, 2, 0, 0, 0, 2],
    },
  },
  A: {
    rootStr: 1,
    offsets: {
      major:  [null, 0, 2, 2, 2, 0],
      minor:  [null, 0, 2, 2, 1, 0],
      '7':    [null, 0, 2, 0, 2, 0],
      'm7':   [null, 0, 2, 0, 1, 0],
      'maj7': [null, 0, 2, 1, 2, 0],
      'sus2': [null, 0, 2, 2, 0, 0],
      'sus4': [null, 0, 2, 2, 3, 0],
      '9':    [null, 0, 2, 4, 2, 3],
      'add9': [null, 0, 2, 4, 2, 0],
      'm9':   [null, 0, 2, 4, 1, 0],
    },
  },
  D: {
    rootStr: 2,
    offsets: {
      major:  [null, null, 0, 2, 3, 2],
      minor:  [null, null, 0, 2, 3, 1],
      '7':    [null, null, 0, 2, 1, 2],
      'm7':   [null, null, 0, 2, 1, 1],
      'maj7': [null, null, 0, 2, 2, 2],
      'sus2': [null, null, 0, 2, 3, 0],
      'sus4': [null, null, 0, 2, 3, 3],
      '9':    [null, null, 0, 2, 1, 0],
      'add9': [null, null, 0, 2, 3, 0],
      'm9':   [null, null, 0, 2, 1, 0],
    },
  },
}
const QUALITY_FALLBACK: Partial<Record<Quality, Quality>> = { '9':'7', add9:'major', m9:'m7' }

// Iconic open voicings that the movable E/A/D shapes can't produce (C & G families).
// index 0 = str6 … 5 = str1, null = mute.
const OPEN_LIBRARY: Record<string, (number | null)[]> = {
  Cmajor: [null, 3, 2, 0, 1, 0],
  Cmaj7:  [null, 3, 2, 0, 0, 0],
  C7:     [null, 3, 2, 3, 1, 0],
  Gmajor: [3, 2, 0, 0, 0, 3],
  G7:     [3, 2, 0, 0, 0, 1],
  Gmaj7:  [3, 2, 0, 0, 0, 2],
}

// 3-note tone sets (semitone offsets from root) for triad string-set voicings.
const TRIAD_TONES: Record<Quality, number[]> = {
  major: [0, 4, 7], minor: [0, 3, 7],
  '7': [0, 4, 10], m7: [0, 3, 10], maj7: [0, 4, 11],
  sus2: [0, 2, 7], sus4: [0, 5, 7],
  '9': [0, 4, 10], add9: [2, 4, 7], m9: [0, 3, 10],
}

const SHARP_DISPLAY = ['C','C#','D','D#','E','F','F#','G','G#','A','A#','B']
const FLAT_DISPLAY  = ['C','Db','D','Eb','E','F','Gb','G','Ab','A','Bb','B']
function noteAt(si: number, absFret: number, sharp = true) {
  if (absFret < 0) return ''
  return (sharp ? SHARP_DISPLAY : FLAT_DISPLAY)[(OPEN_NOTES[si] + absFret) % 12]
}

// ── SVG constants ─────────────────────────────────────────
const PAD = 22, FRET_H = 28, STR_W = 22
const GX     = 36                            // grid left x (symmetric margins → grid centred, room for fr label)
const DIAG_W = GX * 2 + 5 * STR_W            // 182px
const DIAG_H = PAD + 5 * FRET_H + 22
const FR_X   = GX + 5 * STR_W + 12           // position label, in the right margin clear of the grid

interface Voicing {
  frets:      number[]      // -1 mute · 0 open · n = visual row
  baseFret:   number
  barre:      { fret: number; from: number; to: number } | null
  shapeLabel: string
  position:   string
  noteLabels: string[]
}

// Build a Voicing from absolute frets (null=mute, 0=open, n=fret number).
// wantBarre: draw a barre bar (only true barre chords — E/A shapes — set this).
function finalizeVoicing(abs: (number | null)[], shapeLabel: string, sharp = true, wantBarre = false): Voicing | null {
  const played = abs.filter((f): f is number => f != null && f > 0)
  const hasOpen = abs.some(f => f === 0)
  if (!played.length && !hasOpen) return null
  if (played.length && Math.max(...played) > 16) return null

  const minF = played.length ? Math.min(...played) : 0
  const maxF = played.length ? Math.max(...played) : 0
  // Open-string voicings start at the nut so the empty low frets read correctly (e.g. D = x x 0 2 3 2);
  // otherwise the window starts at the lowest fretted note and the position is flagged.
  const fromNut  = hasOpen && maxF <= 5
  const dispBase = (!played.length || fromNut) ? 1 : minF
  const frets    = abs.map(f => f == null ? -1 : f === 0 ? 0 : f - dispBase + 1)

  let barre: Voicing['barre'] = null
  if (wantBarre && played.length && minF > 0) {
    const idxs = abs.map((f, i) => ({ f, i })).filter(x => x.f === minF).map(x => x.i)
    if (idxs.length >= 2) barre = { fret: minF - dispBase + 1, from: Math.min(...idxs), to: Math.max(...idxs) }
  }

  return {
    frets, baseFret: dispBase, barre, shapeLabel,
    position: dispBase > 1 ? `第 ${dispBase} 格` : hasOpen ? '開放把位' : '第 1 格',
    noteLabels: abs.map((f, si) => f == null ? '' : noteAt(si, f, sharp)),
  }
}

// Average fretted position — the "hand position" used for movement cost.
function voicingPos(v: Voicing | null): number {
  if (!v) return 0
  const f = v.frets.map(rel => rel > 0 ? v.baseFret + rel - 1 : null).filter((x): x is number => x != null)
  return f.length ? f.reduce((a, b) => a + b, 0) / f.length : 0
}

// ── Voicing generators ────────────────────────────────────
function shapeAbs(noteIdx: number, quality: Quality, shapeKey: string, forceBarre: boolean): (number | null)[] | null {
  const shape = SHAPES[shapeKey]
  if (!shape) return null
  const offsets = shape.offsets[quality] ?? shape.offsets[QUALITY_FALLBACK[quality] as Quality ?? 'major'] ?? shape.offsets.major!
  const openNote = OPEN_NOTES[shape.rootStr]
  let baseFret = ((noteIdx - openNote) % 12 + 12) % 12
  if (forceBarre && baseFret === 0) baseFret = 12
  const nums = offsets.filter((o): o is number => o != null)
  if (baseFret + Math.min(...nums) < 0) baseFret += 12
  const abs = offsets.map(o => o == null ? null : baseFret + o)
  const played = abs.filter((f): f is number => f != null && f > 0)
  if (!played.length && !abs.some(f => f === 0)) return null
  if (played.length && Math.max(...played) > 16) return null
  return abs
}

// 開放和弦: prefer iconic open shapes / open strings, lowest position.
function openVoicing(root: string, quality: Quality, noteIdx: number, sharp: boolean): Voicing | null {
  const cands: { abs: (number | null)[]; label: string }[] = []
  const lib = OPEN_LIBRARY[root + quality]
  if (lib) cands.push({ abs: lib.slice(), label: '開放和弦' })
  for (const sk of ['E', 'A', 'D']) {
    const abs = shapeAbs(noteIdx, quality, sk, false)
    if (abs) cands.push({ abs, label: `開放和弦（${sk} 型）` })
  }
  if (!cands.length) return null
  const score = (c: { abs: (number | null)[] }) => {
    const played = c.abs.filter((f): f is number => f != null && f > 0)
    const open = c.abs.filter(f => f === 0).length
    const base = played.length ? Math.min(...played) : 0
    const sum = played.reduce((a, b) => a + b, 0)
    return (base > 3 ? 1000 : 0) - open * 10 + base * 3 + sum * 0.1
  }
  cands.sort((a, b) => score(a) - score(b))
  const best = cands[0]
  return finalizeVoicing(best.abs, best.label, sharp)
}

// 高把位封閉: E-shape (6弦根音) and A-shape (5弦根音) barre candidates.
function barreVoicings(noteIdx: number, quality: Quality, sharp: boolean): Voicing[] {
  const out: Voicing[] = []
  for (const [sk, lab] of [['E', 'E 型封閉（6弦根音）'], ['A', 'A 型封閉（5弦根音）']]) {
    const abs = shapeAbs(noteIdx, quality, sk, true)
    if (abs) { const v = finalizeVoicing(abs, lab, sharp, true); if (v) out.push(v) }
  }
  return out
}

// Triad voicings on a 3-string set (indices low→high). Returns inversions up the neck.
function triadVoicings(noteIdx: number, quality: Quality, strSet: number[], sharp: boolean): Voicing[] {
  const offs = TRIAD_TONES[quality] ?? TRIAD_TONES.major
  const toneSet = new Set(offs.map(o => (noteIdx + o) % 12))
  const out: Voicing[] = []
  const seen = new Set<string>()

  for (let span = 3; span <= 5 && out.length === 0; span++) {
    for (let anchor = 0; anchor <= 13; anchor++) {
      const per = strSet.map(si => {
        const a: number[] = []
        for (let f = anchor; f <= anchor + span; f++)
          if (f <= 16 && toneSet.has((OPEN_NOTES[si] + f) % 12)) a.push(f)
        return a
      })
      if (per.some(a => !a.length)) continue

      let best: { fr: number[]; key: string; span: number; low: number } | null = null
      for (const fa of per[0]) for (const fb of per[1]) for (const fc of per[2]) {
        const notes = [
          (OPEN_NOTES[strSet[0]] + fa) % 12,
          (OPEN_NOTES[strSet[1]] + fb) % 12,
          (OPEN_NOTES[strSet[2]] + fc) % 12,
        ]
        if (new Set(notes).size !== 3) continue
        const fr = [fa, fb, fc]
        const fretted = fr.filter(f => f > 0)
        const s = fretted.length ? Math.max(...fretted) - Math.min(...fretted) : 0
        if (s > span) continue
        const cand = { fr, key: fr.join(','), span: s, low: Math.min(...fr) }
        if (!best || cand.span < best.span || (cand.span === best.span && cand.low < best.low)) best = cand
      }
      if (best && !seen.has(best.key)) {
        seen.add(best.key)
        const abs: (number | null)[] = [null, null, null, null, null, null]
        strSet.forEach((si, idx) => { abs[si] = best!.fr[idx] })
        const v = finalizeVoicing(abs, '', sharp)
        if (v) {
          const bassIdx = abs.findIndex(f => f != null)
          v.shapeLabel = `低音 ${noteAt(bassIdx, abs[bassIdx] as number, sharp)}`
          out.push(v)
        }
      }
    }
  }
  out.sort((a, b) => voicingPos(a) - voicingPos(b))
  return out
}

// ── Path optimizer (Viterbi over candidate voicings per chord) ──
function optimizePath(layers: (Voicing | null)[][]): { chosen: (Voicing | null)[]; shifts: number[]; total: number } {
  const cands = layers.map(l => l.length ? l : [null])
  const n = cands.length
  if (!n) return { chosen: [], shifts: [], total: 0 }

  const dp: number[][] = [], back: number[][] = []
  cands.forEach((layer, i) => {
    dp[i] = []; back[i] = []
    layer.forEach((v, j) => {
      const p = voicingPos(v)
      if (i === 0) { dp[i][j] = p * 0.05; back[i][j] = -1; return }
      let bestC = Infinity, bestK = 0
      cands[i - 1].forEach((pv, k) => {
        const c = dp[i - 1][k] + Math.abs(p - voicingPos(pv))
        if (c < bestC) { bestC = c; bestK = k }
      })
      dp[i][j] = bestC + p * 0.001
      back[i][j] = bestK
    })
  })

  let bk = 0, bc = Infinity
  dp[n - 1].forEach((c, j) => { if (c < bc) { bc = c; bk = j } })
  const chosen: (Voicing | null)[] = []
  let k = bk
  for (let i = n - 1; i >= 0; i--) { chosen[i] = cands[i][k]; k = back[i][k] }
  const shifts = chosen.map((v, i) => i === 0 ? 0 : Math.round(voicingPos(v) - voicingPos(chosen[i - 1])))
  return { chosen, shifts, total: shifts.reduce((a, b) => a + Math.abs(b), 0) }
}

// ── 日搖（J-rock）主吉他 voicing 生成器 ───────────────────────
// 高把位、省略根音/五度、保留空弦共鳴，帶 add9/sus/maj7 等色彩音；
// 過濾半音叢集（實際音高），要求保留三度與至少一個色彩音 → 聽得出和弦又有質感。
const OPEN_MIDI = [40, 45, 50, 55, 59, 64]  // str6..str1: E2 A2 D3 G3 B3 E4

// 色彩音盤：根音上方半音數 → 角色名
const JR_PALETTE: Partial<Record<Quality, Record<number, string>>> = {
  major: { 0:'R', 2:'9', 4:'3', 5:'11', 7:'5', 9:'6', 11:'maj7' },
  minor: { 0:'R', 2:'9', 3:'b3', 5:'11', 7:'5', 9:'6', 10:'b7' },
  '7':   { 0:'R', 2:'9', 4:'3', 7:'5', 9:'13', 10:'b7' },
  m7:    { 0:'R', 2:'9', 3:'b3', 5:'11', 7:'5', 10:'b7' },
  maj7:  { 0:'R', 2:'9', 4:'3', 7:'5', 9:'6', 11:'maj7' },
  sus2:  { 0:'R', 2:'9', 7:'5', 9:'6' },
  sus4:  { 0:'R', 5:'4', 7:'5', 10:'b7' },
  '9':   { 0:'R', 2:'9', 4:'3', 7:'5', 10:'b7' },
  add9:  { 0:'R', 2:'9', 4:'3', 7:'5', 9:'6' },
  m9:    { 0:'R', 2:'9', 3:'b3', 5:'11', 7:'5', 10:'b7' },
}
const JR_EXT   = new Set(['9', '6', 'maj7', '11', '13', 'b7', '4'])
const JR_THIRD = new Set(['3', 'b3'])
const MINOR_Q  = new Set<Quality>(['minor', 'm7', 'm9'])

function jrColorName(rootDisp: string, quality: Quality, abs: (number | null)[], noteIdx: number): string {
  const pal = JR_PALETTE[quality] ?? JR_PALETTE.major!
  const roles = new Set(abs.map((f, si) =>
    f == null ? null : pal[((OPEN_NOTES[si] + f - noteIdx) % 12 + 12) % 12]).filter(Boolean))
  const b = MINOR_Q.has(quality) ? rootDisp + 'm' : rootDisp
  if (roles.has('b7') && roles.has('9')) return b + '9'
  if (roles.has('b7'))   return b + '7'
  if (roles.has('maj7')) return b + 'maj7'
  if (roles.has('9'))    return b + 'add9'
  if (roles.has('4') && !roles.has('3') && !roles.has('b3')) return rootDisp + 'sus4'
  if (roles.has('6'))    return b + '6'
  if (roles.has('11'))   return b + 'add11'
  return b
}

interface JCand { voicing: Voicing; score: number; key: string }

const JR_FRAME = new Set(['R', '5', 'b7', 'maj7'])  // anchor tones so the chord stays recognisable

function jrockCandidates(rootDisp: string, noteIdx: number, quality: Quality, variant: 'ring' | 'high', sharp: boolean): JCand[] {
  const pal = JR_PALETTE[quality] ?? JR_PALETTE.major!
  const role = (pc: number) => pal[((pc - noteIdx) % 12 + 12) % 12]
  const sets = [[3, 4, 5], [2, 3, 4, 5], [2, 3, 4]]  // GBe · DGBe · DGB
  const raw: { abs: (number | null)[]; score: number; key: string }[] = []
  const seen = new Set<string>()

  for (const ss of sets) {
    for (let anchor = 0; anchor <= 12; anchor++) {
      const per = ss.map(si => {
        const a: number[] = []
        if (role(OPEN_NOTES[si] % 12) !== undefined) a.push(0)
        for (let f = Math.max(1, anchor); f <= anchor + 4; f++)
          if (f <= 15 && role((OPEN_NOTES[si] + f) % 12) !== undefined) a.push(f)
        return a
      })
      if (per.some(a => !a.length)) continue

      let best: { fr: number[]; score: number } | null = null
      const rec = (idx: number, fr: number[]) => {
        if (idx === ss.length) {
          const fretted = fr.filter(f => f > 0)
          if (fretted.length) { const sp = Math.max(...fretted) - Math.min(...fretted); if (sp > 4) return }
          const midi = fr.map((f, k) => OPEN_MIDI[ss[k]] + f)
          for (let a = 0; a < midi.length; a++) for (let b = a + 1; b < midi.length; b++) {
            const d = Math.abs(midi[a] - midi[b]); if (d === 0 || d === 1 || d === 13) return  // no unison / m2 / m9 cluster
          }
          const roles = fr.map((f, k) => role((OPEN_NOTES[ss[k]] + f) % 12) as string)
          const rset = new Set(roles)
          if (quality === 'sus4')      { if (!rset.has('4')) return }
          else if (quality === 'sus2') { if (!rset.has('9')) return }
          else                         { if (![...rset].some(r => JR_THIRD.has(r))) return }  // keep the 3rd → chord identity
          if (![...rset].some(r => JR_FRAME.has(r))) return                                   // need an anchor (root/5th/7th)
          const ext = roles.filter(r => JR_EXT.has(r)).length
          if (ext < 1) return                                                                 // need ≥1 colour tone
          const pcs = fr.map((f, k) => (OPEN_NOTES[ss[k]] + f) % 12)
          const open = fr.filter(f => f === 0).length
          const dups = pcs.length - new Set(pcs).size
          const fm = fretted.length ? Math.min(...fretted) : 0
          let sec = 0
          for (let a = 0; a < midi.length; a++) for (let b = a + 1; b < midi.length; b++) if (Math.abs(midi[a] - midi[b]) === 2) sec++
          let s = (ext === 1 ? 2.4 : ext === 2 ? 3.0 : 1.0) - dups * 1.1 - Math.max(0, sec - 1) * 0.9
          if (variant === 'ring') {
            s += Math.min(open, 2) * 1.5 + (fr.length === 3 ? 0.5 : 0)
            s += (fm >= 4 && fm <= 10) ? 1.6 : (fm >= 2 ? 0.5 : 0)
            if (ss[ss.length - 1] === 5 && fr[fr.length - 1] === 0) s += 0.6   // high-e rings
            if (rset.has('R')) s -= 0.4
          } else {
            s += -open * 0.7 + (fm >= 6 && fm <= 11 ? 2.0 : fm >= 4 ? 0.6 : -1.0) + (fr.length === 3 ? 0.3 : 0)
            if (rset.has('R')) s -= 0.2
          }
          if (!best || s > best.score) best = { fr: fr.slice(), score: s }
          return
        }
        for (const f of per[idx]) { fr.push(f); rec(idx + 1, fr); fr.pop() }
      }
      rec(0, [])

      if (best) {
        const abs: (number | null)[] = [null, null, null, null, null, null]
        ss.forEach((si, k) => { abs[si] = best!.fr[k] })
        const key = abs.map(x => x == null ? 'x' : x).join(',')
        if (!seen.has(key)) { seen.add(key); raw.push({ abs, score: best.score, key }) }
      }
    }
  }
  if (!raw.length) return []
  const top = Math.max(...raw.map(r => r.score))
  return raw
    .filter(r => r.score >= top - 3.0)
    .map(r => {
      const v = finalizeVoicing(r.abs, '', sharp)
      if (!v) return null
      v.shapeLabel = jrColorName(rootDisp, quality, r.abs, noteIdx)
      return { voicing: v, score: r.score, key: r.key }
    })
    .filter((c): c is JCand => c !== null)
    .sort((a, b) => voicingPos(a.voicing) - voicingPos(b.voicing))
}

// taste-aware Viterbi: balances hand movement against the per-voicing tastefulness score
function optimizeJrock(layers: JCand[][], avoid?: (string | undefined)[]):
  { chosen: (Voicing | null)[]; keys: (string | undefined)[]; shifts: number[]; total: number } {
  const C = layers.map(l => l.length ? l : [null])
  const n = C.length
  if (!n) return { chosen: [], keys: [], shifts: [], total: 0 }
  const topS = C.map(L => Math.max(0, ...L.map(c => c ? c.score : 0)))
  const P = (c: JCand | null) => c ? voicingPos(c.voicing) : 0

  const dp: number[][] = [], back: number[][] = []
  C.forEach((L, i) => {
    dp[i] = []; back[i] = []
    L.forEach((c, j) => {
      const p = P(c)
      const t = c ? (topS[i] - c.score) * 0.7 : 0                          // prefer tasteful voicings
      const av = (avoid && c && avoid[i] === c.key) ? 1.6 : 0              // nudge version B away from A's pick
      if (i === 0) { dp[i][j] = p * 0.02 + t + av; back[i][j] = -1; return }
      let bestC = Infinity, bestK = 0
      C[i - 1].forEach((pc, k) => {
        const cc = dp[i - 1][k] + Math.abs(p - P(pc))
        if (cc < bestC) { bestC = cc; bestK = k }
      })
      dp[i][j] = bestC + t + av
      back[i][j] = bestK
    })
  })

  let bk = 0, bc = Infinity
  dp[n - 1].forEach((c, j) => { if (c < bc) { bc = c; bk = j } })
  const chosen: (Voicing | null)[] = [], keys: (string | undefined)[] = []
  let k = bk
  for (let i = n - 1; i >= 0; i--) { chosen[i] = C[i][k]?.voicing ?? null; keys[i] = C[i][k]?.key; k = back[i][k] }
  const shifts = chosen.map((v, i) => i === 0 ? 0 : Math.round(voicingPos(v) - voicingPos(chosen[i - 1])))
  return { chosen, keys, shifts, total: shifts.reduce((a, b) => a + Math.abs(b), 0) }
}

// ── Parse ─────────────────────────────────────────────────
function parseChord(raw: string): { root: string; quality: Quality; display: string; sharp: boolean } | null {
  const m = raw.match(/^([A-G][#b]?)(.*)$/)
  if (!m) return null
  const enharmonic: Record<string, string> = { Db:'C#', Eb:'D#', Gb:'F#', Ab:'G#', Bb:'A#' }
  const root = enharmonic[m[1]] ?? m[1]
  if (NOTE_MAP[root] === undefined) return null
  const quality = QUALITY_ALIASES[m[2].trim()] ?? 'major'
  // note-name spelling: flat keys → flats, sharp keys → sharps (F-area defaults flat)
  const sharp = m[1].includes('b') ? false : m[1].includes('#') ? true : m[1] !== 'F'
  return { root, quality, display: raw, sharp }
}

// ── State ─────────────────────────────────────────────────
const inputText  = ref('F G Em Am')
const parseError = ref('')

interface ParsedChord { key: string; display: string; root: string; quality: Quality; noteIdx: number; sharp: boolean }
const parsed = ref<ParsedChord[]>([])

function process() {
  parseError.value = ''
  const tokens = inputText.value.trim().split(/[\s\-|,\/]+/).filter(Boolean)
  if (!tokens.length) { parsed.value = []; return }
  const out: ParsedChord[] = []
  for (const [i, token] of tokens.entries()) {
    const p = parseChord(token)
    if (!p) { parseError.value = `無法辨識和弦：${token}`; continue }
    out.push({ key: `${token}-${i}`, ...p, noteIdx: NOTE_MAP[p.root] })
  }
  parsed.value = out
}
watch(inputText, process, { immediate: true })

interface CatResult {
  key: string; label: string; desc: string; total: number
  items: { voicing: Voicing | null; shift: number }[]
}

const categories = computed<CatResult[]>(() => {
  const cs = parsed.value
  if (!cs.length) return []

  const layersFor = (kind: string) => cs.map(c => {
    const sh = c.sharp
    switch (kind) {
      case 'open':   return [openVoicing(c.root, c.quality, c.noteIdx, sh)].filter(Boolean) as Voicing[]
      case 'barre':  return barreVoicings(c.noteIdx, c.quality, sh)
      case 'tri123': return triadVoicings(c.noteIdx, c.quality, [3, 4, 5], sh) // G B e
      case 'tri234': return triadVoicings(c.noteIdx, c.quality, [2, 3, 4], sh) // D G B
      case 'tri345': return triadVoicings(c.noteIdx, c.quality, [1, 2, 3], sh) // A D G
      default: return []
    }
  })

  const defs = [
    { key: 'open',   label: '開放和弦',     desc: '低把位 · 儘量用空弦' },
    { key: 'barre',  label: '高把位封閉',   desc: 'E 型／A 型封閉，自動選最近的把位' },
    { key: 'tri123', label: '高把位三和弦', desc: '1-2-3 弦（G B e）' },
    { key: 'tri234', label: '234 弦三和弦', desc: '2-3-4 弦（D G B）' },
    { key: 'tri345', label: '345 弦三和弦', desc: '3-4-5 弦（A D G）' },
  ]
  const results: CatResult[] = defs.map(d => {
    const { chosen, shifts, total } = optimizePath(layersFor(d.key))
    return { ...d, total, items: chosen.map((v, i) => ({ voicing: v, shift: shifts[i] })) }
  })

  // 日搖主吉他：兩個版本（開放共鳴 / 高把位封閉）供對照
  const ra = optimizeJrock(cs.map(c => jrockCandidates(c.root, c.noteIdx, c.quality, 'ring', c.sharp)))
  const rb = optimizeJrock(cs.map(c => jrockCandidates(c.root, c.noteIdx, c.quality, 'high', c.sharp)), ra.keys)
  results.push(
    { key: 'jrockA', label: '日搖主吉他 A · 開放共鳴', desc: '高音弦留空弦、中高把位、省略根音 → 閃亮空靈',
      total: ra.total, items: ra.chosen.map((v, i) => ({ voicing: v, shift: ra.shifts[i] })) },
    { key: 'jrockB', label: '日搖主吉他 B · 高把位封閉', desc: '壓在高把位、少空弦、紮實濃厚的色彩和弦',
      total: rb.total, items: rb.chosen.map((v, i) => ({ voicing: v, shift: rb.shifts[i] })) },
  )
  return results
})

const examples = [
  { label: 'F G Em Am',      value: 'F G Em Am'   },
  { label: '流行 I-V-vi-IV', value: 'C G Am F'    },
  { label: '爵士 ii-V-I',    value: 'Dm7 G7 Cmaj7' },
  { label: '小調進行',       value: 'Am F C G'    },
]

function shiftLabel(s: number) {
  return s === 0 ? '原位' : s > 0 ? `↑${s}` : `↓${-s}`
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
          <p class="text-xs text-stone-400">輸入和弦進行，產生 4 種彈法，並自動最佳化整段的把位移動路徑</p>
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
            placeholder="例如：F G Em Am"
          />
          <p v-if="parseError" class="text-xs text-red-500 mt-1.5">⚠ {{ parseError }}</p>
          <p class="text-xs text-stone-400 mt-1.5">
            空格 / - / 逗號分隔。支援：major · m · 7 · m7 · maj7 · sus2 · sus4 · 9 · add9 · m9
          </p>
        </div>

        <div class="flex flex-wrap gap-2">
          <button
            v-for="ex in examples" :key="ex.label"
            class="px-3 py-1.5 text-xs font-medium rounded-lg border border-stone-200 text-stone-500 hover:border-stone-400 hover:text-charcoal transition"
            @click="inputText = ex.value"
          >{{ ex.label }}</button>
        </div>
      </div>

      <!-- Results: one optimized path per category -->
      <div v-if="categories.length" class="space-y-5">
        <div
          v-for="cat in categories"
          :key="cat.key"
          class="bg-white rounded-2xl border border-stone-200 overflow-hidden"
        >
          <div class="flex items-center gap-3 px-6 py-4 border-b border-stone-100 bg-stone-50">
            <div>
              <span class="text-base font-bold text-charcoal">{{ cat.label }}</span>
              <span class="text-xs text-stone-400 ml-2">{{ cat.desc }}</span>
            </div>
            <span class="text-xs px-2.5 py-1 rounded-full bg-stone-200 text-stone-600 font-semibold ml-auto whitespace-nowrap">
              總移動 {{ cat.total }} 格
            </span>
          </div>

          <div class="px-6 py-6 flex items-start gap-1 overflow-x-auto">
            <template v-for="(item, i) in cat.items" :key="i">
              <div class="flex flex-col items-center flex-shrink-0">
                <span class="text-lg font-bold text-charcoal mb-1">{{ parsed[i].display }}</span>

                <!-- Chord diagram (inlined; no runtime template compiler needed) -->
                <div class="flex flex-col items-center">
                  <template v-if="item.voicing">
                    <div class="text-xs font-bold mb-0.5 text-stone-600">{{ item.voicing.shapeLabel }}</div>
                    <div class="text-[10px] mb-3 px-2 py-0.5 rounded-full bg-stone-100 text-stone-400">{{ item.voicing.position }}</div>
                    <svg :width="DIAG_W" :height="DIAG_H">
                      <!-- starting-fret label (only when the window isn't at the nut) -->
                      <text v-if="item.voicing.baseFret > 1"
                        :x="FR_X" :y="PAD + FRET_H * 0.55"
                        font-size="9" fill="#78716c" text-anchor="start"
                      >{{ item.voicing.baseFret }}fr</text>

                      <line v-for="f in 6" :key="'fret-'+f"
                        :x1="GX" :y1="PAD + (f-1)*FRET_H"
                        :x2="GX + 5*STR_W" :y2="PAD + (f-1)*FRET_H"
                        stroke="#d6d3d1" :stroke-width="f===1 ? 3 : 1"
                      />
                      <line v-for="s in 6" :key="'str-'+s"
                        :x1="GX+(s-1)*STR_W" :y1="PAD"
                        :x2="GX+(s-1)*STR_W" :y2="PAD+5*FRET_H"
                        :stroke="item.voicing.frets[s-1]===-1 ? '#e7e5e4' : '#a8a29e'"
                        stroke-width="1"
                      />

                      <rect v-if="item.voicing.barre"
                        :x="GX + item.voicing.barre.from*STR_W - 9"
                        :y="PAD + (item.voicing.barre.fret-0.5)*FRET_H - 9"
                        :width="(item.voicing.barre.to - item.voicing.barre.from)*STR_W + 18"
                        height="18" rx="9"
                        style="fill: var(--color-charcoal)"
                      />

                      <g v-for="(fret, si) in item.voicing.frets" :key="'dot-'+si">
                        <text v-if="fret===-1"
                          :x="GX+si*STR_W" :y="PAD-7"
                          font-size="11" fill="#ef4444" text-anchor="middle" font-weight="bold">×</text>
                        <circle v-else-if="fret===0"
                          :cx="GX+si*STR_W" :cy="PAD-9"
                          r="5" fill="none" stroke="#78716c" stroke-width="1.5"/>
                        <circle v-else
                          :cx="GX+si*STR_W" :cy="PAD+(fret-0.5)*FRET_H"
                          r="9" style="fill: var(--color-charcoal)"/>
                        <text v-if="fret>0"
                          :x="GX+si*STR_W" :y="PAD+(fret-0.5)*FRET_H+4"
                          font-size="7" fill="white" text-anchor="middle">{{ item.voicing.noteLabels[si] }}</text>
                      </g>

                      <text v-for="(name, si) in ['E','A','D','G','B','e']" :key="'sl-'+si"
                        :x="GX+si*STR_W" :y="PAD+5*FRET_H+14"
                        font-size="9" fill="#a8a29e" text-anchor="middle">{{ name }}</text>
                    </svg>

                    <div class="flex mt-1" :style="{ gap: (STR_W-12)+'px' }">
                      <span v-for="(fret, si) in item.voicing.frets" :key="'fn-'+si"
                        class="w-3 text-center text-[9px] font-mono"
                        :class="fret===-1 ? 'text-red-400' : 'text-stone-400'"
                      >{{ fret===-1 ? '×' : fret===0 ? '0' : item.voicing.baseFret+fret-1 }}</span>
                    </div>
                  </template>
                  <div v-else class="flex flex-col items-center justify-center w-28 h-28 text-stone-200">
                    <span class="text-xs">無可用配置</span>
                  </div>
                </div>
              </div>
              <!-- Movement indicator between chords -->
              <div
                v-if="i < cat.items.length - 1"
                class="flex flex-col items-center justify-center self-center flex-shrink-0 px-1 pt-7"
              >
                <UIcon name="i-lucide-arrow-right" class="w-4 h-4 text-stone-300" />
                <span
                  class="text-[10px] font-mono font-bold mt-0.5 whitespace-nowrap"
                  :class="cat.items[i + 1].shift === 0 ? 'text-emerald-500' : 'text-leather'"
                >{{ shiftLabel(cat.items[i + 1].shift) }}</span>
              </div>
            </template>
          </div>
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
        <span class="flex items-center gap-1.5"><span class="text-leather font-bold">↑/↓</span>把位移動格數</span>
        <span>「第 N 格」標示起始把位 · 圖下數字為各弦實際格位</span>
      </div>
    </div>
  </div>
</template>

<style scoped>
.bg-charcoal   { background-color: var(--color-charcoal); }
.text-charcoal { color: var(--color-charcoal); }
.text-almond   { color: var(--color-almond); }
.bg-almond     { background-color: var(--color-almond); }
.bg-leather    { background-color: var(--color-leather); }
.text-leather  { color: var(--color-leather); }
.border-leather{ border-color: var(--color-leather); }
</style>
