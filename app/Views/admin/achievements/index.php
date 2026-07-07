<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">

    <div
        style="
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:24px;
        "
    >

        <div>

            <h2>
                Achievement Management
            </h2>

            <p>
                Manage achievement badges and XP rewards
            </p>

        </div>

        <button
            type="button"
            id="openCreateModal"
            style="
                padding:12px 20px;
                border:none;
                border-radius:10px;
                background:#5e7d5e;
                color:#fff;
                font-weight:600;
                cursor:pointer;
            "
        >
            Create Achievement
        </button>

    </div>

    <div class="stats-grid">

        <div class="stat-card" style="text-align:center;">

            <h3 style="font-size:40px;margin-bottom:8px;">
                <?= $totalAchievements ?>
            </h3>

            <p>Total Achievements</p>

        </div>

        <div class="stat-card" style="text-align:center;">

            <h3 style="font-size:40px;margin-bottom:8px;">
                <?= $totalXp ?>
            </h3>

            <p>Total XP Rewards</p>

        </div>

        <div class="stat-card" style="text-align:center;">

            <h3 style="font-size:40px;margin-bottom:8px;">
                <?= count(array_filter(
                    $achievements,
                    fn($a) => $a['condition_type'] === 'score'
                )) ?>
            </h3>

            <p>Score Achievements</p>

        </div>

        <div class="stat-card" style="text-align:center;">

            <h3 style="font-size:40px;margin-bottom:8px;">
                <?= count(array_filter(
                    $achievements,
                    fn($a) =>
                        $a['condition_type'] !== 'score'
                )) ?>
            </h3>

            <p>Learning Achievements</p>

        </div>

    </div>

    <div
        style="
            display:grid;
            grid-template-columns:
                repeat(
                    auto-fill,
                    minmax(
                        340px,
                        1fr
                    )
                );
            gap:24px;
            margin-top:24px;
        "
    >

        <?php foreach ($achievements as $achievement): ?>

            <?php

            $borderColor =
                '#5e7d5e';

            $icon =
                'award';

            if (
                $achievement['condition_type']
                === 'score'
            ) {

                $borderColor =
                    '#10b981';

                $icon =
                    'graduation-cap';

            }

            if (
                $achievement['condition_type']
                === 'simulation_count'
            ) {

                $borderColor =
                    '#3b82f6';

                $icon =
                    'clipboard-check';

            }

            if (
                $achievement['condition_type']
                === 'module_complete'
            ) {

                $borderColor =
                    '#f59e0b';

                $icon =
                    'book-open';

            }

            ?>

            <div
                class="table-card"
                style="
                    border-top:
                    4px solid
                    <?= $borderColor ?>;
                    position:relative;
                    padding:24px;
                "
            >

                <div
                    style="
                        position:absolute;
                        top:20px;
                        right:20px;
                        display:flex;
                        gap:8px;
                    "
                >

                    <button
                        type="button"
                        onclick="
                            openEditModal(
                                <?= $achievement['id'] ?>,
                                '<?= esc($achievement['title']) ?>',
                                '<?= esc($achievement['description']) ?>',
                                <?= $achievement['xp_reward'] ?>,
                                '<?= $achievement['condition_type'] ?>',
                                <?= $achievement['condition_value'] ?>
                            )
                        "
                        style="
                            width:36px;
                            height:36px;
                            border:none;
                            border-radius:8px;
                            background:#e7efe7;
                            cursor:pointer;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                        "
                    >
                        <i
                            data-lucide="pencil"
                            style="
                                width:16px;
                                height:16px;
                                color:#5e7d5e;
                            "
                        ></i>
                    </button>

                    <button
                        type="button"
                        onclick="
                            openAchievementDeleteModal(
                                <?= $achievement['id'] ?>,
                                '<?= esc($achievement['title']) ?>'
                            )
                        "
                        style="
                            width:36px;
                            height:36px;
                            border:none;
                            border-radius:8px;
                            background:#fee2e2;
                            cursor:pointer;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                        "
                    >
                        <i
                            data-lucide="trash-2"
                            style="
                                width:16px;
                                height:16px;
                                color:#dc2626;
                            "
                        ></i>
                    </button>

                </div>

                <div
                    style="
                        margin-bottom:20px;
                    "
                >

                    <i
                        data-lucide="<?= $icon ?>"
                        style="
                            width:42px;
                            height:42px;
                            color:
                            <?= $borderColor ?>;
                        "
                    ></i>

                </div>

                <h3
                    style="
                        margin-bottom:8px;
                        color:#111827;
                    "
                >
                    <?= esc(
                        $achievement['title']
                    ) ?>
                </h3>

                <p
                    style="
                        color:#6b7280;
                        min-height:48px;
                        margin-bottom:18px;
                    "
                >
                    <?= esc(
                        $achievement['description']
                    ) ?>
                </p>

                <div
                    style="
                        display:inline-block;
                        padding:6px 12px;
                        border-radius:999px;
                        background:#e7efe7;
                        color:#5e7d5e;
                        font-weight:600;
                        margin-bottom:18px;
                    "
                >
                    <?= $achievement['xp_reward'] ?>
                    XP
                </div>

                <div
                    style="
                        margin-bottom:6px;
                        color:#374151;
                    "
                >
                    <strong>Category:</strong>

                    <?= ucfirst(
                        str_replace(
                            '_',
                            ' ',
                            $achievement['condition_type']
                        )
                    ) ?>
                </div>

                <div
                    style="
                        color:#374151;
                    "
                >
                    <strong>Target:</strong>

                    <?= $achievement['condition_value'] ?>
                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>

<div
    id="createAchievementModal"
    style="
        display:none;
        position:fixed;
        inset:0;
        background:rgba(0,0,0,.45);
        z-index:9999;
        justify-content:center;
        align-items:center;
    "
>

    <div
        style="
            background:white;
            width:500px;
            border-radius:16px;
            padding:28px;
        "
    >

        <h3
            style="
                margin-bottom:20px;
            "
        >
            Create Achievement
        </h3>

        <form
            action="<?= base_url(
                'admin/achievements/create'
            ) ?>"
            method="post"
        >

            <div style="margin-bottom:16px;">

                <label>
                    Title
                </label>

                <input
                    type="text"
                    name="title"
                    required
                    style="
                        width:100%;
                        padding:10px;
                        margin-top:6px;
                        border:1px solid #ddd;
                        border-radius:8px;
                    "
                >

            </div>

            <div style="margin-bottom:16px;">

                <label>
                    Description
                </label>

                <textarea
                    name="description"
                    rows="3"
                    required
                    style="
                        width:100%;
                        padding:10px;
                        margin-top:6px;
                        border:1px solid #ddd;
                        border-radius:8px;
                    "
                ></textarea>

            </div>

            <div style="margin-bottom:16px;">

                <label>
                    XP Reward
                </label>

                <input
                    type="number"
                    name="xp_reward"
                    required
                    style="
                        width:100%;
                        padding:10px;
                        margin-top:6px;
                        border:1px solid #ddd;
                        border-radius:8px;
                    "
                >

            </div>

            <div style="margin-bottom:16px;">

                <label>
                    Condition Type
                </label>

                <select
                    name="condition_type"
                    required
                    style="
                        width:100%;
                        padding:10px;
                        margin-top:6px;
                        border:1px solid #ddd;
                        border-radius:8px;
                    "
                >

                    <option value="simulation_count">
                        Simulation Count
                    </option>

                    <option value="score">
                        Score
                    </option>

                    <option value="module_complete">
                        Module Complete
                    </option>

                </select>

            </div>

            <div style="margin-bottom:20px;">

                <label>
                    Target Value
                </label>

                <input
                    type="number"
                    name="condition_value"
                    required
                    style="
                        width:100%;
                        padding:10px;
                        margin-top:6px;
                        border:1px solid #ddd;
                        border-radius:8px;
                    "
                >

            </div>

            <div
                style="
                    display:flex;
                    justify-content:flex-end;
                    gap:10px;
                "
            >

                <button
                    type="button"
                    id="closeCreateModal"
                    style="
                        padding:10px 16px;
                        border:none;
                        border-radius:8px;
                        background:#ececec;
                        cursor:pointer;
                    "
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    style="
                        padding:10px 16px;
                        border:none;
                        border-radius:8px;
                        background:#5e7d5e;
                        color:white;
                        cursor:pointer;
                    "
                >
                    Create Achievement
                </button>

            </div>

        </form>

    </div>

</div>

<div
    id="editAchievementModal"
    style="
        display:none;
        position:fixed;
        inset:0;
        background:rgba(0,0,0,.45);
        z-index:9999;
        justify-content:center;
        align-items:center;
    "
>

    <div
        style="
            background:white;
            width:500px;
            border-radius:16px;
            padding:28px;
        "
    >

        <h3>Edit Achievement</h3>

        <form
            id="editForm"
            method="post"
        >

            <input
                type="text"
                id="editTitle"
                name="title"
                required
                style="
                    width:100%;
                    margin-top:16px;
                    padding:10px;
                    border:1px solid #ddd;
                    border-radius:8px;
                "
            >

            <textarea
                id="editDescription"
                name="description"
                rows="3"
                required
                style="
                    width:100%;
                    margin-top:16px;
                    padding:10px;
                    border:1px solid #ddd;
                    border-radius:8px;
                "
            ></textarea>

            <input
                type="number"
                id="editXp"
                min="1"
                name="xp_reward"
                required
                style="
                    width:100%;
                    margin-top:16px;
                    padding:10px;
                    border:1px solid #ddd;
                    border-radius:8px;
                "
            >

            <select
                id="editType"
                name="condition_type"
                style="
                    width:100%;
                    margin-top:16px;
                    padding:10px;
                    border:1px solid #ddd;
                    border-radius:8px;
                "
            >

                <option value="simulation_count">
                    Simulation Count
                </option>

                <option value="score">
                    Score
                </option>

                <option value="module_complete">
                    Module Complete
                </option>

            </select>

            <input
                type="number"
                id="editTarget"
                min="1"
                name="condition_value"
                required
                style="
                    width:100%;
                    margin-top:16px;
                    padding:10px;
                    border:1px solid #ddd;
                    border-radius:8px;
                "
            >

            <div
                style="
                    display:flex;
                    justify-content:flex-end;
                    gap:10px;
                    margin-top:20px;
                "
            >

                <button
                    type="button"
                    onclick="
                        document
                        .getElementById(
                            'editAchievementModal'
                        )
                        .style.display='none'
                    "
                    style="
                        padding:10px 16px;
                        border:none;
                        border-radius:8px;
                        background:#ececec;
                    "
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    style="
                        padding:10px 16px;
                        border:none;
                        border-radius:8px;
                        background:#5e7d5e;
                        color:white;
                    "
                >
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>

<div
    id="deleteAchievementModal"
    style="
        display:none;
        position:fixed;
        inset:0;
        background:rgba(0,0,0,.45);
        z-index:9999;
        justify-content:center;
        align-items:center;
    "
>

    <div
        style="
            background:white;
            width:420px;
            border-radius:16px;
            padding:28px;
        "
    >

        <h3
            style="
                margin-bottom:12px;
            "
        >
            Delete Achievement
        </h3>

        <p
            id="deleteText"
            style="
                color:#6b7280;
                margin-bottom:24px;
            "
        >
        </p>

        <form
            id="deleteForm"
            method="post"
        >

            <div
                style="
                    display:flex;
                    justify-content:flex-end;
                    gap:10px;
                "
            >

                <button
                    type="button"
                    onclick="
                        document
                        .getElementById(
                            'deleteAchievementModal'
                        )
                        .style.display='none'
                    "
                    style="
                        padding:10px 16px;
                        border:none;
                        border-radius:8px;
                        background:#ececec;
                        cursor:pointer;
                    "
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    style="
                        padding:10px 16px;
                        border:none;
                        border-radius:8px;
                        background:#dc2626;
                        color:white;
                        cursor:pointer;
                    "
                >
                    Delete
                </button>

            </div>

        </form>

    </div>

</div>

<script>
lucide.createIcons();
</script>

<script>

document
.getElementById(
    'openCreateModal'
)
.onclick = function()
{
    document
    .getElementById(
        'createAchievementModal'
    )
    .style.display =
    'flex';
};

document
.getElementById(
    'closeCreateModal'
)
.onclick = function()
{
    document
    .getElementById(
        'createAchievementModal'
    )
    .style.display =
    'none';
};

</script>

<script>

function openEditModal(
    id,
    title,
    description,
    xp,
    type,
    target
)
{
    document
        .getElementById(
            'editAchievementModal'
        )
        .style.display =
        'flex';

    document
        .getElementById(
            'editTitle'
        )
        .value =
        title;

    document
        .getElementById(
            'editDescription'
        )
        .value =
        description;

    document
        .getElementById(
            'editXp'
        )
        .value =
        xp;

    document
        .getElementById(
            'editType'
        )
        .value =
        type;

    document
        .getElementById(
            'editTarget'
        )
        .value =
        target;

    document
        .getElementById(
            'editForm'
        )
        .action =
        '<?= base_url('admin/achievements/update') ?>/' + id;
}

</script>

<script>

function openAchievementDeleteModal(id, title)
{
    document.getElementById(
        'deleteAchievementModal'
    ).style.display = 'flex';

    document.getElementById(
        'deleteText'
    ).innerHTML =
    'Are you sure you want to delete <strong>' +
    title +
    '</strong>?';

    const deleteUrl =
        "<?= site_url('admin/achievements/delete') ?>/" + id;

    console.log(deleteUrl);

    document.getElementById(
        'deleteForm'
    ).action = deleteUrl;

    document.getElementById(
        'deleteForm'
    ).action =
    "<?= site_url('admin/achievements/delete') ?>/" + id;
}

</script>

<?= $this->endSection() ?>