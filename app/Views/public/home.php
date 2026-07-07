<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- HERO -->

<section id="home" class="hero-section">

    <div class="container">

        <div class="hero-grid">

            <div class="hero-content">

                <span class="hero-badge">
                    Smart TOEFL Preparation Platform
                </span>

                <h1>
                    Master Your TOEFL Journey
                    with Structured Learning
                    and Real Simulations
                </h1>

                <p>
                    Learn through guided modules, practice with
                    targeted exercises, complete realistic TOEFL
                    simulations, and track your progress toward
                    your dream score.
                </p>

                <div class="hero-actions">

                    <a
                        href="<?= base_url('/register') ?>"
                        class="btn-primary"
                    >
                        Start Learning
                    </a>

                    <a
                        href="#features"
                        class="btn-outline"
                    >
                        View Features
                    </a>

                </div>

            </div>

            <div class="hero-preview">

                <div class="preview-card">

                    <div class="preview-header">

                        <span>
                            TOEFL Prediction Score
                        </span>

                        <strong>
                            527
                        </strong>

                    </div>

                    <div class="preview-progress">

                        <span>
                            Learning Progress
                        </span>

                        <div class="progress-bar">

                            <div
                                class="progress-fill"
                                style="width:68%;"
                            ></div>

                        </div>

                    </div>

                    <div class="preview-stats">

                        <div>

                            <small>XP</small>

                            <strong>1280</strong>

                        </div>

                        <div>

                            <small>Level</small>

                            <strong>7</strong>

                        </div>

                        <div>

                            <small>Streak</small>

                            <strong>12</strong>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- STATS -->

<section class="stats-section">

    <div class="container">

        <div class="landing-stats">

            <div class="landing-stat">

                <h3>50+</h3>

                <span>
                    Learning Materials
                </span>

            </div>

            <div class="landing-stat">

                <h3>1000+</h3>

                <span>
                    Practice Questions
                </span>

            </div>

            <div class="landing-stat">

                <h3>100+</h3>

                <span>
                    TOEFL Simulations
                </span>

            </div>

            <div class="landing-stat">

                <h3>24/7</h3>

                <span>
                    Learning Access
                </span>

            </div>

        </div>

    </div>

</section>

<!-- FEATURES -->

<section id="features" class="features-section">

    <div class="container">

        <div class="section-header">

            <span>
                FEATURES
            </span>

            <h2>
                Everything You Need to Prepare for TOEFL
            </h2>

        </div>

        <div class="features-grid">

            <div class="feature-card">

                <h3>
                    Learning Modules
                </h3>

                <p>
                    Structured lessons with videos,
                    explanations, and guided learning paths.
                </p>

            </div>

            <div class="feature-card">

                <h3>
                    Practice Quiz
                </h3>

                <p>
                    Reinforce understanding through
                    topic-based exercises and quizzes.
                </p>

            </div>

            <div class="feature-card">

                <h3>
                    TOEFL Simulation
                </h3>

                <p>
                    Experience realistic TOEFL exams
                    with scoring and performance reports.
                </p>

            </div>

            <div class="feature-card">

                <h3>
                    Progress Analytics
                </h3>

                <p>
                    Monitor growth, identify weaknesses,
                    and track score improvement.
                </p>

            </div>

        </div>

    </div>

</section>

<!-- JOURNEY -->

<section id="journey" class="journey-section">

    <div class="container">

        <div class="section-header">

            <span>
                LEARNING PATH
            </span>

            <h2>
                Your TOEFL Learning Journey
            </h2>

        </div>

        <div class="journey-grid">

            <div class="journey-step">

                <h3>Learn</h3>

                <p>
                    Study structured learning materials.
                </p>

            </div>

            <div class="journey-step">

                <h3>Practice</h3>

                <p>
                    Complete quizzes and exercises.
                </p>

            </div>

            <div class="journey-step">

                <h3>Simulate</h3>

                <p>
                    Take realistic TOEFL simulations.
                </p>

            </div>

            <div class="journey-step">

                <h3>Achieve</h3>

                <p>
                    Reach your target score confidently.
                </p>

            </div>

        </div>

    </div>

</section>

<!-- FAQ -->

<section id="faq" class="faq-section">

    <div class="container">

        <div class="section-header">

            <span>
                FAQ
            </span>

            <h2>
                Frequently Asked Questions
            </h2>

        </div>

        <div class="faq-list">

            <div class="faq-item">

                <h3>
                    What is TOEFLearn?
                </h3>

                <p>
                    TOEFLearn is an integrated TOEFL preparation platform
                    that combines learning materials, practice questions,
                    simulations, and progress tracking.
                </p>

            </div>

            <div class="faq-item">

                <h3>
                    Can I track my progress?
                </h3>

                <p>
                    Yes. TOEFLearn provides learning analytics,
                    achievements, streaks, and score predictions.
                </p>

            </div>

        </div>

    </div>

</section>

<!-- CTA -->

<section class="cta-section">

    <div class="container">

        <div class="cta-card">

            <h2>
                Ready to Improve Your TOEFL Score?
            </h2>

            <p>
                Start learning today and build your path
                toward your target TOEFL score.
            </p>

            <a
                href="<?= base_url('/register') ?>"
                class="btn-primary"
            >
                Create Account
            </a>

        </div>

    </div>

</section>

<!-- FOOTER -->

<footer id="about" class="site-footer">

    <div class="container">

        <h3>
            TOEFLearn
        </h3>

        <p>
            Learn • Practice • Achieve
        </p>

        <small>
            © 2026 TOEFLearn. All rights reserved.
        </small>

    </div>

</footer>

<?= $this->endSection() ?>