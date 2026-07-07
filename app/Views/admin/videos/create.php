<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">


<div class="page-header">

    <h2>Create Learning Video</h2>

</div>

<div class="table-card">

    <form
        method="POST"
        action="<?= base_url('/admin/videos/store') ?>"
    >

        <div class="form-group">

            <label class="form-label">
                Material
            </label>

            <select
                name="material_id"
                class="form-control"
                required
            >

                <option value="">
                    Select Material
                </option>

                <?php foreach ($materials as $material): ?>

                    <option value="<?= $material['id'] ?>">

                        <?= esc($material['title']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="form-group">

            <label class="form-label">
                Video Title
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
                Video Type
            </label>

            <select
                name="video_type"
                class="form-control"
                required
            >

                <option value="youtube">
                    YouTube
                </option>

                <option value="upload">
                    Upload
                </option>

            </select>

        </div>

        <div class="form-group">

            <label class="form-label">
                Video URL
            </label>

            <input
                type="text"
                name="video_url"
                class="form-control"
                required
            >

        </div>

        <div class="form-group">

            <label class="form-label">
                Duration (Seconds)
            </label>

            <input
                type="number"
                name="duration_seconds"
                value="0"
                class="form-control"
            >

        </div>

        <button class="btn btn-primary">

            Create Video

        </button>

    </form>

</div>


</div>

<?= $this->endSection() ?>
