<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php

$eventDate = $event['event_date'];
$today = date('Y-m-d');

if ($event['status'] === 'cancelled') {
    $displayStatus = 'Cancelled';
    $statusClass = 'status-cancelled';

} elseif ($event['status'] === 'completed' || $eventDate < $today) {
    $displayStatus = 'Completed';
    $statusClass = 'status-completed';

} elseif ($eventDate === $today) {
    $displayStatus = 'Today';
    $statusClass = 'status-today';

} else {
    $displayStatus = 'Upcoming';
    $statusClass = 'status-upcoming';
}

?>

<section class="event-details-page">

    <a href="/events" class="back-link">
        ← Back to Events
    </a>

    <div class="event-details-card">

        <div class="event-details-header">

            <div>
                <span class="page-eyebrow">EVENT DETAILS</span>

                <h1>
                    <?= htmlspecialchars($event['event_name']) ?>
                </h1>
            </div>

            <span class="event-status <?= $statusClass ?>">
                <?= htmlspecialchars($displayStatus) ?>
            </span>

        </div>

        <div class="event-details-description">

            <h3>About This Event</h3>

            <p>
                <?= !empty($event['description'])
                    ? nl2br(htmlspecialchars($event['description']))
                    : 'No description available.' ?>
            </p>

        </div>

        <div class="event-details-information">

            <div>
                <small>Event Date</small>
                <strong>
                    <?= date('d M Y', strtotime($event['event_date'])) ?>
                </strong>
            </div>

            <div>
                <small>Start Time</small>
                <strong>
                    <?= date('h:i A', strtotime($event['start_time'])) ?>
                </strong>
            </div>

            <div>
                <small>End Time</small>
                <strong>
                    <?= !empty($event['end_time'])
                        ? date('h:i A', strtotime($event['end_time']))
                        : 'Not specified' ?>
                </strong>
            </div>

            <div>
                <small>Venue</small>
                <strong>
                    <?= htmlspecialchars($event['venue']) ?>
                </strong>
            </div>

            <div>
                <small>Total Capacity</small>
                <strong><?= (int) $event['capacity'] ?> Seats</strong>
            </div>

            <div>
                <small>Available Seats</small>
                <strong><?= (int) $event['available_seats'] ?> Seats</strong>
            </div>

        </div>

    </div>

</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>