<?= $this->extend('layouts/student') ?>

<?= $this->section('head') ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
    tailwind.config = { theme: { extend: { colors: { 'academic-green': '#1B4332' }, fontFamily: { sans: ['Hanken Grotesk', 'sans-serif'] } } } };
</script>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />
<style>
    body { font-family: 'Hanken Grotesk', sans-serif; background-color: #F9FAFB; }
    .text-academic-green { color: #1B4332; }
    .bg-academic-green   { background-color: #1B4332; }
    .btn-blue            { background-color: #1B4332; color: white; }
    .btn-blue:hover      { background-color: #143629; }
    #audioProgress       { transition: width 0.15s linear; }
    #qAudioOverlay {
        position: absolute; inset: 0;
        background: rgba(255,255,255,0.7);
        z-index: 10;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        cursor: not-allowed;
    }
    #qAudioOverlay span {
        font-size: 12px; font-weight: 600;
        color: #6b7280; background: white;
        padding: 4px 14px; border-radius: 20px;
        border: 1px solid #e5e7eb;
        pointer-events: none;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$durationSeconds = 2100; // 35 minutes
$durationText    = '35:00';
$questionCount = count($quizQuestions);
?>

<body class="min-h-screen flex flex-col">

<header class="w-full bg-white border-b border-gray-200 px-6 py-3 flex justify-between items-center sticky top-0 z-50">
  <div class="flex items-center space-x-2">
    <div class="w-3 h-3 rounded-full bg-academic-green"></div>
    <span class="font-semibold text-gray-700">Section 2 — Listening</span>
  </div>
  <div class="flex items-center space-x-4">
    <div class="bg-green-100 text-green-800 px-4 py-1.5 rounded-full flex items-center space-x-2 font-mono font-bold">
      <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
      <span id="timerDisplay"><?= esc($durationText) ?></span>
    </div>
    <button class="btn-blue px-6 py-2 rounded-lg font-bold text-sm shadow-sm" id="submitSectionBtn">Submit Section</button>
  </div>
</header>

<main class="flex-grow flex max-w-7xl mx-auto w-full p-8 gap-8">
  <div class="flex-grow space-y-4">

    <!-- MAIN AUDIO CARD -->
    <section class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden" id="mainAudioCard">
      <div class="p-6 flex items-center gap-6">
        <div class="w-12 h-12 bg-academic-green/10 rounded-full flex items-center justify-center">
          <svg class="h-6 w-6 text-academic-green" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
          </svg>
        </div>
        <div class="flex-grow">
          <h2 class="text-lg font-bold text-academic-green" id="mainAudioTitle">Listening Set</h2>
          <p class="text-sm text-gray-500" id="mainAudioSubtitle">Main Passage Audio</p>
        </div>
        <button class="w-12 h-12 bg-academic-green rounded-full flex items-center justify-center text-white hover:bg-academic-green/90 transition-colors" id="playBtn">
          <svg id="iconPlay"  class="h-6 w-6 fill-current"       viewBox="0 0 24 24"><path d="M8 5v14l11-7z"></path></svg>
          <svg id="iconPause" class="h-6 w-6 fill-current hidden" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"></path></svg>
        </button>
      </div>
      <div class="px-6 pb-4">
        <div class="w-full h-1.5 bg-gray-100 rounded-full relative">
          <div class="absolute left-0 top-0 h-full bg-academic-green w-0 rounded-full" id="audioProgress"></div>
        </div>
        <div class="flex justify-between mt-2 text-xs font-medium text-gray-400">
          <span id="timeCur">0:00</span>
          <span id="playCount" class="font-bold">Played 0/1</span>
          <span id="timeDur">0:00</span>
        </div>
      </div>
    </section>

    <!-- LISTENING AUDIO CARD (native, with lock overlay) -->
    <section class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden hidden" id="questionAudioCard">
      <div class="p-5 flex flex-col gap-3">
        <span class="text-xs font-semibold text-gray-500 uppercase tracking-widest flex items-center gap-1.5">
          <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
          </svg>
          <span id="questionAudioTitle">Listening Audio</span>
        </span>
        <div class="relative">
          <audio id="nativeAudioQ" controls class="w-full block" preload="metadata"></audio>
          <div id="qAudioOverlay"><span>Dengarkan audio utama dulu</span></div>
        </div>
      </div>
    </section>

    <!-- QUESTION CARD -->
    <section class="bg-white rounded-2xl border border-gray-200 shadow-sm p-8">
      <div class="flex justify-between items-center mb-8">
        <div class="flex items-center gap-3">
          <span class="text-sm font-bold text-gray-400 tracking-wider uppercase">
            Question <span id="questionNumber">1</span> of <?= esc($questionCount) ?>
          </span>
          <span class="bg-academic-green/10 text-academic-green text-xs font-bold px-3 py-1 rounded-full">Listening</span>
        </div>
        <button class="flex items-center gap-2 text-gray-400 hover:text-gray-600 border border-gray-200 px-4 py-1.5 rounded-lg text-sm font-medium" id="flagButton">
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
          Flag
        </button>
      </div>
      <p class="text-xl font-semibold text-gray-800 mb-8 leading-relaxed hidden" id="questionText"></p>
      <div class="space-y-4" id="answerOptions"></div>
    </section>

    <!-- Navigation -->
    <div class="flex justify-between items-center pt-2">
      <button class="flex items-center gap-2 px-8 py-3 border border-gray-200 rounded-xl text-gray-400 font-bold bg-white disabled:opacity-40 disabled:cursor-not-allowed" id="prevButton" disabled>
        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path clip-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" fill-rule="evenodd"></path></svg>
        Previous
      </button>
      <button class="btn-blue flex items-center gap-2 px-10 py-3 rounded-xl font-bold shadow-md disabled:opacity-40 disabled:cursor-not-allowed" id="nextButton">
        Next
        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path clip-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" fill-rule="evenodd"></path></svg>
      </button>
    </div>

  </div>

  <!-- SIDEBAR -->
  <aside class="w-80 flex-shrink-0">
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 flex flex-col h-fit sticky top-24">
      <h4 class="text-sm font-black text-gray-400 tracking-widest mb-1">NAVIGATOR</h4>
      <p class="text-xs text-gray-400 mb-6 font-medium">Section 2 · <?= esc($questionCount) ?>Q</p>
      <div class="grid grid-cols-5 gap-2 mb-8" id="questionNav">
        <?php for ($i = 1; $i <= $questionCount; $i++): ?>
          <div class="w-10 h-10 flex items-center justify-center rounded-lg text-xs font-bold cursor-pointer <?= $i === 1 ? 'bg-academic-green text-white' : 'bg-gray-50 text-gray-400 border border-gray-100 hover:bg-gray-100' ?>"
            data-question-index="<?= $i - 1 ?>"><?= $i ?></div>
        <?php endfor; ?>
      </div>
      <div class="space-y-2 mb-8 text-xs font-bold text-gray-400">
        <div class="flex items-center gap-3"><div class="w-4 h-4 rounded-sm bg-academic-green"></div><span>Current</span></div>
        <div class="flex items-center gap-3"><div class="w-4 h-4 rounded-sm border border-green-300 bg-green-50"></div><span>Answered</span></div>
        <div class="flex items-center gap-3"><div class="w-4 h-4 rounded-sm border border-yellow-400 bg-yellow-50"></div><span>Marked for Review</span></div>
        <div class="flex items-center gap-3"><div class="w-4 h-4 rounded-sm border border-gray-200 bg-gray-50"></div><span>Unanswered</span></div>
      </div>
      <div class="mt-auto border-t border-gray-100 pt-6">
        <p class="text-xs text-center text-gray-400 font-bold mb-4"><span id="answeredCount">0</span>/<?= esc($questionCount) ?> answered</p>
        <button class="btn-blue w-full py-3 rounded-xl font-bold text-sm shadow-sm" id="submitButton">Submit Section</button>
      </div>
    </div>
  </aside>
</main>

<script>
const quizQuestions       = <?= json_encode($quizQuestions, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
const isSimulation        = true;
const simulationAttemptId = <?= json_encode($draftAttemptId ?? null) ?> || localStorage.getItem('simulation_attempt_id');
const csrfToken           = '<?= csrf_token() ?>';
const csrfHeader          = '<?= csrf_header() ?>';

let currentQuestionIndex = 0;
const selectedAnswers  = {};
const flaggedQuestions = new Set();
const listenedKeys     = new Set(); // audio keys fully played at least ONCE
const playCounts       = {};        // track play counts
const maxPlays         = 2;

/* === DOM === */
const questionNumberEl  = document.getElementById('questionNumber');
const questionTextEl    = document.getElementById('questionText');
const answerOptionsEl   = document.getElementById('answerOptions');
const prevButton        = document.getElementById('prevButton');
const nextButton        = document.getElementById('nextButton');
const flagButton        = document.getElementById('flagButton');
const submitButton      = document.getElementById('submitButton');
const submitSectionBtn  = document.getElementById('submitSectionBtn');
const questionNavEl     = document.getElementById('questionNav');
const answeredCountEl   = document.getElementById('answeredCount');
const playBtn           = document.getElementById('playBtn');
const iconPlay          = document.getElementById('iconPlay');
const iconPause         = document.getElementById('iconPause');
const timeCurEl         = document.getElementById('timeCur');
const timeDurEl         = document.getElementById('timeDur');
const audioProgressEl   = document.getElementById('audioProgress');
const playCountEl       = document.getElementById('playCount');
const mainAudioTitle    = document.getElementById('mainAudioTitle');
const mainAudioSubtitle = document.getElementById('mainAudioSubtitle');
const questionAudioCard = document.getElementById('questionAudioCard');
const questionAudioTitle= document.getElementById('questionAudioTitle');
const nativeAudioQ      = document.getElementById('nativeAudioQ');
const qAudioOverlay     = document.getElementById('qAudioOverlay');

/* === Main audio (JS object with custom controls) === */
const audioMain = new Audio();
audioMain.preload = 'metadata';

audioMain.addEventListener('loadedmetadata', () => { timeDurEl.textContent = fmt(audioMain.duration); });
audioMain.addEventListener('timeupdate', () => {
    timeCurEl.textContent = fmt(audioMain.currentTime);
    audioProgressEl.style.width = (audioMain.duration ? audioMain.currentTime / audioMain.duration * 100 : 0) + '%';
});
audioMain.addEventListener('ended', () => {
    iconPause.classList.add('hidden');
    iconPlay.classList.remove('hidden');
    const q = quizQuestions[currentQuestionIndex];
    if (!q) return;
    
    const key = mainKey(q);
    playCounts[key] = (playCounts[key] || 0) + 1;
    listenedKeys.add(key);
    
    refreshMainUI(q);
    if (q.group_code !== 'SC') unlockQAudio();
    renderOptions(q);
});

/* === Q audio (native <audio> element) === */
nativeAudioQ.addEventListener('ended', () => {
    const q = quizQuestions[currentQuestionIndex];
    if (!q) return;
    
    const key = 'q_' + q.id;
    playCounts[key] = (playCounts[key] || 0) + 1;
    listenedKeys.add(key);
    
    if (playCounts[key] >= maxPlays) {
        nativeAudioQ.controls = false;
        if(qAudioOverlay) {
            qAudioOverlay.querySelector('span').textContent = 'Batas audio 2 kali tercapai';
            qAudioOverlay.style.display = 'flex';
        }
    }
    renderOptions(q);
});
nativeAudioQ.addEventListener('play', (e) => {
    const q = quizQuestions[currentQuestionIndex];
    if (!q) return;
    if ((playCounts['q_' + q.id] || 0) >= maxPlays) {
        e.preventDefault();
        nativeAudioQ.pause();
    }
});

/* === Helpers === */
function fmt(s) {
    if (!s || isNaN(s)) return '0:00';
    return Math.floor(s/60) + ':' + String(Math.floor(s)%60).padStart(2,'0');
}
function getBase() {
    const b = '<?= base_url() ?>';
    return b.endsWith('/') ? b.slice(0,-1) : b;
}
function resolveUrl(path) {
    if (!path) return null;
    if (/^https?:\/\//.test(path)) return path.replace('/index.php/uploads/', '/uploads/');
    return getBase() + (path.startsWith('/') ? path : '/' + path);
}
function mainKey(q) { return q.group_code === 'SC' ? 'sc_' + q.id : 'main_' + q.listening_set_id; }
function isMainPlayed(q) { return listenedKeys.has(mainKey(q)); }
function isMainMaxPlayed(q) { return (playCounts[mainKey(q)] || 0) >= maxPlays; }
function isQPlayed(q)    { return !q.audio_file || listenedKeys.has('q_' + q.id); }
function canAnswer(q)    { return true; }
function unlockQAudio() { if (qAudioOverlay) qAudioOverlay.style.display = 'none'; }
function lockQAudio()   { if (qAudioOverlay) { qAudioOverlay.querySelector('span').textContent = 'Dengarkan audio utama dulu'; qAudioOverlay.style.display = 'flex'; } }

/* === Main player UI === */
function setMainSrc(url) {
    if (!url) { audioMain.pause(); audioMain.removeAttribute('src'); return; }
    if (audioMain.src === url) return;
    audioMain.pause();
    iconPause.classList.add('hidden'); iconPlay.classList.remove('hidden');
    audioProgressEl.style.width = '0%';
    timeCurEl.textContent = '0:00'; timeDurEl.textContent = '0:00';
    audioMain.src = url; audioMain.load();
}
function refreshMainUI(q) {
    const key = mainKey(q);
    const count = playCounts[key] || 0;
    const maxReached = count >= maxPlays;
    playCountEl.textContent = `Played ${count}/${maxPlays}`;
    playBtn.disabled = maxReached;
    playBtn.classList.toggle('opacity-40', maxReached);
    playBtn.classList.toggle('cursor-not-allowed', maxReached);
}

/* === Q player UI === */
function setQSrc(url) {
    if (!url) { nativeAudioQ.removeAttribute('src'); nativeAudioQ.load(); return; }
    if (nativeAudioQ.src === url) return;
    nativeAudioQ.pause(); nativeAudioQ.src = url; nativeAudioQ.load();
}

/* === Render question === */
function renderQuestion(index) {
    const q = quizQuestions[index];
    if (!q) return;
    currentQuestionIndex = index;
    questionNumberEl.textContent = index + 1;
    questionTextEl.textContent   = q.question_text || '';

    if (q.group_code === 'SC') {
        questionAudioCard.classList.add('hidden');
        mainAudioTitle.textContent    = 'Part A — Short Conversation';
        mainAudioSubtitle.textContent = 'Question ' + (index + 1);
        setMainSrc(resolveUrl(q.audio_file));
        nativeAudioQ.removeAttribute('src'); nativeAudioQ.load();
    } else {
        const lbl = q.group_code === 'LC' ? 'Part B — Long Conversation' : 'Part C — Talk & Lecture';
        mainAudioTitle.textContent    = q.main_audio_title || lbl;
        mainAudioSubtitle.textContent = lbl + ' · Main Passage';
        setMainSrc(resolveUrl(q.main_audio_file));

        if (q.audio_file) {
            questionAudioCard.classList.remove('hidden');
            questionAudioTitle.textContent = 'Listening Audio';
            setQSrc(resolveUrl(q.audio_file));
            
            const countQ = playCounts['q_' + q.id] || 0;
            if (countQ >= maxPlays) {
                nativeAudioQ.controls = false;
                if(qAudioOverlay) {
                    qAudioOverlay.querySelector('span').textContent = 'Batas audio 2 kali tercapai';
                    qAudioOverlay.style.display = 'flex';
                }
            } else {
                nativeAudioQ.controls = true;
                if (!isMainPlayed(q)) lockQAudio(); else unlockQAudio();
            }
        } else {
            questionAudioCard.classList.add('hidden');
            setQSrc(null);
        }
    }

    if (!audioMain.paused) {
        iconPlay.classList.add('hidden'); iconPause.classList.remove('hidden');
    } else {
        iconPause.classList.add('hidden'); iconPlay.classList.remove('hidden');
    }

    refreshMainUI(q);
    renderOptions(q);
    updateNavButtons();
    updateNavigator();
    updateProgress();
}

/* === Render options === */
function renderOptions(q) {
    answerOptionsEl.innerHTML = '';
    const disabled = !canAnswer(q);
    q.options.forEach(opt => {
        const sel = selectedAnswers[q.id] === opt.option_label;
        const btn = document.createElement('button');
        btn.type  = 'button';
        if (disabled) {
            btn.className = 'flex items-center p-5 border-2 border-gray-100 rounded-2xl text-left w-full bg-gray-50/50 cursor-not-allowed pointer-events-none';
        } else if (sel) {
            btn.className = 'flex items-center p-5 border-2 border-academic-green rounded-2xl text-left w-full bg-academic-green/10 cursor-pointer';
        } else {
            btn.className = 'flex items-center p-5 border-2 border-gray-200 rounded-2xl text-left w-full hover:border-academic-green hover:bg-academic-green/5 transition-all cursor-pointer';
        }
        const dot = disabled ? 'bg-gray-100 text-gray-400' : sel ? 'bg-academic-green text-white' : 'bg-gray-100 text-gray-500';
        const txt = disabled ? 'text-gray-400' : sel ? 'text-academic-green font-bold' : 'text-gray-700 font-medium';
        btn.innerHTML =
            '<div class="w-8 h-8 rounded-full flex items-center justify-center mr-4 shrink-0 ' + dot + ' font-bold text-sm">' + opt.option_label + '</div>' +
            '<span class="flex-1 text-base ' + txt + '">' + (opt.option_text || '') + '</span>' +
            (sel ? '<svg class="w-5 h-5 text-academic-green shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>' : '');
        if (!disabled) {
            btn.addEventListener('click', () => {
                selectedAnswers[q.id] = opt.option_label;
                renderOptions(q); updateNavigator(); updateProgress();
            });
        }
        answerOptionsEl.appendChild(btn);
    });
}

/* === Nav === */
function updateNavButtons() {
    prevButton.disabled = currentQuestionIndex === 0;
    nextButton.disabled = currentQuestionIndex === quizQuestions.length - 1;
}
function updateNavigator() {
    questionNavEl.querySelectorAll('[data-question-index]').forEach(btn => {
        const idx = parseInt(btn.dataset.questionIndex, 10);
        const q   = quizQuestions[idx];
        const sel = q && !!selectedAnswers[q.id];
        const cur = idx === currentQuestionIndex;
        const flg = q && flaggedQuestions.has(q.id);
        btn.className = 'w-10 h-10 flex items-center justify-center rounded-lg text-xs font-bold cursor-pointer';
        if      (flg) btn.classList.add('bg-yellow-100','text-yellow-700','border','border-yellow-400');
        else if (cur) btn.classList.add('bg-academic-green','text-white');
        else if (sel) btn.classList.add('bg-green-50','text-green-700','border','border-green-300');
        else          btn.classList.add('bg-gray-50','text-gray-400','border','border-gray-100','hover:bg-gray-100');
    });
}
function updateProgress() { answeredCountEl.textContent = Object.keys(selectedAnswers).length; }

/* === Events === */
playBtn.addEventListener('click', () => {
    const q = quizQuestions[currentQuestionIndex]; if (!q) return;
    if (isMainMaxPlayed(q)) return;
    if (audioMain.paused) {
        audioMain.play().catch(e => console.error(e));
        iconPlay.classList.add('hidden'); iconPause.classList.remove('hidden');
    } else {
        audioMain.pause();
        iconPause.classList.add('hidden'); iconPlay.classList.remove('hidden');
    }
});
prevButton.addEventListener('click', () => { if (currentQuestionIndex > 0) renderQuestion(currentQuestionIndex - 1); });
nextButton.addEventListener('click', () => { if (currentQuestionIndex < quizQuestions.length - 1) renderQuestion(currentQuestionIndex + 1); });
questionNavEl.querySelectorAll('[data-question-index]').forEach(b => {
    b.addEventListener('click', () => renderQuestion(parseInt(b.dataset.questionIndex, 10)));
});
flagButton.addEventListener('click', () => {
    const qId = quizQuestions[currentQuestionIndex]?.id; if (!qId) return;
    if (flaggedQuestions.has(qId)) {
        flaggedQuestions.delete(qId);
        flagButton.classList.remove('bg-yellow-100','border-yellow-400','text-yellow-600');
        flagButton.classList.add('border-gray-200','text-gray-400');
    } else {
        flaggedQuestions.add(qId);
        flagButton.classList.add('bg-yellow-100','border-yellow-400','text-yellow-600');
        flagButton.classList.remove('border-gray-200','text-gray-400');
    }
    updateNavigator();
});

/* === Submit === */
function showConfirmModal(msg, cb) {
    const old = document.getElementById('confirm-modal'); if (old) old.remove();
    const m = document.createElement('div');
    m.id = 'confirm-modal';
    m.className = 'fixed inset-0 z-50 flex items-center justify-center bg-black/40';
    m.innerHTML = '<div class="bg-white rounded-2xl p-8 max-w-sm w-full mx-4 shadow-2xl text-center"><p class="text-lg font-semibold text-gray-800 mb-2">Submit Section 2?</p><p class="text-sm text-gray-500 mb-6">' + msg + '</p><div class="flex gap-3"><button id="cm-no" class="flex-1 py-3 rounded-xl border border-gray-300 text-gray-600 font-semibold text-sm">Cancel</button><button id="cm-yes" class="flex-1 py-3 rounded-xl bg-academic-green text-white font-semibold text-sm">Submit</button></div></div>';
    document.body.appendChild(m);
    document.getElementById('cm-no').onclick  = () => m.remove();
    document.getElementById('cm-yes').onclick = () => { m.remove(); cb(); };
}
async function submitAnswers(autoSubmit = false) {
    if (!autoSubmit) {
        const answered = Object.keys(selectedAnswers).length;
        if (answered < quizQuestions.length) {
            const unanswered = [];
            quizQuestions.forEach((q, idx) => {
                if (!selectedAnswers[q.id]) {
                    unanswered.push(idx + 1);
                }
            });
            alert('Semua soal harus dijawab sebelum dikirim! Anda belum menjawab soal nomor: ' + unanswered.join(', '));
            return;
        }
    }
    const performSubmit = async () => {
        try {
            const res  = await fetch('<?= base_url('/student/submit-quiz') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest', [csrfHeader]: csrfToken },
                body: JSON.stringify({ material_id: null, is_simulation: isSimulation, simulation_attempt_id: simulationAttemptId, answers: selectedAnswers, flagged: flaggedQuestions.size })
            });
            const data = await res.json();
            if (data.success && data.attempt_id) {
                localStorage.removeItem('simulation_attempt_id');
                window.location.href = '<?= base_url('/student/quiz-results/') ?>' + data.attempt_id;
            } else { if (!autoSubmit) alert('Gagal: ' + (data.message || 'Unknown error')); }
        } catch (e) { console.error(e); if (!autoSubmit) alert('Terjadi kesalahan.'); }
    };

    if (autoSubmit) {
        await performSubmit();
    } else {
        const answered = Object.keys(selectedAnswers).length;
        showConfirmModal('Kamu akan mengirim ' + answered + ' dari ' + quizQuestions.length + ' soal. Lanjutkan?', performSubmit);
    }
}
submitButton.addEventListener('click', () => submitAnswers(false));
submitSectionBtn.addEventListener('click', () => submitAnswers(false));

if (isSimulation) {
    let timeLeft = 2100; // 35 minutes
    const timerDisplay = document.getElementById('timerDisplay');
    const timerInterval = setInterval(() => {
        if (timeLeft <= 0) {
            clearInterval(timerInterval);
            submitAnswers(true); // auto submit
            return;
        }
        timeLeft--;
        const m = Math.floor(timeLeft / 60);
        const s = timeLeft % 60;
        if (timerDisplay) {
            timerDisplay.textContent = m + ':' + String(s).padStart(2, '0');
        }
    }, 1000);
}

renderQuestion(0);
</script>
</body>
<?= $this->endSection() ?>
