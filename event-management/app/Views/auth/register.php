<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="form-section">

    <h1>Create Account</h1>

    <p>Register to participate in upcoming events.</p>

    <?php if (isset($_SESSION['error'])): ?>

        <div class="alert alert-error">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>

    <form action="/register" method="POST">

        <div class="form-group">
            <label>Full Name</label>

            <input
                type="text"
                name="name"
                required
            >
        </div>

        <div class="form-group">
            <label>Email Address</label>

            <input
                type="email"
                name="email"
                required
            >
        </div>

        <div class="form-group">
            <label>Password</label>

            <input
                type="password"
                name="password"
                minlength="8"
                required
            >
        </div>

        <button type="submit" class="btn">
            Register
        </button>

    </form>

</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>