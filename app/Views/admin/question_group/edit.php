<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">


<div class="page-header">

    <div
        style="
            display:flex;
            align-items:center;
            gap:15px;
        "
    >
        <a
            href="<?= base_url('/admin/question-bank') ?>"
            class="btn-back"
        >
            <i data-lucide="arrow-left"></i>
            Back
        </a>

        <h2 style="margin:0;">
            Edit Question Group
        </h2>



    </div>

</div>

<form
    method="POST"
    action="<?= base_url('/admin/question-group/update/' . $group['id']) ?>"
>

    <div class="table-card">

        <div class="form-group">

            <label class="form-label">
                Group Title
            </label>

            <input
                type="text"
                name="title"
                value="<?= esc($group['title']) ?>"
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
                rows="4"
                class="form-control"
            ><?= esc($group['description']) ?></textarea>

        </div>

        <div class="form-group">

            <label class="form-label">
                Status
            </label>

            <label
                style="
                    display:flex;
                    align-items:center;
                    gap:10px;
                    cursor:pointer;
                "
            >

                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    <?= $group['is_active'] ? 'checked' : '' ?>
                >

                Active

            </label>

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
