<?= $this->extend('layouts/student') ?>

<?= $this->section('head') ?>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<script id="tailwind-config">
    tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                colors: {
                    primary: '#012d1d',
                    'surface-container-lowest': '#ffffff',
                    'inverse-on-surface': '#f0f1f2',
                    'surface-bright': '#f8f9fa',
                    'on-primary-fixed': '#002114',
                    'surface-container': '#edeeef',
                    'surface-container-high': '#e7e8e9',
                    tertiary: '#002d1c',
                    'secondary-fixed-dim': '#b3cdb7',
                    'primary-container': '#1b4332',
                    'on-surface-variant': '#414844',
                    'on-background': '#191c1d',
                    'error-container': '#ffdad6',
                    outline: '#717973',
                    'on-tertiary-fixed': '#002113',
                    'on-secondary': '#ffffff',
                    'on-secondary-container': '#506856',
                    'tertiary-fixed': '#a0f4c8',
                    'surface-tint': '#3f6653',
                    'secondary-container': '#cce6d0',
                    'primary-fixed': '#c1ecd4',
                    'on-primary': '#ffffff',
                    'on-primary-container': '#86af99',
                    'on-error': '#ffffff',
                    'on-surface': '#191c1d',
                    'surface-dim': '#d9dadb',
                    'surface-container-low': '#f3f4f5',
                    secondary: '#4c6452',
                    'outline-variant': '#c1c8c2',
                    'on-error-container': '#93000a',
                    'inverse-primary': '#a5d0b9',
                    'on-tertiary-fixed-variant': '#005236',
                    'primary-fixed-dim': '#a5d0b9',
                    'surface-variant': '#e1e3e4',
                    'secondary-fixed': '#cee9d3',
                    background: '#f8f9fa',
                    'surface-container-highest': '#e1e3e4',
                    'on-tertiary-container': '#64b68e',
                    'tertiary-fixed-dim': '#85d7ad',
                    surface: '#f8f9fa',
                    'on-secondary-fixed': '#092012',
                    'on-tertiary': '#ffffff',
                    'on-primary-fixed-variant': '#274e3d',
                    'inverse-surface': '#2e3132',
                    'tertiary-container': '#00452d',
                    error: '#ba1a1a',
                    'on-secondary-fixed-variant': '#354c3b',
                },
                borderRadius: {
                    DEFAULT: '0.25rem',
                    lg: '0.5rem',
                    xl: '0.75rem',
                    full: '9999px',
                },
                spacing: {
                    'card-gap': '20px',
                    gutter: '16px',
                    'section-margin': '40px',
                    base: '8px',
                    'container-padding': '24px',
                },
                fontFamily: {
                    'headline-md': ['Hanken Grotesk'],
                    'headline-lg': ['Hanken Grotesk'],
                    'headline-lg-mobile': ['Hanken Grotesk'],
                    'label-md': ['JetBrains Mono'],
                    'body-lg': ['Hanken Grotesk'],
                    'body-sm': ['Hanken Grotesk'],
                    'body-md': ['Hanken Grotesk'],
                    'headline-sm': ['Hanken Grotesk'],
                    'label-sm': ['JetBrains Mono'],
                },
                fontSize: {
                    'headline-md': ['24px', { lineHeight: '32px', fontWeight: '600' }],
                    'headline-lg': ['32px', { lineHeight: '40px', letterSpacing: '-0.02em', fontWeight: '700' }],
                    'headline-lg-mobile': ['24px', { lineHeight: '32px', letterSpacing: '-0.01em', fontWeight: '700' }],
                    'label-md': ['14px', { lineHeight: '20px', letterSpacing: '0.05em', fontWeight: '500' }],
                    'body-lg': ['18px', { lineHeight: '28px', fontWeight: '400' }],
                    'body-sm': ['14px', { lineHeight: '20px', fontWeight: '400' }],
                    'body-md': ['16px', { lineHeight: '24px', fontWeight: '400' }],
                    'headline-sm': ['20px', { lineHeight: '28px', fontWeight: '600' }],
                    'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.05em', fontWeight: '500' }],
                },
            },
        },
    };
</script>
<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Hanken Grotesk', sans-serif;
        color: #191c1d;
    }

    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        vertical-align: middle;
    }

    .card-shadow {
        box-shadow: 0px 4px 20px rgba(27, 67, 50, 0.06);
    }

    .card-shadow-hover:hover {
        box-shadow: 0px 8px 30px rgba(27, 67, 50, 0.12);
    }

    .transition-all {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .module-content-wrapper {
        display: grid;
        grid-template-rows: 0fr;
        transition: grid-template-rows 0.3s ease-out;
    }

    .module-card.active .module-content-wrapper {
        grid-template-rows: 1fr;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main class="flex gap-6 max-w-[1400px] mx-auto px-gutter py-12 pb-24 min-h-screen bg-surface text-on-surface">
    <div class="flex-1">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-6">
            <div class="space-y-2">
                <div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm">
                    <span class="material-symbols-outlined text-[18px]">school</span>
                    Learning
                </div>
                <h1 class="font-headline-lg text-headline-lg text-primary">Learning Modules</h1>
                <p class="font-body-md text-body-md text-on-surface-variant"><?= esc(count($modules)) ?> modules covering every TOEFL section — all accessible immediately.</p>
            </div>
        </div>

        <div class="bg-surface-container-high h-4 w-full rounded-full mb-12 flex items-center relative overflow-hidden">
            <div class="bg-primary-container h-full rounded-full transition-all duration-1000" style="width: <?= esc($overallProgress) ?>%"></div>
            <span class="absolute right-4 font-label-md text-label-md text-primary font-bold"><?= esc($overallProgress) ?>%</span>
        </div>

        <div class="space-y-card-gap">
        <?php if (!empty($modules)): ?>
            <?php foreach ($modules as $index => $module): ?>
                <?php
                    $moduleMaterials = $materialsByModule[$module['id']] ?? [];
                    $progress = (int) $module['completion_percentage'];
                    $materialCount = (int) $module['material_count'];
                    $completedCount = (int) $module['completed_materials'];
                    $label = !empty($module['icon']) ? esc($module['icon']) : 'Module';
                ?>
                <div class="module-card bg-surface-container-lowest rounded-xl card-shadow card-shadow-hover border border-outline-variant/20 overflow-hidden transition-all <?= $index === 0 ? 'active' : '' ?>">
                    <div class="module-header p-6 flex items-center justify-between cursor-pointer hover:bg-surface-container-low/30 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full <?= $progress >= 100 ? 'bg-primary-container' : 'border-2 border-secondary-container bg-surface-container-lowest' ?> flex items-center justify-center">
                                <?php if ($progress >= 100): ?>
                                    <span class="material-symbols-outlined text-white" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                <?php else: ?>
                                    <span class="font-headline-sm text-headline-sm text-on-secondary-container"><?= $index + 1 ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="space-y-1">
                                <div class="flex items-center gap-3">
                                    <h3 class="font-headline-sm text-headline-sm text-primary"><?= esc($module['title']) ?></h3>
                                    <span class="bg-secondary-container text-on-secondary-container px-2 py-0.5 rounded font-label-sm uppercase"><?= $label ?></span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="w-32 bg-surface-container h-2 rounded-full">
                                        <div class="bg-primary-container h-full rounded-full" style="width: <?= $progress ?>%"></div>
                                    </div>
                                    <span class="font-label-sm text-label-sm text-on-surface-variant"><?= esc($completedCount) ?>/<?= esc($materialCount) ?> · <?= esc($module['estimated_text']) ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-6">
                            <span class="font-headline-sm text-headline-sm <?= $progress >= 100 ? 'text-primary-container' : 'text-secondary' ?>"><?= esc($progress) ?>%</span>
                            <span class="icon-toggle material-symbols-outlined text-on-surface-variant transition-transform duration-300"><?= $index === 0 ? 'expand_less' : 'expand_more' ?></span>
                        </div>
                    </div>
                    <div class="module-content-wrapper">
                        <div class="overflow-hidden">
                            <div class="p-6 space-y-8">
                                <p class="font-body-md text-body-md text-on-surface-variant max-w-3xl"><?= esc($module['description'] ?? 'Explore step-by-step TOEFL lessons and practice content for this module.') ?></p>
                                <div class="space-y-4">
                                    <h4 class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Submaterials (<?= esc(count($moduleMaterials)) ?>)</h4>
                                    <div class="space-y-3">
                                        <?php if (!empty($moduleMaterials)): ?>
                                            <?php foreach ($moduleMaterials as $material): ?>
                                                <?php $materialCompleted = (int) $material['material_completed'] === 1; ?>
                                                <a href="<?= base_url('student/material/' . $material['id']) ?>" class="flex items-center justify-between p-3 rounded-lg hover:bg-surface-container-low/70 transition-colors cursor-pointer group <?= $materialCompleted ? 'bg-surface-container-low border border-outline-variant/30 shadow-sm' : '' ?>">
                                                    <div class="flex items-center gap-4">
                                                        <?php if ($materialCompleted): ?>
                                                            <span class="material-symbols-outlined text-primary-container" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                                            <span class="font-body-md text-body-md text-on-surface-variant line-through opacity-60"><?= esc($material['title']) ?></span>
                                                        <?php else: ?>
                                                            <span class="material-symbols-outlined text-primary-container" style="font-variation-settings: 'FILL' 0;">radio_button_unchecked</span>
                                                            <span class="font-body-md text-body-md text-on-surface-variant"><?= esc($material['title']) ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="flex items-center gap-2">
                                                        <span class="material-symbols-outlined text-on-surface-variant/40 bg-surface-container-high p-1.5 rounded-md text-[20px]">videocam</span>
                                                        <span class="material-symbols-outlined text-on-surface-variant/40 bg-surface-container-high p-1.5 rounded-md text-[20px]">menu_book</span>
                                                        <span class="material-symbols-outlined text-on-surface-variant/40 bg-surface-container-high p-1.5 rounded-md text-[20px]">help</span>
                                                    </div>
                                                </a>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <div class="p-4 rounded-xl bg-surface-container text-on-surface-variant">No submaterials available for this module yet.</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="px-6 py-4 bg-surface-container-low/50 flex items-center justify-between border-t border-outline-variant/30">
                                <div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm">
                                    <span class="material-symbols-outlined text-[20px]">schedule</span>
                                    <?= esc($module['estimated_text']) ?> estimated
                                </div>
                                <?php
                                    $firstMaterial = $moduleMaterials[0] ?? null;
                                    $anyStarted = false;
                                    $allCompleted = true;
                                    foreach ($moduleMaterials as $m) {
                                        $pct = (int) ($m['completion_percentage'] ?? 0);
                                        if ($pct > 0) $anyStarted = true;
                                        if ($pct < 100) $allCompleted = false;
                                    }
                                    if ($allCompleted && $materialCount > 0) {
                                        $btnLabel = 'Review';
                                        $btnIcon = 'task_alt';
                                    } elseif ($anyStarted) {
                                        $btnLabel = 'Continue';
                                        $btnIcon = 'play_arrow';
                                    } else {
                                        $btnLabel = 'Start';
                                        $btnIcon = 'play_arrow';
                                    }
                                ?>
                                <?php if ($firstMaterial): ?>
                                    <a href="<?= base_url('student/material/' . $firstMaterial['id']) ?>" class="inline-flex items-center bg-primary-container text-white px-6 py-2.5 rounded-lg gap-2 hover:bg-primary transition-all active:scale-95 card-shadow font-semibold">
                                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;"><?= $btnIcon ?></span>
                                        <?= $btnLabel ?>
                                    </a>
                                <?php else: ?>
                                    <button class="bg-primary-container text-white px-6 py-2.5 rounded-lg flex items-center gap-2 hover:bg-primary transition-all active:scale-95 card-shadow font-semibold" disabled>
                                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">lock</span>
                                        Locked
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="bg-surface-container-lowest rounded-xl card-shadow p-8 text-center">
                <p class="font-body-lg text-body-lg text-on-surface-variant">No learning modules are available right now. Please check back later.</p>
            </div>
        <?php endif; ?>
        </div>
    </div>

    <!-- Sidebar -->
    <aside class="w-80 flex-shrink-0">
        <div class="bg-surface-container-lowest rounded-xl card-shadow border border-outline-variant/20 overflow-hidden sticky top-12">
            <!-- Progress Overview -->
            <div class="p-6 bg-gradient-to-br from-primary-container/10 to-secondary-container/10 border-b border-outline-variant/30">
                <div class="flex items-center gap-3 mb-4">
                    <span class="material-symbols-outlined text-primary-container" style="font-variation-settings: 'FILL' 1;">trending_up</span>
                    <h3 class="font-headline-sm text-headline-sm text-primary">Progress</h3>
                </div>
                <div class="space-y-3">
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <p class="font-label-md text-label-md text-on-surface-variant">Overall Progress</p>
                            <p class="font-headline-sm text-headline-sm text-primary font-bold"><?= esc($overallProgress) ?>%</p>
                        </div>
                        <div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
                            <div class="bg-primary-container h-full rounded-full" style="width: <?= esc($overallProgress) ?>%"></div>
                        </div>
                    </div>
                    <div class="pt-2 space-y-1">
                        <p class="font-body-md text-body-md text-on-surface-variant">
                            <span class="font-bold text-primary"><?= esc($completedModuleCount) ?></span> / <span><?= esc(count($modules)) ?></span> modules completed
                        </p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant/70">Keep up the excellent work!</p>
                    </div>
                </div>
            </div>

            <!-- Modules List -->
            <div class="p-6 flex items-center justify-between border-b border-outline-variant/20">
                <h2 class="text-lg font-bold text-gray-900">Modules</h2>
                <span class="text-sm font-medium text-gray-400"><?= esc(count($modules)) ?> total</span>
            </div>
            <div class="p-2 max-h-[calc(100vh-320px)] overflow-y-auto">
                <?php foreach ($modules as $index => $module): ?>
                    <?php $progress = (int) $module['completion_percentage']; ?>
                    <a href="#module-<?= esc($module['id']) ?>" class="block hover:bg-gray-50 rounded-2xl p-4 mb-2 cursor-pointer transition-colors">
                        <div class="flex gap-4">
                            <div class="w-8 h-8 rounded-full <?= $progress >= 100 ? 'bg-primary-container text-white' : 'bg-gray-100 text-gray-400' ?> flex items-center justify-center font-bold text-sm shrink-0">
                                <?php if ($progress >= 100): ?>
                                    <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">check</span>
                                <?php else: ?>
                                    <?= $index + 1 ?>
                                <?php endif; ?>
                            </div>
                            <div class="flex-1">
                                <h3 class="<?= $progress >= 100 ? 'text-primary-container' : 'text-gray-700' ?> font-bold text-sm leading-tight mb-3"><?= esc($module['title']) ?></h3>
                                <div class="h-1 bg-gray-200 rounded-full w-full mb-3 relative overflow-hidden">
                                    <div class="absolute inset-y-0 left-0 bg-primary-container rounded-full" style="width: <?= esc($progress) ?>%"></div>
                                </div>
                                <div class="flex items-center gap-2 text-gray-400">
                                    <span class="text-[10px] font-bold text-gray-400"><?= esc($progress) ?>%</span>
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
    document.querySelectorAll('.module-header').forEach(header => {
        header.addEventListener('click', () => {
            const currentCard = header.closest('.module-card');
            const iconToggle = header.querySelector('.icon-toggle');
            const isActive = currentCard.classList.contains('active');

            if (isActive) {
                currentCard.classList.remove('active');
                iconToggle.textContent = 'expand_more';
            } else {
                currentCard.classList.add('active');
                iconToggle.textContent = 'expand_less';
            }
        });
    });

    document.querySelectorAll('.module-header').forEach(header => {
        header.addEventListener('mousedown', () => {
            const card = header.closest('.module-card');
            card.style.transform = 'scale(0.995)';
        });

        header.addEventListener('mouseup', () => {
            const card = header.closest('.module-card');
            card.style.transform = '';
        });
    });
</script>
<?= $this->endSection() ?>
