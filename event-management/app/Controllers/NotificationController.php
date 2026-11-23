
<?php

require_once __DIR__ . '/../Models/Notification.php';

class NotificationController
{
    private $notificationModel;

    public function __construct()
    {
        $this->notificationModel = new Notification();
    }

    // Display all notifications
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $userId = $_SESSION['user_id'];

        // Get selected filter
        $filter = $_GET['filter'] ?? 'all';

        // Allow only valid filters
        if (!in_array($filter, ['all', 'unread', 'read'], true)) {
            $filter = 'all';
        }

        // Get filtered notifications
        $notifications = $this->notificationModel
            ->getNotificationsByFilter($userId, $filter);

        // Get total and unread counts
        $allNotifications = $this->notificationModel
            ->getNotificationsByUser($userId);

        $totalCount = count($allNotifications);

        $unreadCount = $this->notificationModel
            ->getUnreadCount($userId);

        require_once __DIR__ . '/../Views/notifications/index.php';
    }

    // Mark one notification as read
    public function markAsRead()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $notificationId = filter_input(
            INPUT_POST,
            'notification_id',
            FILTER_VALIDATE_INT
        );

        if (!$notificationId || $notificationId <= 0) {
            http_response_code(400);
            exit('Invalid notification ID');
        }

        $this->notificationModel->markAsRead(
            $notificationId,
            $_SESSION['user_id']
        );

        header('Location: /notifications');
        exit;
    }

    // Mark all notifications as read
    public function markAllAsRead()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $this->notificationModel->markAllAsRead(
            $_SESSION['user_id']
        );

        $_SESSION['success'] = 'All notifications marked as read.';

        header('Location: /notifications');
        exit;
    }
}
