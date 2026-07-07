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
                    Edit Question
                </h2>

                <p>
                    Update question information
                </p>

            </div>

        </div>

    </div>

    <?php

    $optionMap = [];

    foreach ($options as $option) {

        $optionMap[$option['option_label']] = $option;
    }

    $correctAnswer = '';

    foreach ($options as $option) {

        if ($option['is_correct']) {

            $correctAnswer = $option['option_label'];
        }
    }

    ?>

    <form
        method="POST"
        enctype="multipart/form-data"
        action="<?= base_url('/admin/question-bank/question/update/' . $question['id']) ?>"
    >

        <div class="table-card">

            <div class="form-group">

                <label>
                    Question Text
                </label>

                <textarea
                    name="question_text"
                    rows="5"
                    class="form-control"
                    required
                ><?= esc($question['question_text']) ?></textarea>

                <?php if (!empty($listeningSet) && !empty($listeningSet['audio_file'])): ?>
                    <div class="form-group" style="margin-top:15px; padding: 15px; background-color: #f8f9fa; border: 1px solid #e2e8f0; border-radius: 8px;">
                        <label style="font-weight: 600; color: #475569;">
                            Parent Listening Set Audio: <?= esc($listeningSet['title']) ?>
                        </label>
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
                        <p style="font-size: 12px; color: #64748b; margin-top: 5px;">This is the main conversation audio for the entire set.</p>
                    </div>
                <?php endif; ?>

                <?php if (!empty($questionAudio)): ?>

                    <div class="form-group" style="margin-top:15px; padding: 15px; border: 1px solid #e2e8f0; border-radius: 8px;">

                        <label style="font-weight: 600; color: #475569;">
                            Listening Audio
                        </label>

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

                <div class="form-group" style="margin-top:15px;">

                    <label style="font-weight: 600;">
                        Upload/Replace Listening Audio (Optional)
                    </label>

                    <input
                        type="file"
                        name="question_audio"
                        class="form-control"
                        accept=".mp3,.wav,.ogg"
                    >
                    <p style="font-size: 12px; color: #64748b; margin-top: 5px;">Upload file audio khusus untuk soal ini (Listening Audio), berbeda dari audio utama set.</p>

                </div>

            </div>

            <hr style="margin:20px 0;">

            <div class="form-group">

                <label>Option A</label>

                <input
                    type="text"
                    name="option_a"
                    value="<?= esc($optionMap['A']['option_text'] ?? '') ?>"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label>Option B</label>

                <input
                    type="text"
                    name="option_b"
                    value="<?= esc($optionMap['B']['option_text'] ?? '') ?>"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label>Option C</label>

                <input
                    type="text"
                    name="option_c"
                    value="<?= esc($optionMap['C']['option_text'] ?? '') ?>"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label>Option D</label>

                <input
                    type="text"
                    name="option_d"
                    value="<?= esc($optionMap['D']['option_text'] ?? '') ?>"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label>
                    Correct Answer
                </label>

                <select
                    name="correct_answer"
                    class="form-control"
                >

                    <option
                        value="A"
                        <?= $correctAnswer === 'A' ? 'selected' : '' ?>
                    >
                        A
                    </option>

                    <option
                        value="B"
                        <?= $correctAnswer === 'B' ? 'selected' : '' ?>
                    >
                        B
                    </option>

                    <option
                        value="C"
                        <?= $correctAnswer === 'C' ? 'selected' : '' ?>
                    >
                        C
                    </option>

                    <option
                        value="D"
                        <?= $correctAnswer === 'D' ? 'selected' : '' ?>
                    >
                        D
                    </option>

                </select>

            </div>

            <div class="form-group">

                <label>
                    Explanation
                </label>

                <textarea
                    name="explanation"
                    rows="4"
                    class="form-control"
                ><?= esc($question['explanation']) ?></textarea>

            </div>

            <button
                type="submit"
                class="btn-primary btn-action"
            >
                Update Question
            </button>

        </div>

    </form>

</div>

<?= $this->endSection() ?>