<?= $this->extend('layouts/student') ?>

<?= $this->section('head') ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<style>
    .student-dashboard { width: 100% !important; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php

$name = $user['full_name'] ?? session('full_name') ?? 'Student';
$firstName = strtok(trim($name), ' ') ?: 'Student';
$dateLabel = $dashboardDate ?? date('l, F j');
$greetingLabel = $greeting ?? 'Good morning';
$radarValues = [
    (int) $avgListening,
    (int) $avgStructure,
    (int) $avgReading,
    (int) $avgWritten,
];
$radarPoints = [];
$maxScore = 68;

foreach ($radarValues as $index => $value) {
    $ratio = max(0, min($value / $maxScore, 1));
    $radius = 38 * $ratio;
    $angle = deg2rad(-90 + ($index * 90));
    $x = 50 + ($radius * cos($angle));
    $y = 50 + ($radius * sin($angle));
    $radarPoints[] = round($x, 1) . ',' . round($y, 1);
}

?>

<div class="student-dashboard">

    <section class="student-hero">
        <div class="student-hero__content">
            <p class="student-kicker">
                <?= esc($dateLabel) ?>
            </p>
            <h1>
                <?= esc($greetingLabel) ?>, <?= esc($firstName) ?>
            </h1>
            <p>
                You're making steady progress toward your goal.
            </p>
        </div>

        <div class="student-hero__score">
            <div class="student-hero__score-head">
                <i data-lucide="trophy"></i>
                <span>Best TOEFL Score</span>
            </div>
            <strong><?= number_format($bestScore) ?></strong>
            <small>out of <?= number_format((int) ($targetScore ?? 500)) ?></small>
            <small><?= esc($currentLevel ?? 'Beginner') ?> · Level <?= (int) ($profileLevel ?? 1) ?></small>
        </div>

        <div class="student-hero__orb"></div>
    </section>

    <section class="student-card student-card--padded collapsible-section">
        <div class="student-section-header" style="cursor: pointer; user-select: none;" onclick="toggleSection(this)">
            <div>
                <h2>Continue Learning</h2>
                <p>Pick up where you left off</p>
            </div>

            <div style="display: flex; align-items: center; gap: 1rem;">
                <a href="<?= base_url('/student/learning-modules') ?>" class="student-card-link" onclick="event.stopPropagation()">
                    All Modules <i data-lucide="chevron-right"></i>
                </a>
                <button type="button" style="background: transparent; border: none; cursor: pointer; color: var(--muted); padding: 4px; display: flex; align-items: center; justify-content: center; border-radius: 6px;" onmouseover="this.style.background='var(--surface-container-low)'" onmouseout="this.style.background='transparent'">
                    <i data-lucide="chevron-up" class="section-caret"></i>
                </button>
            </div>
        </div>

        <div class="continue-grid section-body">
            <?php if (!empty($continueLearning)): ?>
                <?php foreach ($continueLearning as $index => $material): ?>
                    <a href="<?= base_url('student/material/' . $material['id']) ?>" class="continue-card <?= $index === 1 ? 'is-muted' : '' ?>" style="display: block; text-decoration: none; color: inherit;">
                        <div class="continue-card__top">
                            <div class="continue-card__icon">
                                <i data-lucide="<?= !empty($material['module_icon']) ? esc($material['module_icon']) : 'play' ?>"></i>
                            </div>

                            <div>
                                <h3 class="continue-card__title">
                                    <?= esc($material['title']) ?>
                                </h3>
                                <p class="continue-card__subtitle">
                                    <?= esc($material['description'] ?? 'Practice module') ?>
                                </p>
                            </div>
                        </div>

                        <div class="continue-progress">
                            <div class="progress-track">
                                <div
                                    class="progress-fill"
                                    style="width: <?= (float) $material['completion_percentage'] ?>%;"
                                ></div>
                            </div>

                            <div class="progress-meta">
                                <span><?= round($material['completion_percentage']) ?>% complete</span>
                                <span>~<?= (int) $material['estimated_minutes'] ?> min left</span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="student-empty-state" style="grid-column: 1 / -1;">
                    No learning progress yet. Start from the Learning Modules menu.
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="dashboard-split">
        <div class="student-card student-card--padded collapsible-section">
            <div class="student-section-header" style="cursor: pointer; user-select: none;" onclick="toggleSection(this)">
                <div>
                    <h2>Learning Progress</h2>
                    <p>Overall: <?= (int) $overallProgress ?>% complete</p>
                </div>

                <div style="display: flex; align-items: center; gap: 1rem;">
                    <strong class="student-section-score">
                        <?= (int) $overallProgress ?>%
                    </strong>
                    <button type="button" style="background: transparent; border: none; cursor: pointer; color: var(--muted); padding: 4px; display: flex; align-items: center; justify-content: center; border-radius: 6px;" onmouseover="this.style.background='var(--surface-container-low)'" onmouseout="this.style.background='transparent'">
                        <i data-lucide="chevron-up" class="section-caret"></i>
                    </button>
                </div>
            </div>

            <div class="progress-stack section-body">
                <?php if (!empty($learningProgress)): ?>
                    <?php foreach ($learningProgress as $item): ?>
                        <?php
                        $progress = (float) $item['completion_percentage'];
                        $isDone = $progress >= 100;
                        ?>

                        <div class="progress-item">
                            <div class="progress-item__top">
                                <span class="progress-item__title">
                                    <?= esc($item['title']) ?>
                                </span>
                                <span class="<?= $isDone ? 'is-done' : '' ?>">
                                    <?= $isDone ? 'Done' : round($progress) . '%' ?>
                                </span>
                            </div>

                            <div class="progress-track">
                                <div
                                    class="progress-fill"
                                    style="width: <?= $progress ?>%;"
                                ></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="student-empty-state" style="grid-column: 1 / -1;">
                        No progress data yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="student-card student-card--padded radar-card">
            <div class="student-section-header">
                <div>
                    <h2>Section Performance</h2>
                    <p>From your last simulation</p>
                </div>

                <i data-lucide="bar-chart-3"></i>
            </div>

            <div class="radar-stage">
                <div class="radar-wrap">
                    <svg class="radar-svg" viewBox="0 0 100 100" role="img" aria-label="Section performance radar chart">
                        <circle class="radar-grid" cx="50" cy="50" r="10"></circle>
                        <circle class="radar-grid" cx="50" cy="50" r="20"></circle>
                        <circle class="radar-grid" cx="50" cy="50" r="30"></circle>
                        <circle class="radar-grid" cx="50" cy="50" r="40"></circle>
                        <circle class="radar-grid" cx="50" cy="50" r="50"></circle>
                        <line class="radar-grid" x1="50" x2="50" y1="0" y2="100"></line>
                        <line class="radar-grid" x1="0" x2="100" y1="50" y2="50"></line>

                        <polygon class="radar-poly" points="<?= esc(implode(' ', $radarPoints)) ?>"></polygon>

                        <?php foreach ($radarPoints as $point): ?>
                            <?php [$x, $y] = array_map('floatval', explode(',', $point)); ?>
                            <circle class="radar-point" cx="<?= $x ?>" cy="<?= $y ?>" r="2"></circle>
                        <?php endforeach; ?>

                        <text class="radar-label" text-anchor="middle" x="50" y="-5">Listening</text>
                        <text class="radar-label" text-anchor="start" x="105" y="52">Structure</text>
                        <text class="radar-label" text-anchor="middle" x="50" y="112">Reading</text>
                        <text class="radar-label" text-anchor="end" x="-5" y="52">Written</text>
                    </svg>
                </div>
            </div>

            <div class="score-grid">
                <div class="score-chip">
                    <strong><?= (int) $avgListening ?></strong>
                    <span>Listening</span>
                </div>
                <div class="score-chip">
                    <strong><?= (int) $avgStructure ?></strong>
                    <span>Structure</span>
                </div>
                <div class="score-chip">
                    <strong><?= (int) $avgReading ?></strong>
                    <span>Reading</span>
                </div>
                <div class="score-chip">
                    <strong><?= (int) $avgWritten ?></strong>
                    <span>Written</span>
                </div>
            </div>
        </div>
    </section>

    <section class="dashboard-triple">
        <div class="student-card student-card--padded">
            <h2 class="student-card-title">Recommended Learning</h2>

            <div class="stack-list">
                <?php if (!empty($recommendedLearning)): ?>
                    <?php foreach ($recommendedLearning as $item): ?>
                        <a href="<?= base_url('/student/learning-modules') ?>" class="student-recommendation-card">
                            <div class="student-recommendation-card__icon">
                                <i data-lucide="<?= esc($item['icon']) ?>"></i>
                            </div>

                            <div class="student-recommendation-card__body">
                                <strong><?= esc($item['title']) ?></strong>
                                <p><?= esc($item['description']) ?></p>
                            </div>

                            <i data-lucide="chevron-right" class="student-recommendation-card__arrow"></i>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="student-empty-state" style="grid-column: 1 / -1;">No recommendation yet.</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="student-card student-card--padded">
            <h2 class="student-card-title">Recent Activity</h2>

            <div class="activity-list">
                <?php if (!empty($recentActivity)): ?>
                    <?php foreach ($recentActivity as $activity): ?>
                        <?php
                        $badgeClass = 'gold';

                        if (strtolower((string) $activity['badge']) === 'completed')
                        {
                            $badgeClass = 'green';
                        }
                        elseif (strtolower((string) $activity['badge']) === 'quiz')
                        {
                            $badgeClass = 'blue';
                        }
                        ?>

                        <div class="student-activity-item">
                            <div class="student-activity-item__icon">
                                <i data-lucide="<?= esc($activity['icon']) ?>"></i>
                            </div>

                            <div class="student-activity-item__body">
                                <p class="student-activity-item__title">
                                    <?= esc($activity['title']) ?>
                                </p>

                                <div class="student-activity-item__meta">
                                    <span class="student-badge student-badge--<?= esc($badgeClass) ?>">
                                        <?= esc($activity['badge']) ?>
                                    </span>

                                    <span class="student-activity-item__time">
                                        <?= esc($activity['time']) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="student-empty-state">No recent activity.</div>
                <?php endif; ?>
            </div>

            <div class="student-card__footer-link">
                <a href="<?= base_url('/student/learning-history') ?>">
                    View full history <i data-lucide="chevron-right"></i>
                </a>
            </div>
        </div>

        <div class="student-card student-card--padded">
            <div class="student-card__head">
                <h2 class="student-card-title">Recent Achievements</h2>
                <a href="<?= base_url('/student/achievements') ?>">View all</a>
            </div>

            <div class="achievement-list">
                <?php if (!empty($recentAchievements)): ?>
                    <?php foreach ($recentAchievements as $achievement): ?>
                        <div class="student-achievement-card">
                            <div class="student-achievement-card__icon">
                                <span>🔥</span>
                            </div>

                            <div class="student-achievement-card__body">
                                <strong><?= esc($achievement['title']) ?></strong>
                                <p><?= '+' . (int) $achievement['xp_reward'] ?> XP</p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="student-empty-state">No achievements unlocked yet.</div>
                <?php endif; ?>
            </div>

            <div class="student-achievement-footer">
                <div class="student-achievement-footer__left">
                    <i data-lucide="star"></i>
                    <p><strong><?= number_format($totalXp) ?> XP</strong> earned</p>
                </div>

                <p><?= $totalBadges ?? count($recentAchievements) ?> badges unlocked</p>
            </div>
        </div>
    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.lucide) {
        lucide.createIcons();
    }
});

function toggleSection(headerEl) {
    const section = headerEl.closest('.collapsible-section');
    const body = section.querySelector('.section-body');
    const caret = headerEl.querySelector('.section-caret');
    
    if (body.style.display === 'none') {
        body.style.display = '';
        caret.setAttribute('data-lucide', 'chevron-up');
    } else {
        body.style.display = 'none';
        caret.setAttribute('data-lucide', 'chevron-down');
    }
    
    if (window.lucide) {
        lucide.createIcons();
    }
}
</script>

<?= $this->endSection() ?>
