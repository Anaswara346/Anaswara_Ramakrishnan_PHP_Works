
<?php
require_once __DIR__ . '/../layouts/header.php';

// Prepare event date and time defaults
$eventDate = $event['event_date'] ?? '';
$startTime = $event['start_time'] ?? '';
$endTime = $event['end_time'] ?? '';

$defaultOpen = '';
$defaultClose = '';

if (!empty($eventDate) && !empty($startTime)) {
    $defaultOpen = date(
        'Y-m-d\TH:i',
        strtotime($eventDate . ' ' . $startTime)
    );
}

if (!empty($eventDate) && !empty($endTime)) {
    $defaultClose = date(
        'Y-m-d\TH:i',
        strtotime($eventDate . ' ' . $endTime)
    );
}

// Flash messages
$successMessage = $_SESSION['success'] ?? null;
$errorMessage = $_SESSION['error'] ?? null;

unset($_SESSION['success'], $_SESSION['error']);
?>

<section class="dashboard-section attendance-management">

    <div class="dashboard-section-header">
        <div>
            <span class="page-eyebrow">EVORA / ATTENDANCE</span>
            <h1>Manage Attendance</h1>
            <p>Manage QR-based attendance for this event.</p>
        </div>

        <a href="/admin/dashboard" class="btn btn-view">
            Back to Dashboard
        </a>
    </div>


    <!-- Flash Messages -->

    <?php if ($successMessage): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($successMessage) ?>
        </div>
    <?php endif; ?>

    <?php if ($errorMessage): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($errorMessage) ?>
        </div>
    <?php endif; ?>


    <!-- Event Information -->

    <div class="attendance-event-card">

        <div>
            <span class="attendance-label">Selected Event</span>

            <h2>
                <?= htmlspecialchars($event['event_name']) ?>
            </h2>

            <div class="attendance-event-details">

                <span>
                    <strong>Date:</strong>
                    <?= htmlspecialchars($eventDate) ?>
                </span>

                <span>
                    <strong>Start:</strong>
                    <?= htmlspecialchars($startTime) ?>
                </span>

                <span>
                    <strong>End:</strong>
                    <?= !empty($endTime)
                        ? htmlspecialchars($endTime)
                        : 'Not specified' ?>
                </span>

                <span>
                    <strong>Venue:</strong>
                    <?= htmlspecialchars($event['venue'] ?? 'Not specified') ?>
                </span>

            </div>
        </div>

        <div class="attendance-event-status">
            <?= htmlspecialchars(ucfirst($event['status'])) ?>
        </div>

    </div>


    <!-- Generate QR Session -->

    <div class="attendance-panel">

        <div class="attendance-panel-header">
            <div>
                <h2>QR Attendance Session</h2>
                <p>
                    Configure the time period during which participants
                    can scan the event QR code.
                </p>
            </div>
        </div>


        <?php if (!$attendanceSession || $generatedToken): ?>

            <form
                action="/admin/attendance/generate"
                method="POST"
                class="attendance-form">

                <input
                    type="hidden"
                    name="event_id"
                    value="<?= (int) $event['event_id'] ?>"
                >

                <div class="attendance-time-fields">

                    <div class="form-group">
                        <label for="opens_at">
                            Attendance Opens At
                        </label>

                        <input
                            type="datetime-local"
                            id="opens_at"
                            name="opens_at"
                            value="<?= htmlspecialchars($defaultOpen) ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="closes_at">
                            Attendance Closes At
                        </label>

                        <input
                            type="datetime-local"
                            id="closes_at"
                            name="closes_at"
                            value="<?= htmlspecialchars($defaultClose) ?>"
                            required
                        >
                    </div>

                </div>

                <p class="attendance-help-text">
                    Generating a new session replaces the previous QR token
                    and deactivates the existing session.
                </p>

                <button type="submit" class="btn btn-edit">
                    Generate QR Session
                </button>

            </form>

        <?php else: ?>

    <div class="attendance-session-details">

        <div>
            <span>Opens At</span>
            <strong>
                <?= htmlspecialchars($attendanceSession['opens_at']) ?>
            </strong>
        </div>

        <div>
            <span>Closes At</span>
            <strong>
                <?= htmlspecialchars($attendanceSession['closes_at']) ?>
            </strong>
        </div>

        <div>
            <span>Session Status</span>
            <strong>
                <?= !empty($attendanceSession['is_active'])
                    ? 'Active'
                    : 'Inactive' ?>
            </strong>
        </div>

    </div>

    <form
        action="/admin/attendance/generate"
        method="POST"
        class="attendance-form">

        <input
            type="hidden"
            name="event_id"
            value="<?= (int) $event['event_id'] ?>"
        >

        <div class="attendance-time-fields">

            <div class="form-group">
                <label for="opens_at">
                    Attendance Opens At
                </label>

                <input
                    type="datetime-local"
                    id="opens_at"
                    name="opens_at"
                    value="<?= htmlspecialchars(
                        date('Y-m-d\TH:i', strtotime($attendanceSession['opens_at']))
                    ) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="closes_at">
                    Attendance Closes At
                </label>

                <input
                    type="datetime-local"
                    id="closes_at"
                    name="closes_at"
                    value="<?= htmlspecialchars(
                        date('Y-m-d\TH:i', strtotime($attendanceSession['closes_at']))
                    ) ?>"
                    required
                >
            </div>

        </div>

        <p class="attendance-help-text">
            Updating the session generates a new QR token.
            The previous QR code will no longer work.
        </p>

        <button
            type="submit"
            class="btn btn-edit"
            onclick="return confirm('Update the QR attendance session? The previous QR code will stop working.');"
        >
            Update QR Session
        </button>

    </form>

<?php endif; ?>

    </div>


    <!-- QR Code Display -->

    <?php if ($generatedToken): ?>

        <div class="attendance-panel attendance-qr-panel">

            <div class="attendance-panel-header">
                <div>
                    <h2>Generated QR Code</h2>
                    <p>
                        Participants can scan this QR code to mark
                        themselves present during the attendance window.
                    </p>
                </div>
            </div>

            <div id="attendance-qr-code"></div>

            <p class="attendance-help-text">
                Keep this QR code visible at the event venue.
                Do not share it publicly before the event.
            </p>

        </div>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

        <script>
            const eventId = <?= (int) $event['event_id'] ?>;
            const token = <?= json_encode(
                $generatedToken,
                JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT //PHP JSON encoding flags
            ) ?>;
            // Used with json_encode() to safely convert PHP values into JavaScript compatible values
            const scanUrl =
                window.location.origin +
                '/attendance/scan?event_id=' +
                encodeURIComponent(eventId) +
                '&token=' +
                encodeURIComponent(token);

        

            if (typeof QRCode !== 'undefined') {
                new QRCode(document.getElementById('attendance-qr-code'), {
                    text: scanUrl,
                    width: 240,
                    height: 240
                });
            } else {
                document.getElementById('attendance-qr-code').innerHTML =
                    '<p>QR code library could not be loaded. Please check your internet connection.</p>';
            }
        </script>

    <?php endif; ?>


    <!-- Activate / Deactivate -->

    <?php if ($attendanceSession): ?>

        <div class="attendance-panel">

            <div class="attendance-panel-header">
                <div>
                    <h2>Attendance Controls</h2>
                    <p>
                        Control whether participants can currently
                        check in using the QR code.
                    </p>
                </div>
            </div>

            <div class="attendance-controls">

                <?php if (!empty($attendanceSession['is_active'])): ?>

                    <span class="attendance-status active">
                        QR Attendance Active
                    </span>

                    <form
                        action="/admin/attendance/deactivate"
                        method="POST">

                        <input
                            type="hidden"
                            name="event_id"
                            value="<?= (int) $event['event_id'] ?>"
                        >

                        <button type="submit" class="btn btn-view">
                            Deactivate Attendance
                        </button>

                    </form>

                <?php else: ?>

                    <span class="attendance-status inactive">
                        QR Attendance Inactive
                    </span>

                    <form
                        action="/admin/attendance/activate"
                        method="POST">

                        <input
                            type="hidden"
                            name="event_id"
                            value="<?= (int) $event['event_id'] ?>"
                        >

                        <button type="submit" class="btn btn-edit">
                            Activate Attendance
                        </button>

                    </form>

                <?php endif; ?>

            </div>

        </div>

    <?php endif; ?>

</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
