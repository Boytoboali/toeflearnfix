<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">


<div class="page-header">

    <h2>Edit Learning Video</h2>

</div>

<div class="table-card">

    <form
        method="POST"
        action="<?= base_url('/admin/videos/update/' . $video['id']) ?>"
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

                <?php foreach ($materials as $material): ?>

                    <option
                        value="<?= $material['id'] ?>"
                        <?= $material['id'] == $video['material_id'] ? 'selected' : '' ?>
                    >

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
                value="<?= esc($video['title']) ?>"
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

                <option
                    value="youtube"
                    <?= $video['video_type'] == 'youtube' ? 'selected' : '' ?>
                >
                    YouTube
                </option>

                <option
                    value="upload"
                    <?= $video['video_type'] == 'upload' ? 'selected' : '' ?>
                >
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
                value="<?= esc($video['video_url']) ?>"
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
                value="<?= $video['duration_seconds'] ?>"
                class="form-control"
            >

        </div>

        <button class="btn btn-primary">

            Update Video

        </button>

    </form>

</div>


</div>

<?= $this->endSection() ?>
