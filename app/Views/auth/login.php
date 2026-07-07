<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>

<div class="auth-card">

    <h2>Welcome Back</h2>

    <p>
        Login ke akun TOEFLearn Anda.
    </p>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= base_url('/login') ?>">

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
            Login
        </button>

    </form>

    <div class="auth-footer">

        Belum punya akun?

        <a href="<?= base_url('/register') ?>">
            Register
        </a>

    </div>

</div>

<?= $this->endSection() ?>