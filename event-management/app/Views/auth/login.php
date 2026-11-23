<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="form-section">

    <h1>Login</h1>

    <p>Login to your Gatherly account.</p>

    <?php if (isset($_SESSION['success'])): ?>

        <div class="alert alert-success">
            <?= htmlspecialchars($_SESSION['success']) ?>
        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>

        <div class="alert alert-error">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>

    <form action="/login" method="POST">

        <div class="form-group">

            <label>Email Address</label>

            <input
                type="email"
                name="email"
                placeholder="Enter your email"
                required
            >

        </div>

        <div class="form-group">

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Enter your password"
                required
            >

        </div>

        <button type="submit" class="btn">
            Login
        </button>

    </form>

    <p class="auth-link">
        Don't have an account?
        <a href="/register">Register here</a>
    </p>

</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>