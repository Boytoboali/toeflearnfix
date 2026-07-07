<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">

    <div class="page-header">

        <div>

            <h2>
                Question Bank
            </h2>

            <p>
                Manage TOEFL question bank structure.
            </p>

        </div>

    </div>

    <?php foreach ($categories as $category): ?>

        <details
            class="qb-category"
        >

            <summary>

                <div class="qb-title">

                    <i
                        data-lucide="chevron-right"
                        class="qb-icon"
                    ></i>

                    <span>
                        <?= esc($category['title']) ?>
                    </span>

                </div>

            </summary>

            <div class="qb-category-body">

                <?php foreach ($groups as $group): ?>

                    <?php if ($group['category_id'] != $category['id']) continue; ?>

                    <details
                        class="qb-group"
                    >

                        <summary>

                            <div class="qb-title">

                                <i
                                    data-lucide="chevron-right"
                                    class="qb-icon"
                                ></i>

                                <span>
                                    <?= esc($group['title']) ?>
                                </span>

                            </div>

                            <div
                                class="qb-actions"
                                onclick="event.stopPropagation();"
                            >

                                <a
                                    href="<?= base_url('/admin/question-group/edit/' . $group['id']) ?>"
                                    class="btn-table btn-edit btn-small"
                                >
                                    Edit
                                </a>

                                <a
                                    href="#"
                                    class="btn-table btn-delete btn-small"
                                    onclick="event.stopPropagation();
                                    openDeleteModal(
                                        '<?= base_url('/admin/question-group/delete/' . $group['id']) ?>'
                                    );
                                    return false;"
                                >
                                    Delete
                                </a>

                                <a
                                    href="<?= base_url('/admin/question-material/create/' . $group['id']) ?>"
                                    class="btn-primary btn-small"
                                >
                                    + Material
                                </a>

                            </div>

                        </summary>

                        <div class="qb-material-list">

                            <?php foreach ($materials as $material): ?>

                                <?php if ($material['group_id'] != $group['id']) continue; ?>

                                <div class="qb-material">

                                    <div>

                                        <?= esc($material['title']) ?>

                                    </div>

                                    <div
                                        class="qb-actions"
                                        onclick="event.stopPropagation();"
                                    >

                                        <a
                                            href="<?= base_url('/admin/question-bank/material/' . $material['id']) ?>"
                                            class="btn-primary btn-small"
                                        >
                                            Open
                                        </a>

                                        <a
                                            href="<?= base_url('/admin/question-material/edit/' . $material['id']) ?>"
                                            class="btn-table btn-edit btn-small"
                                        >
                                            Edit
                                        </a>

                                        <a
                                            href="#"
                                            class="btn-table btn-delete btn-small"
                                            onclick="event.stopPropagation();
                                            openDeleteModal(
                                                '<?= base_url('/admin/question-material/delete/' . $material['id']) ?>'
                                            );
                                            return false;"
                                        >
                                            Delete
                                        </a>

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        </div>

                    </details>

                <?php endforeach; ?>

            </div>

        </details>

    <?php endforeach; ?>

</div>

<?= $this->endSection() ?>