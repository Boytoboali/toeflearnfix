<!DOCTYPE html>
<html lang="en"><head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?= esc($material['title'] ?? 'Lesson') ?></title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <script>
        tailwind.config = { theme: { extend: { colors: { 'academic-green': '#1B4332', 'lesson-active': '#EAF5F1', 'progress-bg': '#F1F1F1', 'note-bg': '#FFFBEB', 'note-border': '#FEF3C7', 'summary-bg': '#F0FDF4', 'summary-border': '#DCFCE7' }, fontFamily: { sans: ['Hanken Grotesk', 'sans-serif'] } } } };
    </script>
    <style>
        body { background-color: #F8F9FA; }
        .custom-shadow { box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
        .video-overlay { background: rgba(0,0,0,0.1); }
    </style>
</head>
<body class="font-sans text-gray-800 antialiased">
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-[1400px] mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center text-sm font-medium text-gray-500">
                <a class="flex items-center hover:text-academic-green" href="<?= base_url('/student/learning-modules') ?>">
                    <!-- back -->
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    <?= esc($material['module_title'] ?? 'Modules') ?>
                </a>
                <span class="mx-3 text-gray-300">|</span>
                <a class="flex items-center hover:text-academic-green" href="#">
                    <svg class="w-4 h-4 mr-1 text-academic-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                    <?= esc($material['title']) ?>
                </a>
                <span class="mx-3 text-gray-400">/</span>
                <span class="text-gray-900 font-semibold"><?= esc($material['title']) ?></span>
            </div>
            <div class="text-sm font-medium">
                <span class="text-gray-400"><?= esc($currentIndex) ?> / <?= esc($total) ?> ·</span>
                <span class="text-academic-green"> <?= esc($progressPercent) ?>% done</span>
            </div>
        </div>
    </nav>
    <main class="max-w-[1400px] mx-auto px-6 py-8 flex gap-8">
        <div class="flex-1 space-y-6" data-purpose="main-content">
            <div class="relative w-full aspect-video bg-black rounded-2xl overflow-hidden shadow-lg border border-gray-100">
                <?php if (!empty($video)): ?>
                    <?php if ($video['video_type'] === 'youtube'): ?>
                        <?php
                            $ytUrl = $video['video_url'];
                            $ytId = '';
                            if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/', $ytUrl, $m)) {
                                $ytId = $m[1];
                            }
                        ?>
                        <?php if ($ytId): ?>
                            <iframe id="youtube-iframe" class="w-full h-full" src="https://www.youtube.com/embed/<?= esc($ytId) ?>?enablejsapi=1" frameborder="0" allowfullscreen></iframe>
                        <?php else: ?>
                            <p class="text-white flex items-center justify-center h-full">Invalid video URL</p>
                        <?php endif; ?>
                    <?php else: ?>
                        <video id="lesson-video" class="w-full h-full" controls>
                            <source src="<?= esc(base_url($video['video_url'])) ?>" type="video/mp4" />
                        </video>
                    <?php endif; ?>
                <?php else: ?>
                    <img alt="Video Lesson Thumbnail" class="w-full h-full object-cover" src="<?= esc($material['thumbnail'] ?? 'https://via.placeholder.com/1200x675') ?>"/>
                    <div class="absolute inset-0 flex items-center justify-center video-overlay">
                        <button class="bg-white/90 p-6 rounded-full shadow-2xl hover:scale-105 transition-transform">
                            <svg class="w-10 h-10 text-academic-green" fill="currentColor" viewBox="0 0 20 20"><path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.841z"></path></svg>
                        </button>
                    </div>
                <?php endif; ?>
            </div>

            <div class="bg-white p-6 rounded-2xl custom-shadow border border-gray-100" data-purpose="progress-tracker">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-academic-green flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.841z"></path></svg>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-gray-900"><?= esc($material['title']) ?></h1>
                            <div class="flex items-center gap-3 mt-1 text-sm text-gray-500">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                                    <?= esc($material['estimated_minutes'] ?? '0') ?> mins
                                </span>
                                <span class="bg-lesson-active text-academic-green px-2 py-0.5 rounded text-xs font-semibold"><?= esc($material['category'] ?? 'Grammar') ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <button class="p-2 text-gray-400 hover:text-gray-600">...</button>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2 mt-8">
                    <div>
                        <div id="videoProgressTitle" class="flex justify-between text-[10px] uppercase font-bold <?= $videoCompleted ? 'text-academic-green' : 'text-gray-400' ?> mb-1">
                            <span>Video</span>
                            <span>30%</span>
                        </div>
                        <div class="h-1.5 w-full bg-progress-bg rounded-full relative overflow-hidden">
                            <div id="videoProgressBar" class="absolute top-0 left-0 h-full <?= $videoCompleted ? 'bg-academic-green' : 'bg-gray-300' ?> w-[30%]"></div>
                        </div>
                    </div>
                    <div>
                        <div id="explanationProgressTitle" class="flex justify-between text-[10px] uppercase font-bold <?= $explanationCompleted ? 'text-academic-green' : 'text-gray-400' ?> mb-1">
                            <span>Explanation</span>
                            <span>30%</span>
                        </div>
                        <div class="h-1.5 w-full bg-progress-bg rounded-full relative overflow-hidden">
                            <div id="explanationProgressBar" class="absolute top-0 left-0 h-full <?= $explanationCompleted ? 'bg-academic-green' : 'bg-gray-300' ?> w-[30%]"></div>
                        </div>
                    </div>
                    <div>
                        <div id="quizProgressTitle" class="flex justify-between text-[10px] uppercase font-bold <?= $quizCompleted ? 'text-academic-green' : 'text-gray-400' ?> mb-1">
                            <span>Quiz</span>
                            <span>40%</span>
                        </div>
                        <div class="h-1.5 w-full bg-progress-bg rounded-full relative overflow-hidden">
                            <div id="quizProgressBar" class="absolute top-0 left-0 h-full <?= $quizCompleted ? 'bg-academic-green' : 'bg-gray-300' ?> w-[40%]"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl custom-shadow border border-gray-100 overflow-hidden" data-purpose="lesson-details">
                <div class="flex border-b border-gray-200">
                    <button class="tab-btn flex-1 py-4 text-center text-sm font-semibold text-academic-green border-b-2 border-academic-green bg-white flex items-center justify-center gap-2 active" data-tab="explanation">Explanation<?php if ($explanationCompleted): ?> ✓<?php endif; ?></button>
                    <button class="tab-btn flex-1 py-4 text-center text-sm font-semibold text-gray-500 hover:text-gray-700 border-b-2 border-transparent" data-tab="examples">Examples</button>
                    <button class="tab-btn flex-1 py-4 text-center text-sm font-semibold text-gray-500 hover:text-gray-700 border-b-2 border-transparent" data-tab="quiz">Mini Quiz</button>
                </div>

                <!-- Explanation Tab -->
                <div class="tab-content active" id="explanation" data-tab="explanation">
                    <div class="p-8 space-y-8">
                        <section>
                            <div class="flex items-center gap-2 mb-6">
                                <div class="p-1.5 bg-gray-50 rounded text-academic-green">E</div>
                                <h2 class="text-lg font-bold">Explanation</h2>
                            </div>
                            <div class="prose max-w-none text-gray-700">
                                <?= $materialContent['explanation'] ?? 'This lesson does not yet have an explanation.' ?>
                            </div>
                        </section>
                        <div class="space-y-4 pt-4">
                            <div class="bg-note-bg border border-note-border p-6 rounded-2xl">
                                <h3 class="text-base font-semibold text-academic-green mb-2">Note</h3>
                                <p class="text-gray-700"><?= esc($material['note'] ?? 'Use the explanation tab to review the main rules and examples for this topic.') ?></p>
                            </div>
                            <div class="bg-summary-bg border border-summary-border p-6 rounded-2xl">
                                <h3 class="text-base font-semibold text-academic-green mb-2">Summary</h3>
                                <p class="text-gray-700"><?= esc($material['summary'] ?? 'Complete this lesson to move to the next topic and improve your TOEFL skills.') ?></p>
                            </div>
                        </div>
                        <button id="markExplanationRead"
                            class="w-full py-4 rounded-xl font-bold transition-all text-center <?= $explanationCompleted ? 'bg-green-600/20 text-green-800 cursor-default' : 'bg-academic-green/15 text-academic-green hover:bg-academic-green/25' ?>"
                            <?= $explanationCompleted ? 'disabled' : '' ?>>
                            <?= $explanationCompleted ? '✓ Read (+30%)' : 'Mark as Read (+30%)' ?>
                        </button>
                    </div>
                </div>

                <!-- Examples Tab -->
                <div class="tab-content hidden" id="examples" data-tab="examples">
                    <div class="p-8 space-y-8">
                        <?php if (!empty($correctUsages) || !empty($commonMistakes)): ?>
                            <?php if (!empty($correctUsages)): ?>
                                <section>
                                    <div class="flex items-center gap-2 mb-4">
                                        <div class="p-1.5 bg-green-50 rounded text-green-700">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/></svg>
                                        </div>
                                        <h2 class="text-lg font-bold text-gray-900">Correct Usage</h2>
                                    </div>
                                    <div class="space-y-4">
                                        <?php foreach ($correctUsages as $item): ?>
                                            <div class="bg-green-50 border border-green-100 rounded-2xl p-5">
                                                <p class="text-green-800 font-medium mb-2"><?= esc($item['correct_text']) ?></p>
                                                <?php if (!empty($item['explanation'])): ?>
                                                    <p class="text-sm text-gray-600"><?= esc($item['explanation']) ?></p>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </section>
                            <?php endif; ?>
                            <?php if (!empty($commonMistakes)): ?>
                                <section>
                                    <div class="flex items-center gap-2 mb-4">
                                        <div class="p-1.5 bg-red-50 rounded text-red-600">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/></svg>
                                        </div>
                                        <h2 class="text-lg font-bold text-gray-900">Common Mistakes</h2>
                                    </div>
                                    <div class="space-y-4">
                                        <?php foreach ($commonMistakes as $item): ?>
                                            <div class="bg-red-50 border border-red-100 rounded-2xl p-5">
                                                <p class="text-red-700 font-medium mb-1"><span class="font-bold">Incorrect:</span> <?= esc($item['incorrect_text']) ?></p>
                                                <?php if (!empty($item['correct_text'])): ?>
                                                    <p class="text-green-700 font-medium mb-2"><span class="font-bold">Correct:</span> <?= esc($item['correct_text']) ?></p>
                                                <?php endif; ?>
                                                <?php if (!empty($item['explanation'])): ?>
                                                    <p class="text-sm text-gray-600 mt-2"><?= esc($item['explanation']) ?></p>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </section>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="bg-white rounded-3xl border border-gray-200 p-8 text-center text-gray-600">
                                No examples have been added for this lesson yet.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- Mini Quiz Tab -->
                <div class="tab-content hidden" id="quiz" data-tab="quiz">
                    <div class="px-8 py-6 flex justify-between items-center border-b border-gray-200">
                        <div class="flex items-center gap-1 text-sm font-medium text-gray-600">
                            <span><?= esc(count($quizQuestions)) ?> independent questions</span>
                            <span class="mx-1 text-gray-300">•</span>
                            <span><?= esc($material['question_type'] ?? 'Structure & Written Expression') ?></span>
                        </div>
                        <div class="text-gray-400 font-semibold"><?= esc(count($quizQuestions)) ?> questions</div>
                    </div>

                    <div class="p-8 space-y-8">
                        <?php if (!empty($questionGroup) && $questionGroup['group_type'] === 'reading' && !empty($quizPassage)): ?>
                            <div class="bg-white rounded-3xl border border-gray-100 p-6">
                                <h4 class="text-base font-semibold text-gray-800 mb-3"><?= esc($quizPassage['title'] ?? 'Passage') ?></h4>
                                <div class="prose max-w-none text-gray-700"><?= nl2br(esc($quizPassage['passage_text'] ?? '')) ?></div>
                            </div>
                        <?php elseif (!empty($questionGroup) && $questionGroup['group_type'] === 'listening' && !empty($quizListeningSet)): ?>
                            <div class="bg-white rounded-3xl border border-gray-100 p-6">
                                <h4 class="text-base font-semibold text-gray-800 mb-3"><?= esc($quizListeningSet['title'] ?? 'Listening Set') ?></h4>
                                <?php if (!empty($quizListeningSet['audio_file'])): ?>
                                    <audio controls class="w-full mb-4"><source src="<?= esc(base_url($quizListeningSet['audio_file'])) ?>" type="audio/mpeg" /></audio>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($quizQuestions)): ?>
                            <div class="space-y-6">
                                <?php foreach ($quizQuestions as $index => $question): ?>
                                    <div class="bg-gray-100 rounded-3xl p-10 shadow-sm">
                                        <div class="mb-8">
                                            <h2 class="text-lg md:text-xl font-semibold text-gray-700 leading-relaxed">
                                                <span class="text-gray-400 mr-2">Q<?= esc($index + 1) ?>.</span>
                                                <?= nl2br(esc($question['question_text'] ?? '')) ?>
                                            </h2>
                                        </div>
                                        <?php if (!empty($question['audio_file'])): ?>
                                            <div class="mb-6">
                                                <audio controls class="w-full"><source src="<?= esc($question['audio_file']) ?>" type="audio/mpeg" /></audio>
                                            </div>
                                        <?php endif; ?>
                                        <div class="flex flex-col gap-4 quiz-options" data-question-id="<?= esc($question['id']) ?>">
                                            <?php foreach ($question['options'] as $option): ?>
                                                <button type="button" class="quiz-option-btn w-full bg-white text-left px-6 py-4 rounded-2xl border-2 border-gray-200 text-gray-700 hover:border-gray-300 transition-all" data-option-label="<?= esc($option['option_label']) ?>" data-is-correct="<?= esc($option['is_correct'] ?? 0) ?>">
                                                    <span class="font-bold mr-3 text-gray-800"><?= esc($option['option_label']) ?>.</span>
                                                    <?= nl2br(esc($option['option_text'])) ?>
                                                </button>
                                            <?php endforeach; ?>
                                        </div>
                                        <div class="mt-4 quiz-feedback hidden"></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="flex justify-center pt-6">
                                <button id="submit-all-quiz" class="w-full py-4 rounded-xl font-bold text-white bg-academic-green hover:opacity-90 transition-all shadow-lg text-center">
                                    Submit All (+40%)
                                </button>
                            </div>
                        <?php else: ?>
                            <div class="bg-white rounded-3xl border border-gray-200 p-8 text-center text-gray-600">
                                There are no mini quiz questions available for this lesson.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between pt-4">
                <a href="<?= $prevId ? base_url('/student/material/' . $prevId) : base_url('/student/learning-modules') ?>" class="px-8 py-3 rounded-xl border border-gray-300 text-gray-500 font-bold hover:bg-gray-50 transition-colors flex items-center gap-2">Previous</a>
                <a href="<?= base_url('/student/material/complete/' . $material['id'] . ($nextId ? '?next=' . $nextId : '')) ?>" class="px-10 py-3 rounded-xl bg-academic-green text-white font-bold hover:opacity-90 transition-opacity shadow-lg shadow-green-900/20 flex items-center gap-2">Next Lesson</a>
            </div>
        </div>

        <aside class="w-[380px] shrink-0">
            <div class="bg-white rounded-3xl custom-shadow border border-gray-100 overflow-hidden sticky top-28" data-purpose="lessons-sidebar">
                <div class="p-6 flex items-center justify-between border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">Lessons</h2>
                    <span class="text-sm font-medium text-gray-400"><?= esc($total) ?> total · <?= esc($moduleProgress) ?>%</span>
                </div>
                <div class="p-2 max-h-[calc(100vh-280px)] overflow-y-auto">
                    <?php foreach ($materials as $m): ?>
                        <?php $isActive = (int)$m['id'] === (int)$material['id']; ?>
                        <a href="<?= base_url('/student/material/' . $m['id']) ?>" class="block <?= $isActive ? 'bg-lesson-active' : 'hover:bg-gray-50' ?> rounded-2xl p-4 mb-2 cursor-pointer transition-colors">
                            <div class="flex gap-4">
                                <div class="w-8 h-8 rounded-full <?= $isActive ? 'bg-academic-green text-white' : 'bg-gray-100 text-gray-400' ?> flex items-center justify-center font-bold text-sm shrink-0"><?= array_search($m, $materials) + 1 ?></div>
                                <div class="flex-1">
                                    <h3 class="<?= $isActive ? 'text-academic-green' : 'text-gray-700' ?> font-bold text-sm leading-tight mb-3"><?= esc($m['title']) ?></h3>
                                    <div class="h-1 bg-gray-200 rounded-full w-full mb-3 relative overflow-hidden">
                                        <div class="absolute inset-y-0 left-0 bg-academic-green w-[<?= esc((int)$m['completion_percentage']) ?>%] rounded-full"></div>
                                    </div>
                                    <div class="flex items-center gap-2 text-gray-400">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                                        <span class="ml-auto text-[10px] font-bold text-gray-400"><?= esc((int)$m['completion_percentage']) ?>%</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </aside>
    </main>

    <script>
        // Tab switching functionality
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const tabName = btn.getAttribute('data-tab');
                
                // Remove active state from all buttons and hide all content
                document.querySelectorAll('.tab-btn').forEach(b => {
                    b.classList.remove('text-academic-green', 'border-academic-green', 'bg-white', 'active');
                    b.classList.add('text-gray-500', 'border-transparent');
                });
                document.querySelectorAll('.tab-content').forEach(content => {
                    content.classList.add('hidden');
                    content.classList.remove('active');
                });
                
                // Add active state to clicked button and show content
                btn.classList.remove('text-gray-500', 'border-transparent');
                btn.classList.add('text-academic-green', 'border-academic-green', 'bg-white', 'active');
                document.getElementById(tabName).classList.remove('hidden');
                document.getElementById(tabName).classList.add('active');
            });
        });

        // Quiz option selection functionality
        document.querySelectorAll('.quiz-option-btn').forEach(button => {
            button.addEventListener('click', function() {
                const container = this.closest('.quiz-options');
                
                container.querySelectorAll('.quiz-option-btn').forEach(btn => {
                    btn.classList.remove('bg-academic-green/10', 'border-academic-green');
                    btn.classList.add('bg-white', 'border-gray-200');
                });
                
                this.classList.remove('bg-white', 'border-gray-200');
                this.classList.add('bg-academic-green/10', 'border-academic-green');
            });
        });
        const csrfToken = '<?= csrf_token() ?>';
        const csrfHeader = '<?= csrf_header() ?>';

        document.getElementById('markExplanationRead')?.addEventListener('click', async function () {
            if (this.disabled) return;
            this.disabled = true;
            this.textContent = '✓ Read (+30%)';
            this.className = 'w-full py-4 rounded-xl font-bold text-green-800 bg-green-600/20 cursor-default text-center';
            try {
                const res = await fetch('<?= base_url('/student/material/update-progress') ?>', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json', 
                        'X-Requested-With': 'XMLHttpRequest',
                        [csrfHeader]: csrfToken
                    },
                    body: JSON.stringify({
                        material_id: <?= $material['id'] ?>,
                        explanation_completed: 1
                    })
                });
                if (res.ok) {
                    const tabBtn = document.querySelector('.tab-btn[data-tab="explanation"]');
                    if (tabBtn && !tabBtn.textContent.includes('✓')) {
                        tabBtn.textContent = tabBtn.textContent.trim() + ' ✓';
                    }
                    const explanationTitleEl = document.getElementById('explanationProgressTitle');
                    const explanationBarEl = document.getElementById('explanationProgressBar');
                    if (explanationTitleEl) {
                        explanationTitleEl.classList.remove('text-gray-400');
                        explanationTitleEl.classList.add('text-academic-green');
                    }
                    if (explanationBarEl) {
                        explanationBarEl.classList.remove('bg-gray-300');
                        explanationBarEl.classList.add('bg-academic-green');
                    }
                }
            } catch (e) {
                this.disabled = false;
                this.textContent = 'Mark as Read (+30%)';
                this.className = 'w-full py-4 rounded-xl font-bold text-academic-green bg-academic-green/15 hover:bg-academic-green/25 text-center';
            }
        });

        function escapeHtml(t) { const d = document.createElement('div'); d.textContent = t || ''; return d.innerHTML; }
        const quizQuestionsData = <?= json_encode($quizQuestions, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

        document.getElementById('submit-all-quiz')?.addEventListener('click', async function () {
            const selectedAnswers = {};
            let allAnswered = true;

            document.querySelectorAll('.quiz-options').forEach(container => {
                const selected = container.querySelector('.border-academic-green');
                if (!selected) { allAnswered = false; return; }
                selectedAnswers[container.dataset.questionId] = selected.dataset.optionLabel;
            });

            if (!allAnswered) { alert('Jawab semua soal dulu!'); return; }

            try {
                await fetch('<?= base_url('/student/material/update-progress') ?>', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json', 
                        'X-Requested-With': 'XMLHttpRequest',
                        [csrfHeader]: csrfToken
                    },
                    body: JSON.stringify({ material_id: <?= $material['id'] ?>, quiz_completed: 1 })
                });
                const quizTitleEl = document.getElementById('quizProgressTitle');
                const quizBarEl = document.getElementById('quizProgressBar');
                if (quizTitleEl) {
                    quizTitleEl.classList.remove('text-gray-400');
                    quizTitleEl.classList.add('text-academic-green');
                }
                if (quizBarEl) {
                    quizBarEl.classList.remove('bg-gray-300');
                    quizBarEl.classList.add('bg-academic-green');
                }
            } catch (e) {}

            document.querySelectorAll('.quiz-options').forEach(container => {
                const qId = container.dataset.questionId;
                const userLabel = selectedAnswers[qId] || '';
                const qData = quizQuestionsData.find(q => q.id == qId);
                let correctLabel = '';
                (qData?.options || []).forEach(opt => { if (parseInt(opt.is_correct) === 1) correctLabel = opt.option_label; });
                const isCorrect = userLabel === correctLabel;
                const feedback = container.closest('.bg-gray-100')?.querySelector('.quiz-feedback');
                if (feedback) {
                    feedback.classList.remove('hidden');
                    let html = `<div class="flex items-start gap-3 p-4 rounded-2xl ${isCorrect ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200'}">
                        <span class="font-bold text-lg shrink-0 ${isCorrect ? 'text-green-600' : 'text-red-600'}">${isCorrect ? '✓' : '✗'}</span>
                        <div><p class="text-sm font-medium ${isCorrect ? 'text-green-700' : 'text-red-700'}">${isCorrect ? 'Correct!' : 'Incorrect — Correct answer: <strong>' + (correctLabel) + '</strong>'}</p>`;
                    if (qData?.explanation) html += `<p class="text-sm text-gray-500 mt-1">${escapeHtml(qData.explanation)}</p>`;
                    html += `</div></div>`;
                    feedback.innerHTML = html;
                }
            });

            this.disabled = true;
            this.textContent = '✓ Submitted (+40%)';
            this.className = 'w-full py-4 rounded-xl font-bold text-green-800 bg-green-600/20 cursor-default text-center';
        });

        async function updateVideoProgress() {
            try {
                const res = await fetch('<?= base_url('/student/material/update-progress') ?>', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json', 
                        'X-Requested-With': 'XMLHttpRequest',
                        [csrfHeader]: csrfToken
                    },
                    body: JSON.stringify({
                        material_id: <?= $material['id'] ?>,
                        video_completed: 1
                    })
                });
                if (res.ok) {
                    const videoTitleEl = document.getElementById('videoProgressTitle');
                    const videoBarEl = document.getElementById('videoProgressBar');
                    if (videoTitleEl) {
                        videoTitleEl.classList.remove('text-gray-400');
                        videoTitleEl.classList.add('text-academic-green');
                    }
                    if (videoBarEl) {
                        videoBarEl.classList.remove('bg-gray-300');
                        videoBarEl.classList.add('bg-academic-green');
                    }
                }
            } catch (e) {
                console.error("Failed to update video progress", e);
            }
        }

        // HTML5 Video ended event
        const lessonVideo = document.getElementById('lesson-video');
        if (lessonVideo) {
            lessonVideo.addEventListener('ended', function() {
                updateVideoProgress();
            });
        }

        // YouTube Iframe API setup
        var tag = document.createElement('script');
        tag.src = "https://www.youtube.com/iframe_api";
        var firstScriptTag = document.getElementsByTagName('script')[0];
        firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

        var ytPlayer;
        window.onYouTubeIframeAPIReady = function() {
            const iframe = document.getElementById('youtube-iframe');
            if (iframe) {
                ytPlayer = new YT.Player('youtube-iframe', {
                    events: {
                        'onStateChange': onPlayerStateChange
                    }
                });
            }
        }

        function onPlayerStateChange(event) {
            if (event.data === YT.PlayerState.ENDED) {
                updateVideoProgress();
            }
        }
    </script>
</body></html>
