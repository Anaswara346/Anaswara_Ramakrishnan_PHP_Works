
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php
$activeFilter = $_GET['status'] ?? 'all';

$allowedFilters = ['all', 'confirmed', 'pending', 'cancelled'];

if (!in_array($activeFilter, $allowedFilters, true)) {
    $activeFilter = 'all';
}

$filteredRegistrations = array_filter(
    $registrations,
    function ($registration) use ($activeFilter) {
        return $activeFilter === 'all' ||
            $registration['booking_status'] === $activeFilter;
    }
);

$statusColors = [
    'confirmed' => 'confirmed',
    'pending' => 'pending',
    'cancelled' => 'cancelled'
];
?>

<div class="container my-registrations-page">

    <div class="page-heading">
        <div>
            <span class="page-eyebrow">YOUR ACTIVITY</span>
            <h2>My Registrations</h2>
            <p>Keep track of your event bookings and tickets.</p>
        </div>
    </div>

    <!-- Registration Summary -->

    <div class="registration-overview">

        <div class="overview-card">
            <span class="overview-label">Total Bookings</span>
            <h3><?= $registrationSummary['total'] ?></h3>
            <span class="overview-caption">All registrations</span>
        </div>

        <div class="overview-card confirmed-card">
            <span class="overview-label">Confirmed</span>
            <h3><?= $registrationSummary['confirmed'] ?></h3>
            <span class="overview-caption">Approved bookings</span>
        </div>

        <div class="overview-card pending-card">
            <span class="overview-label">Pending</span>
            <h3><?= $registrationSummary['pending'] ?></h3>
            <span class="overview-caption">Awaiting approval</span>
        </div>

        <div class="overview-card cancelled-card">
            <span class="overview-label">Cancelled</span>
            <h3><?= $registrationSummary['cancelled'] ?></h3>
            <span class="overview-caption">Cancelled bookings</span>
        </div>

    </div>

    <!-- Filters -->

    <div class="registration-toolbar">

        <div>
            <h3>Your Bookings</h3>
            <p>View and manage your event registrations.</p>
        </div>

        <div class="registration-filters">

            <?php
            $filters = [
                'all' => 'All',
                'confirmed' => 'Confirmed',
                'pending' => 'Pending',
                'cancelled' => 'Cancelled'
            ];
            ?>

            <?php foreach ($filters as $key => $label): ?>

                <a
                    href="/my-registrations?status=<?= $key ?>"
                    class="<?= $activeFilter === $key ? 'active' : '' ?>"
                >
                    <?= $label ?>
                </a>

            <?php endforeach; ?>

        </div>

    </div>

    <!-- Registration Cards -->

    <?php if (empty($filteredRegistrations)): ?>

        <div class="registration-empty">

            <div class="empty-icon">
                <i class="fa-regular fa-calendar-xmark"></i>
            </div>

            <h3>
                <?= empty($registrations)
                    ? 'No Registrations Yet'
                    : 'No ' . ucfirst($activeFilter) . ' Bookings' ?>
            </h3>

            <p>
                <?= empty($registrations)
                    ? 'Explore upcoming events and register for something interesting.'
                    : 'There are no registrations matching this filter.' ?>
            </p>

            <?php if (empty($registrations)): ?>
                <a href="/events" class="btn">Explore Events</a>
            <?php else: ?>
                <a href="/my-registrations" class="btn">View All Bookings</a>
            <?php endif; ?>

        </div>

    <?php else: ?>

        <div class="registration-card-list">

            <?php foreach ($filteredRegistrations as $registration): ?>

                <article class="event-registration-card">

                    <div class="registration-card-main">

                        <div class="registration-event-info">

                            <span class="registration-reference">
                                BOOKING #<?= (int) $registration['registration_id'] ?>
                            </span>

                            <h3>
                                <?= htmlspecialchars($registration['event_name']) ?>
                            </h3>

                            <div class="registration-event-details">

                                <span>
                                    <i class="fa-regular fa-calendar"></i>

                                    <?= date(
                                        'd M Y',
                                        strtotime($registration['event_date'])
                                    ) ?>
                                </span>

                                <span>
                                    <i class="fa-regular fa-clock"></i>

                                    <?= date(
                                        'h:i A',
                                        strtotime($registration['start_time'])
                                    ) ?>

                                    <?php if (!empty($registration['end_time'])): ?>
                                        -
                                        <?= date(
                                            'h:i A',
                                            strtotime($registration['end_time'])
                                        ) ?>
                                    <?php endif; ?>
                                </span>

                                <span>
                                    <i class="fa-solid fa-location-dot"></i>

                                    <?= htmlspecialchars($registration['venue']) ?>
                                </span>

                            </div>

                        </div>

                        <div class="registration-status-group">

                            <span class="booking-status <?= $statusColors[$registration['booking_status']] ?? '' ?>">
                                <?= ucfirst($registration['booking_status']) ?>
                            </span>

                            <span class="attendance-info">
                                Attendance:
                                <?= htmlspecialchars(
                                    ucwords(
                                        str_replace(
                                            '_',
                                            ' ',
                                            $registration['attendance_status']
                                        )
                                    )
                                ) ?>
                            </span>

                        </div>

                    </div>

                    <div class="registration-card-footer">

                        <span class="registered-date">
                            Registered on
                            <?= date(
                                'd M Y',
                                strtotime($registration['registered_at'])
                            ) ?>
                        </span>

                        <?php if ($registration['booking_status'] === 'confirmed'): ?>

                            <a
                                href="/my-tickets/view?id=<?= (int) $registration['registration_id'] ?>"
                                class="ticket-button"
                            >
                                <i class="fa-solid fa-ticket"></i>
                                View Ticket
                            </a>

                        <?php elseif ($registration['booking_status'] === 'pending'): ?>

                            <span class="booking-message">
                                Awaiting confirmation
                            </span>

                        <?php else: ?>

                            <span class="booking-message">
                                Booking cancelled
                            </span>

                        <?php endif; ?>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
