<?php

require_once __DIR__ . '/../Models/User.php';

class AuthController
{
    // Display registration page
    public function register()
    {
        $pageTitle = "Register";

        require_once __DIR__ . '/../Views/auth/register.php';
    }

    // Process registration form
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'email' => strtolower(trim($_POST['email'] ?? '')),
            'password' => $_POST['password'] ?? ''
        ];

        // Validate input
        if (
            $data['name'] === '' ||
            !filter_var($data['email'], FILTER_VALIDATE_EMAIL) ||
            strlen($data['password']) < 8
        ) {
            $_SESSION['error'] = "Please enter valid details. Password must contain at least 8 characters.";

            header('Location: /register');
            exit;
        }

        $userModel = new User();

        // Check whether email already exists
        $existingUser = $userModel->getUserByEmail($data['email']);

        if ($existingUser) {
            $_SESSION['error'] = "This email address is already registered.";

            header('Location: /register');
            exit;
        }

        // Save user
        $userModel->register($data);

        $_SESSION['success'] = "Registration successful! You can now log in.";

        header('Location: /login');
        exit;
    }

    // Display login page
   public function login()
    {
        $redirect = $_GET['redirect'] ?? '';

        // Only allow local application paths
        if (
            $redirect !== '' &&
            str_starts_with($redirect, '/') &&
            !str_starts_with($redirect, '//')
        ) {
            $_SESSION['redirect_after_login'] = $redirect;
        }

        $pageTitle = "Login";

        require_once __DIR__ . '/../Views/auth/login.php';
    }

    // Process login
    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $email = strtolower(trim($_POST['email'] ?? ''));

        $password = $_POST['password'] ?? '';

        if (
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            $password === ''
        ) {
            $_SESSION['error'] = "Please enter valid login details.";

            header('Location: /login');
            exit;
        }

        $userModel = new User();

        $user = $userModel->getUserByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {

            $_SESSION['error'] = "Invalid email or password.";

            header('Location: /login');
            exit;
        }

        // Regenerate session ID after successful login
        session_regenerate_id(true);

        // Store logged-in user details
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        // Redirect based on role
        if ($user['role'] === 'admin') {

            header('Location: /admin/dashboard');

        } else {

            $redirect = $_SESSION['redirect_after_login'] ?? '/dashboard';

            unset($_SESSION['redirect_after_login']);

            header('Location: ' . $redirect);

        }

        exit;
    }
    // Logout user
    public function logout()
    {
        $_SESSION = [];

        session_destroy();

        header('Location: /login');
        exit;
    }
}