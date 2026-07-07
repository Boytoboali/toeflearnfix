<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">

    <div class="page-header">

        <div>

            <h2>
                Analytics
            </h2>

            <p>
                Monitor learning performance and TOEFL trends
            </p>

        </div>

    </div>

    <div class="stats-grid">

        <div
            class="stat-card"
            style="
                text-align:center;
                padding:18px;
            "
        >

            <i
                style="
                    width:32px;
                    height:32px;
                    color:#5e7d5e;
                    margin-bottom:12px;
                "
            ></i>

            <h3
                style="
                    font-size:40px;
                    font-weight:700;
                    margin-bottom:8px;
                "
            >
                <?= $totalUsers ?>
            </h3>

            <p>
                Total Users
            </p>

        </div>

        <div
            class="stat-card"
            style="
                text-align:center;
                padding:18px;
            "
        >

            <i
                style="
                    width:32px;
                    height:32px;
                    color:#5e7d5e;
                    margin-bottom:12px;
                "
            ></i>

            <h3
                style="
                    font-size:40px;
                    font-weight:700;
                    margin-bottom:8px;
                "
            >
                <?= $totalSimulations ?>
            </h3>

            <p>
                Total Simulations
            </p>

        </div>

        <div
            class="stat-card"
            style="
                text-align:center;
                padding:18px;
            "
        >

            <i
                style="
                    width:32px;
                    height:32px;
                    color:#5e7d5e;
                    margin-bottom:12px;
                "
            ></i>

            <h3
                style="
                    font-size:40px;
                    font-weight:700;
                    margin-bottom:8px;
                "
            >
                <?= $averageScore ?>
            </h3>

            <p>
                Average Score
            </p>

        </div>

        <div
            class="stat-card"
            style="
                text-align:center;
                padding:18px;
            "
        >

            <i
                style="
                    width:32px;
                    height:32px;
                    color:#5e7d5e;
                    margin-bottom:12px;
                "
            ></i>

            <h3
                style="
                    font-size:40px;
                    font-weight:700;
                    margin-bottom:8px;
                "
            >
                <?= $totalMaterials ?>
            </h3>

            <p>
                Completed Materials
            </p>

        </div>

    </div>

    <div
        style="
            display:grid;
            grid-template-columns:2fr 1fr;
            gap:24px;
            margin-top:24px;
            align-items:stretch;
        "
    >

        <div class="table-card" style="height:350px;">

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

            <?php if(
                $below450 +
                $score450_499 +
                $score500_549 +
                $score550_599 +
                $score600plus
                == 0
            ): ?>

                <div
                    style="
                        height:240px;
                        width:100%;
                        position:relative;
                    "
                >

                    <i
                        data-lucide="pie-chart"
                        style="
                            width:48px;
                            height:48px;
                            color:#9ca3af;
                            margin-bottom:16px;
                        "
                    ></i>

                    <h4>
                        No Analytics Data

                        Simulation results will appear here
                        once students complete TOEFL tests
                    </h4>

                    <p
                        style="
                            color:#6b7280;
                            margin-top:8px;
                        "
                    >
                        Complete simulations to generate
                        performance insights
                    </p>

                </div>

            <?php else: ?>

                <div
                    style="
                        height:260px;
                        width:100%;
                        position:relative;
                        display:flex;
                        justify-content:center;
                        align-items:center;
                    "
                >
                    <canvas id="scoreDistributionChart"></canvas>
                </div>

            <?php endif; ?>

        </div>

        <div class="table-card" style="height:350px">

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

            <?php if(
                $avgListening == 0 &&
                $avgStructure == 0 &&
                $avgReading == 0
            ): ?>

                <div
                    style="
                        height:240px;
                        display:flex;
                        flex-direction:column;
                        align-items:center;
                        justify-content:center;
                        text-align:center;
                    "
                >

                    <i
                        data-lucide="bar-chart-3"
                        style="
                            width:48px;
                            height:48px;
                            color:#9ca3af;
                            margin-bottom:16px;
                        "
                    ></i>

                    <h4>
                        No Section Data
                    </h4>

                    <p
                        style="
                            color:#6b7280;
                            margin-top:8px;
                        "
                    >
                        Listening, Structure,
                        and Reading analytics
                        will appear here.
                    </p>

                </div>

            <?php else: ?>

                <div
                    style="
                        height:240px;
                        width:100%;
                        position:relative;
                    "
                >
                    <canvas id="sectionChart"></canvas>
                </div>

            <?php endif; ?>

        </div>

    </div>

        <div
        class="table-card"
        style="
            margin-top:24px;
        "
    >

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
                Top Students
            </h3>
        </div>

        <?php if(empty($topStudents)): ?>

            <div
                style="
                    height:180px;
                    display:flex;
                    flex-direction:column;
                    justify-content:center;
                    align-items:center;
                    text-align:center;
                "
            >

                <i
                    data-lucide="users"
                    style="
                        width:40px;
                        height:40px;
                        color:#9ca3af;
                        margin-bottom:12px;
                    "
                ></i>

                <h4
                    style="
                        margin:0;
                    "
                >
                    No Student Data
                </h4>

                <p
                    style="
                        color:#6b7280;
                        margin-top:8px;
                    "
                >
                    Top performing students will
                    appear here.
                </p>

            </div>

        <?php else: ?>

            <div
                style="
                    overflow-x:auto;
                "
            >

                <table
                    style="
                        width:100%;
                        border-collapse:collapse;
                    "
                >

                    <thead>

                        <tr>

                            <th
                                style="
                                    padding:16px;
                                    text-align:left;
                                    font-weight:600;
                                    border-bottom:1px solid #e5e7eb;
                                "
                            >
                                Student
                            </th>

                            <th
                                style="
                                    padding:16px;
                                    text-align:center;
                                    font-weight:600;
                                    border-bottom:1px solid #e5e7eb;
                                "
                            >
                                Best Score
                            </th>

                            <th
                                style="
                                    padding:16px;
                                    text-align:center;
                                    font-weight:600;
                                    border-bottom:1px solid #e5e7eb;
                                "
                            >
                                Attempts
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach($topStudents as $student): ?>

                            <tr>

                                <td
                                    style="
                                        padding:16px;
                                        border-bottom:1px solid #f3f4f6;
                                        font-weight:500;
                                    "
                                >
                                    <?= esc($student['full_name']) ?>
                                </td>

                                <td
                                    style="
                                        padding:16px;
                                        text-align:center;
                                        border-bottom:1px solid #f3f4f6;
                                        font-weight:600;
                                        color:#5e7d5e;
                                    "
                                >
                                    <?= $student['best_score'] ?>
                                </td>

                                <td
                                    style="
                                        padding:16px;
                                        text-align:center;
                                        border-bottom:1px solid #f3f4f6;
                                    "
                                >
                                    <?= $student['attempts'] ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

lucide.createIcons();

<?php if(
    $below450 +
    $score450_499 +
    $score500_549 +
    $score550_599 +
    $score600plus
    > 0
): ?>

new Chart(
    document.getElementById(
        'scoreDistributionChart'
    ),
    {
        type:'pie',

        data:{

            labels:[
                '<450',
                '450-499',
                '500-549',
                '550-599',
                '600+'
            ],

            datasets:[{

                data:[
                    <?= $below450 ?>,
                    <?= $score450_499 ?>,
                    <?= $score500_549 ?>,
                    <?= $score550_599 ?>,
                    <?= $score600plus ?>
                ],

                backgroundColor:[
                    '#ef4444',
                    '#f97316',
                    '#eab308',
                    '#10b981',
                    '#3b82f6'
                ],

                borderColor:'#ffffff',
                borderWidth:2

            }]

        },

        options:{

            responsive:true,

            maintainAspectRatio:false,

            plugins:{
                legend:{
                    position:'top'
                }
            },

        }
    }
);


<?php endif; ?>

<?php if(
    !(
        $avgListening == 0 &&
        $avgStructure == 0 &&
        $avgReading == 0
    )
): ?>

new Chart(
    document.getElementById(
        'sectionChart'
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

                label:'Average Score',

                backgroundColor:[
                    '#3b82f6',
                    '#8b5cf6',
                    '#10b981'
                ],

                borderRadius:10,

                categoryPercentage:0.9,
                barPercentage:0.9,

                data:[
                    <?= $avgListening ?>,
                    <?= $avgStructure ?>,
                    <?= $avgReading ?>
                ]

            }]

        }
    }
);

<?php endif; ?>

</script>

<?= $this->endSection() ?>