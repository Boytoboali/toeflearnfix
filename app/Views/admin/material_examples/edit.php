<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">


<div class="page-header">

    <h2>
        Edit Example
    </h2>

</div>

<div class="table-card">

    <form
        method="POST"
        action="<?= base_url('/admin/material-examples/update/' . $example['id']) ?>"
    >

        <div class="form-group">

            <label class="form-label">
                Example
            </label>

            <textarea
                name="example_text"
                rows="5"
                class="form-control"
                required
            ><?= esc($example['example_text']) ?></textarea>

        </div>

        <div class="form-group">

            <label class="form-label">
                Sort Order
            </label>

            <input
                type="number"
                name="sort_order"
                value="<?= $example['sort_order'] ?>"
                class="form-control"
            >

        </div>

        <button
            type="submit"
            class="btn btn-primary"
        >
            Update Example
        </button>

    </form>

</div>


</div>

<?= $this->endSection() ?>
