<!DOCTYPE html>
<html lang="en">

<head>
    <?= view('partials/head') ?>
</head>

<body>

<header class="public-navbar">

    <div class="container">

        <div class="navbar-wrapper">

            <a href="<?= base_url('/') ?>" class="brand-logo">

                <div class="logo-icon">
                    <img
                        src="<?= base_url('assets/images/logo.png') ?>"
                        alt="TOEFLearn Logo"
                    >
                </div>

                <div>

                    <h2>TOEFLearn</h2>

                    <span>
                        Learn • Practice • Achieve
                    </span>

                </div>

            </a>

            <nav class="public-nav">

                <a href="#home">
                    Home
                </a>

                <a href="#features">
                    Features
                </a>

                <a href="#journey">
                    Learning Path
                </a>

                <a href="#faq">
                    FAQ
                </a>

                <a href="#about">
                    About
                </a>

            </nav>

            <div class="public-actions">

                <a
                    href="<?= base_url('/login') ?>"
                    class="btn-outline"
                >
                    Login
                </a>

                <a
                    href="<?= base_url('/register') ?>"
                    class="btn-primary"
                >
                    Register
                </a>

            </div>

        </div>

    </div>

</header>

<main>

    <?= $this->renderSection('content') ?>

</main>

<?= view('partials/scripts') ?>

</body>

</html>