<?php

require_once __DIR__.'/../app/Controllers/HomeController.php';
require_once __DIR__ . '/../app/Controllers/EventController.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/DashboardController.php';
require_once __DIR__ . '/../app/Controllers/CategoryController.php';
require_once __DIR__ . '/../app/Controllers/NotificationController.php';
require_once __DIR__ . '/../app/Controllers/AccountController.php';
require_once __DIR__ . '/../app/Controllers/AttendanceController.php';

$router->get('/', function() {
    $controller = new HomeController();

    $controller->index();
});

$router->get('/events', function() {
    $controller = new EventController();
    $controller->index();
});


$router->get('/events/create', function() {
    $controller = new EventController();
    $controller->create();
});

$router->post('/events/store', function() {
    $controller = new EventController();

    $controller->store();
});

$router->get('/events/edit', function () {

    $id = $_GET['id'] ?? 0;

    $controller = new EventController();

    $controller->edit((int) $id);

});

$router->post('/events/update', function () {

    $id = $_GET['id'] ?? 0;

    $controller = new EventController();

    $controller->update((int) $id);

});

$router->post('/events/delete', function () {

    $id = $_GET['id'] ?? 0;

    $controller = new EventController();

    $controller->delete((int) $id);

});

// Registration page
$router->get('/register', function () {

    $controller = new AuthController();

    $controller->register();

});

// Process registration form
$router->post('/register', function () {

    $controller = new AuthController();

    $controller->store();

});

// Login page
$router->get('/login', function () {

    $controller = new AuthController();

    $controller->login();

});

// Process login
$router->post('/login', function () {

    $controller = new AuthController();

    $controller->authenticate();

});

// Account profile and password management
$router->get('/profile', function () {
    $controller = new AccountController();
    $controller->profile();
});

$router->post('/profile/update', function () {
    $controller = new AccountController();
    $controller->updateProfile();
});

$router->post('/profile/change-password', function () {
    $controller = new AccountController();
    $controller->changePassword();
});

// Participant dashboard
$router->get('/dashboard', function () {

    $controller = new DashboardController();

    $controller->index();

});

// Admin dashboard
$router->get('/admin/dashboard', function () {

    $controller = new DashboardController();

    $controller->admin();

});

// Logout
$router->post('/logout', function() {
    $controller = new AuthController();

    $controller->logout();
});

// Register for an event

$router->post('/events/register', function () {
    $eventId = $_GET['id'] ?? 0;

    $controller = new EventController();

    $controller->register((int) $eventId);

});

$router->get('/my-tickets/view', function () {
    $controller = new DashboardController();
    $controller->viewTicket();
});

$router->get('/my-registrations', function () {
    $controller = new DashboardController();
    $controller->myRegistrations();
});

// Admin registrations
$router->get('/admin/registrations', function() {
    $controller = new DashboardController();
    $controller->registrations();
});

// Confirm and cancel registrations
$router->post('/admin/registrations/confirm', function() {
    $controller = new DashboardController();
    $controller->confirmRegistration();
});

$router->post('/admin/registrations/cancel', function () {
    $controller = new DashboardController();
    $controller->cancelRegistration();
});

// Attendance

$router->post('/admin/registrations/attendance', function() {
    $controller = new DashboardController();
    $controller->markAttendance();
});

$router->get('/admin/event-statistics', function () {
    $controller = new DashboardController();
    $controller->eventStatistics();
});

$router->get('/events/show' , function () {
    $id = $_GET['id'] ?? 0;

    $controller = new EventController();
    $controller->show($id);
});

// CATEGORY MANAGEMENT ROUTES

$router->get('/categories', function () {
    $controller = new CategoryController();
    $controller->index();
});

$router->get('/categories/create', function () {
    $controller = new CategoryController();
    $controller->create();
});

$router->post('/categories/store', function () {
    $controller = new CategoryController();
    $controller->store();
});

// Notifications
$router->get('/notifications', function () {
    $controller = new NotificationController();
    $controller->index();
});

$router->post('/notifications/read', function () {
    $controller = new NotificationController();
    $controller->markAsRead();
});

$router->post('/notifications/read-all', function () {
    $controller = new NotificationController();
    $controller->markAllAsRead();
});

// QR Attendance management

$router->get('/admin/attendance', function () {
    $controller = new AttendanceController();
    $controller->manage();
});

$router->post('/admin/attendance/generate', function () {
    $controller = new AttendanceController();
    $controller->generateQR();
});

$router->post('/admin/attendance/activate', function () {
    $controller = new AttendanceController();
    $controller->activate();
});

$router->post('/admin/attendance/deactivate', function() {
    $controller = new AttendanceController();
    $controller->deactivate();
});


// scan route
$router->get('/attendance/scan', function () {
    $controller = new AttendanceController();
    $controller->scan();
});

