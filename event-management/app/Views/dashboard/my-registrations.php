<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container">
    <div class="page-heading">
        <h2>My Registrations</h2>
        <p>View and track all your event registrations.</p>
    </div>

    <?php if (empty($registrations)): ?>

        <div class="empty-state">
            <h3>No Registrations Yet</h3>
            <p>You haven't registered for any events.</p>
            <a href="/events" class="btn">Explore Events</a>
        </div>

    <?php else: ?>

        <div class="registration-summary">
            <h3>Total Registrations: <?= count($registrations) ?></h3>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Venue</th>
                        <th>Booking Status</th>
                        <th>Attendance</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($registrations as $registration): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($registration['event_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($registration['event_date']) ?>
                            </td>

                            <td>
                                <?= date('h:i A', strtotime($registration['start_time'])) ?>

                                <?php if (!empty($registration['end_time'])): ?>
                                    -
                                    <?= date('h:i A', strtotime($registration['end_time'])) ?>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($registration['venue']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(ucfirst($registration['booking_status'])) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(ucwords(str_replace('_', ' ', $registration['attendance_status']))) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
