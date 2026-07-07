<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">

    <div class="page-header-left">

        <a
            href="<?= base_url('/admin/listening-set/open/' . $set['id']) ?>"
            class="btn-back"
        >
            <i data-lucide="arrow-left"></i>
            <span>Back</span>
        </a>

        <div>

            <h2>
                Create Question
            </h2>

            <p>
                <?= esc($set['title']) ?>
            </p>

        </div>

    </div>

    <form
        method="POST"
        enctype="multipart/form-data"
        action="<?= base_url('/admin/listening-set/question/store/' . $set['id']) ?>"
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
                ></textarea>

            </div>

            <div class="form-group">

                <label>
                    Question Audio (Optional)
                </label>

                <input
                    type="file"
                    name="question_audio"
                    class="form-control"
                    accept=".mp3,.wav,.ogg"
                >

                <small
                    style="
                        display:block;
                        margin-top:8px;
                        color:#6b7280;
                    "
                >
                    Leave empty if this question uses the main listening audio.
                </small>

            </div>

            <hr style="margin:20px 0;">

            <div class="form-group">

                <label>
                    Option A
                </label>

                <input
                    type="text"
                    name="option_a"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label>
                    Option B
                </label>

                <input
                    type="text"
                    name="option_b"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label>
                    Option C
                </label>

                <input
                    type="text"
                    name="option_c"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label>
                    Option D
                </label>

                <input
                    type="text"
                    name="option_d"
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
                    required
                >

                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>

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
                ></textarea>

            </div>

            <button
                type="submit"
                class="btn-primary btn-action"
            >
                Save Question
            </button>

        </div>

    </form>

</div>

<?= $this->endSection() ?>