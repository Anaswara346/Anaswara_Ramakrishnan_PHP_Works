<?php

require_once __DIR__ . '/../Models/Attendance.php';
require_once __DIR__ . '/../Models/Events.php';

class AttendanceController
{
    private function checkAdmin()
    {
        if (
            !isset($_SESSION['user_id']) ||
            $_SESSION['user_role'] !== 'admin'
        ) {
            header('Location: /login');
            exit;
        }
    }

    // Display attendance management page
    public function manage()
    {
        $this->checkAdmin();

        $eventId = (int) ($_GET['event_id'] ?? 0);

        if ($eventId <= 0) {
            $_SESSION['error'] = "Invalid event ID.";
            header('Location: /admin/dashboard');
            exit;
        }

        $eventModel = new Event();
        $event = $eventModel->getEventById($eventId);

        if (!$event) {
            $_SESSION['error'] = "Event not found.";
            header('Location: /admin/dashboard');
            exit;
        }

        $attendanceModel = new Attendance();
        $attendanceSession = $attendanceModel->getSession($eventId);

        // Retrieve a newly generated token once
        $generatedToken = null;

        if (
            isset($_SESSION['generated_qr_token']) &&
            isset($_SESSION['generated_qr_event_id']) &&
            (int) $_SESSION['generated_qr_event_id'] === $eventId
        ) {
            $generatedToken = $_SESSION['generated_qr_token'];

            // unset($_SESSION['generated_qr_token']);
            // unset($_SESSION['generated_qr_event_id']);
        }

        require_once __DIR__ . '/../Views/attendance/manage.php';
    }


    // Generate or regenerate QR attendance session
    public function generateQR()
    {
        $this->checkAdmin();

        $eventId = (int) ($_POST['event_id'] ?? 0);
        $opensAt = trim($_POST['opens_at'] ?? '');
        $closesAt = trim($_POST['closes_at'] ?? '');

        if ($eventId <= 0 || empty($opensAt) || empty($closesAt)) {
            $_SESSION['error'] = "Please provide the attendance opening and closing times.";
            header('Location: /admin/dashboard');
            exit;
        }

        try {
            $eventModel = new Event();
            $event = $eventModel->getEventById($eventId);

            if (!$event) {
                throw new Exception("Event not found.");
            }

            if ($event['status'] === 'cancelled') {
                throw new Exception("Attendance cannot be created for a cancelled event.");
            }

            $attendanceModel = new Attendance();

            $token = $attendanceModel->generateSession(
                $eventId,
                $opensAt,
                $closesAt,
                $_SESSION['user_id'] 
            );

            // Keep the original token temporarily for QR display
            $_SESSION['generated_qr_token'] = $token;
            $_SESSION['generated_qr_event_id'] = $eventId;

            $_SESSION['success'] = "QR attendance session generated successfully.";

        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: /admin/attendance?event_id=' . $eventId);
        exit;
    }


    // Activate QR attendance
    public function activate()
    {
        $this->checkAdmin();

        $eventId = (int) ($_POST['event_id'] ?? 0);

        try {
            if ($eventId <= 0) {
                throw new Exception("Invalid event ID.");
            }

            $eventModel = new Event();
            $event = $eventModel->getEventById($eventId);

            if (!$event || $event['status'] === 'cancelled') {
                throw new Exception("Attendance cannot be activated for this event.");
            }

            $attendanceModel = new Attendance();
            $attendanceModel->activateSession($eventId);

            $_SESSION['success'] = "QR attendance activated successfully.";

        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: /admin/attendance?event_id=' . $eventId);
        exit;
    }


    // Deactivate QR attendance
    public function deactivate()
    {
        $this->checkAdmin();

        $eventId = (int) ($_POST['event_id'] ?? 0);

        try {
            if ($eventId <= 0) {
                throw new Exception("Invalid event ID.");
            }

            $attendanceModel = new Attendance();
            $attendanceModel->deactivateSession($eventId);

            $_SESSION['success'] = "QR attendance deactivated successfully.";

        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }

        header('Location: /admin/attendance?event_id=' . $eventId);
        exit;
    }

    public function scan()
    {
        $eventId = filter_input(INPUT_GET, 'event_id', FILTER_VALIDATE_INT);
        $token = $_GET['token'] ?? '';

        if (!$eventId || !is_string($token) || $token === '') {
            http_response_code(400);
            echo "Invalid attendance QR code.";
            return;
        }

        // Check whether the participant is logged in
        if (!isset($_SESSION['user_id'])) {

            $_SESSION['attendance_scan_url'] =
                '/attendance/scan?event_id=' . $eventId .
                '&token=' . urlencode($token);

            header('Location: /login');
            exit;
        }

        // Only participants can check in
        if (($_SESSION['user_role'] ?? '') !== 'participant') {
            http_response_code(403);
            echo "Only participants can check in.";
            return;
        }

        $attendanceModel = new Attendance();

        try {
            $attendanceModel->checkIn(
                $eventId,
                $token,
                $_SESSION['user_id']
            );

            $status = 'success';
            $message = 'Your attendance has been recorded successfully.';

        } catch (Exception $e) {

            $status = 'error';
            $message = $e->getMessage();
        }

        require_once __DIR__ . '/../Views/attendance/result.php';
    }
}
