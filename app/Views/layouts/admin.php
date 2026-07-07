<!DOCTYPE html>
<html lang="en">

<head>
    <?= view('partials/head') ?>
</head>

<body>

<div class="app-layout">

    <aside class="app-sidebar" id="adminSidebar">

        <div class="sidebar-header">

            <div class="logo-box">

                <div class="logo-icon">
                    <img
                        src="<?= base_url('assets/images/logo.png') ?>"
                        alt="TOEFLearn Logo"
                    >
                </div>

                <div class="logo-text">

                    <h2>TOEFLearn</h2>

                    <span>
                        Admin Panel
                    </span>

                </div>

            </div>

            <div class="user-mini-card mobile-user">

                <div class="user-avatar">
                    <?= strtoupper(substr(session('full_name') ?? 'A', 0, 1)) ?>
                </div>

                <div class="user-info">

                    <strong>
                        <?= session('full_name') ?>
                    </strong>

                    <span>
                        Administrator
                    </span>

                </div>

            </div>

            <button
                type="button"
                class="sidebar-toggle"
            >
                <i data-lucide="panel-left-close"></i>
            </button>

        </div>

        <div class="sidebar-section">

            <nav class="sidebar-nav">

                <a href="<?= base_url('/admin/dashboard') ?>">
                    <i data-lucide="layout-dashboard"></i>
                    <span>Dashboard</span>
                </a>

                <a href="<?= base_url('/admin/users') ?>">
                    <i data-lucide="users"></i>
                    <span>Users</span>
                </a>

                <a href="<?= base_url('/admin/modules') ?>">
                    <i data-lucide="book-open"></i>
                    <span>Learning Modules</span>
                </a>

                <a href="<?= base_url('/admin/question-bank') ?>">
                    <i data-lucide="database"></i>
                    <span>Question Bank</span>
                </a>

                <a href="<?= base_url('/admin/simulation') ?>">
                    <i data-lucide="rocket"></i>
                    <span>Simulation</span>
                </a>

                <a href="<?= base_url('/admin/achievements') ?>">
                    <i data-lucide="trophy"></i>
                    <span>Achievements</span>
                </a>

                <a href="<?= base_url('/admin/analytics') ?>">
                    <i data-lucide="bar-chart-3"></i>
                    <span>Analytics</span>
                </a>

                <a
                    href="<?= base_url('/logout') ?>"
                    id="logoutButton"
                >
                    <i data-lucide="log-out"></i>
                    <span>Logout</span>
                </a>

            </nav>

        </div>

        <div class="sidebar-footer">

            <div class="user-mini-card">

                <div class="user-avatar">
                    <?= strtoupper(substr(session('full_name') ?? 'A', 0, 1)) ?>
                </div>

                <div class="user-info">

                    <strong>
                        <?= session('full_name') ?>
                    </strong>

                    <span>
                        Administrator
                    </span>

                </div>

            </div>

        </div>

    </aside>

    <main class="app-content">

        <section class="page-content">

            <?= $this->renderSection('content') ?>

        </section>

    </main>

</div>

<!-- DELETE MODAL -->

<div
    id="deleteModal"
    class="modal-overlay"
>

    <div class="modal-box">

        <div class="modal-header">

            <div class="modal-icon">
                <i data-lucide="trash-2"></i>
            </div>

            <h3>
                Delete Confirmation
            </h3>

        </div>

        <p class="modal-text">
            Are you sure you want to delete this data?
        </p>

        <div class="modal-actions">

            <button
                type="button"
                class="btn-cancel"
                onclick="closeDeleteModal()"
            >
                Cancel
            </button>

            <a
                href="#"
                id="confirmDeleteBtn"
                class="btn-confirm-delete"
            >
                Delete
            </a>

        </div>

    </div>

</div>

<?= view('partials/scripts') ?>

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

<script>

function openDeleteModal(url)
{
    document.getElementById(
        'confirmDeleteBtn'
    ).href = url;

    document.getElementById(
        'deleteModal'
    ).classList.add('show');
}

function closeDeleteModal()
{
    document.getElementById(
        'deleteModal'
    ).classList.remove('show');
}

window.addEventListener(
    'click',
    function(e)
    {
        if (e.target.id === 'deleteModal')
        {
            closeDeleteModal();
        }
    }
);

</script>

</body>
</html>