<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">

    <div
        style="
            margin-bottom:28px;
        "
    >

        <h1
            style="
                font-size:32px;
                font-weight:700;
                margin-bottom:6px;
            "
        >
            Dashboard
        </h1>

        <p
            style="
                color:#6b7280;
            "
        >
            Monitor platform activity and learning statistics
        </p>

    </div>

    <section class="stats-grid">

        <div
            class="stat-card"
            style="
                text-align:center;
            "
        >

            <h3>
                <?= number_format($totalUsers) ?>
            </h3>

            <span>
                Total Users
            </span>

        </div>

        <div
            class="stat-card"
            style="
                text-align:center;
            "
        >

            <h3>
                <?= number_format($totalModules) ?>
            </h3>

            <span>
                Learning Modules
            </span>

        </div>

        <div
            class="stat-card"
            style="
                text-align:center;
            "
        >

            <h3>
                <?= number_format($totalQuestions) ?>
            </h3>

            <span>
                Question Bank
            </span>

        </div>

        <div
            class="stat-card"
            style="
                text-align:center;
            "
        >

            <h3>
                <?= number_format($avgScore) ?>
            </h3>

            <span>
                Average Score
            </span>

        </div>

    </section>

    <section
        style="
            display:grid;
            grid-template-columns:2fr 1fr;
            gap:24px;
            margin-top:24px;
        "
    >

        <div class="analytics-card">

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
                    "
                >
                    User Growth
                </h3>

            </div>

            <div
                style="
                    height:320px;
                "
            >

                <canvas
                    id="userGrowthChart"
                ></canvas>

            </div>

        </div>

        <div class="analytics-card">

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
                    "
                >
                    Average Section Scores
                </h3>

            </div>

            <div
                style="
                    height:320px;
                "
            >

                <canvas
                    id="scoreChart"
                ></canvas>

            </div>

        </div>

    </section>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const userGrowthLabels = [
<?php foreach($userGrowth as $item): ?>
'<?= $item['month'] ?>',
<?php endforeach; ?>
];

const userGrowthValues = [
<?php foreach($userGrowth as $item): ?>
<?= $item['total'] ?>,
<?php endforeach; ?>
];

new Chart(
    document.getElementById(
        'userGrowthChart'
    ),
    {
        type:'line',

        data:{

            labels:
                userGrowthLabels,

            datasets:[{

                label:'Users',

                data:
                    userGrowthValues,

                borderColor:
                    '#5f7f63',

                backgroundColor:
                    'rgba(95,127,99,.15)',

                fill:true,

                tension:.4

            }]

        },

        options:{

            responsive:true,

            maintainAspectRatio:false,

            plugins:{
                legend:{
                    display:false
                }
            }

        }

    }
);

new Chart(
    document.getElementById(
        'scoreChart'
    ),
    {
        type:'bar',

        data:{

            labels:[
                'Listening',
                'Structure',
                'Reading'
            ],

            datasets:[{

                data:[
                    <?= $avgListening ?>,
                    <?= $avgStructure ?>,
                    <?= $avgReading ?>
                ],

                backgroundColor:[
                    '#3b82f6',
                    '#8b5cf6',
                    '#10b981'
                ],

                borderRadius:10

            }]

        },

        options:{

            responsive:true,

            maintainAspectRatio:false,

            plugins:{
                legend:{
                    display:false
                }
            },

            scales:{
                y:{
                    beginAtZero:true,
                    suggestedMax:10,
                    ticks:{
                        stepSize:1
                    }
                }
            }

        }

    }
);

</script>

<?= $this->endSection() ?>