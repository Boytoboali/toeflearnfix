<?= $this->extend('layouts/student') ?>

<?= $this->section('head') ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
<script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#1b4332',
            surface: '#f8f9fa',
            'surface-container': '#ffffff',
            'correct-bg': '#e7f3ee',
            'correct-text': '#1b4332',
            'accent-orange': '#D8F3DC',
            'icon-orange': '#1b4332',
          },
          fontFamily: {
            sans: ['Hanken Grotesk', 'sans-serif'],
          },
          borderRadius: {
            'eight': '12px',
          }
        }
      }
  }
  </script>
<style>
    body {
      font-family: 'Hanken Grotesk', sans-serif;
      background-color: #f3f4f5;
      color: #334155;
    }
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="py-12 px-4">
<main class="max-w-4xl mx-auto space-y-8">
<!-- BEGIN: SummaryCard -->
<section class="bg-white border border-slate-200 rounded-eight p-8 md:p-12 shadow-sm text-center" data-purpose="quiz-summary-card">
<!-- Icon Header -->
<div class="flex justify-center mb-6">
<div class="bg-accent-orange p-4 rounded-eight">
<svg class="h-8 w-8 text-icon-orange" fill="none" stroke="currentColor" stroke-width="2" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
</div>
</div>
<!-- Title -->
<h1 class="text-4xl font-extrabold text-slate-800 mb-2">Quiz Complete</h1>
<p class="text-slate-400 font-medium mb-10"><?= esc($categoryLabel ?? 'Quiz') ?> · <?= esc($total) ?> questions</p>
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-10">
<!-- Score -->
<div class="bg-surface border border-slate-100 rounded-eight p-6">
<div class="text-3xl font-bold text-emerald-600">
<?php if (!empty($isSimulation)): ?>
    <?= esc($score) ?>
<?php else: ?>
    <?= esc($score) ?>%
<?php endif; ?>
</div>
<div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mt-1">
<?= !empty($isSimulation) ? 'TOEFL Score' : 'Score' ?>
</div>
</div>
<!-- Correct -->
<div class="bg-surface border border-slate-100 rounded-eight p-6">
<div class="text-3xl font-bold text-slate-700"><?= esc($correct) ?>/<?= esc($total) ?></div>
<div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mt-1">Correct</div>
</div>
<!-- Flagged / Section Scores -->
<div class="bg-surface border border-slate-100 rounded-eight p-6">
<?php if (!empty($isSimulation)): 
    $correctListening = 0;
    $correctStructure = 0;
    $correctReading = 0;

    if (!empty($reviewData)) {
        foreach ($reviewData as $item) {
            if (!empty($item['is_correct'])) {
                $slug = $item['question']['category_slug'] ?? '';
                if ($slug === 'listening') {
                    $correctListening++;
                } elseif ($slug === 'structure' || $slug === 'written_expression' || $slug === 'written-expression') {
                    $correctStructure++;
                } elseif ($slug === 'reading') {
                    $correctReading++;
                }
            }
        }
    }
?>
    <div class="text-xs font-bold text-slate-500 leading-relaxed">
        <div>Listening: <span class="text-emerald-600"><?= esc($correctListening) ?></span></div>
        <div>Structure: <span class="text-emerald-600"><?= esc($correctStructure) ?></span></div>
        <div>Reading: <span class="text-emerald-600"><?= esc($correctReading) ?></span></div>
    </div>
    <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mt-1">Section Scores</div>
<?php else: ?>
    <div class="text-3xl font-bold text-[#2D6A4F]"><?= esc($flagged ?? 0) ?></div>
    <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mt-1">Flagged</div>
<?php endif; ?>
</div>
</div>
<!-- Action Buttons -->
<?php
$retryUrl = base_url('/student/quiz-by-type');
$backUrl = base_url('/student/quiz-by-type');
$backLabel = 'Back to Quiz';

if (!empty($isSimulation)) {
    $retryUrl = base_url('/student/toefl-simulation/start');
    $backUrl = base_url('/student/toefl-simulation');
    $backLabel = 'Back to Simulation';
} elseif (!empty($isMaterial) && !empty($attempt['material_id'])) {
    $retryUrl = base_url('/student/quiz-by-material/' . $attempt['material_id']);
    $backUrl = base_url('/student/quiz-by-material');
} else {
    // Quiz by type
    $backUrl = base_url('/student/quiz-by-type');
}
?>
<div class="flex flex-col sm:flex-row justify-center gap-4">
<a href="<?= esc($backUrl) ?>" class="px-8 py-3 bg-primary text-white rounded-eight font-bold hover:opacity-90 transition-opacity">
          <?= esc($backLabel) ?>
        </a>
</div>
</section>
<!-- END: SummaryCard -->

<!-- BEGIN: Result Navigation -->
<?php if (!empty($reviewData)): ?>
<section class="bg-white border border-slate-200 rounded-eight p-8 shadow-sm" data-purpose="result-navigation">
    <h2 class="text-xl font-bold text-slate-800 mb-6">Result Navigation</h2>
    <div class="flex flex-wrap gap-2 justify-center sm:justify-start">
        <?php foreach ($reviewData as $index => $item): ?>
            <?php 
                $isCorrect = !empty($item['is_correct']);
                $bgColor = $isCorrect ? 'bg-correct-bg hover:bg-[#d8eadd]' : 'bg-red-50 hover:bg-red-100';
                $textColor = $isCorrect ? 'text-correct-text' : 'text-red-700';
                $borderColor = $isCorrect ? 'border-correct-bg' : 'border-red-100';
            ?>
            <a href="#question-<?= $index + 1 ?>" 
               class="w-10 h-10 flex items-center justify-center rounded-lg font-bold text-sm border transition-colors <?= $bgColor ?> <?= $textColor ?> <?= $borderColor ?>">
                <?= $index + 1 ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
<!-- END: Result Navigation -->

<!-- BEGIN: ReviewSection -->
<section class="space-y-6" data-purpose="review-answers-list">
<h2 class="text-2xl font-bold text-slate-800 px-2">Review Answers</h2>

<?php if (!empty($reviewData)): ?>
    <?php foreach ($reviewData as $index => $item): ?>
        <?php $question = $item['question']; ?>
        <?php $selectedOption = $item['selected_option']; ?>
        <?php $correctOption = $item['correct_option']; ?>
        <!-- Question <?= $index + 1 ?> -->
        <article id="question-<?= $index + 1 ?>" class="bg-white border border-slate-100 rounded-eight p-6 shadow-sm scroll-mt-24" data-purpose="question-card">
        <?php if (!empty($question['passage_text'])): ?>
            <div class="bg-slate-50 border border-slate-200 rounded-lg p-5 mb-4 text-sm text-slate-600 leading-relaxed max-h-60 overflow-y-auto">
                <h4 class="font-bold text-slate-800 mb-2"><?= esc($question['passage_title'] ?? 'Reading Passage') ?></h4>
                <?= nl2br(esc($question['passage_text'])) ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($question['audio_file'])): ?>
            <div class="bg-slate-50 border border-slate-200 rounded-lg p-5 mb-4 text-sm text-slate-600 leading-relaxed">
                <h4 class="font-bold text-slate-800 mb-2 flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 19V6l12-3v13M9 19c0 1.1-.9 2-2 2s-2-.9-2-2 .9-2 2-2 2 .9 2 2zm12-3c0 1.1-.9 2-2 2s-2-.9-2-2 .9-2 2-2 2 .9 2 2z" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <?= esc($question['listening_title'] ?? 'Listening Audio') ?>
                </h4>
                <div class="mb-3">
                    <audio controls class="w-full rounded-lg" style="outline: none;">
                        <?php
                        $audioUrl = $question['audio_file'] ?? '';
                        if (!empty($audioUrl)) {
                            if (!str_starts_with($audioUrl, 'http://') && !str_starts_with($audioUrl, 'https://')) {
                                $audioUrl = base_url() . ltrim($audioUrl, '/');
                            } else {
                                $audioUrl = str_replace('/index.php/uploads/', '/uploads/', $audioUrl);
                            }
                        }
                        ?>
                        <source src="<?= esc($audioUrl) ?>" type="audio/mpeg" />
                    </audio>
                </div>
                <?php if (!empty($question['listening_transcript'])): ?>
                    <details class="group">
                        <summary class="cursor-pointer text-xs font-semibold text-slate-500 hover:text-slate-700 select-none">
                            <span class="inline-block mr-1 group-open:rotate-90 transition-transform">►</span> Show Transcript
                        </summary>
                        <div class="mt-2 p-3 bg-white rounded-lg border border-slate-100 text-xs text-gray-500 leading-relaxed whitespace-pre-line">
                            <?= esc($question['listening_transcript']) ?>
                        </div>
                    </details>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <div class="mb-4">
        <span class="text-slate-400 font-bold mr-2">Q<?= $index + 1 ?>.</span>
        <span class="text-slate-700 font-semibold leading-relaxed"><?= esc($question['question_text']) ?></span>
        </div>
        <ul class="space-y-3 mb-6">
            <?php if (!empty($question['options'])): ?>
                <?php foreach ($question['options'] as $option): ?>
                    <?php $isCorrect = $correctOption && $correctOption['id'] == $option['id']; ?>
                    <?php $isSelected = $selectedOption && $selectedOption['id'] == $option['id']; ?>
                    <?php if ($isCorrect): ?>
                        <li class="p-3 rounded-md bg-green-50 border border-emerald-200 flex items-center justify-between">
                        <span class="text-emerald-700 font-medium text-sm"><?= esc($option['option_label']) ?>. <?= esc($option['option_text']) ?></span>
                        <svg class="h-4 w-4 text-emerald-500 shrink-0" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path clip-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" fill-rule="evenodd"></path></svg>
                        </li>
                    <?php elseif ($isSelected && !$isCorrect): ?>
                        <li class="p-3 rounded-md bg-red-50 border border-red-200 flex items-center justify-between">
                        <span class="text-red-700 font-medium text-sm"><?= esc($option['option_label']) ?>. <?= esc($option['option_text']) ?></span>
                        <svg class="h-4 w-4 text-red-500 shrink-0" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                        </li>
                    <?php else: ?>
                        <li class="p-3 rounded-md text-slate-400 text-sm font-medium"><?= esc($option['option_label']) ?>. <?= esc($option['option_text']) ?></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
        <!-- Explanation Footer -->
        <?php if (!empty($question['explanation'])): ?>
        <div class="pt-4 border-t border-slate-100">
        <p class="text-slate-500 text-xs leading-relaxed italic">
                    <?= esc($question['explanation']) ?>
                  </p>
        </div>
        <?php endif; ?>
        </article>
    <?php endforeach; ?>
<?php else: ?>
    <div class="bg-white border border-slate-200 rounded-eight p-6 text-center text-slate-500">
        No review data available.
    </div>
<?php endif; ?>
</section>
<!-- END: ReviewSection -->
</main>
</div>

<?= $this->endSection() ?>
