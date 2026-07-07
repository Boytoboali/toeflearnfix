php
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php

$totalDistribution =
    $below450 +
    $score450_499 +
    $score500_549 +
    $score550_599 +
    $score600plus;

?>

<div class="dashboard-container">

    <div class="page-header">

        <div>

            <h2>
                Simulation Management
            </h2>

            <p>
                Monitor TOEFL simulation performance and analytics
            </p>

        </div>

    </div>

    <div class="stats-grid">

        <div
            class="stat-card"
            style="
                text-align:center;
                padding:24px;
            "
        >

            <h3
                style="
                    font-size:42px;
                    font-weight:700;
                    margin:0 0 8px;
                    color:#111827;
                    line-height:1;
                "
            >
                <?= $totalSimulations ?>
            </h3>

            <p
                style="
                    margin:0;
                    color:#6b7280;
                    font-size:14px;
                "
            >
                Total Simulations
            </p>

        </div>

        <div
            class="stat-card"
            style="
                text-align:center;
                padding:24px;
            "
        >

            <h3
                style="
                    font-size:42px;
                    font-weight:700;
                    margin:0 0 8px;
                    color:#111827;
                    line-height:1;
                "
            >
                <?= $participants ?>
            </h3>

            <p
                style="
                    margin:0;
                    color:#6b7280;
                    font-size:14px;
                "
            >
                Participants
            </p>

        </div>

        <div
            class="stat-card"
            style="
                text-align:center;
                padding:24px;
            "
        >

            <h3
                style="
                    font-size:42px;
                    font-weight:700;
                    margin:0 0 8px;
                    color:#111827;
                    line-height:1;
                "
            >
                <?= $avgScore ?>
            </h3>

            <p
                style="
                    margin:0;
                    color:#6b7280;
                    font-size:14px;
                "
            >
                Average Score
            </p>

        </div>

        <div
            class="stat-card"
            style="
                text-align:center;
                padding:24px;
            "
        >

            <h3
                style="
                    font-size:42px;
                    font-weight:700;
                    margin:0 0 8px;
                    color:#111827;
                    line-height:1;
                "
            >
                <?= $completionRate ?>%
            </h3>

            <p
                style="
                    margin:0;
                    color:#6b7280;
                    font-size:14px;
                "
            >
                Completion Rate
            </p>

        </div>

    </div>

<div
    style="
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:24px;
        margin-top:24px;
    "
>

    <div class="table-card">

        <div
            style="
                text-align:center;
                padding-bottom:16px;
                margin-bottom:20px;
                border-bottom:1px solid #e5e7eb;
            "
        >
            <h3
                style="
                    margin:0;
                    font-weight:700;
                "
            >
                Score Distribution
            </h3>
        </div>

        <?php if ($totalDistribution > 0): ?>

            <div
                style="
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    min-height:320px;
                "
            >

                <div
                    style="
                        width:300px;
                    "
                >

                    <canvas
                        id="scoreDistributionChart"
                    ></canvas>

                </div>

            </div>

        <?php else: ?>

            <div
                style="
                    height:300px;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                "
            >

                <div
                    style="
                        text-align:center;
                    "
                >

                    <h3
                        data-lucide="pie-chart"
                        style="
                            width:48px;
                            height:48px;
                            color:#9ca3af;
                            margin-bottom:16px;
                        "
                    >
                        No Simulation Data
                    </h3>

                    <p
                        style="
                            color:#6b7280;
                            max-width:320px;
                            margin:auto;
                            line-height:1.6;
                        "
                    >
                        Complete a simulation to view score distribution and performance trends.
                    </p>

                </div>

            </div>

        <?php endif; ?>

    </div>

    <div class="table-card">

        <div
            style="
                text-align:center;
                padding-bottom:16px;
                margin-bottom:20px;
                border-bottom:1px solid #e5e7eb;
            "
        >
            <h3
                style="
                    margin:0;
                    font-weight:700;
                "
            >
                Section Performance
            </h3>
        </div>

        <div
            style="
                margin-bottom:24px;
            "
        >

            <div
                style="
                    display:flex;
                    justify-content:space-between;
                    margin-bottom:8px;
                    font-weight:600;
                "
            >

                <span>
                    Listening
                </span>

                <span>
                    <?= $avgListening ?> / 68
                </span>

            </div>

            <div
                style="
                    height:12px;
                    background:#e5e7eb;
                    border-radius:999px;
                    overflow:hidden;
                "
            >

                <div
                    style="
                        width:<?= ($avgListening / 68) * 100 ?>%;
                        height:100%;
                        background:#3b82f6;
                    "
                ></div>

            </div>

        </div>

        <div
            style="
                margin-bottom:24px;
            "
        >

            <div
                style="
                    display:flex;
                    justify-content:space-between;
                    margin-bottom:8px;
                    font-weight:600;
                "
            >

                <span>
                    Structure & Written Expression
                </span>

                <span>
                    <?= $avgStructure ?> / 68
                </span>

            </div>

            <div
                style="
                    height:12px;
                    background:#e5e7eb;
                    border-radius:999px;
                    overflow:hidden;
                "
            >

                <div
                    style="
                        width:<?= ($avgStructure / 68) * 100 ?>%;
                        height:100%;
                        background:#8b5cf6;
                    "
                ></div>

            </div>

        </div>

        <div>

            <div
                style="
                    display:flex;
                    justify-content:space-between;
                    margin-bottom:8px;
                    font-weight:600;
                "
            >

                <span>
                    Reading
                </span>

                <span>
                    <?= $avgReading ?> / 67
                </span>

            </div>

            <div
                style="
                    height:12px;
                    background:#e5e7eb;
                    border-radius:999px;
                    overflow:hidden;
                "
            >

                <div
                    style="
                        width:<?= ($avgReading / 67) * 100 ?>%;
                        height:100%;
                        background:#10b981;
                    "
                ></div>

            </div>

        </div>

    </div>

</div>

<div
    style="
        margin-top:24px;
    "
>

    <div class="table-card">

        <div
            style="
                text-align:center;
                padding-bottom:16px;
                margin-bottom:20px;
                border-bottom:1px solid #e5e7eb;
            "
        >
            <h3
                style="
                    margin:0;
                    font-weight:700;
                "
            >
                Recent Simulations
            </h3>
        </div>

        <div
            style="
                display:grid;
                grid-template-columns:repeat(3,1fr);
                gap:20px;
            "
        >

            <div
                style="
                    text-align:center;
                    padding:20px;
                    border:1px solid #e5e7eb;
                    border-radius:12px;
                    background:#fafafa;
                "
            >

                <div
                    style="
                        font-size:13px;
                        letter-spacing:1px;
                        color:#6b7280;
                        margin-bottom:10px;
                        font-weight:600;
                    "
                >
                    TODAY
                </div>

                <div
                    style="
                        font-size:42px;
                        font-weight:700;
                        color:#111827;
                    "
                >
                    <?= $todayCount ?>
                </div>

            </div>

            <div
                style="
                    text-align:center;
                    padding:20px;
                    border:1px solid #e5e7eb;
                    border-radius:12px;
                    background:#fafafa;
                "
            >

                <div
                    style="
                        font-size:13px;
                        letter-spacing:1px;
                        color:#6b7280;
                        margin-bottom:10px;
                        font-weight:600;
                    "
                >
                    THIS WEEK
                </div>

                <div
                    style="
                        font-size:42px;
                        font-weight:700;
                        color:#111827;
                    "
                >
                    <?= $weekCount ?>
                </div>

            </div>

            <div
                style="
                    text-align:center;
                    padding:20px;
                    border:1px solid #e5e7eb;
                    border-radius:12px;
                    background:#fafafa;
                "
            >

                <div
                    style="
                        font-size:13px;
                        letter-spacing:1px;
                        color:#6b7280;
                        margin-bottom:10px;
                        font-weight:600;
                    "
                >
                    THIS MONTH
                </div>

                <div
                    style="
                        font-size:42px;
                        font-weight:700;
                        color:#111827;
                    "
                >
                    <?= $monthCount ?>
                </div>

            </div>

        </div>

    </div>

</div>

<?php if ($totalDistribution > 0): ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="https://unpkg.com/lucide@latest"></script>

<script>
lucide.createIcons();
</script>

<script>

new Chart(
    document.getElementById(
        'scoreDistributionChart'
    ),
    {
        type: 'pie',

        data: {

            labels: [
                '<450',
                '450-499',
                '500-549',
                '550-599',
                '600+'
            ],

            datasets: [
                {
                    data: [
                        <?= $below450 ?>,
                        <?= $score450_499 ?>,
                        <?= $score500_549 ?>,
                        <?= $score550_599 ?>,
                        <?= $score600plus ?>
                    ],

                    backgroundColor: [
                        '#ef4444',
                        '#f97316',
                        '#eab308',
                        '#10b981',
                        '#3b82f6'
                    ]
                }
            ]
        },

        options: {

            plugins: {

                legend: {

                    position: 'right'

                }

            }

        }

    }
);

</script>

<?php endif; ?>

<?= $this->endSection() ?>

