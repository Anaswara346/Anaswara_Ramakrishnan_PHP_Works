<?php require_once __DIR__ . '/../layouts/header.php';?>
<?php 
    $eventDate = date('d M Y', strtotime($ticket['event_date']));
    
    $startTime = date('h:i A', strtotime($ticket['start_time']));

    $endTime = !empty($ticket['end_time'])
        ? date('h:i A', strtotime($ticket['end_time']))
        :null;

    $attendance = ucwords(
        str_replace('_', ' ', $ticket['attendance_status'])
    );
?>

<div class="container ticket-page">
    <div class="ticket-page-heading">
        <div>
            <span class="page-eyebrow">EVORA ADMISSION</span>
            <h2>Your Event Ticket</h2>
            <p>Your booking is confirmed. Keep this ticket ready for the event.</p>
        </div>
        <a href="/my-registrations" class="ticket-back-link">
            <i class ="fa-solid fa-arrow-left"></i>
            My Registrations
        </a>
    </div>
    <div class="event-ticket">
        <div class="ticket-main">
            <div class="ticket-brand">
                <span class="ticket-brand-icon">
                    <i class="fa-solid fa-ticket"></i>
                </span>
                <span>EVORA</span>
                <span class="ticket-type">EVENT PASS</span>
            </div>

            <div class="ticket-event-heading">
                <span class="ticket-label">
                    YOU'RE REGISTERED FOR
                </span>
                <h1>
                   <?= htmlspecialchars($ticket['event_name']) ?> 
                </h1>
                <?php if (!empty($ticket['description'])) : ?>
                    <p>
                        <?= htmlspecialchars($ticket['description']) ?>
                    </p>
                <?php endif; ?>
            </div>
            <div class="ticket-details-grid">
                    <div class="ticket-detail">
                        <span class="ticket-detail-label">
                            <i class="fa-regular fa-calendar">
                                DATE
                            </i>
                        </span>
                        <strong>
                            <?= $eventDate ?>
                        </strong>
                    </div>
                    <div class="ticket-detail">
                        <span class="ticket-detail-label">
                            <i class="fa-regular fa-clock"></i>
                            TIME
                        </span>

                        <strong>
                            <?= $startTime ?>
                            <?php if ($endTime): ?>
                                - <?= $endTime ?>
                            <?php endif; ?>
                        </strong>
                    </div>

                    <div class="ticket-detail ticket-venue">
                        <span class="ticket-detail-label">
                            <i class="fa-solid fa-location-dot"></i>
                            VENUE
                        </span>
                        <strong>
                            <?= htmlspecialchars($ticket['venue']) ?>
                        </strong>
                    </div>                    
            </div>
            <div class="ticket-participant">
                <div>
                    <span  class="ticket-detail-label">
                        PARTICIPANT
                    </span>
                    <strong>
                        <?= htmlspecialchars($ticket['participant_name']) ?>
                    </strong>
                    <span>
                        <?= htmlspecialchars($ticket['participant_email']) ?>
                    </span>
                </div>
                <div class="ticket-booking-reference">
                    <span class="ticket-detail-label">
                        BOOKING REFERENCE
                    </span>
                    <strong>
                        #<?= (int) $ticket['registration_id'] ?>
                    </strong>
                </div>
            </div>

        </div>
        <div class="ticket-divider">
            <span></span>
            <span></span>
        </div>

        <div class="ticket-side">
            <div class="ticket-status">
                <span class="ticket-status-icon">
                    <i class="fa-solid fa-check"></i>
                </span>

                <strong>Booking Confirmed</strong>
                <span>Your registration is approved</span>
            </div>
            <div class="ticket-attendance">
                <span class="ticket-detail-label">
                    ATTENDANCE STATUS
                </span>
                <strong>
                    <?= htmlspecialchars($attendance) ?>
                </strong>
            </div>

            <div class="ticket-side-reference">
                <span>EVORA</span>
                <small>YOUR EVENT. YOUR EXPERIENCE.</small>
            </div>
        </div>

    </div>

    <div class="ticket-actions">
        <button type="button" class="ticket-print-button" onclick="window.print()">
            <i class="fa-solid fa-print">
            </i>
            Print Ticket
        </button>
        <a href="/my-registrations" class="ticket-secondary-button">
            Back to My Registrations
        </a>
    </div>
    <p class="ticket-note">
        Please present your ticket at the event entrance for verification.
    </p>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php';