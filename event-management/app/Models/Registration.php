<?php

require_once __DIR__ . '/../Core/Database.php';

class Registration
{
    private $db;

    public function __construct()
    {
        $database = new Database();

        $this->db = $database->connect();
    }

    // Register a participant for an event
    
    public function registerForEvent($userId, $eventId)
    {
        try {

            $this->db->beginTransaction();

            // 1. Check whether the event exists and lock its row
            $sql = "SELECT *
                    FROM events
                    WHERE event_id = :event_id
                    AND status = 'upcoming'
                    FOR UPDATE";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':event_id' => $eventId
            ]);

            $event = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$event) {
                throw new Exception("Event not found or unavailable.");
            }

            // 2. Check duplicate registration
            $sql = "SELECT registration_id
                    FROM registrations
                    WHERE user_id = :user_id
                    AND event_id = :event_id";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':user_id' => $userId,
                ':event_id' => $eventId
            ]);

            if ($stmt->fetch()) {
                throw new Exception(
                    "You have already registered for this event."
                );
            }

            // 3. Check available capacity
            $sql = "SELECT COUNT(*) AS total
                    FROM registrations
                    WHERE event_id = :event_id
                    AND booking_status IN ('pending', 'confirmed')";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':event_id' => $eventId
            ]);

            $totalRegistrations = (int) $stmt->fetchColumn();

            if ($totalRegistrations >= (int) $event['capacity']) {
                throw new Exception(
                    "Sorry, this event is fully booked."
                );
            }

            // 4. Insert registration
            $sql = "INSERT INTO registrations (
                        user_id,
                        event_id,
                        booking_status
                    )
                    VALUES (
                        :user_id,
                        :event_id,
                        'pending'
                    )
                    RETURNING registration_id";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':user_id' => $userId,
                ':event_id' => $eventId
            ]);

            $registrationId = $stmt->fetchColumn();

            // 5. Commit transaction
            $this->db->commit();

            return $registrationId;

        } catch (Exception $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    public function getUserRegistrations($userId)
    {
        $sql = "SELECT
                    r.registration_id,
                    r.booking_status,
                    r.attendance_status,
                    r.registered_at,
                    e.event_id,
                    e.event_name,
                    e.event_date,
                    e.start_time,
                    e.end_time,
                    e.venue
                FROM registrations r
                INNER JOIN events e
                    ON r.event_id = e.event_id
                WHERE r.user_id = :user_id
                ORDER BY r.registered_at DESC";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':user_id' => $userId
        ]);

        return $stmt->fetchAll();
    }


    // Get ticket details for the confirmed registration
    public function getTicketDetails($registrationId, $userId)
    {
        $sql = "SELECT
                    r.registration_id,
                    r.booking_status,
                    r.attendance_status,
                    r.registered_at,
                    u.name AS participant_name,
                    u.email AS participant_email,
                    e.event_id,
                    e.event_name,
                    e.description,
                    e.event_date,
                    e.start_time,
                    e.end_time,
                    e.venue
                FROM registrations r
                INNER JOIN users u
                    ON r.user_id = u.user_id
                INNER JOIN events e
                    ON r.event_id = e.event_id
                WHERE r.registration_id = :registration_id
                AND r.user_id = :user_id
                AND r.booking_status = 'confirmed'";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':registration_id' => $registrationId,
            ':user_id' => $userId
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    
    // To view all event registrations

    public function getAllRegistrations()
    {
        $sql = "SELECT
                    r.registration_id,
                    r.booking_status,
                    r.attendance_status,
                    r.registered_at,
                    u.user_id,
                    u.name AS participant_name,
                    u.email AS participant_email,
                    e.event_id,
                    e.event_name,
                    e.event_date,
                    e.start_time,
                    e.venue
                FROM registrations r
                INNER JOIN users u
                    ON r.user_id = u.user_id
                INNER JOIN events e
                    ON r.event_id = e.event_id
                ORDER BY r.registered_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }


    public function updateBookingStatus($registrationId, $status)
    {
        // Allow only these two status changes
        if (!in_array($status, ['confirmed', 'cancelled'], true)) {
            throw new Exception("Invalid booking status.");
        }

        try {
            $this->db->beginTransaction();

            // Check whether the registration exists and is pending
            $sql = "SELECT registration_id, booking_status
                    FROM registrations
                    WHERE registration_id = :registration_id
                    FOR UPDATE";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':registration_id' => $registrationId
            ]);

            $registration = $stmt->fetch();

            if (!$registration) {
                throw new Exception("Registration not found.");
            }

            if ($registration['booking_status'] !== 'pending') {
                throw new Exception(
                    "Only pending registrations can be updated."
                );
            }

            // Update the booking status
            $sql = "UPDATE registrations
                    SET booking_status = :status
                    WHERE registration_id = :registration_id";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':status' => $status,
                ':registration_id' => $registrationId
            ]);

            $this->db->commit();

            return true;

        } catch (Exception $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    public function updateAttendanceStatus($registrationId, $attendanceStatus)
    {
        if (!in_array($attendanceStatus, ['present', 'absent'], true)) {
            throw new Exception("Invalid attendance status.");
        }

        try {
            $this->db->beginTransaction();

            $sql = "SELECT registration_id, booking_status
                    FROM registrations
                    WHERE registration_id = :registration_id
                    FOR UPDATE";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':registration_id' => $registrationId
            ]);

            $registration = $stmt->fetch();

            if (!$registration) {
                throw new Exception("Registration not found.");
            }

            if ($registration['booking_status'] !== 'confirmed') {
                throw new Exception(
                    "Attendance can only be marked for confirmed registrations."
                );
            }

            $sql = "UPDATE registrations
                    SET attendance_status = :attendance_status
                    WHERE registration_id = :registration_id";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':attendance_status' => $attendanceStatus,
                ':registration_id' => $registrationId
            ]);

            $this->db->commit();

            return true;

        } catch (Exception $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }


}