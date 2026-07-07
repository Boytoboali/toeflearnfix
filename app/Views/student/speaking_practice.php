<?= $this->extend('layouts/student') ?>

<?= $this->section('head') ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com" rel="preconnect" />
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.10.0/dist/tabler-icons.min.css" />
<script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: { sans: ['Hanken Grotesk', 'sans-serif'] },
        colors: {
          pg: { DEFAULT: '#1B4332', light: '#E8F5E9', border: '#C8E6C9', dark: '#17402b' }
        }
      }
    }
  }
</script>
<style>
  body { background: #F1F5F1; color: #111827; font-family: 'Hanken Grotesk', sans-serif; }

  /* Topic chip */
  .topic-chip { transition: border-color .15s, background .15s, box-shadow .15s; }
  .topic-chip.active { border-color: #1B4332 !important; background: #E8F5E9; box-shadow: 0 0 0 3px rgba(27,67,50,.08); }
  .topic-chip:not(.active):hover { border-color: #9CA3AF; }

  /* Timer ring */
  #timerRing { transition: stroke-dashoffset 1s linear; }

  /* Mic pulse */
  @keyframes pulse-ring {
    0%   { box-shadow: 0 0 0 0   rgba(220,38,38,.5); }
    70%  { box-shadow: 0 0 0 22px rgba(220,38,38,0); }
    100% { box-shadow: 0 0 0 0   rgba(220,38,38,0); }
  }
  .recording-pulse { animation: pulse-ring 1.4s ease-out infinite; }

  /* Live transcript ticker */
  #liveTicker {
    font-size: 13px; color: #6B7280; font-style: italic;
    min-height: 36px; line-height: 1.6;
    transition: opacity .3s;
  }

  /* Score bar fill (animated via JS) */
  .score-bar-fill { height: 100%; border-radius: 999px; width: 0; }

  /* Waveform bars (decorative) */
  @keyframes wave {
    0%,100% { height: 8px; }
    50%      { height: 28px; }
  }
  .wave-bar { width: 4px; border-radius: 3px; background: #1B4332; animation: wave 1s ease-in-out infinite; }
  .wave-bar:nth-child(2) { animation-delay: .15s; }
  .wave-bar:nth-child(3) { animation-delay: .30s; }
  .wave-bar:nth-child(4) { animation-delay: .45s; }
  .wave-bar:nth-child(5) { animation-delay: .60s; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="min-h-screen p-5 lg:p-10 bg-[#F1F5F1]">
  <div class="max-w-7xl mx-auto">

    <!-- Page header -->
    <div class="mb-8">
      <div class="flex items-center gap-2 text-sm text-gray-400 mb-3">
        <i class="ti ti-book-2 text-base"></i>
        <span>Learning</span>
        <i class="ti ti-chevron-right text-xs"></i>
        <span>Speaking Practice</span>
      </div>
      <h1 class="text-3xl font-bold text-gray-900 mb-1">Speaking Practice</h1>
      <p class="text-gray-500 text-sm">Latih pengucapan dan kemampuan berbicara Bahasa Inggris dengan feedback otomatis berbasis standar TOEFL.</p>
    </div>

    <section class="flex flex-col flex-1 w-full min-w-0 space-y-6">

      <!-- ── Sidebar ── -->
      <aside class="space-y-2.5">
        <div class="flex items-center justify-between mb-3">
          <div>
            <h2 class="font-semibold text-gray-900 text-sm">Pilih Topik</h2>
            <p class="text-xs text-gray-400 mt-0.5">5 kategori · 10 topik tiap kategori</p>
          </div>
          <button onclick="shuffleTopic()"
            class="text-xs font-semibold text-[#1B4332] bg-[#E8F5E9] hover:bg-[#C8E6C9] px-3 py-1.5 rounded-full transition flex items-center gap-1">
            <i class="ti ti-shuffle text-xs"></i> Acak
          </button>
        </div>
        <div id="topicList" class="space-y-2"></div>
      </aside>

      <!-- ── Main ── -->
      <section class="space-y-5 min-w-0">

        <!-- Topic card -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
          <div class="flex items-start justify-between gap-4 mb-4">
            <span class="inline-flex items-center gap-2 text-xs font-semibold text-[#1B4332] bg-[#E8F5E9] px-3 py-1 rounded-full shrink-0">
              <i class="ti ti-certificate text-sm"></i> TOEFL Speaking
            </span>
            <span class="text-xs text-gray-400 shrink-0" id="durLabel">Durasi: 45 detik</span>
          </div>
          <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1.5">Topik</p>
          <h3 id="topicQuestion" class="text-xl font-semibold text-gray-900 leading-snug mb-1"></h3>
          <p id="topicHint" class="text-sm text-gray-400 mt-1"></p>
          <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
            <span id="topicCounter" class="text-xs text-gray-400"></span>
            <div class="flex gap-2">
              <button onclick="navTopic(-1)"
                class="w-7 h-7 rounded-lg border border-gray-200 flex items-center justify-center text-gray-400 hover:border-gray-400 hover:text-gray-700 transition text-xs">
                <i class="ti ti-chevron-left"></i>
              </button>
              <button onclick="navTopic(1)"
                class="w-7 h-7 rounded-lg border border-gray-200 flex items-center justify-center text-gray-400 hover:border-gray-400 hover:text-gray-700 transition text-xs">
                <i class="ti ti-chevron-right"></i>
              </button>
            </div>
          </div>
        </div>

        <!-- Recorder card -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 flex flex-col items-center gap-5 text-center">

          <!-- Timer ring -->
          <div class="relative w-32 h-32">
            <svg class="w-full h-full -rotate-90" viewBox="0 0 120 120">
              <circle cx="60" cy="60" r="52" fill="none" stroke="#E5E7EB" stroke-width="7"/>
              <circle id="timerRing" cx="60" cy="60" r="52" fill="none"
                stroke="#1B4332" stroke-width="7"
                stroke-linecap="round"
                stroke-dasharray="327"
                stroke-dashoffset="0"/>
            </svg>
            <div class="absolute inset-0 flex flex-col items-center justify-center">
              <span id="timer" class="text-3xl font-bold text-gray-900 tabular-nums leading-none">0:45</span>
              <span class="text-[10px] text-gray-400 mt-0.5">detik</span>
            </div>
          </div>

          <!-- Waveform (visible saat recording) -->
          <div id="waveform" class="hidden items-center gap-1.5 h-8">
            <div class="wave-bar"></div>
            <div class="wave-bar"></div>
            <div class="wave-bar"></div>
            <div class="wave-bar"></div>
            <div class="wave-bar"></div>
          </div>

          <!-- Mic button -->
          <button id="micBtn" onclick="handleMicClick()" aria-label="Toggle Recording"
            class="w-20 h-20 rounded-full bg-[#1B4332] text-white flex items-center justify-center shadow-lg hover:bg-[#17402b] active:scale-95 transition-all">
            <i id="micIcon" class="ti ti-microphone text-3xl"></i>
          </button>

          <!-- Live transcript -->
          <div id="liveTicker" class="w-full max-w-lg px-4 text-center opacity-60">Klik mikrofon untuk mulai bicara</div>

          <!-- Action buttons row -->
          <div class="flex items-center gap-3">
            <!-- Start / Analyzing button (always visible, changes state) -->
            <button id="recBtn" onclick="handleMicClick()"
              class="inline-flex items-center gap-2 rounded-full bg-[#1B4332] text-white px-8 py-2.5 text-sm font-semibold shadow hover:bg-[#17402b] transition-all">
              <i id="recIcon" class="ti ti-player-record text-sm"></i>
              <span id="recBtnText">Mulai Rekam</span>
            </button>

            <!-- Stop button — only visible while recording -->
            <button id="stopBtn" onclick="handleStopClick()"
              style="display:none;"
              class="inline-flex items-center gap-2 rounded-full bg-red-600 text-white px-8 py-2.5 text-sm font-semibold shadow hover:bg-red-700 transition-all">
              <i class="ti ti-player-stop text-sm"></i>
              <span>Stop Recording</span>
            </button>
          </div>

          <!-- Word count live -->
          <p id="wordCounter" class="text-xs text-gray-400 hidden">0 kata terdeteksi</p>
        </div>

        <!-- Result — full width, no width constraints -->
        <div
    id="resultSection"
    class="w-full flex flex-col gap-6"
    style="display:none;">
</div>

      </section>
    </div>
  </div>
</div>

<script>
/* ════════════════════════════════════════════════════
   TOPICS  (5 categories × 10 each)
════════════════════════════════════════════════════ */
const topics = {
  daily: {
    label:'Daily Life', icon:'ti-home', dur:45,
    list:[
      {q:'Describe your favorite place to study',hint:'Include the atmosphere, why you like it, and how it helps you focus.'},
      {q:'What do you usually do on weekends?',hint:'Describe your routine with as many details as possible.'},
      {q:'Describe your morning routine',hint:'Include habits, timings, and how it affects your day.'},
      {q:'Talk about your favorite food and why you like it',hint:'Describe taste, appearance, and any special memories.'},
      {q:'Describe a person in your life who inspires you',hint:'Explain what they do and why they inspire you.'},
      {q:'What is your favorite hobby and how did you start it?',hint:'Give details about when, where, and why you enjoy it.'},
      {q:'Describe a memorable childhood memory',hint:'Include where you were, who was there, and how you felt.'},
      {q:'What kind of music do you enjoy and why?',hint:'Talk about genres, artists, and occasions you listen.'},
      {q:'Describe your hometown and what makes it special',hint:'Include geography, culture, food, or local traditions.'},
      {q:'What is something you want to learn and why?',hint:'Be specific about the skill and your motivation.'},
    ]
  },
  education:{
    label:'Education', icon:'ti-school', dur:60,
    list:[
      {q:'What is the best way to learn a new language?',hint:'Give examples from your own experience.'},
      {q:'Describe a teacher who influenced you',hint:'Explain what made them special and how they shaped you.'},
      {q:'Is online learning better than classroom learning?',hint:'Compare advantages and disadvantages of both.'},
      {q:'How important is university education today?',hint:'Discuss both sides with real-life examples.'},
      {q:'What subject did you find most challenging and why?',hint:'Explain the difficulty and how you overcame it.'},
      {q:'Should students choose all their own subjects?',hint:'Give reasons and consider potential drawbacks.'},
      {q:'How has technology changed the way we study?',hint:'Mention specific tools and their positive or negative effects.'},
      {q:'Describe your ideal learning environment',hint:'Talk about space, tools, people, and conditions.'},
      {q:'Should grades be the main measure of student success?',hint:'Offer alternative perspectives and your own view.'},
      {q:"What skills should schools teach that they currently don't?",hint:'Justify your choices with real-world relevance.'},
    ]
  },
  travel:{
    label:'Travel', icon:'ti-plane', dur:45,
    list:[
      {q:'Describe a place you would love to visit',hint:'Talk about what makes it special and what you would do there.'},
      {q:'What do you prefer: city trips or nature trips?',hint:'Give reasons and compare your experiences.'},
      {q:'Describe an unforgettable travel experience',hint:'Include what happened, who was with you, and how you felt.'},
      {q:'What is the most important thing to pack when traveling?',hint:'Justify your choice beyond the obvious basics.'},
      {q:'Would you rather travel alone or with others? Why?',hint:'Discuss freedom, safety, and social experience.'},
      {q:'Describe a festival or event you would like to attend',hint:'Explain its cultural significance and what draws you to it.'},
      {q:'How has traveling changed your perspective on life?',hint:'Share a specific moment or realization.'},
      {q:'What challenges do travelers often face?',hint:'Think about language, money, safety, or culture shock.'},
      {q:'If you could live abroad for a year, where would it be?',hint:'Explain in terms of culture, lifestyle, and opportunities.'},
      {q:'Is it better to plan every detail of a trip or be spontaneous?',hint:'Give real examples to support your preference.'},
    ]
  },
  work:{
    label:'Work & Career', icon:'ti-briefcase', dur:60,
    list:[
      {q:'What is your dream job and why?',hint:'Be specific about the skills, environment, and impact.'},
      {q:'How do you handle stress at work or school?',hint:'Give practical strategies you personally use.'},
      {q:'Describe the qualities of a good leader',hint:'Use examples to support each quality you mention.'},
      {q:'Is it better to work for yourself or for a company?',hint:'Weigh freedom, stability, income, and growth.'},
      {q:'How will AI affect jobs in the future?',hint:'Mention specific industries and both risks and opportunities.'},
      {q:'Describe a time when you had to work in a team',hint:'Explain your role, any challenges, and the outcome.'},
      {q:'What motivates you to work hard?',hint:'Go beyond money — discuss purpose, growth, and recognition.'},
      {q:'Is a high salary more important than job satisfaction?',hint:'Argue your view and acknowledge the other side.'},
      {q:'How important is work-life balance and how do you achieve it?',hint:'Give strategies and mention potential obstacles.'},
      {q:'What professional skill do you most want to develop?',hint:'Explain why it matters and how you plan to build it.'},
    ]
  },
  technology:{
    label:'Technology', icon:'ti-device-laptop', dur:60,
    list:[
      {q:'How has social media changed the way people communicate?',hint:'Consider both positive and negative effects.'},
      {q:'Should children under 13 be allowed to use smartphones?',hint:'Discuss development, safety, and parental control.'},
      {q:'Describe a piece of technology you cannot live without',hint:'Explain how it fits your daily routine and why it matters.'},
      {q:'Is technology making us more connected or more isolated?',hint:'Use specific examples to support your argument.'},
      {q:'How is artificial intelligence changing everyday life?',hint:'Cover at least two areas: work, healthcare, education, etc.'},
      {q:'What are the risks of being too dependent on technology?',hint:'Think about privacy, skills loss, and mental health.'},
      {q:'Do you think technology will solve climate change?',hint:'Argue realistically — strengths and limitations.'},
      {q:'How should governments regulate the internet?',hint:'Balance freedom of speech, safety, and privacy.'},
      {q:'Describe the most exciting tech development in recent years',hint:'Explain why it matters and its potential long-term impact.'},
      {q:'Will books and physical media disappear because of technology?',hint:'Consider culture, accessibility, and human habits.'},
    ]
  },
};

/* ════════════════════════════════════════════════════
   STATE
════════════════════════════════════════════════════ */
let currentCat     = 'daily';
let currentIdx     = 0;
let isRec          = false;
let isAnalyzing    = false;
let recognition    = null;
let timerInt       = null;
let remaining      = 45;
let totalDur       = 45;
let fullTranscript = '';
let wordCount      = 0;
let avgConf        = 0;
let confSamples    = 0;
let startMs        = 0;

/* ════════════════════════════════════════════════════
   SIDEBAR
════════════════════════════════════════════════════ */
function buildSidebar() {
  const list = document.getElementById('topicList');
  list.innerHTML = '';
  Object.entries(topics).forEach(([cat, data]) => {
    const active = cat === currentCat;
    const t = data.list[active ? currentIdx : 0];
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = `topic-chip w-full text-left p-4 rounded-xl border transition
      ${active ? 'active border-[#1B4332] bg-[#E8F5E9]' : 'border-gray-100 bg-white hover:border-gray-300'}`;
    btn.onclick = () => { currentCat = cat; currentIdx = 0; buildSidebar(); loadTopic(); resetResult(); };
    btn.innerHTML = `
      <div class="flex items-center gap-2 mb-1.5">
        <i class="ti ${data.icon} text-sm ${active ? 'text-[#1B4332]' : 'text-gray-400'}"></i>
        <span class="text-[10px] font-bold uppercase tracking-widest ${active ? 'text-[#1B4332]' : 'text-gray-400'}">${data.label}</span>
        <span class="ml-auto text-[10px] text-gray-400">${data.dur}s</span>
      </div>
      <p class="text-sm font-semibold leading-snug ${active ? 'text-[#1B4332]' : 'text-gray-700'} line-clamp-2">${escHtml(t.q)}</p>
    `;
    list.appendChild(btn);
  });
}

function navTopic(dir) {
  const len = topics[currentCat].list.length;
  currentIdx = (currentIdx + dir + len) % len;
  buildSidebar(); loadTopic(); resetResult();
}

function shuffleTopic() {
  currentIdx = Math.floor(Math.random() * topics[currentCat].list.length);
  buildSidebar(); loadTopic(); resetResult();
}

function loadTopic() {
  const t   = topics[currentCat].list[currentIdx];
  const dur = topics[currentCat].dur;
  document.getElementById('topicQuestion').textContent = t.q;
  document.getElementById('topicHint').textContent     = t.hint;
  document.getElementById('durLabel').textContent      = `Durasi: ${dur} detik`;
  document.getElementById('topicCounter').textContent  = `Topik ${currentIdx + 1} dari ${topics[currentCat].list.length}`;
  remaining = dur; totalDur = dur;
  updateTimerDisplay(); updateTimerRing();
}

function resetResult() {
  document.getElementById('resultSection').style.display = 'none';
  document.getElementById('resultSection').innerHTML = '';
}

/* ════════════════════════════════════════════════════
   TIMER UI
════════════════════════════════════════════════════ */
function updateTimerDisplay() {
  const m = Math.floor(remaining / 60);
  const s = String(remaining % 60).padStart(2, '0');
  document.getElementById('timer').textContent = `${m}:${s}`;
}

function updateTimerRing() {
  const circ = 2 * Math.PI * 52;
  const pct  = remaining / totalDur;
  const offset = circ * (1 - pct);
  const ring   = document.getElementById('timerRing');
  ring.style.strokeDashoffset = offset;
  ring.style.stroke = remaining <= totalDur * 0.25 ? '#DC2626'
                    : remaining <= totalDur * 0.5  ? '#D97706'
                    : '#1B4332';
}

/* ════════════════════════════════════════════════════
   BUTTON CLICK HANDLERS
════════════════════════════════════════════════════ */

/* Mic button and Start button both call this */
function handleMicClick() {
  if (isAnalyzing) return;
  if (isRec) return; // already recording — ignore (use Stop button)
  startRecording();
}

/* Dedicated Stop button */
function handleStopClick() {
  if (!isRec || isAnalyzing) return;
  stopRecording();
}

/* ════════════════════════════════════════════════════
   RECORDING  —  continuous mode, auto-restart
════════════════════════════════════════════════════ */
function startRecording() {
  const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
  if (!SR) {
    setTicker('Browser tidak mendukung Speech Recognition. Gunakan Google Chrome.');
    return;
  }

  // Reset accumulators
  fullTranscript = '';
  wordCount = 0; avgConf = 0; confSamples = 0;
  startMs   = Date.now();
  remaining = topics[currentCat].dur;
  totalDur  = remaining;
  isRec     = true;
  isAnalyzing = false;

  updateTimerDisplay(); updateTimerRing();
  setRecUI(true);
  setTicker('Bicara sekarang! Hasil akan terakumulasi hingga waktu habis…');
  document.getElementById('wordCounter').classList.remove('hidden');

  startTimer();
  startRecognitionLoop(SR);
}

let recognitionActive = false;

function startRecognitionLoop(SR) {
  if (!isRec) return;

  recognition = new SR();
  recognition.lang            = 'en-US';
  recognition.interimResults  = true;
  recognition.maxAlternatives = 1;
  recognition.continuous      = false;

  recognition.onresult = (e) => {
    let interim = '';
    for (let i = e.resultIndex; i < e.results.length; i++) {
      const res = e.results[i];
      if (res.isFinal) {
        fullTranscript += ' ' + res[0].transcript;
        const c = res[0].confidence || 0.75;
        avgConf = (avgConf * confSamples + c) / (confSamples + 1);
        confSamples++;
        wordCount = tokenize(fullTranscript).length;
        document.getElementById('wordCounter').textContent = `${wordCount} kata terdeteksi`;
      } else {
        interim += res[0].transcript;
      }
    }
    const display = (fullTranscript + ' ' + interim).trim();
    setTicker(display ? `"${display.slice(-160)}"` : 'Terus bicara…');
  };

  recognition.onerror = (e) => {
    if (e.error === 'no-speech' || e.error === 'aborted') {
      if (isRec) { recognitionActive = false; startRecognitionLoop(SR); }
    } else {
      setTicker('Error: ' + e.error);
    }
  };

  recognition.onend = () => {
    recognitionActive = false;
    if (isRec) startRecognitionLoop(SR);
  };

  recognition.onstart = () => { recognitionActive = true; };

  try { recognition.start(); } catch(e) {}
}

/**
 * Single unified stop function.
 * Called by: Stop button (manual), timer reaching 0 (auto).
 * Both paths are identical.
 */
function stopRecording() {
  if (!isRec) return; // guard against double-call

  isRec = false;
  isAnalyzing = true;

  // Stop timer
  stopTimer();

  // Stop speech recognition
  if (recognition) {
    try { recognition.abort(); } catch(e) {}
    recognition = null;
  }
  recognitionActive = false;

  // Capture actual elapsed duration
  const dur = Math.min((Date.now() - startMs) / 1000, totalDur);

  // Reset timer ring to full (ready for next attempt)
  remaining = totalDur;
  updateTimerDisplay();
  updateTimerRing();

  // Update UI to "Analyzing" state
  setRecUI(false);
  setAnalyzingUI(true);
  document.getElementById('wordCounter').classList.add('hidden');

  const text = fullTranscript.trim();

  if (!text) {
    setTicker('Tidak ada ucapan terdeteksi. Pastikan mikrofon aktif dan coba lagi.');
    setAnalyzingUI(false);
    isAnalyzing = false;
    return;
  }

  setTicker('Menganalisis jawaban…');

  // Small delay so "Analyzing..." state is visible
  setTimeout(() => {
    setTicker('Klik mikrofon untuk mulai bicara');
    setAnalyzingUI(false);
    isAnalyzing = false;
    const topic = topics[currentCat].list[currentIdx].q;
    const data  = evaluate(text, topic, avgConf || 0.75, dur);
    showResult(text, topic, data, dur);
  }, 600);
}

function startTimer() {
  stopTimer();
  timerInt = setInterval(() => {
    if (remaining <= 1) {
      remaining = 0;
      updateTimerDisplay();
      updateTimerRing();
      clearInterval(timerInt);
      timerInt = null;
      // Auto-stop when timer reaches zero — same path as manual stop
      stopRecording();
      return;
    }
    remaining--;
    updateTimerDisplay();
    updateTimerRing();
  }, 1000);
}

function stopTimer() {
  if (timerInt) { clearInterval(timerInt); timerInt = null; }
}

/* ── UI state setters ── */

function setRecUI(rec) {
  const mic    = document.getElementById('micBtn');
  const wv     = document.getElementById('waveform');
  const recBtn = document.getElementById('recBtn');
  const stopBtn= document.getElementById('stopBtn');

  if (rec) {
    // Recording state
    mic.classList.add('recording-pulse', 'bg-red-600');
    mic.classList.remove('bg-[#1B4332]', 'hover:bg-[#17402b]');
    document.getElementById('micIcon').className = 'ti ti-microphone text-3xl';

    // Hide start, show stop
    recBtn.style.display  = 'none';
    stopBtn.style.display = '';

    wv.classList.remove('hidden');
    wv.classList.add('flex');
  } else {
    // Idle state
    mic.classList.remove('recording-pulse', 'bg-red-600');
    mic.classList.add('bg-[#1B4332]', 'hover:bg-[#17402b]');
    document.getElementById('micIcon').className = 'ti ti-microphone text-3xl';

    // Show start, hide stop
    recBtn.style.display  = '';
    stopBtn.style.display = 'none';

    // Reset start button appearance
    document.getElementById('recIcon').className    = 'ti ti-player-record text-sm';
    document.getElementById('recBtnText').textContent = 'Mulai Rekam';
    recBtn.disabled = false;
    recBtn.classList.remove('opacity-60', 'cursor-not-allowed');

    wv.classList.add('hidden');
    wv.classList.remove('flex');
  }
}

function setAnalyzingUI(analyzing) {
  const recBtn = document.getElementById('recBtn');
  const micBtn = document.getElementById('micBtn');
  if (analyzing) {
    document.getElementById('recIcon').className    = 'ti ti-loader-2 animate-spin text-sm';
    document.getElementById('recBtnText').textContent = 'Menganalisis…';
    recBtn.disabled = true;
    recBtn.classList.add('opacity-60', 'cursor-not-allowed');
    micBtn.disabled = true;
    micBtn.classList.add('opacity-60', 'cursor-not-allowed');
  } else {
    document.getElementById('recIcon').className    = 'ti ti-player-record text-sm';
    document.getElementById('recBtnText').textContent = 'Mulai Rekam';
    recBtn.disabled = false;
    recBtn.classList.remove('opacity-60', 'cursor-not-allowed');
    micBtn.disabled = false;
    micBtn.classList.remove('opacity-60', 'cursor-not-allowed');
  }
}

function setTicker(msg) {
  document.getElementById('liveTicker').textContent = msg;
}

/* ════════════════════════════════════════════════════
   NLP HELPERS
════════════════════════════════════════════════════ */
const DISCOURSE = ['first','second','third','finally','furthermore','moreover','however','although',
  'therefore','in addition','in conclusion','for example','for instance','such as',
  'on the other hand','as a result','consequently','in contrast','similarly','besides',
  'nevertheless','nonetheless','meanwhile','subsequently','accordingly','specifically',
  'to begin with','in summary','overall','in particular','as I mentioned'];

const TRANSITIONS = ['also','but','so','then','next','because','since','when','while',
  'after','before','if','unless','until','yet','still','instead','thus','hence'];

const ADVANCED = ['significant','demonstrate','establish','achieve','contribute','fundamental',
  'opportunity','development','environment','community','perspective','analysis','efficient',
  'effective','benefit','challenge','advantage','disadvantage','improve','enhance','maintain',
  'require','consider','provide','ensure','various','essential','critical','impact','resource',
  'strategy','approach','communicate','interact','involve','implement','evaluate','identify',
  'emphasize','illustrate','indicate','suggest','support','highlight','diverse','unique',
  'complex','academic','professional','personal','creativity','productivity','motivation',
  'responsibility','independence','flexibility','innovation','collaboration','communication',
  'particularly','generally','specifically','comfortable','convenient','consistent',
  'knowledge','experience','understanding','importance','awareness','opportunities',
  'challenges','perspectives','demonstrate','particularly','effectively','efficiently'];

const FILLERS   = ['um','uh','like','basically','literally','actually','just','you know','i mean','sort of','kind of'];
const COMPLEX_CONJ = ['because','although','even though','whereas','while','since','unless','which','that','who','whom','whose','where','whenever'];

function tokenize(t) { return t.toLowerCase().replace(/[^a-z\s'-]/g,'').split(/\s+/).filter(Boolean); }
function sentences(t) { return t.split(/[.!?]+/).map(s=>s.trim()).filter(s=>s.split(/\s+/).length >= 3); }
function countInText(text, terms) { return terms.filter(m => text.toLowerCase().includes(m)).length; }
function uniqueRatio(words) { return words.length ? new Set(words).size / words.length : 0; }
function countWords(words, list) { return words.filter(w => list.includes(w)).length; }

/* ════════════════════════════════════════════════════
   SCORING
════════════════════════════════════════════════════ */
function scoreFluency(text, dur) {
  const words = tokenize(text);
  const wc    = words.length;
  const wpm   = (wc / Math.max(dur, 5)) * 60;
  const sents = sentences(text).length;

  let base;
  if      (wpm >= 120 && wpm <= 160) base = 90;
  else if (wpm >= 100 && wpm <  120) base = 75;
  else if (wpm >  160 && wpm <= 185) base = 75;
  else if (wpm >=  75 && wpm <  100) base = 58;
  else if (wpm >  185)               base = 58;
  else                               base = 38;

  const fillerCount = FILLERS.reduce((a, f) => {
    const re = new RegExp('\\b' + f.replace(/\s/g,'\\s') + '\\b','gi');
    return a + (text.match(re)||[]).length;
  }, 0);
  const fillerRate    = fillerCount / Math.max(wc, 1);
  const fillerPenalty = Math.min(fillerRate * 150, 25);
  const sentBonus     = sents >= 6 ? 8 : sents >= 4 ? 5 : sents >= 2 ? 2 : 0;
  const timeUsage     = Math.min(dur / totalDur, 1);
  const usageBonus    = timeUsage >= 0.85 ? 5 : timeUsage >= 0.65 ? 2 : -5;

  return Math.max(0, Math.min(100, Math.round(base - fillerPenalty + sentBonus + usageBonus)));
}

function scorePronunciation(text, conf) {
  const words  = tokenize(text);
  const wc     = words.length;
  let base     = conf * 60;
  const advCount = [...new Set(words)].filter(w => ADVANCED.includes(w)).length;
  const advBonus = Math.min(advCount * 2.5, 20);
  const avgLen   = words.reduce((a, w) => a + w.length, 0) / Math.max(wc, 1);
  const lenBonus = avgLen >= 5.5 ? 12 : avgLen >= 4.5 ? 8 : avgLen >= 3.5 ? 4 : 0;
  const shortPenalty = wc < 20 ? 15 : wc < 40 ? 5 : 0;
  return Math.max(0, Math.min(100, Math.round(base + advBonus + lenBonus - shortPenalty)));
}

function scoreGrammar(text) {
  const sents = sentences(text);
  if (!sents.length) return 25;
  const avgLen = sents.reduce((a,s) => a + s.split(/\s+/).length, 0) / sents.length;
  let base;
  if      (avgLen >= 10 && avgLen <= 20) base = 82;
  else if (avgLen >=  7 && avgLen <  10) base = 65;
  else if (avgLen >  20 && avgLen <= 28) base = 68;
  else if (avgLen >=  4 && avgLen <   7) base = 48;
  else base = 30;
  const conjFound    = COMPLEX_CONJ.filter(c => text.toLowerCase().includes(c));
  const conjBonus    = Math.min(conjFound.length * 3, 15);
  const sentBonus    = sents.length >= 6 ? 6 : sents.length >= 4 ? 3 : 0;
  const runOnPenalty = sents.some(s => s.split(/\s+/).length > 35) ? 8 : 0;
  return Math.max(0, Math.min(100, Math.round(base + conjBonus + sentBonus - runOnPenalty)));
}

function scoreVocabulary(text) {
  const words  = tokenize(text);
  const wc     = Math.max(words.length, 1);
  const ttr    = uniqueRatio(words);
  const ttrScore  = Math.min(ttr * 75, 55);
  const advUniq   = [...new Set(words)].filter(w => ADVANCED.includes(w));
  const advScore  = Math.min(advUniq.length * 4, 35);
  const fillerCount = countWords(words, FILLERS);
  const fillerPen   = Math.min(fillerCount * 3, 20);
  const shortPen    = wc < 30 ? 15 : wc < 50 ? 5 : 0;
  return Math.max(0, Math.min(100, Math.round(ttrScore + advScore - fillerPen - shortPen)));
}

function scoreContent(text, topic) {
  const words   = tokenize(text);
  const wc      = words.length;
  const topicKw = tokenize(topic).filter(w => w.length > 3);
  const overlap  = topicKw.length ? topicKw.filter(w => words.includes(w)).length / topicKw.length : 0;
  const topicScore = Math.round(overlap * 30);
  const dmCount    = countInText(text, DISCOURSE);
  const twCount    = countInText(text, TRANSITIONS);
  const discScore  = Math.min(dmCount * 7 + twCount * 2, 35);
  const targetWords = totalDur === 60 ? 130 : 100;
  let lengthScore;
  if      (wc >= targetWords * 0.85 && wc <= targetWords * 1.3)  lengthScore = 35;
  else if (wc >= targetWords * 0.65 && wc <  targetWords * 0.85) lengthScore = 25;
  else if (wc >  targetWords * 1.3  && wc <= targetWords * 1.6)  lengthScore = 25;
  else if (wc >= targetWords * 0.4  && wc <  targetWords * 0.65) lengthScore = 14;
  else if (wc > targetWords * 1.6)   lengthScore = 18;
  else                                lengthScore = 5;
  return Math.max(0, Math.min(100, topicScore + discScore + lengthScore));
}

function evaluate(text, topic, conf, dur) {
  const scores = {
    pronunciation : scorePronunciation(text, conf),
    fluency       : scoreFluency(text, dur),
    grammar       : scoreGrammar(text),
    vocabulary    : scoreVocabulary(text),
    content       : scoreContent(text, topic),
  };
  const overall = Math.round(Object.values(scores).reduce((a,b)=>a+b,0)/5);
  return { scores, overall, ...buildFeedback(scores, text, topic, dur) };
}

/* ════════════════════════════════════════════════════
   FEEDBACK GENERATOR
════════════════════════════════════════════════════ */
function buildFeedback(scores, text, topic, dur) {
  const words   = tokenize(text), wc = words.length;
  const wpm     = Math.round((wc / Math.max(dur,5)) * 60);
  const ttr     = +uniqueRatio(words).toFixed(2);
  const adv     = [...new Set(words)].filter(w => ADVANCED.includes(w));
  const dm      = countInText(text, DISCOURSE);
  const fillerCount = FILLERS.reduce((a,f)=>{
    const re = new RegExp('\\b'+f.replace(/\s/g,'\\s')+'\\b','gi');
    return a+(text.match(re)||[]).length;
  },0);
  const sents     = sentences(text);
  const conjFound = COMPLEX_CONJ.filter(c => text.toLowerCase().includes(c));

  const S=[], W=[], T=[];

  if (scores.pronunciation >= 82)
    S.push('Pengucapan sangat jelas; sistem speech-to-text berhasil menangkap kata-kata dengan baik.');
  else if (scores.pronunciation >= 65)
    S.push('Pengucapan cukup jelas untuk sebagian besar kata.');
  else {
    W.push('Pengucapan masih perlu ditingkatkan — beberapa kata sulit dipahami sistem.');
    T.push('Dengarkan podcast native English (BBC Learning English, NPR), lalu tiru cara pengucapan kata-kata sulit secara perlahan.');
  }

  if (wpm >= 115 && wpm <= 165)
    S.push(`Kecepatan bicara ideal: sekitar ${wpm} kata/menit — nyaman diikuti pendengar.`);
  else if (wpm < 100)
    W.push(`Kecepatan terlalu lambat (${wpm} kpm). Target 120–155 kpm agar terdengar lebih natural.`);
  else if (wpm > 170)
    W.push(`Kecepatan terlalu cepat (${wpm} kpm) — pendengar bisa kesulitan mengikuti.`);

  if (fillerCount > 4)
    W.push(`Filler word terdeteksi ${fillerCount} kali ("um", "uh", "like", dll.) — kurangi untuk terdengar lebih percaya diri.`);
  else if (fillerCount <= 1)
    S.push('Hampir tidak ada filler word — tanda kelancaran yang baik.');

  if (scores.fluency < 60)
    T.push('Latihan shadow reading: rekam dirimu membaca teks keras-keras 2 menit per hari tanpa berhenti.');

  if (scores.grammar >= 82)
    S.push('Struktur kalimat kuat dan bervariasi — menunjukkan penguasaan grammar yang solid.');
  else if (scores.grammar < 58) {
    W.push(`Kalimat cenderung pendek/sederhana (rata-rata ${sents.length} kalimat). TOEFL mengharapkan kalimat yang lebih kompleks.`);
    T.push('Latih kalimat subordinat: "Even though I was tired, I still finished the project because I wanted to meet the deadline."');
  }

  if (conjFound.length >= 3)
    S.push(`Conjunction kompleks bervariasi digunakan: ${conjFound.slice(0,4).join(', ')} — nilai plus untuk grammar.`);
  else if (conjFound.length <= 1 && scores.grammar < 75)
    W.push('Gunakan lebih banyak conjunction (because, although, which, where) untuk memperkaya struktur kalimat.');

  if (adv.length >= 7)
    S.push(`Kosakata kaya: ${adv.length} kata tingkat lanjut digunakan (mis. ${adv.slice(0,3).join(', ')}).`);
  else if (adv.length <= 2)
    W.push(`Kosakata terbatas — hanya ${adv.length} kata akademik terdeteksi. Perbanyak sinonim dan kata formal.`);

  if (ttr >= 0.70)
    S.push(`Keberagaman kosakata tinggi (rasio unik: ${ttr}) — tidak banyak pengulangan kata.`);
  else if (ttr < 0.52)
    W.push(`Terlalu sering mengulang kata yang sama (rasio unik: ${ttr}). Gunakan sinonim lebih banyak.`);

  if (scores.vocabulary < 58)
    T.push('Pelajari 5 kata dari Academic Word List setiap hari lalu gunakan dalam kalimat lisan.');

  if (dm >= 3)
    S.push(`Jawaban terstruktur baik — ${dm} discourse marker digunakan (mis. "first", "furthermore", "in conclusion").`);
  else if (dm <= 1)
    W.push('Kurang discourse marker. Gunakan "First… Second… Finally…" atau "For example… However…" untuk mengorganisir jawaban.');

  if (wc < 50)
    W.push(`Jawaban terlalu singkat (${wc} kata). Idealnya minimal 80–100 kata untuk topik 45 detik.`);
  else if (wc >= 90)
    S.push(`Panjang jawaban baik: ${wc} kata — cukup substansial untuk menilai kemampuan.`);

  if (scores.content < 58)
    T.push('Gunakan kerangka PREP: Point → Reason → Example → Point ulang. Wajibkan dirimu memberikan satu contoh konkret di setiap jawaban.');

  const fallbacks = [
    'Simulasikan ujian nyata: timer menyala, tidak boleh berhenti, bicara terus sampai waktu habis.',
    'Rekam jawabanmu lalu dengar kembali — cara terbaik mendeteksi kelemahan sendiri.',
    'Berlatih dengan teman secara bergantian dan saling beri masukan jujur.',
    'Fokus pada jawaban lengkap: selalu sertakan alasan dan contoh, bukan hanya opini.',
  ];
  let fi = 0;
  while (T.length < 3 && fi < fallbacks.length) T.push(fallbacks[fi++]);

  return {
    strengths:   S.slice(0, 4),
    weaknesses:  W.slice(0, 4),
    suggestions: T.slice(0, 3),
  };
}

/* ════════════════════════════════════════════════════
   RESULT RENDERER  —  full width
════════════════════════════════════════════════════ */
const ASPECTS = [
  {key:'pronunciation', label:'Pronunciation', desc:'Kejelasan pengucapan',   icon:'ti-speakerphone'},
  {key:'fluency',       label:'Fluency',       desc:'Kelancaran & kecepatan', icon:'ti-activity'},
  {key:'grammar',       label:'Grammar',       desc:'Struktur kalimat',       icon:'ti-writing'},
  {key:'vocabulary',    label:'Vocabulary',    desc:'Kekayaan kosakata',      icon:'ti-book'},
  {key:'content',       label:'Content',       desc:'Isi & pengembangan ide', icon:'ti-messages'},
];

function scoreHex(s)   { return s >= 80 ? '#16A34A' : s >= 55 ? '#D97706' : '#DC2626'; }
function scoreBg(s)    { return s >= 80 ? '#F0FDF4' : s >= 55 ? '#FFFBEB' : '#FEF2F2'; }
function scoreBrd(s)   { return s >= 80 ? '#86EFAC' : s >= 55 ? '#FCD34D' : '#FCA5A5'; }
function fillHex(s)    { return s >= 80 ? '#22C55E' : s >= 55 ? '#F59E0B' : '#EF4444'; }
function bandLabel(s)  { return s >= 90 ? 'Excellent' : s >= 80 ? 'Very Good' : s >= 65 ? 'Good' : s >= 50 ? 'Fair' : 'Needs Work'; }
function bandLabelID(s){ return s >= 90 ? 'Luar Biasa' : s >= 80 ? 'Sangat Baik' : s >= 65 ? 'Baik' : s >= 50 ? 'Cukup' : 'Perlu Latihan'; }

function toeflLevel(s) {
  if (s >= 88) return { level:'Advanced',          range:'26–30', color:'#16A34A' };
  if (s >= 75) return { level:'High Intermediate', range:'22–25', color:'#2563EB' };
  if (s >= 60) return { level:'Intermediate',      range:'18–21', color:'#D97706' };
  if (s >= 45) return { level:'Low Intermediate',  range:'14–17', color:'#EA580C' };
  return             { level:'Basic',              range:'0–13',  color:'#DC2626' };
}

function showResult(spoken, topic, data, dur) {
  const { scores, overall, strengths, weaknesses, suggestions } = data;
  const sec = document.getElementById('resultSection');
  sec.style.display = 'block';

  const words     = tokenize(spoken);
  const wc        = words.length;
  const actualDur = Math.min(dur || ((Date.now() - startMs) / 1000), totalDur);
  const wpm       = Math.round((wc / Math.max(actualDur, 5)) * 60);
  const confPct   = Math.round((avgConf || 0.75) * 100);
  const mins      = Math.floor(actualDur / 60);
  const secs      = Math.round(actualDur % 60);
  const durStr    = mins > 0 ? `${mins}m ${secs}s` : `${secs}s`;
  const toefl     = toeflLevel(overall);

  const oc        = scoreHex(overall);
  const oBg       = scoreBg(overall);
  const oBrd      = scoreBrd(overall);
  const oEmoji    = overall >= 80 ? '🎉' : overall >= 55 ? '👍' : '💪';
  const circumference = 2 * Math.PI * 44;

  /* ── 1. OVERALL SCORE ── */
  const overallHTML = `
  <div class="
w-full
max-w-none
overflow-hidden
bg-white
rounded-2xl
border
border-gray-100
shadow-sm">
    <div class="px-8 py-6 border-b border-gray-100 flex items-center gap-3">
      <div class="w-2 h-6 rounded-full" style="background:${oc}"></div>
      <h2 class="text-base font-bold text-gray-900 tracking-tight">Overall Score</h2>
      <span class="ml-auto text-xs text-gray-400">TOEFL Speaking Task</span>
    </div>
    <div class="
grid
grid-cols-1
lg:grid-cols-[180px_1fr_220px]
gap-8
items-center
px-8
py-8">
      <div class="relative shrink-0 w-36 h-36">
        <svg width="144" height="144" viewBox="0 0 144 144">
          <circle cx="72" cy="72" r="44" fill="none" stroke="#F3F4F6" stroke-width="10"/>
          <circle cx="72" cy="72" r="44" fill="none"
            stroke="${oc}" stroke-width="10" stroke-linecap="round"
            stroke-dasharray="${circumference}"
            stroke-dashoffset="${circumference * (1 - overall/100)}"
            transform="rotate(-90 72 72)"
            style="transition:stroke-dashoffset 1.4s cubic-bezier(.4,0,.2,1)"/>
        </svg>
        <div class="absolute inset-0 flex flex-col items-center justify-center">
          <span class="text-4xl font-bold leading-none" style="color:${oc}">${overall}</span>
          <span class="text-xs text-gray-400 mt-1">/ 100</span>
        </div>
      </div>
      <div class="flex-1 min-w-0">
        <p class="text-2xl font-bold text-gray-900 mb-1">${bandLabelID(overall)} ${oEmoji}</p>
        <p class="text-sm text-gray-500 mb-5">Rata-rata dari 5 aspek penilaian standar TOEFL Speaking Task.</p>
        <div class="flex flex-wrap gap-2">
          ${ASPECTS.map(a => {
            const sc = scores[a.key];
            return `<span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full border"
              style="background:${scoreBg(sc)};border-color:${scoreBrd(sc)};color:${scoreHex(sc)}">
              <i class="ti ${a.icon} text-xs"></i>${a.label} <strong>${sc}</strong>
            </span>`;
          }).join('')}
        </div>
      </div>
      <div class="shrink-0 rounded-2xl border-2 px-7 py-5 text-center min-w-[140px]"
        style="background:${oBg};border-color:${oBrd}">
        <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Estimated TOEFL</p>
        <p class="text-3xl font-bold leading-none mb-1" style="color:${toefl.color}">${toefl.range}</p>
        <p class="text-xs font-semibold" style="color:${toefl.color}">${toefl.level}</p>
      </div>
    </div>
  </div>`;

  /* ── 2. TRANSCRIPT ── */
  const transcriptHTML = `
  <div class="
w-full
max-w-none
overflow-hidden
bg-white
rounded-2xl
border
border-gray-100
shadow-sm">
    <div class="px-8 py-6 border-b border-gray-100 flex items-center gap-3">
      <div class="w-2 h-6 rounded-full bg-gray-300"></div>
      <h2 class="text-base font-bold text-gray-900 tracking-tight">Transcript Jawaban</h2>
      <button onclick="copyTranscript()" id="copyBtn"
        class="ml-auto inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-gray-800 border border-gray-200 hover:border-gray-400 px-3 py-1.5 rounded-lg transition">
        <i class="ti ti-copy text-xs"></i> Salin Teks
      </button>
    </div>
    <div class="px-8 py-8 w-full">
      <p class="text-[11px] font-bold uppercase tracking-widest text-gray-400 mb-3">Topik</p>
      <p class="text-base font-semibold text-gray-900 mb-6 leading-snug">${escHtml(topic)}</p>
      <div
id="transcriptBox"
class="
w-full
min-h-[180px]
rounded-2xl
border
bg-slate-50
px-8
py-6
leading-8
text-[15px]
">
        "${escHtml(spoken)}"
      </div>
    </div>
  </div>`;

  /* ── 3. SPEAKING STATISTICS ── */
  const statCards = [
    {
      icon:'ti-file-text', label:'Word Count', value: wc, unit:'kata',
      sub: wc >= 90 ? 'Panjang ideal' : wc >= 60 ? 'Cukup' : 'Terlalu singkat',
      color: wc >= 90 ? '#16A34A' : wc >= 60 ? '#D97706' : '#DC2626',
    },
    {
      icon:'ti-clock', label:'Speaking Duration', value: durStr, unit:'',
      sub:`Dari ${totalDur} detik tersedia`,
      color:'#2563EB',
    },
    {
      icon:'ti-speedboat', label:'Speaking Speed', value: wpm, unit:'wpm',
      sub: wpm >= 120 && wpm <= 160 ? 'Kecepatan ideal' : wpm < 120 ? 'Terlalu lambat' : 'Terlalu cepat',
      color: wpm >= 120 && wpm <= 160 ? '#16A34A' : wpm >= 100 && wpm <= 175 ? '#D97706' : '#DC2626',
    },
    {
      icon:'ti-microphone-2', label:'Confidence Score', value:`${confPct}%`, unit:'',
      sub: confPct >= 80 ? 'Pengucapan jelas' : confPct >= 65 ? 'Cukup jelas' : 'Perlu latihan',
      color: confPct >= 80 ? '#16A34A' : confPct >= 65 ? '#D97706' : '#DC2626',
    },
    {
      icon:'ti-award', label:'Estimated TOEFL', value: toefl.range, unit:'pts',
      sub: toefl.level,
      color: toefl.color,
    },
  ];

  const statsHTML = `
  <div class="
w-full
max-w-none
overflow-hidden
bg-white
rounded-2xl
border
border-gray-100
shadow-sm">
    <div class="px-8 py-6 border-b border-gray-100 flex items-center gap-3">
      <div class="w-2 h-6 rounded-full bg-blue-400"></div>
      <h2 class="text-base font-bold text-gray-900 tracking-tight">Speaking Statistics</h2>
    </div>
    <div class="px-8 py-6">
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        ${statCards.map(c => `
        <div class="flex flex-col rounded-2xl border border-gray-100 bg-[#F8FAFC] px-5 py-5">
          <div class="w-9 h-9 rounded-xl flex items-center justify-center mb-4 shrink-0"
            style="background:${c.color}18">
            <i class="ti ${c.icon} text-base" style="color:${c.color}"></i>
          </div>
          <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">${c.label}</p>
          <p class="text-3xl font-bold leading-none mb-1" style="color:${c.color}">${c.value}<span class="text-sm font-semibold ml-1">${c.unit}</span></p>
          <p class="text-xs text-gray-400 mt-auto pt-3">${c.sub}</p>
        </div>`).join('')}
      </div>
    </div>
  </div>`;

  /* ── 4. DETAILED ASSESSMENT ── */
  const assessHTML = `
  <div class="
w-full
max-w-none
overflow-hidden
bg-white
rounded-2xl
border
border-gray-100
shadow-sm">
    <div class="px-8 py-6 border-b border-gray-100 flex items-center gap-3">
      <div class="w-2 h-6 rounded-full bg-violet-400"></div>
      <h2 class="text-base font-bold text-gray-900 tracking-tight">Detailed Assessment</h2>
      <span class="ml-auto text-xs text-gray-400">5 aspek penilaian</span>
    </div>
    <div class="px-8 py-6">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        ${ASPECTS.map(({key, label, desc, icon}) => {
          const sc  = scores[key];
          const col = scoreHex(sc);
          const bg  = scoreBg(sc);
          const brd = scoreBrd(sc);
          const bl  = bandLabel(sc);
          return `
          <div class="flex flex-col rounded-2xl border-2 px-5 py-5" style="background:${bg};border-color:${brd}">
            <div class="flex items-center gap-2 mb-4">
              <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0"
                style="background:${col}20">
                <i class="ti ${icon} text-sm" style="color:${col}"></i>
              </div>
              <span class="text-xs font-bold uppercase tracking-widest" style="color:${col}">${label}</span>
            </div>
            <div class="flex items-baseline gap-1 mb-1">
              <span class="text-4xl font-bold leading-none" style="color:${col}">${sc}</span>
              <span class="text-sm text-gray-400">/100</span>
            </div>
            <span class="inline-block self-start text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full mb-4"
              style="background:${col}18;color:${col}">${bl}</span>
            <p class="text-xs text-gray-500 mb-4 leading-relaxed">${desc}</p>
            <div class="mt-auto">
              <div class="w-full rounded-full overflow-hidden" style="background:${col}20;height:8px">
                <div class="h-full rounded-full score-bar-fill" data-w="${sc}"
                  style="width:0%;background:${fillHex(sc)};transition:width 1.2s cubic-bezier(.4,0,.2,1)"></div>
              </div>
            </div>
          </div>`;
        }).join('')}
      </div>
    </div>
  </div>`;

  /* ── 5. FEEDBACK ── */
  const fbRow = (items, fallback) => items.length
    ? items.map(item => `
      <div class="flex gap-3 items-start py-3 border-b border-gray-50 last:border-0">
        <div class="shrink-0 w-1.5 h-1.5 rounded-full mt-2" style="background:currentColor"></div>
        <p class="text-sm text-gray-700 leading-relaxed">${escHtml(item)}</p>
      </div>`).join('')
    : `<p class="text-sm text-gray-400 italic py-3">${fallback}</p>`;

  const fbCols = [
    {
      label:'Kelebihan', icon:'ti-circle-check', color:'#16A34A',
      bg:'#F0FDF4', brd:'#86EFAC', dot:'#16A34A',
      items: strengths, fallback:'Terus berlatih untuk mengembangkan kelebihan.',
    },
    {
      label:'Perlu Diperbaiki', icon:'ti-alert-triangle', color:'#D97706',
      bg:'#FFFBEB', brd:'#FCD34D', dot:'#D97706',
      items: weaknesses, fallback:'Tidak ada kelemahan signifikan yang terdeteksi.',
    },
    {
      label:'Saran Latihan', icon:'ti-bulb', color:'#2563EB',
      bg:'#EFF6FF', brd:'#BFDBFE', dot:'#2563EB',
      items: suggestions, fallback:'Pertahankan performa yang sudah baik.',
    },
  ];

  const feedbackHTML = `
  <div class="
w-full
max-w-none
overflow-hidden
bg-white
rounded-2xl
border
border-gray-100
shadow-sm">
    <div class="px-8 py-6 border-b border-gray-100 flex items-center gap-3">
      <div class="w-2 h-6 rounded-full bg-amber-400"></div>
      <h2 class="text-base font-bold text-gray-900 tracking-tight">Feedback &amp; Saran</h2>
    </div>
    <div class="px-8 py-6">
      <div class="grid md:grid-cols-3 gap-5">
        ${fbCols.map(col => `
        <div class="rounded-2xl border-2 px-6 py-5" style="background:${col.bg};border-color:${col.brd}">
          <div class="flex items-center gap-2 mb-4">
            <div class="w-7 h-7 rounded-lg flex items-center justify-center" style="background:${col.color}20">
              <i class="ti ${col.icon} text-sm" style="color:${col.color}"></i>
            </div>
            <p class="text-sm font-bold" style="color:${col.color}">${col.label}</p>
            <span class="ml-auto text-[11px] font-semibold px-2 py-0.5 rounded-full"
              style="background:${col.color}18;color:${col.color}">${col.items.length}</span>
          </div>
          <div style="color:${col.dot}">
            ${fbRow(col.items, col.fallback)}
          </div>
        </div>`).join('')}
      </div>
    </div>
  </div>`;

  /* ── 6. RETRY ── */
  const retryHTML = `
  <div class="flex justify-center pb-8 pt-2">
    <button onclick="retryTopic()"
      class="inline-flex items-center gap-2.5 rounded-full border-2 border-[#1B4332] text-[#1B4332] bg-white px-10 py-3 text-sm font-bold hover:bg-[#E8F5E9] shadow-sm transition-all">
      <i class="ti ti-refresh text-base"></i> Coba Lagi Topik Ini
    </button>
  </div>`;

  /* ── ASSEMBLE ── */
  sec.innerHTML = overallHTML + transcriptHTML + statsHTML + assessHTML + feedbackHTML + retryHTML;

  /* Animate score bars */
  requestAnimationFrame(() => {
    document.querySelectorAll('.score-bar-fill[data-w]').forEach(bar => {
      setTimeout(() => { bar.style.width = bar.dataset.w + '%'; }, 180);
    });
  });

  sec.scrollIntoView({ behavior:'smooth', block:'nearest' });
}

/* ── Copy transcript helper ── */
function copyTranscript() {
  const box = document.getElementById('transcriptBox');
  if (!box) return;
  const text = box.innerText.replace(/^"|"$/g,'').trim();
  navigator.clipboard.writeText(text).then(() => {
    const btn = document.getElementById('copyBtn');
    if (btn) {
      btn.innerHTML = '<i class="ti ti-check text-xs"></i> Tersalin!';
      setTimeout(() => { btn.innerHTML = '<i class="ti ti-copy text-xs"></i> Salin Teks'; }, 2000);
    }
  }).catch(()=>{});
}

function retryTopic() {
  resetResult();
  setTicker('Klik mikrofon untuk mulai bicara');
  remaining = topics[currentCat].dur;
  totalDur  = remaining;
  updateTimerDisplay();
  updateTimerRing();
}

/* ════════════════════════════════════════════════════
   UTIL
════════════════════════════════════════════════════ */
function escHtml(s) {
  return String(s).replace(/[&<>"']/g, m =>
    ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
}

/* ════════════════════════════════════════════════════
   INIT
════════════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {
  buildSidebar();
  loadTopic();
});
</script>
<?= $this->endSection() ?>