<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">


<div class="page-header">

    <div>

        <h2>
            Learning Materials
        </h2>

        <p>
            Manage learning materials.
        </p>

    </div>

    <a
        href="<?= base_url('/admin/materials/create') ?>"
        class="btn-primary btn-action"
    >
        + Create Material
    </a>

</div>

<?php if(session()->getFlashdata('success')): ?>

    <div class="alert alert-success">

        <?= session()->getFlashdata('success') ?>

    </div>

<?php endif; ?>

<div class="table-card">

    <?php if(empty($materials)): ?>

        <div class="empty-state">

            <h3>
                No Materials Found
            </h3>

            <p>
                Create your first material.
            </p>

        </div>

    <?php else: ?>

        <div class="table-responsive">

            <table class="admin-table">

                <thead>

                    <tr>

                        <th>Module</th>
                        <th>Title</th>
                        <th>Duration</th>
                        <th>Sort</th>
                        <th>Status</th>
                        <th width="280">Action</th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach($materials as $material): ?>

                        <tr>

                            <td>
                                <?= esc($material['module_title']) ?>
                            </td>

                            <td>
                                <?= esc($material['title']) ?>
                            </td>

                            <td>
                                <?= $material['estimated_minutes'] ?> min
                            </td>

                            <td>
                                <?= $material['sort_order'] ?>
                            </td>

                            <td>

                                <?php if($material['is_active']): ?>

                                    <span class="status-badge success">
                                        Active
                                    </span>

                                <?php else: ?>

                                    <span class="status-badge danger">
                                        Inactive
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>

                                <div class="table-actions">

                                    <a
                                        href="<?= base_url('/admin/materials/' . $material['id']) ?>"
                                        class="btn-table"
                                    >
                                        Manage
                                    </a>

                                    <a
                                        href="<?= base_url('/admin/materials/edit/' . $material['id']) ?>"
                                        class="btn-table btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <a
                                        href="<?= base_url('/admin/materials/delete/' . $material['id']) ?>"
                                        class="btn-table btn-delete"
                                        onclick="return confirm('Delete material?')"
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
