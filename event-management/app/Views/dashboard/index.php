<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="dashboard-section">

    <h1>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h1>

    <p>Welcome to your participant dashboard.</p>

    <div class="dashboard-grid">

        <div class="dashboard-card">
            <h3>Explore Events</h3>
            <p>Discover upcoming events and workshops.</p>
            <a href="/events" class="btn">View Events</a>
        </div>

        <div class="dashboard-card">
            <h3>My Registrations</h3>
            <p>View your event bookings and registration status.</p>
            <a href="/my-registrations" class="btn">My Registrations</a>
        </div>

    </div>

</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
