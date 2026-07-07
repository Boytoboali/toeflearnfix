<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">

    <div class="page-header">

        <div class="page-header-left">

            <a
                href="<?= base_url('/admin/question-bank') ?>"
                class="btn-back"
            >
                <i data-lucide="chevron-left"></i>
                <span>Back</span>
            </a>

            <div>

                <h2>
                    Edit Material
                </h2>

                <p>
                    Update material information
                </p>

            </div>

        </div>

    </div>

    <form
        method="POST"
        action="<?= base_url('/admin/question-material/update/' . $material['id']) ?>"
    >

        <div class="table-card">

            <div class="form-group">

                <label>
                    Material Title
                </label>

                <input
                    type="text"
                    name="title"
                    value="<?= esc($material['title']) ?>"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label>
                    Description
                </label>

                <textarea
                    name="description"
                    rows="4"
                    class="form-control"
                ><?= esc($material['description']) ?></textarea>

            </div>

            <button
                type="submit"
                class="btn-primary btn-action"
            >
                Update Material
            </button>

        </div>

    </form>

</div>

<?= $this->endSection() ?>