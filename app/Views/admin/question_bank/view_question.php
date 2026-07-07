<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">

    <div class="page-header">

        <div class="page-header-left">

            <?php
            $backUrl =
                !empty($question['passage_id'])
                    ? base_url('/admin/reading-passage/open/' . $question['passage_id'])
                    : (
                        !empty($question['listening_set_id'])
                            ? base_url('/admin/listening-set/open/' . $question['listening_set_id'])
                            : base_url('/admin/question-bank/material/' . $question['material_id'])
                    );
            ?>

            <a
                href="<?= $backUrl ?>"
                class="btn-back"
            >
                <i data-lucide="arrow-left"></i>
                Back
            </a>

                <div>

                    <h2>
                        View Question
                    </h2>

                    <p>
                        Question Details
                    </p>

                </div>

            </div>

        </div>

    <div class="table-card">

        <h3>
            Question
        </h3>

        <p style="margin-top:15px;">
            <?= esc($question['question_text']) ?>
        </p>

        <?php if (!empty($listeningSet) && !empty($listeningSet['audio_file'])): ?>

            <div style="margin-top:20px; padding: 15px; background: #f8f9fa; border: 1px solid #e2e8f0; border-radius: 8px;">

                <h3>
                    Parent Listening Set Audio (<?= esc($listeningSet['title']) ?>)
                </h3>

                <audio
                    controls
                    style="
                        width:100%;
                        margin-top:10px;
                    "
                >
                    <source
                        src="<?= base_url() . ltrim($listeningSet['audio_file'], '/') ?>"
                    >
                    Your browser does not support the audio element.
                </audio>

            </div>

        <?php endif; ?>

        <?php if (!empty($questionAudio)): ?>

            <div style="margin-top:20px; padding: 15px; border: 1px solid #e2e8f0; border-radius: 8px;">

                <h3>
                    Listening Audio
                </h3>

                <audio
                    controls
                    style="
                        width:100%;
                        margin-top:10px;
                    "
                >
                    <source
                        src="<?= base_url() . ltrim($questionAudio['audio_file'], '/') ?>"
                    >
                    Your browser does not support the audio element.
                </audio>

            </div>

        <?php endif; ?>

        <hr style="margin:20px 0;">

        <h3>
            Options
        </h3>

        <?php foreach ($options as $option): ?>

            <div
                style="
                    padding:12px;
                    margin-top:10px;
                    border:1px solid var(--border);
                    border-radius:10px;
                "
            >

                <strong>
                    <?= esc($option['option_label']) ?>.
                </strong>

                <?= esc($option['option_text']) ?>

                <?php if ($option['is_correct']): ?>

                    <span
                        style="
                            color:green;
                            font-weight:700;
                        "
                    >
                        ✓ Correct Answer
                    </span>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

        <hr style="margin:20px 0;">

        <h3>
            Explanation
        </h3>

        <p style="margin-top:10px;">
            <?= esc($question['explanation']) ?>
        </p>

    </div>

</div>

<?= $this->endSection() ?>