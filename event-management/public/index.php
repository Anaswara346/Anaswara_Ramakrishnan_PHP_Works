<?php
// Creating the application entry point 

session_start();
// A session lets us temporarily store a message and display it after redirecting to another page.


require_once __DIR__ . '/../app/Core/Router.php';

// Create Router object

$router = new Router();

// Load route definitions
require_once __DIR__ . '/../routes/web.php';

// Execute requested route
$router->dispatch();