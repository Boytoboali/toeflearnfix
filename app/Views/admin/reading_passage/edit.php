<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">

    <div class="page-header">

        <div class="page-header-left">

            <a
                href="javascript:history.back()"
                class="btn-back"
            >
                <i data-lucide="arrow-left"></i>
            </a>

            <h2>
                Edit Passage
            </h2>

        </div>

    </div>

    <form
        method="POST"
        action="<?= base_url('/admin/reading-passage/update/' . $passage['id']) ?>"
    >

        <div class="table-card">

            <div class="form-group">

                <label class="form-label">
                    Passage Title
                </label>

                <input
                    type="text"
                    name="title"
                    value="<?= esc($passage['title']) ?>"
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
                ><?= esc($passage['passage_text']) ?></textarea>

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