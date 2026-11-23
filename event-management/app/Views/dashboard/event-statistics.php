
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container">

    <div class="page-heading">
        <h2>Event Registration Statistics</h2>
        <p>Monitor registrations, booking status and available seats.</p>
    </div>

    <?php if (empty($eventStatistics)): ?>

        <div class="empty-state">
            <h3>No Events Found</h3>
            <p>Create an event to view its statistics.</p>

            <a href="/events/create" class="btn">
                Create Event
            </a>
        </div>

    <?php else: ?>

        <?php foreach ($eventStatistics as $event): ?>

            <?php
                $total = (int) $event['total_registrations'];
                $confirmed = (int) $event['confirmed_count'];
                $pending = (int) $event['pending_count'];
                $cancelled = (int) $event['cancelled_count'];
                $capacity = (int) $event['capacity'];

                // Pending and confirmed registrations reserve seats.
                $occupiedSeats = $confirmed + $pending;

                $availableSeats = max(0, $capacity - $occupiedSeats);

                $percentage = $capacity > 0
                    ? min(100, ($occupiedSeats / $capacity) * 100)
                    : 0;
            ?>

            <div class="event-stat-card">

                <div class="event-stat-header">

                    <div>
                        <h3>
                            <?= htmlspecialchars($event['event_name']) ?>
                        </h3>

                        <p>
                            Date:
                            <?= htmlspecialchars($event['event_date']) ?>
                        </p>
                    </div>

                    <span class="capacity-label">
                        Capacity: <?= $capacity ?>
                    </span>

                </div>

                <div class="event-stat-grid">

                    <div class="stat-item">
                        <span>Total Registrations</span>
                        <h3><?= $total ?></h3>
                    </div>

                    <div class="stat-item">
                        <span>Confirmed</span>
                        <h3 class="stat-green"><?= $confirmed ?></h3>
                    </div>

                    <div class="stat-item">
                        <span>Pending</span>
                        <h3 class="stat-orange"><?= $pending ?></h3>
                    </div>

                    <div class="stat-item">
                        <span>Cancelled</span>
                        <h3 class="stat-red"><?= $cancelled ?></h3>
                    </div>

                </div>

                <div class="seat-information">

                    <div class="seat-heading">
                        <strong>Seat Availability</strong>

                        <span>
                            <?= $availableSeats ?> /
                            <?= $capacity ?> available
                        </span>
                    </div>

                    <div class="seat-progress">
                        <div
                            class="seat-progress-fill"
                            style="width: <?= $percentage ?>%"
                        ></div>
                    </div>

                    <p>
                        <?= $occupiedSeats ?> seats occupied out of
                        <?= $capacity ?>.
                    </p>

                </div>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
