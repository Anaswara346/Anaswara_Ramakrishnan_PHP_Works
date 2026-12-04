<?php
require_once __DIR__ . '/../Models/Registration.php';
require_once __DIR__ . '/../Models/Events.php';
require_once __DIR__. '/../Models/Dashboard.php';
require_once __DIR__ . '/../Models/ActivityLog.php';

class DashboardController
{
    // participant dashboard
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        if ($_SESSION['user_role'] === 'admin') {
            header('Location: /admin/dashboard');
            exit;
        }

        $registrationModel = new Registration();

        $registrations = $registrationModel->getUserRegistrations(
            $_SESSION['user_id']
        );

        require_once __DIR__ . '/../Views/dashboard/index.php';
    }

    // Admin dashboard

   
    public function admin()
    {
        // Check login
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        // Only admin can access this dashboard
        if ($_SESSION['user_role'] !== 'admin') {
            header('Location: /dashboard');
            exit;
        }

        // Get dashboard statistics
        $dashboardModel = new Dashboard();

        $statistics = $dashboardModel->getAdminStatistics();
        $recentRegistrations = $dashboardModel->getRecentRegistrations();

        $upcomingEvents = $dashboardModel->getUpcomingEvents();

        $pendingBookings = $dashboardModel->getPendingBookings();

        $bookingSummary = $dashboardModel->getBookingStatusSummary();

        $activityLog = new ActivityLog();

        $recentActivities = $activityLog->getRecentActivities();

        // Load admin dashboard view
        require_once __DIR__ . '/../Views/dashboard/admin.php';
    }

    // public function myRegistrations()
    // {
    //     if (!isset($_SESSION['user_id'])) {
    //         header('Location: /login');
    //         exit;
    //     }

    //     if ($_SESSION['user_role'] !== 'participant') {
    //         header('Location: /admin/dashboard');
    //         exit;
    //     }

    //     $registrationModel = new Registration();

    //     $registrations = $registrationModel->getUserRegistrations(
    //         $_SESSION['user_id']
    //     );

    //     require_once __DIR__ . '/../Views/dashboard/my-registrations.php';
    // }

    public function myRegistrations()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        if ($_SESSION['user_role'] !== 'participant') {
            header('Location: /admin/dashboard');
            exit;
        }

        $registrationModel = new Registration();

        $registrations = $registrationModel->getUserRegistrations(
            $_SESSION['user_id']
        );

        // Registration summary
        $registrationSummary = [
            'total' => count($registrations),
            'confirmed' => 0,
            'pending' => 0,
            'cancelled' => 0
        ];

        foreach ($registrations as $registration) {
            $status = $registration['booking_status'];

            if (isset($registrationSummary[$status])) {
                $registrationSummary[$status]++;
            }
        }
        require_once __DIR__. '/../Views/dashboard/my-registrations.php';
    }

    public function registrations()
    {
        // Check whether the user is logged in
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        // Only admins can access this page
        if ($_SESSION['user_role'] !== 'admin') {
            header('Location: /dashboard');
            exit;
        }

        // Retrieve all registrations
        $registrationModel = new Registration();

        $registrations = $registrationModel->getAllRegistrations();

        // Load the view
        require_once __DIR__ . '/../Views/dashboard/registrations.php';
    }


    public function confirmRegistration()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            header('Location: /login');
            exit;
        }

        $registrationId = (int) ($_POST['registration_id'] ?? 0);

        if ($registrationId <= 0) {
            $_SESSION['error'] = "Invalid registration ID.";
            header('Location: /admin/registrations');
            exit;
        }

        try {
            $registrationModel = new Registration();

            $registrationModel->updateBookingStatus(
                $registrationId,
                'confirmed'
            );

            $activityLog = new ActivityLog();

                $activityLog->createActivity(
                    $_SESSION['user_id'],
                    $registrationId,
                    'booking_confirmed',
                    $_SESSION['user_name'] .
                    ' confirmed registration #' . $registrationId
                );
            $_SESSION['success'] = "Registration confirmed successfully.";
             

        } catch (Exception $e) {

            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: /admin/registrations');
        exit;
    }


    public function cancelRegistration()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            header('Location: /login');
            exit;
        }

        $registrationId = (int) ($_POST['registration_id'] ?? 0);

        if ($registrationId <= 0) {
            $_SESSION['error'] = "Invalid registration ID.";
            header('Location: /admin/registrations');
            exit;
        }

        try {
            $registrationModel = new Registration();

            $registrationModel->updateBookingStatus(
                $registrationId,
                'cancelled'
            );

            $activityLog = new ActivityLog();

            $activityLog->createActivity(
                $_SESSION['user_id'],
                $registrationId,
                'booking_cancelled',
                $_SESSION['user_name'] .
                ' cancelled registration #' . $registrationId
            );
            $_SESSION['success'] = "Registration cancelled successfully.";

            

        } catch (Exception $e) {

            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: /admin/registrations');
        exit;
    }


    public function markAttendance()
    {
        // Check admin authorization
        if (
            !isset($_SESSION['user_id']) ||
            $_SESSION['user_role'] !== 'admin'
        ) {
            header('Location: /login');
            exit;
        }

        $registrationId = (int) ($_POST['registration_id'] ?? 0);
        $attendanceStatus = $_POST['attendance_status'] ?? '';

        if ($registrationId <= 0) {
            $_SESSION['error'] = "Invalid registration ID.";
            header('Location: /admin/registrations');
            exit;
        }

        try {
            $registrationModel = new Registration();

            $registrationModel->updateAttendanceStatus(
                $registrationId,
                $attendanceStatus
            );

            $activityLog = new ActivityLog();

            $activityLog->createActivity(
                $_SESSION['user_id'],
                $registrationId,
                'attendance_marked',
                $_SESSION['user_name'] .
                 ' marked registration #' . $registrationId . 
                ' as ' . ucfirst($attendanceStatus)
            );
            $_SESSION['success'] = "Attendance updated successfully.";

            

        } catch (Exception $e) {

            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: /admin/registrations');
        exit;
    }


    public function eventStatistics()
    {
        // Check admin authorization
        if (
            !isset($_SESSION['user_id']) ||
            $_SESSION['user_role'] !== 'admin'
        ) {
            header('Location: /login');
            exit;
        }

        // Get event registration statistics
        $eventModel = new Event();

        $eventStatistics = $eventModel->getEventRegistrationStatistics();

        // Load the view
        require_once __DIR__ . '/../Views/dashboard/event-statistics.php';
    }

    public function viewTicket()
    {
        // Check whether the user is logged in
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        // Only participants can view tickets
        if ($_SESSION['user_role'] !== 'participant') {
            header('Location: /admin/dashboard');
            exit;
        }

        // Get registration ID from Url
        $registrationId = (int) ($_GET['id'] ?? 0);

        if ($registrationId <= 0) {
            $_SESSION['error'] = "Invalid ticket ID";
            header('Location: /my-registrations');
            exit;
        }

        $registrationModel = new Registration();

        // Retrieve ticket details for the logged-in participant

        $ticket = $registrationModel->getTicketDetails(
            $registrationId,
            $_SESSION['user_id']
        );

        if (!$ticket) {
            $_SESSION['error'] = "Ticket not found or registration is not confirmed";
            header('Location: /my-registrations');
            exit;
        }
        // Load ticket view
        require_once __DIR__ . '/../Views/dashboard/view-ticket.php';
    }

}