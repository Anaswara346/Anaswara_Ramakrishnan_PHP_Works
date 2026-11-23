
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container">
        <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($_SESSION['success']) ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    <div class="page-heading">
        <h2>Manage Registrations</h2>
        <p>View all participants and their event booking details.</p>
    </div>

    <div class="registration-summary">
        <h3>Total Registrations: <?= count($registrations) ?></h3>
    </div>

    <?php if (empty($registrations)): ?>

        <div class="empty-state">
            <h3>No Registrations Found</h3>
            <p>There are currently no participant registrations.</p>
        </div>

    <?php else: ?>

        <div class="table-responsive">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Participant</th>
                        <th>Email</th>
                        <th>Event</th>
                        <th>Event Date</th>
                        <th>Time</th>
                        <th>Venue</th>
                        <th>Booking Status</th>
                        <th>Attendance</th>
                        <th>Registered At</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($registrations as $registration): ?>

                        <tr>
                            <td>
                                <?= (int) $registration['registration_id'] ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($registration['participant_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($registration['participant_email']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($registration['event_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($registration['event_date']) ?>
                            </td>

                            <td>
                                <?= date('h:i A', strtotime($registration['start_time'])) ?>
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

                            <td>
                                <?= htmlspecialchars($registration['registered_at']) ?>
                            </td>
                            
                        
                            <td>
                                <?php if ($registration['booking_status'] === 'pending'): ?>

                                    <div class="registration-actions">

                                        <!-- Confirm Registration -->
                                        <form action="/admin/registrations/confirm" method="POST">

                                            <input
                                                type="hidden"
                                                name="registration_id"
                                                value="<?= (int) $registration['registration_id'] ?>"
                                            >

                                            <button type="submit" class="btn btn-confirm">
                                                Confirm
                                            </button>

                                        </form>

                                        <!-- Cancel Registration -->
                                        <form
                                            action="/admin/registrations/cancel"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to cancel this registration?');"
                                        >

                                            <input
                                                type="hidden"
                                                name="registration_id"
                                                value="<?= (int) $registration['registration_id'] ?>"
                                            >

                                            <button type="submit" class="btn btn-cancel">
                                                Cancel
                                            </button>

                                        </form>

                                    </div>

                                <?php elseif ($registration['booking_status'] === 'confirmed'): ?>

                                    <div class="registration-actions">

                                        <!-- Mark Present -->
                                        <form action="/admin/registrations/attendance" method="POST">

                                            <input
                                                type="hidden"
                                                name="registration_id"
                                                value="<?= (int) $registration['registration_id'] ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="attendance_status"
                                                value="present"
                                            >

                                            <button
                                                type="submit"
                                                class="btn <?= $registration['attendance_status'] === 'present' ? 'attendance-selected' : 'btn-confirm' ?>"
                                            >
                                                <?= $registration['attendance_status'] === 'present' ? 'Present ✓' : 'Mark Present' ?>
                                            </button>

                                        </form>

                                        <!-- Mark Absent -->
                                        <form action="/admin/registrations/attendance" method="POST">

                                            <input
                                                type="hidden"
                                                name="registration_id"
                                                value="<?= (int) $registration['registration_id'] ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="attendance_status"
                                                value="absent"
                                            >

                                            <button
                                                type="submit"
                                                class="btn <?= $registration['attendance_status'] === 'absent' ? 'attendance-selected' : 'btn-cancel' ?>"
                                            >
                                                <?= $registration['attendance_status'] === 'absent' ? 'Absent ✓' : 'Mark Absent' ?>
                                            </button>

                                        </form>

                                    </div>

                                <?php else: ?>

                                    <span class="status-completed">
                                        No Actions Available
                                    </span>

                                <?php endif; ?>
                            </td>


                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
