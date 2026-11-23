<?php

require_once __DIR__. '/../Core/Database.php';

class Notification 
{
    private $db;
    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    // create notification

    // Create notification
    public function createNotification($data)
    {
        $sql = "INSERT INTO notifications (
                    user_id,
                    title,
                    message,
                    notification_type,
                    related_event_id
                )
                VALUES (
                    :user_id,
                    :title,
                    :message,
                    :notification_type,
                    :related_event_id
                )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':user_id' => $data['user_id'],
            ':title' => $data['title'],
            ':message' => $data['message'],
            ':notification_type' => $data['notification_type'],
            ':related_event_id' => $data['related_event_id'] ?? null
        ]);
    }

    // Get all notifications for a user

    public function getNotificationsByUser($userId)
    {
        $sql = "SELECT 
                n.*,
                e.event_name
            FROM notifications n
            LEFT JOIN events e
                ON n.related_event_id = e.event_id
            WHERE n.user_id = :user_id
            ORDER BY n.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get unread notification count

    public function getUnreadCount($userId)
    {
        $sql = "SELECT COUNT(*)
            FROM notifications
            WHERE user_id = :user_id
            AND is_read = FALSE";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        return $stmt->fetchColumn();
    }

    // mark one notification as read

    public function markAsRead($notificationId, $userId)
    {
        $sql = "UPDATE notifications
                SET is_read = TRUE
                WHERE notification_id = :notification_id
                AND user_id = :user_id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':notification_id' => $notificationId,
            ':user_id' => $userId
        ]);
    }

  public function createNotificationForAdmins($data)
    {
        $sql = "SELECT user_id
                FROM users
                WHERE role = 'admin'";

        $stmt = $this->db->query($sql);

        $adminIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

        foreach ($adminIds as $adminId) {

            $this->createNotification([
                'user_id' => $adminId,
                'title' => $data['title'],
                'message' => $data['message'],
                'notification_type' => $data['notification_type'],
                'related_event_id' => $data['related_event_id']
            ]);
        }

        return true;
    }

    // Get notifications based on read status
    public function getNotificationsByFilter($userId, $filter = 'all')
    {
        $sql = "SELECT
                    n.*,
                    e.event_name
                FROM notifications n
                LEFT JOIN events e
                    ON n.related_event_id = e.event_id
                WHERE n.user_id = :user_id";

        if ($filter === 'unread') {
            $sql .= " AND n.is_read = FALSE";
        } elseif ($filter === 'read') {
            $sql .= " AND n.is_read = TRUE";
        }

        $sql .= " ORDER BY n.created_at DESC";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':user_id' => $userId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mark all notifications as read for a user
    public function markAllAsRead($userId)
    {
        $sql = "UPDATE notifications
                SET is_read = TRUE
                WHERE user_id = :user_id
                AND is_read = FALSE";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':user_id' => $userId
        ]);
    }
}


?>