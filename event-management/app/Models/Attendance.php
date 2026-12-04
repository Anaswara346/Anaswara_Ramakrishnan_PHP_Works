<?php 
require_once __DIR__ . '/../Core/Database.php';

class Attendance 
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();

    }

    // Generate or regenerate an event QR attendance session

    public function generateSession ($eventId, $opensAt, $closesAt, $createdBy)
    {
        if (strtotime($opensAt) === false || 
            strtotime($closesAt) === false) {
                throw new Exception("Invalid attendance date or time.");
            }
        
        if (strtotime($closesAt) <= strtotime($opensAt)) {
            throw new Exception("Closing time must be after opening time.");
        }

        // Generate a secure random token
        $token = bin2hex(random_bytes(32));

        // random_bytes(32) - Generates 32 cryptographically secure random bytes
        // bin2hex() - Convert those bytes into hexadecimal string


        // Store only its SHA-256 hash
        $tokenHash = hash('sha256', $token);

        // hash('sha256', $token) - Creates a SHA-256 hash of the token.

        // the result token has 64 hexadecimal characters

        $sql = "INSERT INTO event_attendance_sessions (
                        event_id,
                        token_hash,
                        is_active,
                        opens_at,
                        closes_at,
                        created_by
                    )
                    VALUES (
                        :event_id,
                        :token_hash,
                        FALSE,
                        :opens_at,
                        :closes_at,
                        :created_by
                    )
                    ON CONFLICT (event_id) 
                    DO UPDATE SET 
                        token_hash = EXCLUDED.token_hash,
                        is_active = FALSE,
                        opens_at = EXCLUDED.opens_at,
                        closes_at = EXCLUDED.closes_at,
                        created_by = EXCLUDED.created_by";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':event_id' => $eventId,
            ':token_hash' => hash('sha256', $token),
            ':opens_at' => $opensAt,
            ':closes_at' => $closesAt,
            ':created_by' => $createdBy
        ]);

        // Return the original token only once.
        // It will be used  to construct the QR Code.
        return $token;
    }

    // Activate QR attendance for an event 
    public function activateSession($eventId)
    {
        $sql = "UPDATE event_attendance_sessions
                SET is_active = TRUE
                WHERE event_id = :event_id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':event_id' => $eventId
        ]);

        if ($stmt->rowCount() === 0) {
            throw new Exception("Attendance session not found");

        }
        return true;
    }

    // Deactivate QR attendance for an event

    public function deactivateSession($eventId)
    {
        $sql = "UPDATE event_attendance_sessions
                SET is_active = FALSE 
                WHERE event_id = :event_id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':event_id' => $eventId
        ]);

        return true;
    }

    // Get attendance session details for an event

    public function getSession($eventId)
    {
        $sql = "SELECT 
                    s.session_id,
                    s.event_id,
                    s.is_active,
                    s.opens_at,
                    s.closes_at,
                    s.created_at,
                    e.event_name 
                FROM event_attendance_sessions s 
                INNER JOIN events e 
                ON e.event_id = s.event_id 
                WHERE s.event_id = :event_id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':event_id' => $eventId
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Verify QR token and mark participant attendance
    public function checkIn($eventId, $token, $userId) 
    {
        if (empty($token)) {
            throw new Exception("Invalid QR code.");
        }

        try {
            $this->db->beginTransaction();

            // Retrieve and lock the attendance session

            $sql = "SELECT 
                        session_id,
                        token_hash,
                        is_active,
                        CASE 
                            WHEN CURRENT_TIMESTAMP 
                            BETWEEN opens_at AND 
                            closes_at THEN 1 
                            ELSE 0 
                            END AS window_open 
                        FROM event_attendance_sessions 
                        WHERE event_id = :event_id 
                        FOR UPDATE";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':event_id' => $eventId
            ]);

            $session = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$session) {
                throw new Exception("Attendance session not found.");
            }

            // Check whether attendance is active 
            if (!$session['is_active']) {
                throw new Exception ("QR attendance is not currently active");
            }

            // Check attedance time window
            if ((int) $session['window_open'] !== 1) {
                throw new Exception ("QR attendance is outside the permitted time ");
            }

            // Verify the QR token
            $submittedHash = hash('sha256', $token);

            if (!hash_equals($session['token_hash'], $submittedHash)) {
                throw new Exception ("Invalid QR code");
            }

            // Find and lock the participant's registration 

            $sql = "SELECT 
                        registration_id,
                        booking_status,
                        attendance_status
                    FROM registrations
                    WHERE event_id = :event_id
                    AND user_id = :user_id 
                    FOR UPDATE";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':event_id' => $eventId,
                ':user_id' => $userId
            ]);

            $registration = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$registration) {
                throw new Exception ("You are not registered for this event.");
            }

            // Only confirmed registrations can check in

            if ($registration['booking_status'] !== 'confirmed') {
                throw new Exception("Your registration is not confirmed.");
            }

            // Prevent duplicate check-ins 
            if ($registration['attendance_status'] !== 'not_marked') {
                throw new Exception("Your attendance has already been recorded");
            }

            // Record attendance
            $sql = "UPDATE registrations 
                    SET attendance_status = 'present',
                        check_in_time = CURRENT_TIMESTAMP, 
                        check_in_method = 'qr' 
                    WHERE registration_id = :registration_id";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':registration_id' =>
                $registration['registration_id']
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
?>