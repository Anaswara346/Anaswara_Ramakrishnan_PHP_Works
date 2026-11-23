
<?php

require_once __DIR__ . '/../Core/Database.php';

class ActivityLog
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    // Insert a new activity
    public function createActivity($userId, $registrationId, $activityType, $description)
    {
        $sql = "INSERT INTO activity_logs
                    (user_id, registration_id, activity_type, description)
                VALUES
                    (:user_id, :registration_id, :activity_type, :description)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':user_id' => $userId,
            ':registration_id' => $registrationId,
            ':activity_type' => $activityType,
            ':description' => $description
        ]);
    }

    // Retrieve recent activities
    public function getRecentActivities()
    {
        $sql = "SELECT
                    a.activity_id,
                    a.activity_type,
                    a.description,
                    a.created_at,
                    u.name AS user_name,
                    r.registration_id,
                    e.event_name
                FROM activity_logs a
                LEFT JOIN users u
                    ON a.user_id = u.user_id
                LEFT JOIN registrations r
                    ON a.registration_id = r.registration_id
                LEFT JOIN events e
                    ON r.event_id = e.event_id
                ORDER BY a.created_at DESC
                LIMIT 10";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    
}
