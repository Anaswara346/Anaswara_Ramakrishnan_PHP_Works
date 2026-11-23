<?php

require_once __DIR__.'/../Core/Database.php';

class Event 
{
    private $db;

    public function __construct()
    {
        $database = new Database();

        $this->db = $database->connect();
    }

    // Get all Events
    public function getAllEvents($filters = [])
    {
        $sql = "SELECT
                    e.*,
                    c.category_name,
                    COUNT(r.registration_id) AS registered_count,
                    GREATEST(
                        e.capacity - COUNT(r.registration_id),
                        0
                    ) AS available_seats

                FROM events e

                LEFT JOIN categories c
                    ON e.category_id = c.category_id

                LEFT JOIN registrations r
                    ON e.event_id = r.event_id
                    AND r.booking_status IN ('pending', 'confirmed')

                WHERE 1=1";

        $params = [];

        // Search by event name
        if (!empty($filters['search'])) {
            $sql .= " AND e.event_name ILIKE :search";
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        // Filter by event date
        if (!empty($filters['event_date'])) {
            $sql .= " AND e.event_date = :event_date";
            $params[':event_date'] = $filters['event_date'];
        }

        if (!empty($filters['category_id'])) {
            $sql .= " AND e.category_id = :category_id";
            $params[':category_id'] = (int) $filters['category_id'];
        }

        $sql .= " GROUP BY e.event_id, c.category_name";

        // Filter by seat availability
        if (($filters['availability'] ?? '') === 'available') {
            $sql .= " HAVING GREATEST(
                        e.capacity - COUNT(r.registration_id),
                        0
                    ) > 0";
        } elseif (($filters['availability'] ?? '') === 'full') {
            $sql .= " HAVING GREATEST(
                        e.capacity - COUNT(r.registration_id),
                        0
                    ) = 0";
        }


        // Sorting
        $sortOptions = [
                    'upcoming' => "
                        CASE
                            WHEN e.event_date >= CURRENT_DATE THEN 0
                            ELSE 1
                        END ASC,
                        e.event_date ASC,
                        e.start_time ASC
                    ",

                    'latest' => "
                        e.event_date DESC,
                        e.start_time DESC
                    ",

                    'name' => "
                        e.event_name ASC
                    "
            ];
        $sort = $filters['sort'] ?? 'upcoming';

        $orderBy = $sortOptions[$sort] ?? $sortOptions['upcoming'];

        $sql .= " ORDER BY " . $orderBy;

        // echo '<pre>';
        // print_r($sql);
        // print_r($params);
        // echo '</pre>';
        // exit;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Create a new event
    public function createEvent($data)
    {
        $sql = "INSERT INTO events (
                    event_name,
                    description,
                    event_date,
                    start_time,
                    end_time,
                    venue,
                    capacity,
                    category_id
                )
                VALUES (
                    :event_name,
                    :description,
                    :event_date,
                    :start_time,
                    :end_time,
                    :venue,
                    :capacity,
                    :category_id
                )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':event_name' => $data['event_name'],
            ':description' => $data['description'],
            ':event_date' => $data['event_date'],
            ':start_time' => $data['start_time'],
            ':end_time' => $data['end_time'] ?: null,
            ':venue' => $data['venue'],
            ':capacity' => $data['capacity'],
            ':category_id' => $data['category_id']
        ]);
    }

    // Update event details
    public function updateEvent($id, $data)
    {
        $sql = "UPDATE events SET
                    event_name = :event_name,
                    description = :description,
                    event_date = :event_date,
                    start_time = :start_time,
                    end_time = :end_time,
                    venue = :venue,
                    capacity = :capacity
                WHERE event_id = :event_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':event_name' => $data['event_name'],
            ':description' => $data['description'],
            ':event_date' => $data['event_date'],
            ':start_time' => $data['start_time'],
            ':end_time' => $data['end_time'] ?: null,
            ':venue' => $data['venue'],
            ':capacity' => $data['capacity'],
            ':event_id' => $id
        ]);
    }

    // Delete Event
    public function deleteEvent($id)
    {
        $sql = "DELETE FROM events WHERE event_id = :event_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':event_id' => $id
        ]);
    }


    public function getEventRegistrationStatistics()
    {
        $sql = "SELECT
                    e.event_id,
                    e.event_name,
                    e.event_date,
                    e.capacity,

                    COUNT(r.registration_id) AS total_registrations,

                    COUNT(r.registration_id)
                        FILTER (WHERE r.booking_status = 'confirmed')
                        AS confirmed_count,

                    COUNT(r.registration_id)
                        FILTER (WHERE r.booking_status = 'pending')
                        AS pending_count,

                    COUNT(r.registration_id)
                        FILTER (WHERE r.booking_status = 'cancelled')
                        AS cancelled_count

                FROM events e

                LEFT JOIN registrations r
                    ON e.event_id = r.event_id

                GROUP BY
                    e.event_id,
                    e.event_name,
                    e.event_date,
                    e.capacity

                ORDER BY e.event_id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Get event by id

    public function getEventById($eventId)
    {
        $sql = "SELECT
                e.*,
                c.category_name,
                COUNT(r.registration_id) AS registered_count,
                GREATEST(
                    e.capacity - COUNT(r.registration_id),
                    0
                ) AS available_seats
                FROM events e
                LEFT JOIN categories c
                    ON e.category_id = c.category_id

                LEFT JOIN registrations r
                    ON e.event_id = r.event_id
                    AND r.booking_status IN ('pending','confirmed')
                    WHERE e.event_id = :event_id
                    GROUP BY e.event_id, c.category_name";
            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':event_id' => $eventId
            ]);

            return $stmt->fetch(PDO::FETCH_ASSOC);
    }

}