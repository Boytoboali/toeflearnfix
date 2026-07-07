<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="dashboard-container">

    <div class="page-header">

        <div>

            <h2>
                User Management
            </h2>

            <p>
                Manage students and administrators
            </p>

        </div>

    </div>

    <div class="stats-grid">

        <div
            class="stat-card"
            style="
                text-align:center;
                padding:24px;
            "
        >

            <h3
                style="
                    font-size:42px;
                    font-weight:700;
                    margin:0 0 8px;
                "
            >
                <?= $totalUsers ?>
            </h3>

            <p>
                Total Users
            </p>

        </div>

        <div
            class="stat-card"
            style="
                text-align:center;
                padding:24px;
            "
        >

            <h3
                style="
                    font-size:42px;
                    font-weight:700;
                    margin:0 0 8px;
                "
            >
                <?= $totalStudents ?>
            </h3>

            <p>
                Students
            </p>

        </div>

        <div
            class="stat-card"
            style="
                text-align:center;
                padding:24px;
            "
        >

            <h3
                style="
                    font-size:42px;
                    font-weight:700;
                    margin:0 0 8px;
                "
            >
                <?= $totalAdmins ?>
            </h3>

            <p>
                Admins
            </p>

        </div>

        <div
            class="stat-card"
            style="
                text-align:center;
                padding:24px;
            "
        >

            <h3
                style="
                    font-size:42px;
                    font-weight:700;
                    margin:0 0 8px;
                "
            >
                <?= $verifiedUsers ?>
            </h3>

            <p>
                Verified Users
            </p>

        </div>

    </div>

    <div
        class="table-card"
        style="
            margin-top:24px;
        "
    >

        <input
            type="text"
            id="searchUser"
            class="form-control"
            placeholder="Search by name or email..."
        >

    </div>

    <div
        class="table-card"
        style="
            margin-top:24px;
            overflow-x:auto;
        "
    >

        <table
            style="
                width:100%;
                border-collapse:collapse;
            "
        >

            <thead>

                <tr
                    style="
                        border-bottom:1px solid #e5e7eb;
                    "
                >

                    <th
                        style="
                            text-align:left;
                            padding:18px 16px;
                        "
                    >
                        User
                    </th>

                    <th
                        style="
                            text-align:left;
                            padding:18px 16px;
                        "
                    >
                        Role
                    </th>

                    <th
                        style="
                            text-align:left;
                            padding:18px 16px;
                        "
                    >
                        Status
                    </th>

                    <th
                        style="
                            text-align:left;
                            padding:18px 16px;
                        "
                    >
                        Joined Date
                    </th>

                    <th
                        style="
                            text-align:left;
                            padding:18px 16px;
                        "
                    >
                        Simulations
                    </th>

                    <th
                        style="
                            text-align:left;
                            padding:18px 16px;
                        "
                    >
                        Action
                    </th>

                </tr>

            </thead>

            <tbody id="userTable">

                <?php if(empty($users)): ?>

                    <tr>

                        <td
                            colspan="6"
                            style="
                                text-align:center;
                                padding:60px;
                                color:#6b7280;
                            "
                        >

                            No users found.

                        </td>

                    </tr>

                <?php endif; ?>

                <?php foreach($users as $user): ?>

                <tr
                    style="
                        border-bottom:1px solid #f1f5f9;
                    "
                >

                    <td
                        style="
                            padding:18px 16px;
                            vertical-align:middle;
                        "
                    >

                        <div
                            style="
                                font-weight:600;
                                color:#111827;
                                margin-bottom:4px;
                            "
                        >
                            <?= esc($user['full_name']) ?>
                        </div>

                        <div
                            style="
                                font-size:13px;
                                color:#6b7280;
                            "
                        >
                            <?= esc($user['email']) ?>
                        </div>

                    </td>

                    <td
                        style="
                            padding:18px 16px;
                            vertical-align:middle;
                        "
                    >

                        <?php if(
                            strtolower($user['role_name'])
                            === 'admin'
                        ): ?>

                            <span
                                style="
                                    display:inline-block;
                                    padding:6px 12px;
                                    border-radius:999px;
                                    background:#e7efe7;
                                    color:#5e7d5e;
                                    font-size:12px;
                                    font-weight:600;
                                "
                            >
                                Admin
                            </span>

                        <?php else: ?>

                            <span
                                style="
                                    display:inline-block;
                                    padding:6px 12px;
                                    border-radius:999px;
                                    background:#f5f5f4;
                                    color:#5e7d5e;
                                    font-size:12px;
                                    font-weight:600;
                                "
                            >
                                Student
                            </span>

                        <?php endif; ?>

                    </td>

                    <td
                        style="
                            padding:18px 16px;
                            vertical-align:middle;
                        "
                    >

                        <?php if(
                            $user['status']
                            === 'active'
                        ): ?>

                            <span
                                style="
                                    color:#16a34a;
                                    font-weight:600;
                                "
                            >
                                Active
                            </span>

                        <?php else: ?>

                            <span
                                style="
                                    color:#dc2626;
                                    font-weight:600;
                                "
                            >
                                Inactive
                            </span>

                        <?php endif; ?>

                    </td>

                    <td
                        style="
                            padding:18px 16px;
                            vertical-align:middle;
                            color:#374151;
                        "
                    >

                        <?= date(
                            'd M Y',
                            strtotime(
                                $user['created_at']
                            )
                        ) ?>

                    </td>

                    <td
                        style="
                            padding:18px 16px;
                            vertical-align:middle;
                            font-weight:600;
                        "
                    >
                        0
                    </td>

                    <td
                        style="
                            padding:18px 16px;
                            vertical-align:middle;
                        "
                    >

                        <button
                            type="button"
                            class="editUserBtn"
                            data-id="<?= $user['id'] ?>"
                            data-name="<?= esc($user['full_name']) ?>"
                            data-email="<?= esc($user['email']) ?>"
                            data-role="<?= $user['role_id'] ?>"
                            data-status="<?= $user['status'] ?>"
                        >
                            Edit
                        </button>

                    </td>

                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

<div
    id="editUserModal"
    style="
        display:none;
        position:fixed;
        inset:0;
        background:rgba(0,0,0,.4);
        z-index:9999;
        align-items:center;
        justify-content:center;
    "
>

    <div
        style="
            width:500px;
            background:#fff;
            border-radius:16px;
            padding:24px;
        "
    >

        <h3
            style="
                margin-bottom:20px;
            "
        >
            Edit User
        </h3>

        <form
            id="editUserForm"
            method="POST"
        >

            <div class="form-group">

                <label>
                    Full Name
                </label>

                <input
                    type="text"
                    name="full_name"
                    id="edit_name"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label>
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    id="edit_email"
                    class="form-control"
                    required
                >

            </div>

            <div class="form-group">

                <label>
                    Role
                </label>

                <select
                    name="role_id"
                    id="edit_role"
                    class="form-control"
                >

                    <option value="1">
                        Admin
                    </option>

                    <option value="2">
                        Student
                    </option>

                </select>

            </div>

            <div class="form-group">

                <label>
                    Status
                </label>

                <select
                    name="status"
                    id="edit_status"
                    class="form-control"
                >

                    <option value="active">
                        Active
                    </option>

                    <option value="inactive">
                        Inactive
                    </option>

                </select>

            </div>

            <div
                style="
                    display:flex;
                    justify-content:flex-end;
                    gap:12px;
                    margin-top:24px;
                "
            >

                <button
                    type="button"
                    id="closeModal"
                    style="
                        min-width:120px;
                        padding:12px 20px;
                        border-radius:10px;
                        border:1px solid #d1d5db;
                        background:#ffffff;
                        color:#374151;
                        font-weight:600;
                        cursor:pointer;
                    "
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    style="
                        min-width:120px;
                        padding:12px 20px;
                        border:none;
                        border-radius:10px;
                        background:#5e7d5e;
                        color:#ffffff;
                        font-weight:600;
                        cursor:pointer;
                    "
                >
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>

<script>

document
    .getElementById(
        'searchUser'
    )
    .addEventListener(
        'keyup',
        function()
        {
            let value =
                this.value.toLowerCase();

            document
                .querySelectorAll(
                    '#userTable tr'
                )
                .forEach(
                    function(row)
                    {
                        row.style.display =
                            row.innerText
                                .toLowerCase()
                                .includes(value)
                                ? ''
                                : 'none';
                    }
                );
        }
    );

const modal =
    document.getElementById(
        'editUserModal'
    );

document
    .querySelectorAll(
        '.editUserBtn'
    )
    .forEach(
        function(button)
        {
            button.addEventListener(
                'click',
                function()
                {
                    document
                        .getElementById(
                            'edit_name'
                        )
                        .value =
                            this.dataset.name;

                    document
                        .getElementById(
                            'edit_email'
                        )
                        .value =
                            this.dataset.email;

                    document
                        .getElementById(
                            'edit_role'
                        )
                        .value =
                            this.dataset.role;

                    document
                        .getElementById(
                            'edit_status'
                        )
                        .value =
                            this.dataset.status;

                    document
                        .getElementById(
                            'editUserForm'
                        )
                        .action =
                            '/admin/users/update/' +
                            this.dataset.id;

                    modal.style.display =
                        'flex';
                }
            );
        }
    );

document
    .getElementById(
        'closeModal'
    )
    .addEventListener(
        'click',
        function()
        {
            modal.style.display =
                'none';
        }
    );

window.addEventListener(
    'click',
    function(e)
    {
        if(e.target === modal)
        {
            modal.style.display =
                'none';
        }
    }
);

</script>

<?= $this->endSection() ?>