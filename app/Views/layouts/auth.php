<!DOCTYPE html>
<html lang="en">

<head>
    <?= view('partials/head') ?>
</head>

<body>

<div class="auth-wrapper">

    <div class="auth-left">

        <div class="brand-section">

            <span class="brand-badge">
                Smart TOEFL Preparation Platform
            </span>

            <h1>
                TOEFLearn
            </h1>

            <p>
                Learn. Practice. Simulate. Achieve.
                Prepare for TOEFL with structured learning modules,
                realistic simulations, progress analytics,
                and personalized learning recommendations.
            </p>

            <div class="auth-feature-grid">

                <div class="auth-feature-card">

                    <h3>
                        Learning Modules
                    </h3>

                    <p>
                        Structured materials from beginner
                        to advanced TOEFL preparation.
                    </p>

                </div>

                <div class="auth-feature-card">

                    <h3>
                        Practice Quiz
                    </h3>

                    <p>
                        Strengthen understanding through
                        targeted exercises and quizzes.
                    </p>

                </div>

                <div class="auth-feature-card">

                    <h3>
                        TOEFL Simulation
                    </h3>

                    <p>
                        Experience realistic TOEFL tests
                        with detailed performance reports.
                    </p>

                </div>

                <div class="auth-feature-card">

                    <h3>
                        Progress Analytics
                    </h3>

                    <p>
                        Track learning progress and
                        monitor score improvement.
                    </p>

                </div>

            </div>

            `<div class="auth-stats">

                <div class="auth-stat">

                    <strong>
                        20+
                    </strong>

                    <span>
                        Learning Materials
                    </span>

                </div>

                <div class="auth-stat">

                    <strong>
                        100+
                    </strong>

                    <span>
                        Practice Questions
                    </span>

                </div>

                <div class="auth-stat">

                    <strong>
                        100+
                    </strong>

                    <span>
                        TOEFL Simulations
                    </span>

                </div>

            </div>`

        </div>

    </div>

    <div class="auth-right">

        <?= $this->renderSection('content') ?>

    </div>

</div>

</body>

</html>