<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container attendance-result-page">

    <div class="attendance-result-card">

        <?php if ($status === 'success'): ?>

            <div class="attendance-result-icon success">
                <i class="fa-solid fa-check"></i>
            </div>

            <h2>Attendance Recorded!</h2>

            <p>
                <?= htmlspecialchars($message) ?>
            </p>

        <?php else: ?>

            <div class="attendance-result-icon error">
                <i class="fa-solid fa-xmark"></i>
            </div>

            <h2>Attendance Not Recorded</h2>

            <p>
                <?= htmlspecialchars($message) ?>
            </p>

        <?php endif; ?>

        <a href="/dashboard" class="btn btn-primary">
            Go to Dashboard
        </a>

    </div>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>