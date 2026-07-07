<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>

<div class="auth-card">

    <h2>Create Account</h2>

    <p>
        Mulai perjalanan TOEFL Anda bersama TOEFLearn.
    </p>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= base_url('/register') ?>">

        <div class="form-group">

            <label class="form-label">
                Full Name
            </label>

            <input
                type="text"
                name="full_name"
                class="form-control"
                value="<?= old('full_name') ?>"
                required
            >

        </div>

        <div class="form-group">

            <label class="form-label">
                Email
            </label>

            <input
                type="email"
                name="email"
                class="form-control"
                value="<?= old('email') ?>"
                required
            >

        </div>

        <div class="form-group">

            <label class="form-label">
                Password
            </label>

            <input
                type="password"
                name="password"
                class="form-control"
                required
            >

        </div>

        <button class="btn btn-primary">
            Create Account
        </button>

    </form>

    <div class="auth-footer">

        Sudah punya akun?

        <a href="<?= base_url('/login') ?>">
            Login
        </a>

    </div>

</div>

<?= $this->endSection() ?>