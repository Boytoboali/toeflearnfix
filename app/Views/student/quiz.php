<!DOCTYPE html>
<html class="light" lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>TOEFL Mastery - Practice Test</title>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&amp;family=JetBrains+Mono:wght@500&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-container-lowest": "#ffffff",
                        "secondary-fixed-dim": "#b3cdb7",
                        "primary-container": "#1b4332",
                        "on-tertiary-fixed-variant": "#005236",
                        "surface-container-low": "#f3f4f5",
                        "inverse-primary": "#a5d0b9",
                        "on-error-container": "#93000a",
                        "on-primary-fixed": "#002114",
                        "background": "#f8f9fa",
                        "outline": "#717973",
                        "on-primary": "#ffffff",
                        "secondary": "#4c6452",
                        "on-secondary-fixed-variant": "#354c3b",
                        "on-surface-variant": "#414844",
                        "on-surface": "#191c1d",
                        "secondary-container": "#cce6d0",
                        "on-background": "#191c1d",
                        "on-tertiary-container": "#64b68e",
                        "error-container": "#ffdad6",
                        "on-primary-container": "#86af99",
                        "surface-bright": "#f8f9fa",
                        "primary-fixed": "#c1ecd4",
                        "on-secondary-fixed": "#092012",
                        "inverse-on-surface": "#f0f1f2",
                        "tertiary": "#002d1c",
                        "primary-fixed-dim": "#a5d0b9",
                        "surface-container-high": "#e7e8e9",
                        "surface-dim": "#d9dadb",
                        "tertiary-fixed": "#a0f4c8",
                        "outline-variant": "#c1c8c2",
                        "on-tertiary-fixed": "#002113",
                        "error": "#ba1a1a",
                        "on-secondary-container": "#506856",
                        "on-secondary": "#ffffff",
                        "surface-container-highest": "#e1e3e4",
                        "on-tertiary": "#ffffff",
                        "on-primary-fixed-variant": "#274e3d",
                        "surface-variant": "#e1e3e4",
                        "tertiary-fixed-dim": "#85d7ad",
                        "surface-tint": "#3f6653",
                        "inverse-surface": "#2e3132",
                        "on-error": "#ffffff",
                        "surface-container": "#edeeef",
                        "tertiary-container": "#00452d",
                        "secondary-fixed": "#cee9d3",
                        "primary": "#1B4332",
                        "surface": "#f8f9fa"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.5rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "gutter": "24px",
                        "container-padding": "24px",
                        "section-margin": "40px",
                        "card-gap": "20px",
                        "base": "8px"
                    },
                    "fontFamily": {
                        "headline-md": ["Hanken Grotesk"],
                        "body-lg": ["Hanken Grotesk"],
                        "body-md": ["Hanken Grotesk"],
                        "headline-sm": ["Hanken Grotesk"],
                        "headline-lg": ["Hanken Grotesk"],
                        "body-sm": ["Hanken Grotesk"],
                        "label-md": ["JetBrains Mono"],
                        "label-sm": ["JetBrains Mono"]
                    },
                    "fontSize": {
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "headline-sm": ["20px", {"lineHeight": "28px", "fontWeight": "600"}],
                        "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "body-sm": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
                        "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.05em", "fontWeight": "500"}],
                        "label-sm": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "500"}]
                    }
                },
            },
        }
    </script>
<style>
        body {
            background-color: #f8f9fa;
            font-family: 'Hanken Grotesk', sans-serif;
            color: #191c1d;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .quiz-card-shadow {
            box-shadow: 0px 4px 20px rgba(27, 67, 50, 0.06);
        }
        .option-button:hover {
            box-shadow: 0px 8px 30px rgba(27, 67, 50, 0.12);
            transform: translateY(-1px);
        }
        .option-input:checked + .option-button {
            border-color: #1B4332;
            background-color: rgba(27, 67, 50, 0.05);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">
<main class="flex-1 pb-24 px-container-padding max-w-[1280px] mx-auto w-full grid grid-cols-12 gap-gutter py-8">
<section class="col-span-12 flex flex-col gap-6 lg:col-span-9">
<div class="flex items-center gap-2 mb-2">
<?php
    $backUrl = '/student/quiz-by-material';
    $backText = 'Back to Quiz by Material';
    if (isset($isSimulation) && $isSimulation) {
        $backUrl = '/student/toefl-simulation';
        $backText = 'Back to Simulation';
    } elseif (isset($isPracticeType) && $isPracticeType) {
        $backUrl = '/student/quiz-by-type';
        $backText = 'Back to Quiz by Type';
    }
?>
<a href="<?= base_url($backUrl) ?>" class="flex items-center gap-1 text-sm text-on-surface-variant hover:text-primary transition-colors">
<span class="material-symbols-outlined text-lg" data-icon="arrow_back">arrow_back</span>
<?= $backText ?>
</a>
</div>
<div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-gutter quiz-card-shadow min-h-[500px] flex flex-col">
<div class="flex justify-between items-center mb-8">
<span class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">QUESTION <span id="current-question-number">1</span> OF <?= esc(count($quizQuestions)) ?></span>
<?php if ($isSimulation): ?>
<div class="bg-red-50 text-red-700 px-4 py-1.5 rounded-full flex items-center space-x-2 font-mono font-bold border border-red-200" id="timer-container">
  <span class="material-symbols-outlined text-lg">schedule</span>
  <span id="timerDisplay">50:00</span>
</div>
<?php endif; ?>
<button id="flag-button" class="flex items-center gap-2 border border-outline-variant px-4 py-1.5 rounded-lg text-on-surface-variant hover:bg-surface-variant transition-colors group">
<span class="material-symbols-outlined text-sm" data-icon="flag">flag</span>
<span class="font-body-sm text-body-sm font-medium">Flag</span>
</button>
</div>
<div class="flex-1">
<div id="listening-set-container" class="mb-8 hidden">
    <div class="bg-surface-container border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
        <span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1 uppercase tracking-wider">
            <span class="material-symbols-outlined text-sm">volume_up</span> Main Conversation: <span id="main-listening-title"></span>
        </span>
        <audio id="main-listening-audio" controls class="w-full">
            <source id="main-listening-source" src="" type="audio/mpeg">
            Your browser does not support the audio element.
        </audio>
    </div>
</div>

<div id="passage-container" class="mb-8 <?= !empty($quizQuestions[0]['passage_text']) ? '' : 'hidden' ?>">
    <div class="bg-surface-container border border-outline-variant rounded-xl p-6">
        <h4 id="passage-title" class="font-bold text-slate-800 text-sm mb-3"><?= esc($quizQuestions[0]['passage_title'] ?? 'Reading Passage') ?></h4>
        <div id="passage-text" class="text-sm text-on-surface-variant leading-relaxed max-h-80 overflow-y-auto bg-background p-4 rounded-lg border border-outline-variant">
            <?= !empty($quizQuestions[0]['passage_text']) ? nl2br(esc($quizQuestions[0]['passage_text'])) : '' ?>
        </div>
    </div>
</div>
<div id="audio-container" class="mb-8 <?= !empty($quizQuestions[0]['audio_file']) ? '' : 'hidden' ?>">
    <div class="bg-surface-container border border-outline-variant rounded-xl p-4 flex flex-col gap-2">
        <span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1 uppercase tracking-wider">
            <span class="material-symbols-outlined text-sm">headphones</span> Listening Audio
        </span>
        <audio id="quiz-audio" controls class="w-full">
            <source id="audio-source" src="<?= !empty($quizQuestions[0]['audio_file']) ? esc($quizQuestions[0]['audio_file']) : '' ?>" type="audio/mpeg">
            Your browser does not support the audio element.
        </audio>
    </div>
</div>
<p class="font-body-lg text-body-lg text-on-surface leading-relaxed mb-10">
<span id="question-text"><?= esc($quizQuestions[0]['question_text'] ?? 'No questions available.') ?></span>
</p>
<div class="flex flex-col gap-4" id="question-options">
<?php if (!empty($quizQuestions)): ?>
    <?php foreach ($quizQuestions[0]['options'] as $option): ?>
        <button type="button" class="group cursor-pointer flex items-center gap-4 p-5 rounded-xl border border-outline-variant bg-surface transition-all option-button text-left w-full">
            <span class="font-label-md text-label-md text-on-surface-variant group-hover:text-primary transition-colors"><?= esc($option['option_label']) ?>.</span>
            <span class="font-body-md text-body-md text-on-surface"><?= esc($option['option_text']) ?></span>
        </button>
    <?php endforeach; ?>
<?php endif; ?>
</div>
</div>
</div>
<div class="flex justify-between items-center mt-2">
<button id="prev-button" class="w-12 h-12 flex items-center justify-center rounded-full border border-outline-variant text-on-surface-variant bg-surface hover:bg-surface-variant transition-all active:scale-95 disabled:opacity-30 disabled:cursor-not-allowed">
<span class="material-symbols-outlined" data-icon="arrow_back">arrow_back</span>
</button>
<button id="next-button" class="w-12 h-12 flex items-center justify-center rounded-full bg-primary text-white shadow-lg hover:brightness-110 transition-all active:scale-95 disabled:opacity-30 disabled:cursor-not-allowed">
<span class="material-symbols-outlined" data-icon="arrow_forward">arrow_forward</span>
</button>
</div>
</section>
<aside class="col-span-12 lg:col-span-3 flex flex-col gap-gutter">
<div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 quiz-card-shadow">
<h3 class="font-label-md text-label-md text-on-surface-variant uppercase tracking-widest mb-6">NAVIGATOR</h3>
<div class="grid grid-cols-5 gap-3 mb-8" id="question-nav">
<?php foreach ($quizQuestions as $index => $question): ?>
    <div class="w-10 h-10 flex items-center justify-center rounded-xl <?= $index === 0 ? 'bg-primary text-white' : 'bg-surface-container-low text-on-surface-variant border border-outline-variant hover:bg-surface-variant' ?> font-label-md text-label-md cursor-pointer" data-question-index="<?= esc($index) ?>"><?= esc($index + 1) ?></div>
<?php endforeach; ?>
</div>
<div class="space-y-3 mb-8 pt-6 border-t border-outline-variant">
<div class="flex items-center gap-3">
<div class="w-5 h-5 rounded bg-primary"></div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Current</span>
</div>
<div class="flex items-center gap-3">
<div class="w-5 h-5 rounded bg-secondary-container border border-outline-variant"></div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Answered</span>
</div>
<div class="flex items-center gap-3">
<div class="w-5 h-5 rounded bg-yellow-100 border border-yellow-400"></div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Marked for Review</span>
</div>
<div class="flex items-center gap-3">
<div class="w-5 h-5 rounded bg-surface-container border border-outline-variant"></div>
<span class="font-body-sm text-body-sm text-on-surface-variant">Unanswered</span>
</div>
</div>
<div class="mb-6">
<p class="font-label-sm text-label-sm text-on-surface-variant mb-1"><span id="answered-count">0</span>/<?= esc(count($quizQuestions)) ?> answered - <span id="flagged-count">0</span> flagged</p>
<div class="h-2 w-full bg-surface-container-high rounded-full overflow-hidden">
<div class="h-full bg-primary w-0 transition-all duration-500" id="progress-bar"></div>
</div>
</div>
<button id="submit-button" class="w-full py-4 rounded-xl bg-primary text-white font-bold font-label-md text-label-md hover:brightness-110 shadow-lg transition-all active:scale-95">
Submit Quiz
</button>
</div>
<div class="bg-primary p-6 rounded-xl text-white quiz-card-shadow relative overflow-hidden group">
<div class="relative z-10">
<h4 class="font-headline-sm text-headline-sm mb-2">Steady Progress!</h4>
<p class="font-body-sm text-body-sm text-on-primary-container leading-snug">Focus on the transition words. They are key to understanding the relationship between the clauses.</p>
</div>
<div class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[80px]" data-icon="psychology">psychology</span>
</div>
</div>
</aside>
</main>
<nav class="md:hidden fixed bottom-0 left-0 w-full z-50 flex justify-around items-center px-4 py-3 bg-surface border-t border-outline-variant shadow-[0_-4px_20px_rgba(27,67,50,0.06)]">
<div class="flex flex-col items-center justify-center text-on-surface-variant">
<span class="material-symbols-outlined" data-icon="rate_review">rate_review</span>
<span class="font-label-sm text-label-sm">Review</span>
</div>
<div class="flex flex-col items-center justify-center text-on-surface-variant">
<span class="material-symbols-outlined" data-icon="arrow_back">arrow_back</span>
<span class="font-label-sm text-label-sm">Previous</span>
</div>
<div class="flex flex-col items-center justify-center bg-primary-container text-on-primary-container rounded-full px-6 py-1">
<span class="material-symbols-outlined" data-icon="arrow_forward">arrow_forward</span>
<span class="font-label-sm text-label-sm">Next</span>
</div>
</nav>
<script>
    const quizQuestions = <?= json_encode($quizQuestions, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    const materialId = <?= json_encode($material['id'] ?? null) ?>;
    const isSimulation = <?= json_encode($isSimulation ?? false) ?>;
    const csrfToken = '<?= csrf_token() ?>';
    const csrfHeader = '<?= csrf_header() ?>';
    let currentQuestionIndex = 0;
    const selectedAnswers = {};
    const flaggedQuestions = new Set();

    // --- AUDIO PLAY LIMIT LOGIC ---
    const audioPlayCounts = {};
    document.addEventListener('ended', (e) => {
        if (e.target.tagName && e.target.tagName.toLowerCase() === 'audio') {
            const src = e.target.querySelector('source') ? e.target.querySelector('source').src : e.target.src;
            if (src && src.trim() !== '' && !src.endsWith('/')) {
                audioPlayCounts[src] = (audioPlayCounts[src] || 0) + 1;
                checkAudioLimits(e.target, src);
            }
        }
    }, true);
    document.addEventListener('play', (e) => {
        if (e.target.tagName && e.target.tagName.toLowerCase() === 'audio') {
            const src = e.target.querySelector('source') ? e.target.querySelector('source').src : e.target.src;
            if (src && src.trim() !== '' && !src.endsWith('/')) {
                if ((audioPlayCounts[src] || 0) >= 2) {
                    e.preventDefault();
                    e.target.pause();
                }
                checkAudioLimits(e.target, src);
            }
        }
    }, true);
    function checkAudioLimits(audioEl, src) {
        if (!audioEl) return;
        const count = audioPlayCounts[src] || 0;
        let msgEl = audioEl.nextElementSibling;
        if (!msgEl || !msgEl.classList.contains('audio-limit-msg')) {
            msgEl = document.createElement('div');
            msgEl.className = 'audio-limit-msg text-xs mt-2 font-bold';
            audioEl.parentNode.insertBefore(msgEl, audioEl.nextSibling);
        }
        if (count >= 2) {
            audioEl.removeAttribute('controls');
            msgEl.className = 'audio-limit-msg text-xs mt-2 font-bold text-red-500';
            msgEl.textContent = 'Batas maksimal pemutaran audio (2 kali) telah tercapai.';
        } else {
            audioEl.setAttribute('controls', 'controls');
            msgEl.className = 'audio-limit-msg text-xs mt-2 font-bold text-gray-500';
            msgEl.textContent = `Diputar ${count}/2 kali`;
        }
    }
    function enforceAllAudioLimits() {
        document.querySelectorAll('audio').forEach(audioEl => {
            const src = audioEl.querySelector('source') ? audioEl.querySelector('source').src : audioEl.src;
            if (src && src.trim() !== '' && !src.endsWith('/')) checkAudioLimits(audioEl, src);
            else {
                let msgEl = audioEl.nextElementSibling;
                if (msgEl && msgEl.classList.contains('audio-limit-msg')) {
                    msgEl.remove();
                }
            }
        });
    }
    // -------------------------------

    const currentNumberEl = document.getElementById('current-question-number');
    const questionTextEl = document.getElementById('question-text');
    const questionOptionsEl = document.getElementById('question-options');
    const prevButton = document.getElementById('prev-button');
    const nextButton = document.getElementById('next-button');
    const flagButton = document.getElementById('flag-button');
    const answeredCountEl = document.getElementById('answered-count');
    const flaggedCountEl = document.getElementById('flagged-count');
    const progressBarEl = document.getElementById('progress-bar');
    const questionNav = document.getElementById('question-nav');
    const submitButton = document.getElementById('submit-button');

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text || '';
        return div.innerHTML;
    }

    function renderQuestion(index) {
        const question = quizQuestions[index];
        if (!question) return;

        currentQuestionIndex = index;
        currentNumberEl.textContent = index + 1;
        questionTextEl.textContent = question.question_text || 'No question text.';

        // Pause and reset audios on question switch
        const mainListeningAudio = document.getElementById('main-listening-audio');
        const mainListeningSource = document.getElementById('main-listening-source');
        const mainListeningTitle = document.getElementById('main-listening-title');
        const listeningSetContainer = document.getElementById('listening-set-container');
        
        if (mainListeningAudio) {
            mainListeningAudio.pause();
        }

        const audioContainer = document.getElementById('audio-container');
        const quizAudio = document.getElementById('quiz-audio');
        const audioSource = document.getElementById('audio-source');

        if (quizAudio) {
            quizAudio.pause();
        }

        // Handle Main listening set audio
        if (listeningSetContainer && mainListeningAudio && mainListeningSource) {
            if (question.main_audio_file) {
                if (mainListeningSource.src !== question.main_audio_file) {
                    mainListeningSource.src = question.main_audio_file;
                    mainListeningAudio.load();
                }
                if (mainListeningTitle) {
                    mainListeningTitle.textContent = question.main_audio_title || 'Main Conversation';
                }
                listeningSetContainer.classList.remove('hidden');
            } else {
                mainListeningSource.removeAttribute('src');
                mainListeningAudio.load();
                listeningSetContainer.classList.add('hidden');
            }
        }

        // Handle question audio
        if (question.audio_file) {
            const currentSrc = audioSource.src;
            if (currentSrc !== question.audio_file) {
                audioSource.src = question.audio_file;
                quizAudio.load();
            }
            audioContainer.classList.remove('hidden');
        } else {
            audioSource.removeAttribute('src');
            quizAudio.load();
            audioContainer.classList.add('hidden');
        }

        const passageContainer = document.getElementById('passage-container');
        const passageTitleEl = document.getElementById('passage-title');
        const passageTextEl = document.getElementById('passage-text');

        if (question.passage_text) {
            passageTitleEl.textContent = question.passage_title || 'Reading Passage';
            passageTextEl.innerHTML = escapeHtml(question.passage_text).replace(/\n/g, '<br>');
            passageContainer.classList.remove('hidden');
        } else {
            passageContainer.classList.add('hidden');
        }

        updateNavButtons();
        renderOptions(question);
        updateNavigator();
        updateProgress();

        setTimeout(enforceAllAudioLimits, 50); // delay slightly to allow DOM src to update
    }

    function renderOptions(question) {
        questionOptionsEl.innerHTML = '';

        question.options.forEach(option => {
            const isChecked = selectedAnswers[question.id] === option.option_label;
            const button = document.createElement('button');
            button.type = 'button';
            
            if (isChecked) {
                button.className = 'flex items-center p-5 border-2 border-primary rounded-2xl text-left w-full bg-primary/10 cursor-pointer';
            } else {
                button.className = 'flex items-center p-5 border-2 border-gray-200 rounded-2xl text-left w-full hover:border-primary hover:bg-primary/5 transition-all cursor-pointer';
            }

            const dotClass = isChecked ? 'bg-primary text-white' : 'bg-gray-100 text-gray-500';
            const textClass = isChecked ? 'text-primary font-bold' : 'text-gray-700 font-medium';

            button.innerHTML =
                '<div class="w-8 h-8 rounded-full flex items-center justify-center mr-4 shrink-0 ' + dotClass + ' font-bold text-sm">' + option.option_label + '</div>' +
                '<span class="flex-1 text-base ' + textClass + '">' + (option.option_text || '') + '</span>' +
                (isChecked ? '<svg class="w-5 h-5 text-primary shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>' : '');

            button.addEventListener('click', () => {
                selectedAnswers[question.id] = option.option_label;
                renderOptions(question);
                updateNavigator();
                updateProgress();
            });

            questionOptionsEl.appendChild(button);
        });
    }

    function updateNavButtons() {
        prevButton.disabled = currentQuestionIndex === 0;
        nextButton.disabled = currentQuestionIndex === quizQuestions.length - 1;
    }

    function updateNavigator() {
        questionNav.querySelectorAll('[data-question-index]').forEach(button => {
            const idx = parseInt(button.dataset.questionIndex, 10);
            const questionId = quizQuestions[idx]?.id;
            const isAnswered = !!selectedAnswers[questionId];
            const isCurrent = idx === currentQuestionIndex;
            const isFlagged = flaggedQuestions.has(questionId);
            
            button.className = 'w-10 h-10 flex items-center justify-center rounded-xl font-label-md text-label-md cursor-pointer';
            
            if (isCurrent) {
                button.className += isFlagged ? ' bg-yellow-400 text-yellow-900' : ' bg-primary text-white';
            } else if (isFlagged) {
                button.className += ' bg-yellow-100 text-yellow-700 border border-yellow-400';
            } else if (isAnswered) {
                button.className += ' bg-secondary-container text-on-secondary-container';
            } else {
                button.className += ' bg-surface-container-low text-on-surface-variant border border-outline-variant hover:bg-surface-variant';
            }
        });
    }

    function updateProgress() {
        const answered = Object.keys(selectedAnswers).length;
        answeredCountEl.textContent = answered;
        flaggedCountEl.textContent = flaggedQuestions.size;
        progressBarEl.style.width = `${(answered / quizQuestions.length) * 100}%`;
    }

    prevButton.addEventListener('click', () => {
        if (currentQuestionIndex > 0) renderQuestion(currentQuestionIndex - 1);
    });

    nextButton.addEventListener('click', () => {
        if (currentQuestionIndex < quizQuestions.length - 1) renderQuestion(currentQuestionIndex + 1);
    });

    questionNav.querySelectorAll('[data-question-index]').forEach(button => {
        button.addEventListener('click', () => {
            const idx = parseInt(button.dataset.questionIndex, 10);
            renderQuestion(idx);
        });
    });

    flagButton.addEventListener('click', () => {
        const questionId = quizQuestions[currentQuestionIndex].id;
        if (flaggedQuestions.has(questionId)) {
            flaggedQuestions.delete(questionId);
            flagButton.classList.remove('bg-yellow-100', 'border-yellow-400', 'text-yellow-700');
            flagButton.classList.add('border-outline-variant', 'text-on-surface-variant');
            flagButton.querySelector('[data-icon]').textContent = 'flag';
        } else {
            flaggedQuestions.add(questionId);
            flagButton.classList.add('bg-yellow-100', 'border-yellow-400', 'text-yellow-700');
            flagButton.classList.remove('border-outline-variant', 'text-on-surface-variant');
            flagButton.querySelector('[data-icon]').textContent = 'flag_filled';
        }
        updateProgress();
        updateNavigator();
    });

    function showConfirmModal(message, onConfirm) {
        const existing = document.getElementById('custom-confirm-modal');
        if (existing) existing.remove();

        const modal = document.createElement('div');
        modal.id = 'custom-confirm-modal';
        modal.className = 'fixed inset-0 z-50 flex items-center justify-center bg-black/40';
        modal.innerHTML = `
            <div class="bg-white rounded-2xl p-8 max-w-sm w-full mx-4 shadow-2xl text-center">
                <div class="w-14 h-14 rounded-full bg-primary/10 flex items-center justify-center mx-auto mb-4">
                    <span class="material-symbols-outlined text-primary text-3xl">quiz</span>
                </div>
                <p class="text-lg font-semibold text-gray-800 mb-2">Submit Quiz</p>
                <p class="text-sm text-gray-500 mb-6">${message}</p>
                <div class="flex gap-3">
                    <button id="confirm-cancel" class="flex-1 py-3 rounded-xl border border-gray-300 text-gray-600 font-semibold text-sm hover:bg-gray-50 transition-all">Cancel</button>
                    <button id="confirm-ok" class="flex-1 py-3 rounded-xl bg-primary text-white font-semibold text-sm hover:brightness-110 transition-all">Submit</button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
        document.getElementById('confirm-cancel').onclick = () => modal.remove();
        document.getElementById('confirm-ok').onclick = () => { modal.remove(); onConfirm(); };
    }

    async function submitQuizAnswers(autoSubmit = false) {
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

        const payload = {
            material_id: materialId,
            is_simulation: isSimulation,
            is_practice_type: <?= isset($isPracticeType) && $isPracticeType ? 'true' : 'false' ?>,
            answers: selectedAnswers,
            flagged: flaggedQuestions.size
        };

        try {
            const res = await fetch('<?= base_url('/student/submit-quiz') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    [csrfHeader]: csrfToken
                },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (data.success) {
                if (materialId) {
                    await fetch('<?= base_url('/student/material/update-progress') ?>', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: JSON.stringify({
                            material_id: materialId,
                            quiz_completed: 1
                        })
                    });
                }
                if (data.redirect_to === 'section_complete') {
                    localStorage.setItem('simulation_attempt_id', data.attempt_id);
                    window.location.href = '<?= base_url('/student/toefl-section-complete') ?>?correct=' + data.correct + '&total=' + data.total;
                } else {
                    window.location.href = '<?= base_url('/student/quiz-results/') ?>' + data.attempt_id;
                }
            } else {
                if (!autoSubmit) alert('Gagal menyimpan hasil: ' + (data.message || 'Unknown error'));
            }
        } catch (err) {
            console.error(err);
            if (!autoSubmit) alert('Terjadi kesalahan saat menyimpan hasil.');
        }
    }

    submitButton.addEventListener('click', () => {
        const answered = Object.keys(selectedAnswers).length;
        showConfirmModal(
            `You are about to submit ${answered} of ${quizQuestions.length} questions. Continue?`,
            () => submitQuizAnswers(false)
        );
    });

    if (isSimulation) {
        let timeLeft = 3000; // 50 minutes
        const timerDisplay = document.getElementById('timerDisplay');
        const timerInterval = setInterval(() => {
            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                submitQuizAnswers(true); // auto submit when time is up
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
</html>