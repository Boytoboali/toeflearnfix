<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">

    <div class="page-header">

        <div class="page-header-left">

            <a
                href="<?= base_url('/admin/question-bank/material/' . $material['id']) ?>"
                class="btn-back"
            >
                <i data-lucide="arrow-left"></i>
                Back
            </a>

            <div>

                <h2>
                    Create Listening Set
                </h2>

                <p>
                    <?= esc($material['title']) ?>
                </p>

            </div>

        </div>

    </div>

    <form
        method="POST"
        enctype="multipart/form-data"
        action="<?= base_url('/admin/listening-set/store/' . $material['id']) ?>"
    >

        <div class="table-card">

            <div class="form-group">

                <label class="form-label">
                    Listening Set Title
                </label>

                <input
                    type="text"
                    name="title"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label class="form-label">
                    Audio File
                </label>

                <input
                    type="file"
                    name="audio_file"
                    class="form-control"
                    accept=".mp3,.wav,.m4a"
                    required
                >

            </div>

            <div class="form-group">

                <label class="form-label">
                    Transcript
                </label>

                <textarea
                    name="transcript"
                    rows="15"
                    class="form-control"
                ></textarea>

            </div>

            <button
                type="submit"
                class="btn-primary btn-action"
            >
                Save Listening Set
            </button>

        </div>

    </form>

</div>

<?= $this->endSection() ?>