<?= $this->extend('layouts/student') ?>

<?= $this->section('head') ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet"/>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          primary: '#4F6F52',
          'primary-dark': '#3E5941',
        }
      }
    }
  }
</script>
<style>
  body { font-family: 'Hanken Grotesk', sans-serif; background-color: #F5F3EE; color: #333; }
  .progress-ring__circle { transition: stroke-dashoffset 0.35s; transform: rotate(-90deg); transform-origin: 50% 50%; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="p-8 max-w-5xl mx-auto">
  <header class="mb-8" data-purpose="page-header">
    <div class="flex items-center gap-2 text-gray-400 text-sm mb-1">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
      <span class="font-medium">Quiz</span>
    </div>
    <h1 class="text-3xl font-bold text-slate-800">Quiz by Type</h1>
    <p class="text-gray-500 mt-1">Practice by TOEFL section type with section-specific question mechanics</p>
  </header>

  <section class="mb-10 bg-white border border-gray-100 rounded-2xl p-8 shadow-sm" data-purpose="instruction-section">
    <h2 class="text-lg font-bold text-slate-800 mb-6">How Grouped Questions Work</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="p-6 bg-slate-50 rounded-xl border border-gray-100">
        <div class="mb-4">
          <svg class="w-6 h-6 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
        </div>
        <h3 class="font-bold text-slate-800 text-sm mb-2">Structure &amp; Written Expression</h3>
        <p class="text-xs text-gray-500 leading-relaxed">Individual questions — each question is selected and randomized independently from the question bank.</p>
      </div>
      <div class="p-6 bg-slate-50 rounded-xl border border-gray-100">
        <div class="mb-4">
          <svg class="w-6 h-6 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
        </div>
        <h3 class="font-bold text-slate-800 text-sm mb-2">Reading</h3>
        <p class="text-xs text-gray-500 leading-relaxed">Passage groups — one reading passage and all its related questions are always kept together.</p>
      </div>
      <div class="p-6 bg-slate-50 rounded-xl border border-gray-100">
        <div class="mb-4">
          <svg class="w-6 h-6 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
        </div>
        <h3 class="font-bold text-slate-800 text-sm mb-2">Listening</h3>
        <p class="text-xs text-gray-500 leading-relaxed">Audio groups — one audio recording and all its related questions are always kept together.</p>
      </div>
    </div>
  </section>

  <main class="space-y-6" data-purpose="quiz-cards-list">
    <?php if (!empty($categories) && is_array($categories)): ?>
      <?php foreach ($categories as $cat): ?>
        <?php
          // All categories use unified green theme colors
          $bg = 'bg-green-50';
          $color = 'text-green-700';

          if ($cat['slug'] === 'reading') {
            $icon = 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253';
          } elseif ($cat['slug'] === 'listening') {
            $icon = 'M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z';
          } elseif ($cat['slug'] === 'structure') {
            // Cube/Block icon for Structure
            $icon = 'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25';
          } else { // written-expression
            // Edit/Pencil icon for Written Expression
            $icon = 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z';
          }
        ?>
        <div class="bg-white border border-gray-100 rounded-2xl p-8 shadow-sm flex items-start gap-6 relative overflow-hidden" data-purpose="quiz-card">
          <div class="<?= $bg ?> p-4 rounded-xl flex-shrink-0">
            <svg class="w-8 h-8 <?= $color ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="<?= $icon ?>" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
          </div>
          <div class="flex-grow">
            <div class="flex flex-wrap items-center gap-3 mb-2">
              <h3 class="text-xl font-bold text-slate-800"><?= esc($cat['title']) ?></h3>
              <span class="bg-yellow-100 text-yellow-700 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider"><?= esc($cat['difficulty_label']) ?></span>
              <span class="bg-green-100 text-green-700 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider"><?= esc($cat['group_label']) ?></span>
            </div>
            <p class="text-gray-500 text-sm mb-6 leading-relaxed max-w-2xl">
              <?= esc($cat['description'] ?? ($cat['slug'] === 'reading' ? 'Reading passages with associated questions grouped by passage. Each practice session includes 2-3 complete reading passages with all their questions intact.' : ($cat['slug'] === 'listening' ? 'Listening audio sets with associated questions grouped by audio. Each session includes 2-3 complete audio sets (conversations or lectures) with all their questions.' : 'Random mix of standalone Structure and Written Expression questions from the full question bank. Questions are randomized individually for varied practice.'))) ?>
            </p>
            <div class="flex flex-wrap items-center gap-6 mb-8 text-gray-400 text-xs font-medium">
              <div class="flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                <span><?= esc($cat['question_count']) ?> questions</span>
              </div>
              <div class="flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                <span><?= esc($cat['estimated_minutes']) ?> min</span>
              </div>
              <div class="flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                <span><?= esc($cat['attempts_allowed']) ?> attempts</span>
              </div>
            </div>
            <?php
              $percent = (float) ($cat['best_percent'] ?? 0);
              $circumference = 213.62;
              $dashoffset = $circumference - ($percent / 100) * $circumference;
            ?>
            <div class="flex flex-wrap items-center gap-4">
              <div class="flex items-center gap-2 bg-green-50 px-4 py-2 rounded-full border border-green-100">
                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                <span class="text-sm font-bold text-slate-800">Best: <?= esc($cat['best_percent']) ?>%</span>
              </div>
              <a href="<?= base_url('/student/quiz-by-type/' . ($cat['slug'] ?? $cat['id'])) ?>" class="bg-primary hover:bg-[#3E5941] text-white px-6 py-2.5 rounded-xl font-bold flex items-center gap-2 transition-all inline-flex items-center">
                <?= $cat['has_attempts'] ? 'Practice Again' : 'Start Practice' ?>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
              </a>
            </div>
          </div>
          <div class="flex flex-col items-center justify-center pt-2">
            <div class="relative flex items-center justify-center">
              <svg class="w-20 h-20">
                <circle class="text-gray-100" cx="40" cy="40" fill="transparent" r="34" stroke="currentColor" stroke-width="4"></circle>
                <circle class="progress-ring__circle text-green-700" cx="40" cy="40" fill="transparent" r="34" stroke="currentColor" stroke-dasharray="213.62" stroke-dashoffset="<?= esc($dashoffset) ?>" stroke-linecap="round" stroke-width="4"></circle>
              </svg>
              <span class="absolute text-sm font-bold text-slate-800"><?= esc($cat['best_percent']) ?>%</span>
            </div>
            <span class="text-[10px] font-bold text-gray-400 mt-2 uppercase tracking-wide">Best</span>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="bg-white border border-gray-100 rounded-2xl p-8 text-center text-gray-500">
        No question categories found.
      </div>
    <?php endif; ?>
  </main>
</div>

<?= $this->endSection() ?>