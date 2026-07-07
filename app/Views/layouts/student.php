<!DOCTYPE html>
<html lang="en">

<head>
    <?= view('partials/head') ?>
    <?= $this->renderSection('head') ?>
</head>

<body>

<?php

$hour = (int) date('H');
$currentPath = trim(service('uri')->getPath(), '/');
$dashboardActive = $currentPath === 'student/dashboard' || $currentPath === '';
$learningModulesActive = $currentPath === 'student/learning-modules';
$vocabularyBuilderActive = $currentPath === 'student/vocabulary-builder';
$grammarPracticeActive = $currentPath === 'student/grammar-practice';
$listeningPracticeActive = $currentPath === 'student/listening-practice';
$speakingPracticeActive = $currentPath === 'student/speaking-practice';
$translationToolsActive = $currentPath === 'student/translation-tools';
$quizByMaterialActive = $currentPath === 'student/quiz-by-material';
$quizByTypeActive = $currentPath === 'student/quiz-by-type';
$learningDropdownOpen = $learningModulesActive || $vocabularyBuilderActive || $grammarPracticeActive || $listeningPracticeActive || $speakingPracticeActive || $translationToolsActive;
$quizDropdownOpen = $quizByMaterialActive || $quizByTypeActive;
$toeflSimulationActive = $currentPath === 'student/toefl-simulation';
$learningHistoryActive = $currentPath === 'student/learning-history';
$achievementsActive = $currentPath === 'student/achievements';
$profileActive = $currentPath === 'student/profile';
$aboutActive = $currentPath === 'student/about';

if ($hour < 12) {
    $greeting = 'Good Morning';
} elseif ($hour < 17) {
    $greeting = 'Good Afternoon';
} else {
    $greeting = 'Good Evening';
}

$fullName = session('full_name') ?? 'Student';
$firstName = explode(' ', trim($fullName))[0];

?>

<div class="app-layout">

    <aside class="app-sidebar">

        <div>

            <div class="sidebar-header">

                <div class="logo-box flex items-center gap-3">
                    <img src="<?= base_url('assets/images/logo.png') ?>" alt="TOEFLearn" class="h-10 w-auto rounded-lg" />
                    <div class="logo-text">
                        <h2>TOEFLearn</h2>
                        <span>Student Area</span>
                    </div>
                </div>

                <button type="button" class="sidebar-toggle" id="studentSidebarToggle">
                    <i data-lucide="panel-left-close"></i>
                </button>

            </div>

            <nav class="sidebar-nav-group">

                <a
                    href="<?= base_url('/student/dashboard') ?>"
                    class="sidebar-main-link<?= $dashboardActive ? ' active' : '' ?>"
                >
                    <i data-lucide="layout-dashboard"></i>
                    <span>Dashboard</span>
                </a>

                <div class="sidebar-dropdown<?= $learningDropdownOpen ? ' open' : '' ?>">

                    <button type="button" class="sidebar-dropdown-btn">

                        <div>

                            <i data-lucide="book-open"></i>

                            <span>
                                Learning
                            </span>

                        </div>

                        <i data-lucide="chevron-down"></i>

                    </button>

                    <div class="sidebar-dropdown-content">

                        <a
                            href="<?= base_url('/student/learning-modules') ?>"
                            class="<?= $learningModulesActive ? 'active' : '' ?>"
                        >
                            Learning Modules
                        </a>

                        <a
                            href="<?= base_url('/student/vocabulary-builder') ?>"
                            class="<?= $vocabularyBuilderActive ? 'active' : '' ?>"
                        >
                            Vocabulary Builder
                        </a>
                        <a
                            href="<?= base_url('/student/grammar-practice') ?>"
                            class="<?= $grammarPracticeActive ? 'active' : '' ?>"
                        >
                            Grammar Practice
                        </a>
                        <a
                            href="<?= base_url('/student/listening-practice') ?>"
                            class="<?= $listeningPracticeActive ? 'active' : '' ?>"
                        >
                            Listening Practice
                        </a>
                        <a
                            href="<?= base_url('/student/speaking-practice') ?>"
                            class="<?= $speakingPracticeActive ? 'active' : '' ?>"
                        >
                            Speaking Practice
                        </a>
                        <a
                            href="<?= base_url('/student/translation-tools') ?>"
                            class="<?= $translationToolsActive ? 'active' : '' ?>"
                        >
                            Translation Tools
                        </a>

                    </div>

                </div>

                <div class="sidebar-dropdown">

                    <button type="button" class="sidebar-dropdown-btn">

                        <div>

                            <i data-lucide="file-question"></i>

                            <span>
                                Quiz
                            </span>

                        </div>

                        <i data-lucide="chevron-down"></i>

                    </button>

                    <div class="sidebar-dropdown-content">

                        <a href="<?= base_url('/student/quiz-by-material') ?>" class="<?= $quizByMaterialActive ? 'active' : '' ?>">Quiz by Material</a>
                        <a href="<?= base_url('/student/quiz-by-type') ?>" class="<?= $quizByTypeActive ? 'active' : '' ?>">Quiz by Type</a>

                    </div>

                </div>

                <div class="sidebar-dropdown">

                    <button type="button" class="sidebar-dropdown-btn">

                        <div>

                            <i data-lucide="rocket"></i>

                            <span>
                                Assessment
                            </span>

                        </div>

                        <i data-lucide="chevron-down"></i>

                    </button>

                    <div class="sidebar-dropdown-content">

                        <a href="<?= base_url('/student/toefl-simulation') ?>" class="<?= $toeflSimulationActive ? 'active' : '' ?>">TOEFL Simulation</a>
                        <a href="<?= base_url('/student/learning-history') ?>" class="<?= $learningHistoryActive ? 'active' : '' ?>">Learning History</a>
                        <a href="<?= base_url('/student/achievements') ?>" class="<?= $achievementsActive ? 'active' : '' ?>">Achievements</a>

                    </div>

                </div>

                <a
                    href="<?= base_url('/student/profile') ?>"
                    class="sidebar-main-link<?= $profileActive ? ' active' : '' ?>"
                >
                    <i data-lucide="user"></i>
                    <span>Profile</span>
                </a>

                <a
                    href="<?= base_url('/student/about') ?>"
                    class="sidebar-main-link<?= $aboutActive ? ' active' : '' ?>"
                >
                    <i data-lucide="info"></i>
                    <span>About Us</span>
                </a>

            </nav>

        </div>

        <div class="sidebar-footer">

            <a
                href="<?= base_url('/logout') ?>"
                class="sidebar-logout"
            >
                <i data-lucide="log-out"></i>

                <span>
                    Logout
                </span>
            </a>

        </div>

    </aside>

    <main class="app-content">

        <section class="page-content">

            <?= $this->renderSection('content') ?>

        </section>

    </main>

</div>

<?= view('partials/scripts') ?>



</body>
</html>