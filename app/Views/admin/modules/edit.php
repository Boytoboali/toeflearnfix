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
                <span>Back</span>
            </a>

            <div>

                <h2>
                    Edit Learning Module
                </h2>

                <p>
                    Update learning module information.
                </p>

            </div>

        </div>

    </div>

    <div class="table-card">

        <form
            method="POST"
            action="<?= base_url('/admin/modules/update/' . $module['id']) ?>"
        >

            <div class="form-group">

                <label class="form-label">
                    Module Title
                </label>

                <input
                    type="text"
                    name="title"
                    class="form-control"
                    value="<?= esc($module['title']) ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label class="form-label">
                    Description
                </label>

                <textarea
                    name="description"
                    rows="6"
                    class="form-control"
                ><?= esc($module['description']) ?></textarea>

            </div>

            <div class="form-group">

                <label>

                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        <?= $module['is_active'] ? 'checked' : '' ?>
                    >

                    Active Module

                </label>

            </div>

            <button
                type="submit"
                class="btn-primary btn-action"
            >
                Update Module
            </button>

        </form>

    </div>

</div>

<?= $this->endSection() ?>