<?= $this->extend('layouts/student') ?>

<?= $this->section('head') ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          primary: '#1B4332',
          surface: '#f8f9fa',
          'surface-container': '#ffffff',
          'accent-green': '#2D6A4F',
          'light-green': '#D8F3DC',
          'text-muted': '#6B7280',
        },
        fontFamily: {
          sans: ['Hanken Grotesk', 'sans-serif'],
        },
        borderRadius: {
          card: '12px',
        }
      }
    }
  }
</script>
<link href="https://fonts.googleapis.com" rel="preconnect" />
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />
<style>
  body {
    background-color: #f8f9fa;
    font-family: 'Hanken Grotesk', sans-serif;
    color: #1a1a1a;
  }
  .score-badge {
    display: inline-flex;
    align-items: center;
    padding: 2px 8px;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 600;
    background-color: #e8f5e9;
    color: #2e7d32;
  }
  .progress-bar-container {
    height: 4px;
    width: 100%;
    background-color: #e5e7eb;
    border-radius: 2px;
    overflow: hidden;
    margin-top: 4px;
  }
  .progress-bar-fill {
    height: 100%;
    border-radius: 2px;
  }
  .page-content {
    width: 100% !important;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main class="min-h-screen px-4 py-6 md:px-10 md:py-10">
  <div class="max-w-6xl mx-auto space-y-8">
    <header class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between" data-purpose="page-header">
      <div>
        <h1 class="text-3xl font-bold text-slate-800">Simulation History</h1>
        <p class="text-text-muted mt-1">Track your TOEFL score progression across all attempts</p>
      </div>
      <a href="<?= base_url('/student/toefl-simulation') ?>" class="bg-primary hover:bg-accent-green text-white px-6 py-2.5 rounded-lg font-semibold flex items-center gap-2 transition-colors">
        New Simulation
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
        </svg>
      </a>
    </header>
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" data-purpose="summary-statistics">
      <div class="bg-white border border-gray-100 p-6 rounded-card shadow-sm">
        <div class="flex items-center gap-3 mb-4">
          <div class="p-2 bg-green-50 rounded-lg text-green-600">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
          </div>
          <span class="text-sm font-medium text-gray-400">Best TOEFL Score</span>
        </div>
        <div class="text-3xl font-bold"><?= $bestScore ?></div>
        <div class="text-xs text-gray-400 mt-1">out of 677</div>
      </div>
      <div class="bg-white border border-gray-100 p-6 rounded-card shadow-sm">
        <div class="flex items-center gap-3 mb-4">
          <div class="p-2 bg-emerald-50 rounded-lg text-emerald-600">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
          </div>
          <span class="text-sm font-medium text-gray-400">Total Simulations</span>
        </div>
        <div class="text-3xl font-bold"><?= $totalSimulations ?></div>
        <div class="text-xs text-gray-400 mt-1">attempts completed</div>
      </div>
      <div class="bg-white border border-gray-100 p-6 rounded-card shadow-sm">
        <div class="flex items-center gap-3 mb-4">
          <div class="p-2 bg-teal-50 rounded-lg text-teal-600">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
          </div>
          <span class="text-sm font-medium text-gray-400">Score Improvement</span>
        </div>
        <div class="text-3xl font-bold"><?= $scoreImprovement > 0 ? '+' : '' ?><?= $scoreImprovement ?></div>
        <div class="text-xs text-gray-400 mt-1">points since first attempt</div>
      </div>
      <div class="bg-white border border-gray-100 p-6 rounded-card shadow-sm">
        <div class="flex items-center gap-3 mb-4">
          <div class="p-2 bg-lime-50 rounded-lg text-lime-700">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
          </div>
          <span class="text-sm font-medium text-gray-400">Latest Accuracy</span>
        </div>
        <div class="text-3xl font-bold"><?= $latestAccuracy ?>%</div>
        <div class="text-xs text-gray-400 mt-1">questions correct</div>
      </div>
    </section>
    <section class="bg-white border border-gray-100 p-8 rounded-card shadow-sm" data-purpose="score-progression-chart">
      <h3 class="text-md font-semibold text-gray-800 mb-6">Total Score Progression</h3>
      <div class="relative w-full h-64">
        <?php if (!empty($scoreProgression)): ?>
          <canvas id="scoreChart"></canvas>
        <?php else: ?>
          <div class="flex items-center justify-center h-full text-gray-400">
            <p>No simulation attempts yet</p>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <?php if (!empty($scoreProgression)): ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('scoreChart').getContext('2d');
        const scores = <?= json_encode($scoreProgression) ?>;
        const labels = scores.map((_, i) => 'Attempt ' + (i + 1));

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Score',
                    data: scores,
                    borderColor: '#1B4332',
                    backgroundColor: 'rgba(27, 67, 50, 0.1)',
                    borderWidth: 3,
                    pointBackgroundColor: '#1B4332',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1B4332',
                        padding: 12,
                        titleFont: { family: 'Hanken Grotesk', size: 14 },
                        bodyFont: { family: 'Hanken Grotesk', size: 14 },
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return 'Score: ' + context.parsed.y;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        min: 310,
                        max: 677,
                        grid: {
                            color: '#E5E7EB',
                            drawBorder: false,
                        },
                        ticks: {
                            font: { family: 'Hanken Grotesk' },
                            color: '#6B7280'
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            font: { family: 'Hanken Grotesk' },
                            color: '#6B7280'
                        }
                    }
                }
            }
        });
    });
    </script>
    <?php endif; ?>
    <section class="space-y-4" data-purpose="history-list">
      <?php if (!empty($historyData)): ?>
        <?php foreach ($historyData as $history): ?>
          <div class="<?= $history['is_latest'] ? 'bg-white border-2 border-green-800/20' : 'bg-white border border-gray-100' ?> p-6 rounded-card shadow-sm relative overflow-hidden">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
              <div class="flex-1">
                <?php if ($history['is_latest']): ?>
                  <div class="flex items-center gap-2 text-xs font-semibold text-primary mb-3"><span class="w-2 h-2 bg-primary rounded-full"></span>Latest Attempt</div>
                <?php endif; ?>
                <div class="flex items-baseline gap-2 mb-4">
                  <span class="<?= $history['is_latest'] ? 'text-3xl' : 'text-2xl' ?> font-bold"><?= $history['total_score'] ?></span>
                  <span class="text-gray-400">/ 677</span>
                  <?php if (!$history['is_latest'] && $history['score_change'] != 0): ?>
                    <span class="score-badge ml-2 flex items-center gap-1">
                      <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 15l7-7 7 7"></path></svg>
                      <?= $history['score_change'] > 0 ? '+' : '' ?><?= $history['score_change'] ?>
                    </span>
                  <?php endif; ?>
                </div>
                <div class="flex flex-wrap gap-x-4 gap-y-1 text-sm text-gray-400">
                  <span class="flex items-center gap-1">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <?= date('F j, Y', strtotime($history['finished_at'])) ?>
                  </span>
                  <span>Attempt #<?= $history['attempt_number'] ?></span>
                  <span><?= $history['duration'] ?> · <?= $history['accuracy'] ?>% accuracy</span>
                </div>
              </div>
              <div class="flex flex-wrap gap-4 lg:justify-center">
                <div class="w-20 text-center">
                  <div class="bg-white border border-gray-100 rounded-lg p-2 shadow-sm">
                    <div class="text-emerald-600 font-bold text-lg"><?= $history['listening_score'] ?></div>
                    <div class="text-[10px] text-gray-400 border-t border-gray-100 pt-1 mt-1">Listening<br/>/ 170</div>
                  </div>
                  <div class="progress-bar-container">
                    <div class="progress-bar-fill bg-emerald-600" style="width: <?= min(100, ($history['listening_score'] / 170) * 100) ?>%"></div>
                  </div>
                </div>
                <div class="w-20 text-center">
                  <div class="bg-white border border-gray-100 rounded-lg p-2 shadow-sm">
                    <div class="text-green-700 font-bold text-lg"><?= $history['structure_score'] ?></div>
                    <div class="text-[10px] text-gray-400 border-t border-gray-100 pt-1 mt-1">Structure<br/>/ 140</div>
                  </div>
                  <div class="progress-bar-container">
                    <div class="progress-bar-fill bg-green-700" style="width: <?= min(100, ($history['structure_score'] / 140) * 100) ?>%"></div>
                  </div>
                </div>
                <div class="w-20 text-center">
                  <div class="bg-white border border-gray-100 rounded-lg p-2 shadow-sm">
                    <div class="text-teal-600 font-bold text-lg"><?= $history['reading_score'] ?></div>
                    <div class="text-[10px] text-gray-400 border-t border-gray-100 pt-1 mt-1">Reading<br/>/ 227</div>
                  </div>
                  <div class="progress-bar-container">
                    <div class="progress-bar-fill bg-teal-600" style="width: <?= min(100, ($history['reading_score'] / 227) * 100) ?>%"></div>
                  </div>
                </div>
              </div>
              <div class="flex items-center">
                <a href="/student/quiz-results/<?= $history['id'] ?>" class="flex items-center gap-2 border border-gray-200 px-4 py-2 rounded-lg text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                  <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
                  Report
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="bg-white border border-gray-100 p-12 rounded-card shadow-sm text-center">
          <p class="text-gray-400">No simulation attempts yet. Start your first simulation to see your learning history.</p>
        </div>
      <?php endif; ?>
    </section>
  </div>
</main>
<?= $this->endSection() ?>
