<?php
require_once __DIR__.'/../Models/Events.php';
require_once __DIR__ . '/../Models/Registration.php';
require_once __DIR__ . '/../Models/ActivityLog.php';
require_once __DIR__ . '/../Models/Category.php';
require_once __DIR__ . '/../Models/Notification.php';

class EventController
{
   public function index()
   {
        $eventModel = new Event();
        // get search and filter values

        $filters = [
            'search' => trim($_GET['search'] ?? ''),
            'event_date' => $_GET['event_date'] ?? '',
            'availability' => $GET['availability'] ?? '',
            'sort' => $_GET['sort'] ?? 'upcoming',
            'category_id' => $_GET['category_id'] ?? ''
        ];

        // Validate date format
        if ($filters['event_date'] !== '') {
            $date = DateTime::createFromFormat(
                '!Y-m-d',
                $filters['event_date']
            );
            if (
                !$date ||
                $date->format('Y-m-d') !== $filters['event_date']
            ) {
                $filters['event_date'] = '';
            }
        }
        // Validate availability

        if(!in_array(
            $filters['availability'],
            ['', 'available', 'full'],
            true
        )) {
            $filters['availability'] = '';
        }

        // Get filtered events
        $events = $eventModel->getAllEvents($filters);

        $categoryModel = new Category();
        $categories = $categoryModel->getAllCategories();

        $pageTitle = "All Events";

        require_once __DIR__. '/../Views/events/index.php';
   }

    
    // Display create event form
    public function create()
    {
        $pageTitle = "Create Event";
        $categoryModel = new Category();
        $categories = $categoryModel->getAllCategories();

        require_once __DIR__ . '/../Views/events/create.php';
    }


    // Store event details
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }
        $categoryId = $_POST['category_id'] ?? null;
        $data = [
            'event_name' => trim($_POST['event_name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'category_id' => $categoryId,
            'event_date' => $_POST['event_date'] ?? '',
            'start_time' => $_POST['start_time'] ?? '',
            'end_time' => $_POST['end_time'] ?? '',
            'venue' => trim($_POST['venue'] ?? ''),
            'capacity' => $_POST['capacity'] ?? ''
        ];
        // Basic validation
        if (
            $data['event_name'] === '' ||
            $data['event_date'] === '' ||
            $data['start_time'] === '' ||
            $data['venue'] === '' ||
            !filter_var($data['capacity'], FILTER_VALIDATE_INT) ||
            (int) $data['capacity'] <= 0
        ) {
            $_SESSION['error'] = "Please enter valid event details.";

            header('Location: /events/create');
            exit;
        }

        // Validate event time
        if (
                $data['end_time'] !== '' &&
                $data['end_time'] <= $data['start_time']
            ) {
                $_SESSION['error'] = "End time must be later than start time";

                header('Location: /events/create');
                exit;
            }

        $eventModel = new Event();

        $eventModel->createEvent($data);
        // Success Message
        $_SESSION['success'] = "Event created successfully";

        header('Location: /events');
        exit;
    }
    // Display edit form
    public function edit($id)
    {
        $eventModel = new Event();

        $event = $eventModel->getEventById($id);

        if (!$event) {
            $_SESSION['error'] = "Event not found.";
            header("Location: /events");
            exit;
        }

        $categoryModel = new Category();
        $categories = $categoryModel->getAllCategories();
        require_once __DIR__ . '/../Views/events/edit.php';
    }


    // Update event
    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $data = [
            'event_name' => trim($_POST['event_name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'event_date' => $_POST['event_date'] ?? '',
            'start_time' => $_POST['start_time'] ?? '',
            'end_time' => $_POST['end_time'] ?? '',
            'venue' => trim($_POST['venue'] ?? ''),
            'capacity' => $_POST['capacity'] ?? ''
        ];

        if (
            $data['event_name'] === '' ||
            $data['event_date'] === '' ||
            $data['start_time'] === '' ||
            $data['venue'] === '' ||
            !filter_var($data['capacity'], FILTER_VALIDATE_INT) ||
            (int) $data['capacity'] <= 0
        ) {
            $_SESSION['error'] = "Please enter valid event details.";

            header("Location: /events/$id/edit");
            exit;
        }

        if (
            $data['end_time'] !== '' &&
            $data['end_time'] <= $data['start_time']
        ) {
            $_SESSION['error'] = "End time must be later than start time.";

            header("Location: /events/$id/edit");
            exit;
        }

        $eventModel = new Event();

        $eventModel->updateEvent($id, $data);

        $_SESSION['success'] = "Event updated successfully!";

        header('Location: /events');
        exit;
    }

    // Delete an event
    public function delete($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $eventModel = new Event();

        try {

            $eventModel->deleteEvent($id);

            $_SESSION['success'] = "Event deleted successfully!";

        } catch (PDOException $e) {

            $_SESSION['error'] =
                "This event cannot be deleted because it has registrations.";

        }

        header('Location: /events');
        exit;
    }

    // Register participant for an event

    public function register($eventId)
    {
        // Check login
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        // Check participant role
        if ($_SESSION['user_role'] !== 'participant') {
            header('Location: /admin/dashboard');
            exit;
        }

        $registrationModel = new Registration();

        try {

            // Create registration
            $registrationId = $registrationModel->registerForEvent(
                $_SESSION['user_id'],
                $eventId
            );

            // Get event details
            $eventModel = new Event();
            $event = $eventModel->getEventById($eventId);

            if ($event) {

                // Record activity
                $activityLog = new ActivityLog();

                $activityLog->createActivity(
                    $_SESSION['user_id'],
                    $registrationId,
                    'registration_created',
                    $_SESSION['user_name'] . ' registered for ' . $event['event_name']
                );

                // Create notification for admins
                $notificationModel = new Notification();

                $notificationModel->createNotificationForAdmins([
                    'title' => 'New Event Registration',
                    'message' => $_SESSION['user_name'] .
                        ' registered for ' . $event['event_name'] . '.',
                    'notification_type' => 'registration',
                    'related_event_id' => $eventId
                ]);
            }

            $_SESSION['success'] = 'Registration submitted successfully';

        } 
        catch (Exception $e) {

            $_SESSION['error'] = $e->getMessage();
        }
//          catch (Throwable $e) {

//     $_SESSION['error'] = 'Error in: ' .
//         basename($e->getFile()) .
//         ' | Line: ' . $e->getLine() .
//         ' | Message: ' . $e->getMessage();
// }

        header('Location: /events');
        exit;
    }

    // id
    public function show($id)
    {
        $eventModel = new Event();

        $event = $eventModel->getEventById($id);

        if(!$event) {
            $_SESSION['error'] = "Event not found";
            header('Location: /events');
            exit;
        }
        $pageTitle = "Event Details";

        require_once __DIR__. '/../Views/events/show.php';
    }

}