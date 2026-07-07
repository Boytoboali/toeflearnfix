<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">

    <div class="page-header">

        <div>

            <h2>
                Learning Modules
            </h2>

            <p>
                Manage TOEFL modules and their learning materials.
            </p>

        </div>

        <a
            href="<?= base_url('/admin/modules/create') ?>"
            class="btn-primary btn-action"
        >
            + Create Module
        </a>

    </div>

    <?php if(session()->getFlashdata('success')): ?>

        <div class="alert alert-success">

            <?= session()->getFlashdata('success') ?>

        </div>

    <?php endif; ?>

    <?php if(empty($modules)): ?>

        <div class="table-card">

            <div class="empty-state">

                <h3>
                    No Modules Found
                </h3>

                <p>
                    Start by creating your first learning module.
                </p>

            </div>

        </div>

    <?php else: ?>

        <?php foreach($modules as $module): ?>

            <details class="qb-category">

                <summary>

                    <div class="qb-title">

                        <span class="qb-arrow">
                            ▶
                        </span>

                        <div>

                            <strong>
                                <?= esc($module['title']) ?>
                            </strong>

                            <small
                                style="
                                    display:block;
                                    color:#64748b;
                                    margin-top:4px;
                                "
                            >
                                <?= count($materialsByModule[$module['id']] ?? []) ?>
                                Materials
                            </small>

                        </div>

                    </div>

                    <div
                        class="qb-actions"
                        onclick="event.stopPropagation();"
                    >

                        <a
                            href="<?= base_url('/admin/modules/edit/' . $module['id']) ?>"
                            class="btn-table btn-edit btn-small"
                        >
                            Edit
                        </a>

                        <button
                            type="button"
                            class="btn-table btn-delete btn-small"
                            onclick="openDeleteModal('<?= base_url('/admin/modules/delete/' . $module['id']) ?>')"
                        >
                            Delete
                        </button>

                    </div>

                </summary>

                <div class="qb-category-body">

                    <p
                        style="
                            margin-bottom:20px;
                            color:#64748b;
                        "
                    >
                        <?= esc($module['description']) ?>
                    </p>

                    <?php if(!empty($materialsByModule[$module['id']])): ?>

                        <div class="table-responsive">

                            <table class="admin-table">

                                <thead>

                                    <tr>

                                        <th>
                                            Material
                                        </th>

                                        <th width="120">
                                            Duration
                                        </th>

                                        <th width="120">
                                            Status
                                        </th>

                                        <th
                                            width="300"
                                            style="text-align:center;"
                                        >
                                            Actions
                                        </th>

                                    </tr>

                                </thead>

                                <tbody>

                                    <?php foreach($materialsByModule[$module['id']] as $material): ?>

                                        <tr>

                                            <td>

                                                <strong>
                                                    <?= esc($material['title']) ?>
                                                </strong>

                                            </td>

                                            <td>

                                                <?= $material['estimated_minutes'] ?>
                                                min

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

                                            <td
                                                style="
                                                    text-align:center;
                                                "
                                            >

                                                <div
                                                    style="
                                                        display:flex;
                                                        justify-content:center;
                                                        gap:8px;
                                                    "
                                                >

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

                                                    <button
                                                        type="button"
                                                        class="btn-table btn-delete"
                                                        onclick="openDeleteModal('<?= base_url('/admin/materials/delete/' . $material['id']) ?>')"
                                                    >
                                                        Delete
                                                    </button>

                                                </div>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                    <?php else: ?>

                        <div class="empty-state">

                            <h3>
                                No Materials
                            </h3>

                            <p>
                                This module does not have any materials yet.
                            </p>

                        </div>

                    <?php endif; ?>

                    <div style="margin-top:20px;">

                        <a
                            href="<?= base_url('/admin/materials/create/' . $module['id']) ?>"
                            class="btn-primary btn-action"
                        >
                            + Add Material
                        </a>

                    </div>

                </div>

            </details>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

<?= $this->endSection() ?>