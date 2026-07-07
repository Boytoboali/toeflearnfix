<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">

    <div class="page-header">

        <div class="page-header-left">

            <a
                href="<?= base_url('/admin/modules') ?>"
                class="btn-back"
            >
                <i data-lucide="arrow-left"></i>
                Back
            </a>

            <div>

                <h2>
                    Edit Learning Material
                </h2>

                <p>
                    Module:
                    <strong><?= esc($material['module_title']) ?></strong>
                </p>

            </div>

        </div>

    </div>

    <div class="table-card">

        <form
            method="POST"
            action="<?= base_url('/admin/materials/update/' . $material['id']) ?>"
        >

            <div class="form-group">

                <label class="form-label">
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

                <label class="form-label">
                    Description
                </label>

                <textarea
                    name="description"
                    rows="10"
                    class="form-control"
                ><?= esc($material['description']) ?></textarea>

            </div>

            <div class="form-group">

                <label class="form-label">
                    Estimated Minutes
                </label>

                <input
                    type="number"
                    name="estimated_minutes"
                    value="<?= $material['estimated_minutes'] ?>"
                    class="form-control"
                >

            </div>

            <div class="form-group">

                <label class="form-label">
                    Sort Order
                </label>

                <input
                    type="number"
                    name="sort_order"
                    value="<?= $material['sort_order'] ?>"
                    class="form-control"
                >

            </div>

            <div class="form-group">

                <label>

                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        <?= $material['is_active'] ? 'checked' : '' ?>
                    >

                    Active Material

                </label>

            </div>

            <button
                type="submit"
                class="btn btn-primary"
            >
                Update Material
            </button>

        </form>

    </div>

</div>

<?= $this->endSection() ?>