<?= $this->extend('layouts/student') ?>

<?= $this->section('head') ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Hanken Grotesk', 'sans-serif'],
          },
          colors: {
            'academic-primary': '#1B4332',
            'badge-bg': '#F1F5F2',
            'text-muted': '#6B7280',
          },
          borderRadius: {
            'custom': '8px',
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
      background-color: #F9FAFB;
      color: #111827;
    }
    .card-shadow {
      box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
    }
    .badge-icon-container {
      width: 48px;
      height: 48px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 8px;
    }
    .page-content {
      width: 100% !important;
    }
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main class="max-w-6xl mx-auto p-8 lg:p-12">
  <header class="mb-10" data-purpose="page-title">
    <div class="flex items-center gap-2 text-sm text-text-muted mb-1">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
      <span>Assessment</span>
    </div>
    <h1 class="text-3xl font-bold text-gray-900">Achievements</h1>
    <p class="text-text-muted mt-1">Milestones earned through your TOEFL learning journey</p>
  </header>

  <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12" data-purpose="summary-stats">
    <div class="bg-academic-primary text-white p-6 rounded-custom card-shadow flex flex-col justify-between h-40">
      <div class="flex items-center gap-2 text-sm opacity-90">
        <svg class="w-4 h-4" fill="currentColor" viewbox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
        Total XP Earned
      </div>
      <div>
        <div class="text-4xl font-bold"><?= $totalXpEarned ?></div>
        <div class="text-sm opacity-80 mt-1">across <?= $badgesEarned ?> achievements</div>
      </div>
    </div>
    <div class="bg-white p-6 rounded-custom card-shadow flex flex-col items-center justify-center h-40 border border-gray-100">
      <div class="text-emerald-600 mb-2">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M21 15.546c0 1.258-1.041 2.277-2.325 2.277H5.325C4.041 17.823 3 16.804 3 15.546V6.454C3 5.196 4.041 4.177 5.325 4.177H18.675C19.959 4.177 21 5.196 21 6.454v9.092zM12 11.5v6.5M10 18h4" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path><path d="M8 4.5v3a2 2 0 002 2h4a2 2 0 002-2v-3" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path></svg>
      </div>
      <div class="text-3xl font-bold text-gray-800"><?= $badgesEarned ?></div>
      <div class="text-sm text-text-muted">Badges Earned</div>
    </div>
    <div class="bg-white p-6 rounded-custom card-shadow flex flex-col items-center justify-center h-40 border border-gray-100">
      <div class="text-gray-300 mb-2">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path></svg>
      </div>
      <div class="text-3xl font-bold text-gray-800"><?= $badgesRemaining ?></div>
      <div class="text-sm text-text-muted">Badges Remaining</div>
    </div>
  </section>

  <section class="mb-12" data-purpose="earned-badges">
    <div class="flex items-center gap-2 mb-6">
      <svg class="w-5 h-5 text-academic-primary" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
      <h2 class="text-xl font-bold text-gray-800">Earned Badges <span class="text-text-muted font-normal text-lg ml-1">(<?= $badgesEarned ?>)</span></h2>
    </div>
    <?php if (!empty($earnedAchievements)): ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($earnedAchievements as $achievement): ?>
          <div class="bg-white p-5 rounded-custom border border-gray-100 card-shadow flex flex-col gap-4">
            <div class="flex justify-between items-start">
              <div class="badge-icon-container bg-emerald-50 text-emerald-700">
                <?php if (!empty($achievement['badge_image'])): ?>
                  <img src="<?= base_url($achievement['badge_image']) ?>" alt="<?= esc($achievement['title']) ?>" class="w-6 h-6">
                <?php else: ?>
                  <svg class="w-6 h-6" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path></svg>
                <?php endif; ?>
              </div>
              <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2 py-1 rounded">+<?= $achievement['xp_reward'] ?> XP</span>
            </div>
            <div>
              <h3 class="font-bold text-gray-900"><?= esc($achievement['title']) ?></h3>
              <p class="text-sm text-text-muted mt-1 leading-snug"><?= esc($achievement['description']) ?></p>
            </div>
            <div class="flex items-center gap-1.5 text-xs text-emerald-600 font-medium mt-auto">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
              Earned <?= date('F j, Y', strtotime($achievement['unlocked_at'])) ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="bg-white border border-gray-100 p-12 rounded-custom card-shadow text-center">
        <p class="text-gray-400">No badges earned yet. Start learning to unlock your first achievement!</p>
      </div>
    <?php endif; ?>
  </section>

  <section data-purpose="upcoming-badges">
    <div class="flex items-center gap-2 mb-6">
      <svg class="w-5 h-5 text-text-muted" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
      <h2 class="text-xl font-bold text-gray-800">Upcoming Badges <span class="text-text-muted font-normal text-lg ml-1">(<?= $badgesRemaining ?>)</span></h2>
    </div>
    <?php if (!empty($upcomingAchievements)): ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($upcomingAchievements as $achievement): ?>
          <div class="bg-white p-5 rounded-custom border border-gray-100 card-shadow flex flex-col gap-4">
            <div class="flex justify-between items-start">
              <div class="badge-icon-container bg-gray-50 text-gray-400">
                <?php if (!empty($achievement['badge_image'])): ?>
                  <img src="<?= base_url($achievement['badge_image']) ?>" alt="<?= esc($achievement['title']) ?>" class="w-6 h-6 grayscale opacity-50">
                <?php else: ?>
                  <svg class="w-6 h-6" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path></svg>
                <?php endif; ?>
              </div>
              <span class="text-xs font-bold text-gray-400 bg-gray-50 px-2 py-1 rounded">+<?= $achievement['xp_reward'] ?> XP</span>
            </div>
            <div>
              <h3 class="font-bold text-gray-900 opacity-70"><?= esc($achievement['title']) ?></h3>
              <p class="text-sm text-text-muted mt-1 leading-snug"><?= esc($achievement['description']) ?></p>
            </div>
            <div class="mt-auto pt-2">
              <div class="flex justify-between text-[10px] uppercase font-bold text-gray-400 mb-1">
                <span>Progress</span>
                <span>Locked</span>
              </div>
              <div class="w-full bg-gray-100 rounded-full h-1.5">
                <div class="bg-academic-primary opacity-40 h-1.5 rounded-full" style="width: 0%"></div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="bg-white border border-gray-100 p-12 rounded-custom card-shadow text-center">
        <p class="text-gray-400">All badges earned! Congratulations!</p>
      </div>
    <?php endif; ?>
  </section>
</main>
<?= $this->endSection() ?>
