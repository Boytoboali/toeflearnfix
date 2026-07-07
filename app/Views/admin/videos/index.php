<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">


<div class="page-header">

    <div>

        <h2>
            Learning Videos
        </h2>

        <p>
            Manage learning videos.
        </p>

    </div>

    <a
        href="<?= base_url('/admin/videos/create') ?>"
        class="btn-primary btn-action"
    >
        + Create Video
    </a>

</div>

<?php if(session()->getFlashdata('success')): ?>

    <div class="alert alert-success">

        <?= session()->getFlashdata('success') ?>

    </div>

<?php endif; ?>

<div class="table-card">

    <?php if(empty($videos)): ?>

        <div class="empty-state">

            <h3>
                No Videos Found
            </h3>

            <p>
                Create your first learning video.
            </p>

        </div>

    <?php else: ?>

        <div class="table-responsive">

            <table class="admin-table">

                <thead>

                    <tr>

                        <th>Material</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Duration</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach($videos as $video): ?>

                        <tr>

                            <td>
                                <?= esc($video['material_title']) ?>
                            </td>

                            <td>
                                <?= esc($video['title']) ?>
                            </td>

                            <td>
                                <?= esc($video['video_type']) ?>
                            </td>

                            <td>
                                <?= $video['duration_seconds'] ?> sec
                            </td>

                            <td>

                                <div class="table-actions">

                                    <a
                                        href="<?= base_url('/admin/videos/edit/' . $video['id']) ?>"
                                        class="btn-table btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <a
                                        href="<?= base_url('/admin/videos/delete/' . $video['id']) ?>"
                                        class="btn-table btn-delete"
                                        onclick="return confirm('Delete video?')"
                                    >
                                        Delete
                                    </a>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>


</div>

<?= $this->endSection() ?>
