<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">


<div class="page-header">

    <h2>
        Manage Explanation
    </h2>

</div>

<div class="table-card">

    <form
        method="POST"
        action="<?= base_url('/admin/material-content/save/' . $material['id']) ?>"
    >

        <div class="form-group">

            <label class="form-label">
                Explanation
            </label>

            <textarea
                name="explanation"
                rows="15"
                class="form-control"
            ><?= esc($content['explanation'] ?? '') ?></textarea>

        </div>

        <button
            type="submit"
            class="btn btn-primary"
        >
            Save Explanation
        </button>

    </form>

</div>


</div>

<?= $this->endSection() ?>
