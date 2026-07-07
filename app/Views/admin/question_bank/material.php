<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">

    <div class="page-header">

        <div class="page-header-left">

            <a
                href="<?= base_url('/admin/question-bank') ?>"
                class="btn-back"
            >
                <i data-lucide="arrow-left"></i>
                Back
            </a>

            <div>

                <h2>
                    <?= esc($material['title']) ?>
                </h2>

                <p>
                    <?= esc($group['title']) ?>
                </p>

            </div>

        </div>

        <div>

            <?php if ($group['group_type'] === 'standalone'): ?>

                <a
                    href="<?= base_url('/admin/question-bank/material/' . $material['id'] . '/create-question') ?>"
                    class="btn-primary btn-action"
                >
                    + Add Question
                </a>

            <?php elseif ($group['group_type'] === 'reading'): ?>

                <a
                    href="<?= base_url('/admin/reading-passage/create/' . $material['id']) ?>"
                    class="btn-primary btn-action"
                >
                    + Add Passage
                </a>

            <?php elseif ($group['group_type'] === 'listening'): ?>

                <a
                    href="<?= base_url('/admin/listening-set/create/' . $material['id']) ?>"
                    class="btn-primary btn-action"
                >
                    + Add Listening Set
                </a>

            <?php endif; ?>

        </div>

    </div>

    <div class="table-card">

    <?php if ($group['group_type'] === 'standalone'): ?>

        <?php if (!empty($questions)): ?>

            <table class="admin-table">

                <thead>

                    <tr>

                        <th width="80">No</th>

                        <th>Question</th>

                        <th width="180" style="text-align:center;">
                            Correct Answer
                        </th>

                        <th width="140" style="text-align:center;">
                            Status
                        </th>

                        <th width="260" style="text-align:center;">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($questions as $index => $question): ?>

                        <tr>

                            <td>
                                <?= $index + 1 ?>
                            </td>

                            <td>

                                <?= esc(
                                    mb_strlen($question['question_text']) > 120
                                    ? mb_substr($question['question_text'], 0, 120) . '...'
                                    : $question['question_text']
                                ) ?>

                            </td>

                            <td style="text-align:center;">

                                <span class="badge-answer">

                                    <?= esc($question['correct_answer']) ?>

                                </span>

                            </td>

                            <td style="text-align:center;">

                                <span class="badge-status">

                                    <?= $question['is_active']
                                        ? 'Active'
                                        : 'Inactive' ?>

                                </span>

                            </td>

                            <td>

                                <div class="action-buttons">

                                    <a
                                        href="<?= base_url('/admin/question-bank/question/view/' . $question['id']) ?>"
                                        class="btn-view"
                                    >
                                        View
                                    </a>

                                    <a
                                        href="<?= base_url('/admin/question-bank/question/edit/' . $question['id']) ?>"
                                        class="btn-edit-mini"
                                    >
                                        Edit
                                    </a>

                                    <button
                                        type="button"
                                        class="btn-delete-mini"
                                        onclick="openDeleteModal(
                                            '<?= base_url('/admin/question-bank/question/delete/' . $question['id']) ?>'
                                        )"
                                    >
                                        Delete
                                    </button>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php else: ?>

            <div class="empty-state">

                <h3>
                    No Questions Yet
                </h3>

                <p>
                    Use the button above to start creating questions.
                </p>

            </div>

        <?php endif; ?>

    <?php elseif ($group['group_type'] === 'reading'): ?>

        <?php if(!empty($passages)): ?>

            <table class="admin-table">

                <thead>

                    <tr>

                        <th width="80">
                            No
                        </th>

                        <th>
                            Passage Title
                        </th>

                        <th width="250" style="text-align:center;">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach($passages as $index => $passage): ?>

                        <tr>

                            <td>
                                <?= $index + 1 ?>
                            </td>

                            <td>
                                <?= esc($passage['title']) ?>
                            </td>

                            <td>

                                <div class="action-buttons">

                                    <a
                                        href="<?= base_url('/admin/reading-passage/open/' . $passage['id']) ?>"
                                        class="btn-view"
                                    >
                                        Open
                                    </a>

                                    <a
                                        href="<?= base_url('/admin/reading-passage/edit/' . $passage['id']) ?>"
                                        class="btn-edit-mini"
                                    >
                                        Edit
                                    </a>

                                    <button
                                        type="button"
                                        class="btn-delete-mini"
                                        onclick="openDeleteModal(
                                            '<?= base_url('/admin/reading-passage/delete/' . $passage['id']) ?>'
                                        )"
                                    >
                                        Delete
                                    </button>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php else: ?>

            <div class="empty-state">

                <h3>
                    No Passages Yet
                </h3>

                <p>
                    Click <strong>+ Add Passage</strong> to create
                    your first reading passage.
                </p>

            </div>

        <?php endif; ?>

    <?php elseif ($group['group_type'] === 'listening'): ?>

        <?php if(!empty($listeningSets)): ?>

            <table class="admin-table">

                <thead>

                    <tr>

                        <th width="80">
                            No
                        </th>

                        <th>
                            Listening Set Title
                        </th>

                        <th width="250">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach($listeningSets as $index => $set): ?>

                        <tr>

                            <td>
                                <?= $index + 1 ?>
                            </td>

                            <td>
                                <?= esc($set['title']) ?>
                            </td>

                            <td>

                                <div class="action-buttons">

                                    <a
                                        href="<?= base_url('/admin/listening-set/open/' . $set['id']) ?>"
                                        class="btn-view"
                                    >
                                        Open
                                    </a>

                                    <a
                                        href="<?= base_url('/admin/listening-set/edit/' . $set['id']) ?>"
                                        class="btn-edit-mini"
                                    >
                                        Edit
                                    </a>

                                    <button
                                        type="button"
                                        class="btn-delete-mini"
                                        onclick="
                                            openDeleteModal(
                                                '<?= base_url('/admin/listening-set/delete/' . $set['id']) ?>'
                                            )
                                        "
                                    >
                                        Delete
                                    </button>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php else: ?>

            <div class="empty-state">

                <h3>
                    No Listening Sets Yet
                </h3>

                <p>
                    Click + Add Listening Set to create your first listening set.
                </p>

            </div>

        <?php endif; ?>

    <?php endif; ?>

    </div>

</div>


<?= $this->endSection() ?>