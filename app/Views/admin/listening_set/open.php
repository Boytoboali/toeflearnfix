<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">

    <div class="page-header">

        <div class="page-header-left">

            <a
                href="<?= base_url('/admin/question-bank/material/' . $set['material_id']) ?>"
                class="btn-back"
            >
                <i data-lucide="arrow-left"></i>
            </a>

            <div>

                <h2>
                    <?= esc($set['title']) ?>
                </h2>

                <p>
                    Listening Set
                </p>

            </div>

        </div>

        <div>

            <a
                href="<?= base_url('/admin/listening-set/question/create/' . $set['id']) ?>"
                class="btn-primary btn-action"
            >
                + Add Question
            </a>

        </div>

    </div>

    <div class="table-card">

        <h3 style="margin-bottom:15px;">
            Audio
        </h3>

        <audio
            controls
            style="width:100%;"
        >

            <source
                src="<?= base_url() . ltrim($set['audio_file'], '/') ?>"
                type="audio/mpeg"
            >

            Your browser does not support audio.

        </audio>

    </div>

    <div class="table-card">

        <h3 style="margin-bottom:15px;">
            Transcript
        </h3>

        <div
            style="
                line-height:1.8;
                white-space:pre-line;
            "
        >

            <?= nl2br(esc($set['transcript'])) ?>

        </div>

    </div>

    <div class="table-card">

        <h3 style="margin-bottom:15px;">
            Questions
        </h3>

        <?php if (!empty($questions)): ?>

            <table class="admin-table">

                <thead>

                    <tr>

                        <th width="80">
                            No
                        </th>

                        <th>
                            Question
                        </th>

                        <th width="150">
                            Answer
                        </th>

                        <th width="220">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach($questions as $index => $question): ?>

                        <tr>

                            <td>
                                <?= $index + 1 ?>
                            </td>

                            <td>
                                <?= esc($question['question_text']) ?>
                            </td>

                            <td>
                                <?= esc($question['correct_answer']) ?>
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
                                        onclick="
                                            openDeleteModal(
                                                '<?= base_url('/admin/question-bank/question/delete/' . $question['id']) ?>'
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
                    No Questions Yet
                </h3>

                <p>
                    Click Add Question to create listening questions.
                </p>

            </div>

        <?php endif; ?>

    </div>

</div>

<?= $this->endSection() ?>