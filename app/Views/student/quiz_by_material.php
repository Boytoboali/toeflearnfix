<?= $this->extend('layouts/student') ?>

<?= $this->section('head') ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<script id="tailwind-config">
    tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                colors: {
                    'surface-container-lowest': '#ffffff',
                    'on-secondary-fixed-variant': '#354c3b',
                    'on-tertiary': '#ffffff',
                    'outline': '#717973',
                    'on-secondary-fixed': '#092012',
                    'tertiary-fixed-dim': '#85d7ad',
                    'error-container': '#ffdad6',
                    'surface-container-high': '#e7e8e9',
                    'secondary-container': '#cce6d0',
                    'primary-fixed': '#c1ecd4',
                    'tertiary': '#002d1c',
                    'error': '#ba1a1a',
                    'surface-variant': '#e1e3e4',
                    'on-error-container': '#93000a',
                    'on-secondary-container': '#506856',
                    'background': '#f8f9fa',
                    'on-tertiary-fixed': '#002113',
                    'primary': '#012d1d',
                    'surface-container-low': '#f3f4f5',
                    'on-primary-fixed': '#002114',
                    'primary-fixed-dim': '#a5d0b9',
                    'on-tertiary-container': '#64b68e',
                    'inverse-primary': '#a5d0b9',
                    'on-primary': '#ffffff',
                    'tertiary-container': '#00452d',
                    'secondary': '#4c6452',
                    'on-tertiary-fixed-variant': '#005236',
                    'on-primary-fixed-variant': '#274e3d',
                    'primary-container': '#1b4332',
                    'on-primary-container': '#86af99',
                    'surface-dim': '#d9dadb',
                    'on-secondary': '#ffffff',
                    'on-background': '#191c1d'
                },
                borderRadius: {
                    DEFAULT: '0.25rem',
                    lg: '0.5rem',
                    xl: '1.25rem',
                    full: '9999px'
                },
                spacing: {
                    base: '8px',
                    'card-gap': '20px',
                    'section-margin': '40px',
                    'container-padding': '24px',
                    gutter: '16px'
                },
                fontFamily: {
                    'headline-sm': ['Hanken Grotesk'],
                    'label-sm': ['JetBrains Mono'],
                    'body-md': ['Hanken Grotesk'],
                    'headline-md': ['Hanken Grotesk'],
                    'body-sm': ['Hanken Grotesk'],
                    'body-lg': ['Hanken Grotesk'],
                    'label-md': ['JetBrains Mono'],
                    'headline-lg': ['Hanken Grotesk']
                },
                fontSize: {
                    'headline-sm': ['20px', { lineHeight: '28px', fontWeight: '600' }],
                    'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.05em', fontWeight: '500' }],
                    'body-md': ['16px', { lineHeight: '24px', fontWeight: '400' }],
                    'headline-md': ['24px', { lineHeight: '32px', fontWeight: '600' }],
                    'body-sm': ['14px', { lineHeight: '20px', fontWeight: '400' }],
                    'body-lg': ['18px', { lineHeight: '28px', fontWeight: '400' }],
                    'label-md': ['14px', { lineHeight: '20px', letterSpacing: '0.05em', fontWeight: '500' }],
                    'headline-lg': ['32px', { lineHeight: '40px', letterSpacing: '-0.02em', fontWeight: '700' }]
                }
            }
        }
    }
</script>
<style>
    body {
        font-family: 'Hanken Grotesk', sans-serif;
        -webkit-font-smoothing: antialiased;
    }
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        display: inline-block;
        vertical-align: middle;
        line-height: 1;
    }
    .active-card {
        box-shadow: 0px 4px 20px rgba(27, 67, 50, 0.06);
        transition: all 0.3s ease;
    }
    .active-card:hover {
        box-shadow: 0px 8px 30px rgba(27, 67, 50, 0.12);
        transform: translateY(-2px);
    }
    .locked-card {
        opacity: 0.6;
        filter: grayscale(0.5);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="min-h-screen bg-background text-on-surface">
    <div class="max-w-[1200px] mx-auto px-container-padding py-section-margin">
        <div class="mb-8">
            <div class="flex items-center gap-2 mb-2">
                <span class="material-symbols-outlined text-primary scale-75">quiz</span>
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-widest">Practice Hub</span>
            </div>
            <h1 class="font-headline-lg text-headline-lg text-primary mb-2">Quiz by Material</h1>
            <p class="font-body-md text-body-md text-on-surface-variant">Practice questions from specific learning modules to master each TOEFL section.</p>
        </div>

        <div class="bg-secondary-container/30 border border-secondary-container rounded-xl p-container-padding mb-section-margin flex gap-4">
            <div class="bg-secondary-container p-2 rounded-full h-fit">
                <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">check_circle</span>
            </div>
            <div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-1">Grouped Question Mechanics</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Reading questions are grouped by passage — all questions for a passage appear together. Listening questions are grouped by audio set for a realistic TOEFL experience.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-card-gap">
            <?php $totalQuestions = $totalQuestions ?? 0; ?>
            <?php $totalMaterials = $totalMaterials ?? 0; ?>
            <?php $totalModules = $totalModules ?? 0; ?>
            <?php if (!empty($materialsByModule)): ?>
                <?php foreach ($materialsByModule as $moduleEntry): ?>
                    <?php $moduleLabel = esc(strtoupper($moduleEntry['module']['title'])); ?>
                    <?php foreach ($moduleEntry['materials'] as $material): ?>
                        <?php $questionCount = (int) ($material['question_count'] ?? 0); ?>
                        <?php $groupType = $material['group_type'] ?? 'standalone'; ?>
                        <div class="active-card bg-surface-container-lowest rounded-xl p-container-padding flex flex-col border border-outline-variant/10">
                            <div class="flex justify-between items-start mb-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary">
                                        <span class="material-symbols-outlined"><?= $groupType === 'reading' ? 'article' : ($groupType === 'listening' ? 'headphones' : 'menu_book') ?></span>
                                    </div>
                                    <span class="px-3 py-1 bg-secondary-container/50 text-on-secondary-container font-label-sm text-label-sm rounded-full uppercase"><?= $moduleLabel ?></span>
                                </div>
                                <div class="text-right">
                                    <span class="block font-headline-sm text-headline-sm text-primary"><?= esc($groupType) ?></span>
                                    <span class="block font-label-sm text-label-sm text-on-surface-variant"><?= ucfirst(str_replace('_', ' ', $groupType)) ?></span>
                                </div>
                            </div>
                            <div class="mb-6">
                                <h2 class="font-headline-sm text-headline-sm text-primary mb-2"><?= esc($material['title']) ?></h2>
                                <p class="font-body-sm text-body-sm text-on-surface-variant min-h-[40px]"><?= esc($material['description'] ?: 'Practice questions for this group.') ?></p>
                            </div>
                            <div class="flex flex-wrap gap-4 mb-8">
                                <div class="flex items-center gap-1.5 text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[18px]">help</span>
                                    <span class="font-label-sm text-label-sm"><?= number_format($questionCount) ?> questions</span>
                                </div>
                                <div class="flex items-center gap-1.5 text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[18px]">schedule</span>
                                    <span class="font-label-sm text-label-sm">15 min</span>
                                </div>
                                <div class="flex items-center gap-1.5 text-on-surface-variant">
                                    <span class="material-symbols-outlined text-[18px]"><?= $groupType === 'reading' ? 'article' : ($groupType === 'listening' ? 'headphones' : 'help') ?></span>
                                    <span class="font-label-sm text-label-sm"><?= ucfirst($groupType) ?></span>
                                </div>
                            </div>
                            <!-- Best Score & Progress Bar -->
                            <div class="flex items-center justify-between mt-auto pt-4 border-t border-outline-variant/10 mb-6">
                                <div class="flex items-center gap-2 bg-secondary-container/30 px-3 py-1.5 rounded-full border border-secondary-container/50">
                                    <span class="material-symbols-outlined text-[16px] text-primary-container" style="font-variation-settings: 'FILL' 1;">emoji_events</span>
                                    <span class="font-label-sm text-label-sm text-primary-container">Best: <?= isset($material['best_score']) ? number_format($material['best_score']) : 0 ?>%</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="font-label-sm text-label-sm text-on-surface-variant">Progress:</span>
                                    <span class="font-headline-sm text-headline-sm text-primary-container font-bold"><?= isset($material['progress']) ? (int) $material['progress'] : 0 ?>%</span>
                                </div>
                            </div>

                            <a href="<?= base_url('/student/quiz-by-material/' . $material['id']) ?>" class="w-full bg-primary-container text-on-primary-container font-headline-sm text-headline-sm py-4 rounded-full flex items-center justify-center gap-2 group hover:shadow-lg transition-all">
                                <?= !empty($material['has_attempts']) ? 'Practice Again' : 'Start Practice' ?>
                                <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">chevron_right</span>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="bg-surface-container-lowest rounded-xl p-container-padding flex flex-col justify-center items-center border border-outline-variant/10 text-center">
                    <p class="font-headline-sm text-headline-sm text-primary mb-4">No question groups found.</p>
                    <p class="font-body-md text-body-md text-on-surface-variant">Please add question groups to the database so this page can render quizzes by material.</p>
                </div>
            <?php endif; ?>
        </div>

        <footer class="max-w-[1200px] mx-auto px-container-padding py-12 border-t border-outline-variant/30 mt-12 mb-8 text-center">
            <div class="flex justify-center items-center gap-12 flex-col md:flex-row md:gap-12">
                <div class="text-center">
                    <p class="font-headline-md text-headline-md text-primary"><?= esc($totalQuestions) ?></p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Total Questions Available</p>
                </div>
                <div class="h-10 w-[1px] bg-outline-variant"></div>
                <div class="text-center">
                    <p class="font-headline-md text-headline-md text-primary"><?= esc($totalModules) ?></p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Question Groups</p>
                </div>
            </div>
        </footer>
    </div>
</div>

<script>
    document.querySelectorAll('.active-card').forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.style.transform = 'translateY(-4px)';
        });
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'translateY(0)';
        });
    });
</script>

<?= $this->endSection() ?>