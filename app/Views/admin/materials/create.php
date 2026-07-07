<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">

    <div class="page-header">

        <div>

            <h2>
                Create Learning Material
            </h2>

            <p>
                Module:
                <strong><?= esc($module['title']) ?></strong>
            </p>

        </div>

        <a
            href="<?= base_url('/admin/modules') ?>"
            class="btn-table btn-edit"
        >
            Back
        </a>

    </div>

    <div class="table-card">

        <form
            method="POST"
            action="<?= base_url('/admin/materials/store') ?>"
        >

            <input
                type="hidden"
                name="module_id"
                value="<?= $module['id'] ?>"
            >

            <div class="form-group">

                <label class="form-label">
                    Material Title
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
                    Description
                </label>

                <textarea
                    name="description"
                    rows="8"
                    class="form-control"
                ></textarea>

            </div>

            <div class="form-group">

                <label class="form-label">
                    Estimated Minutes
                </label>

                <input
                    type="number"
                    name="estimated_minutes"
                    value="0"
                    min="0"
                    class="form-control"
                >

            </div>

            <div class="form-group">

                <label>

                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        checked
                    >

                    Active Material

                </label>

            </div>

            <button
                type="submit"
                class="btn btn-primary"
            >
                Create Material
            </button>

        </form>

    </div>

</div>

<?= $this->endSection() ?>