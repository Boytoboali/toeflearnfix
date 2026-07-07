<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">

    <div class="page-header">

        <div class="page-header-left">

            <a
                href="<?= base_url('/admin/listening-set/open/' . $set['id']) ?>"
                class="btn-back"
            >
                <i data-lucide="arrow-left"></i>
                Back
            </a>

            <div>

                <h2>
                    Edit Listening Set
                </h2>

                <p>
                    <?= esc($set['title']) ?>
                </p>

            </div>

        </div>

    </div>

    <form
        method="POST"
        enctype="multipart/form-data"
        action="<?= base_url('/admin/listening-set/update/' . $set['id']) ?>"
    >

        <div class="table-card">

            <div class="form-group">

                <label class="form-label">
                    Title
                </label>

                <input
                    type="text"
                    name="title"
                    value="<?= esc($set['title']) ?>"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label class="form-label">
                    Replace Audio (Optional)
                </label>

                <input
                    type="file"
                    name="audio_file"
                    class="form-control"
                    accept=".mp3,.wav,.ogg"
                >

            </div>

            <div class="form-group">

                <label class="form-label">
                    Transcript
                </label>

                <textarea
                    name="transcript"
                    rows="10"
                    class="form-control"
                ><?= esc($set['transcript']) ?></textarea>

            </div>

            <button
                type="submit"
                class="btn-primary btn-action"
            >
                Save Changes
            </button>

        </div>

    </form>

</div>

<?= $this->endSection() ?>