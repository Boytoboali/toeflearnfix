<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">

    <div class="page-header">

        <div>

            <h2>
                Create Learning Module
            </h2>

            <p>
                Add a new TOEFL learning module.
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
            action="<?= base_url('/admin/modules/store') ?>"
        >

            <div class="form-group">

                <label class="form-label">
                    Module Title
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
                    rows="6"
                    class="form-control"
                ></textarea>

            </div>

            <div class="form-group">

                <label>

                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        checked
                    >

                    Active Module

                </label>

            </div>

            <button
                type="submit"
                class="btn btn-primary"
            >
                Create Module
            </button>

        </form>

    </div>

</div>

<?= $this->endSection() ?>