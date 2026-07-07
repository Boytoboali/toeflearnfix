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
                    Create Reading Passage
                </h2>

                <p>
                    <?= esc($material['title']) ?>
                </p>

            </div>

        </div>

    </div>

    <form
        method="POST"
        action="<?= base_url('/admin/reading-passage/store/' . $material['id']) ?>"
    >

        <div class="table-card">

            <div class="form-group">

                <label class="form-label">
                    Passage Title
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
                    Passage Text
                </label>

                <textarea
                    name="passage_text"
                    rows="15"
                    class="form-control"
                    required
                ></textarea>

            </div>

            <button
                type="submit"
                class="btn-primary btn-action"
            >
                Save Passage
            </button>

        </div>

    </form>

</div>

<?= $this->endSection() ?>