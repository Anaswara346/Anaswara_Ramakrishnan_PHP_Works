<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<section class="dashboard-section">

    <h1>Welcome, Admin!</h1>
    <p>Manage your events and participants from here.</p>

    <section class="admin-statistics">

        <div class="admin-stat-card">
            <h3>Total Events</h3>
            <p><?= (int) $statistics['total_events'] ?></p>
            <a href="/events">View Events</a>
        </div>

        <div class="admin-stat-card">
            <h3>Total Participants</h3>
            <p><?= (int) $statistics['total_participants'] ?></p>
            <a href="/events">View Participants</a>
        </div>

        <div class="admin-stat-card">
            <h3>Total Registrations</h3>
            <p><?= (int) $statistics['total_registrations'] ?></p>
            <a href="/admin/registrations">View Registrations</a>
        </div>

        <div class="admin-stat-card">
            <h3>Pending Bookings</h3>
            <p><?= (int) $statistics['pending_bookings'] ?></p>
            <a href="/admin/registrations">Review Bookings</a>
        </div>

    </section>

    <section class="dashboard-section">

        <div class="dashboard-section-header">
            <h2>Pending Booking Notifications</h2>

            <a href="/admin/registrations">
                Manage All Bookings
            </a>
        </div>

        <?php if (!empty($pendingBookings)): ?>

            <div class="pending-booking-list">

                <?php foreach ($pendingBookings as $booking): ?>

                    <div class="pending-booking-item">

                        <div class="pending-booking-info">

                            <h3>
                                <?= htmlspecialchars($booking['participant_name']) ?>
                            </h3>

                            <p>
                                Event:
                                <?= htmlspecialchars($booking['event_name']) ?>
                            </p>

                            <small>
                                Event Date:
                                <?= date('d M Y', strtotime($booking['event_date'])) ?>
                            </small>

                        </div>

                        <div class="pending-booking-action">

                            <span class="status-badge status-pending">
                                Pending
                            </span>

                            <a href="/admin/registrations" class="btn btn-edit">
                                Review
                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <p class="no-pending-bookings">
                No pending bookings. All registrations are reviewed.
            </p>

        <?php endif; ?>

    </section>

        <?php
            $confirmed = (int) $bookingSummary['confirmed'];
            $pending = (int) $bookingSummary['pending'];
            $cancelled = (int) $bookingSummary['cancelled'];

            $totalBookings = $confirmed + $pending + $cancelled;

            $confirmedPercentage = $totalBookings > 0
                ? round(($confirmed / $totalBookings) * 100)
                : 0;

            $pendingPercentage = $totalBookings > 0
                ? round(($pending / $totalBookings) * 100)
                : 0;

            $cancelledPercentage = $totalBookings > 0
                ? round(($cancelled / $totalBookings) * 100)
                : 0;
        ?>

        <section class="dashboard-section">

            <div class="dashboard-section-header">
                <h2>Booking Status Summary</h2>
                <span>Total: <?= $totalBookings ?> Bookings</span>
            </div>

            <div class="booking-chart">

                <!-- Confirmed -->
                <div class="booking-chart-item">

                    <div class="booking-chart-info">
                        <span>Confirmed</span>
                        <strong><?= $confirmed ?> (<?= $confirmedPercentage ?>%)</strong>
                    </div>

                    <div class="booking-chart-bar">
                        <div class="booking-chart-fill confirmed-fill"
                            style="width: <?= $confirmedPercentage ?>%;">
                        </div>
                    </div>

                </div>

                <!-- Pending -->
                <div class="booking-chart-item">

                    <div class="booking-chart-info">
                        <span>Pending</span>
                        <strong><?= $pending ?> (<?= $pendingPercentage ?>%)</strong>
                    </div>

                    <div class="booking-chart-bar">
                        <div class="booking-chart-fill pending-fill"
                            style="width: <?= $pendingPercentage ?>%;">
                        </div>
                    </div>

                </div>

                <!-- Cancelled -->
                <div class="booking-chart-item">

                    <div class="booking-chart-info">
                        <span>Cancelled</span>
                        <strong><?= $cancelled ?> (<?= $cancelledPercentage ?>%)</strong>
                    </div>

                    <div class="booking-chart-bar">
                        <div class="booking-chart-fill cancelled-fill"
                            style="width: <?= $cancelledPercentage ?>%;">
                        </div>
                    </div>

                </div>

            </div>

        </section>

   
    <section class="dashboard-section activity-section">

    <div class="section-heading">
        <h2>Recent Activity</h2>
        <p>Latest actions performed in the system</p>
    </div>

    <?php if (!empty($recentActivities)): ?>

        <div class="activity-list">

            <?php foreach ($recentActivities as $activity): ?>

                <div class="activity-item">

                    <div class="activity-icon">

                        <?php
                        $icon = '•';

                        switch ($activity['activity_type']) {
                            case 'registration_created':
                                $icon = '+';
                                break;

                            case 'booking_confirmed':
                                $icon = '✓';
                                break;

                            case 'booking_cancelled':
                                $icon = '×';
                                break;

                            case 'attendance_marked':
                                $icon = 'A';
                                break;
                        }
                        ?>

                        <?= htmlspecialchars($icon) ?>

                    </div>

                    <div class="activity-content">

                        <div class="activity-top">

                            <strong>
                                <?= htmlspecialchars(
                                    ucwords(str_replace('_', ' ', $activity['activity_type']))
                                ) ?>
                            </strong>

                            <span class="activity-time">
                                <?= date(
                                    'd M Y, h:i A',
                                    strtotime($activity['created_at'])
                                ) ?>
                            </span>

                        </div>

                        <p>
                            <?= htmlspecialchars($activity['description']) ?>
                        </p>

                        <?php if (!empty($activity['registration_id'])): ?>

                            <div class="activity-details">
                                <span>
                                    Registration #<?= (int)$activity['registration_id'] ?>
                                </span>

                                <?php if (!empty($activity['event_name'])): ?>
                                    <span>
                                        <?= htmlspecialchars($activity['event_name']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                        <?php endif; ?>

                        <?php if (!empty($activity['user_name'])): ?>

                            <small class="activity-user">
                                By <?= htmlspecialchars($activity['user_name']) ?>
                            </small>

                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <p class="empty-message">No recent activities available.</p>

    <?php endif; ?>

</section>
 
    <section class="dashboard-section">

        <div class="dashboard-section-header">
            <h2>Recent Registrations</h2>

            <a href="/admin/registrations">
                View All
            </a>
        </div>

        <div class="table-container">

            <table class="dashboard-table">

                <thead>
                    <tr>
                        <th>Registration ID</th>
                        <th>Participant</th>
                        <th>Event</th>
                        <th>Booking Status</th>
                        <th>Registered At</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($recentRegistrations)): ?>

                        <?php foreach ($recentRegistrations as $registration): ?>

                            <tr>

                                <td>
                                    <?= (int) $registration['registration_id'] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($registration['participant_name']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($registration['event_name']) ?>
                                </td>

                                <td>
                                    <span class="status-badge status-<?= htmlspecialchars($registration['booking_status']) ?>">
                                        <?= ucfirst(htmlspecialchars($registration['booking_status'])) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= date(
                                        'd M Y, h:i A',
                                        strtotime($registration['registered_at'])
                                    ) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5">
                                No registrations found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

     
    
    
<section class="dashboard-section">

    <div class="dashboard-section-header">
        <h2>Upcoming Events</h2>
        <a href="/events">View All Events</a>
    </div>

    <div class="table-container">

        <table class="dashboard-table">

            <thead>
                <tr>
                    <th>Event Name</th>
                    <th>Date</th>
                    <th>Start Time</th>
                    <th>Venue</th>
                    <th>Capacity</th>
                    <th>Booked Seats</th>
                    <th>Available Seats</th>
                    <th>Occupancy</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($upcomingEvents)): ?>

                    <?php foreach ($upcomingEvents as $event): ?>

                        <?php
                            $capacity = (int) $event['capacity'];

                            $bookedSeats = (int) $event['booked_seats'];

                            $availableSeats = max(
                                0,
                                $capacity - $bookedSeats
                            );

                            $occupancyPercentage = $capacity > 0
                                ? min(100, round(
                                    ($bookedSeats / $capacity) * 100
                                ))
                                : 0;

                            $isAlmostFull = $occupancyPercentage >= 90;
                        ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($event['event_name']) ?>
                            </td>

                            <td>
                                <?= date('d M Y', strtotime($event['event_date'])) ?>
                            </td>

                            <td>
                                <?= date('h:i A', strtotime($event['start_time'])) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($event['venue']) ?>
                            </td>

                            <td>
                                <?= $capacity ?>
                            </td>

                            <td>
                                <?= $bookedSeats ?>
                            </td>

                            <td>
                                <strong><?= $availableSeats ?></strong>
                            </td>

                            <td>

                                <div class="occupancy-container">

                                    <div class="occupancy-bar">

                                        <div
                                            class="occupancy-fill <?= $isAlmostFull ? 'occupancy-warning' : '' ?>"
                                            style="width: <?= $occupancyPercentage ?>%;">
                                        </div>

                                    </div>

                                    <span>
                                        <?= $occupancyPercentage ?>%
                                    </span>

                                </div>

                                <?php if ($isAlmostFull): ?>

                                    <span class="almost-full-label">
                                        Almost Full
                                    </span>

                                <?php endif; ?>

                            </td>

                        <td>
                            <div class="event-actions">

                                <a
                                    href="/events/edit?id=<?= (int) $event['event_id'] ?>"
                                    class="btn btn-edit">
                                    Edit
                                </a>

                                <a
                                    href="/admin/attendance?event_id=<?= (int) $event['event_id'] ?>"
                                    class="btn btn-view">
                                    Manage Attendance
                                </a>

                            </div>
                        </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9">
                            No upcoming events found.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>


    <div class="dashboard-grid">

        <div class="dashboard-card">
            <h3>Manage Events</h3>
            <p>Create, update and delete events.</p>
            <a href="/events" class="btn">View Events</a>
        </div>

        <div class="dashboard-card">
            <h3>Create Event</h3>
            <p>Organize a new event.</p>
            <a href="/events/create" class="btn">Create Event</a>
        </div>

        <div class="dashboard-card">
            <h3>Registrations</h3>
            <p>View and manage participant registrations.</p>
            <a href="/admin/registrations" class="btn">View Registrations</a>
        </div>

    </div>

</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>