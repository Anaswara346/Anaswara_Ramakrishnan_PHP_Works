
<?php

require_once __DIR__ . '/../Core/Database.php';

class Dashboard
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function getAdminStatistics()
    {
        $sql = "SELECT

                    (SELECT COUNT(*)
                     FROM events) AS total_events,

                    (SELECT COUNT(*)
                     FROM users
                     WHERE role = 'participant') AS total_participants,

                    (SELECT COUNT(*)
                     FROM registrations) AS total_registrations,

                    (SELECT COUNT(*)
                     FROM registrations
                     WHERE booking_status = 'pending') AS pending_bookings";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetch();
    }
    // To get recent registrations

    public function getRecentRegistrations()
    {
        $sql = "SELECT
                    r.registration_id,
                    r.booking_status,
                    r.registered_at,
                    u.name AS participant_name,
                    e.event_name
                FROM registrations r
                INNER JOIN users u
                    ON r.user_id = u.user_id
                INNER JOIN events e
                    ON r.event_id = e.event_id
                ORDER BY r.registered_at DESC
                LIMIT 5";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }


    
    public function getUpcomingEvents()
    {
        $sql = "SELECT
                    e.event_id,
                    e.event_name,
                    e.event_date,
                    e.start_time,
                    e.venue,
                    e.capacity,

                    COUNT(r.registration_id)
                        FILTER (
                            WHERE r.booking_status IN ('pending', 'confirmed')
                        ) AS booked_seats

                FROM events e

                LEFT JOIN registrations r
                    ON e.event_id = r.event_id

                WHERE e.event_date >= CURRENT_DATE
                AND e.status = 'upcoming'

                GROUP BY
                    e.event_id,
                    e.event_name,
                    e.event_date,
                    e.start_time,
                    e.venue,
                    e.capacity

                ORDER BY e.event_date ASC, e.start_time ASC

                LIMIT 5";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getPendingBookings()
    {
        $sql = "SELECT
                    r.registration_id,
                    r.registered_at,
                    u.name AS participant_name,
                    e.event_name,
                    e.event_date
                FROM registrations r
                
                INNER JOIN users u
                    ON r.user_id = u.user_id
                    
                INNER JOIN events e
                    ON r.event_id = e.event_id
                
                WHERE r.booking_status = 'pending'
                
                ORDER BY r.registered_at ASC
                
                LIMIT 5";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Booking Summary stats
    public function getBookingStatusSummary()
    {
        $sql = "SELECT 
                    booking_status,
                    COUNT(*) AS total
                FROM registrations
                GROUP BY booking_status";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        $results = $stmt->fetchAll();

        // Initialize all statuses with zero

        $summary = [
            'confirmed' => 0,
            'pending' => 0,
            'cancelled' => 0
        ];
        // Fill in the actual databse counts

        foreach ($results as $row) {
            $summary[$row['booking_status']] = (int) $row['total'];
        }

        return $summary;
    }

}
