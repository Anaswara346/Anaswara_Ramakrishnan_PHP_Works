<?php

require_once __DIR__ . '/../Models/User.php';

class AccountController
{
    public function profile()
    {
        $userId = $this->requireUserId();
        $userModel = new User();
        $user = $userModel->getUserById($userId);

        if (!$user) {
            $_SESSION = [];
            session_regenerate_id(true);
            header('Location: /login');
            exit;
        }

        $csrfToken = $this->getCsrfToken();
        $pageTitle = 'My Profile';

        require_once __DIR__ . '/../Views/account/profile.php';
    }

    public function updateProfile()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $userId = $this->requireUserId();
        $this->validateCsrfToken();

        $name = $_POST['name'] ?? null;
        $email = $_POST['email'] ?? null;

        if (!is_string($name) || !is_string($email)) {
            $_SESSION['error'] = 'Please enter a valid name and email address.';
            header('Location: /profile');
            exit;
        }

        $name = trim($name);
        $email = strtolower(trim($email));
        $nameLength = preg_match_all('/./us', $name, $matches);

        if (
            $name === '' ||
            $nameLength === false ||
            $nameLength > 100 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($email) > 150
        ) {
            $_SESSION['error'] = 'Please enter a valid name and email address.';
            header('Location: /profile');
            exit;
        }

        $userModel = new User();

        try {
            if ($userModel->emailInUseByAnotherUser($email, $userId)) {
                $_SESSION['error'] = 'That email address is already in use.';
                header('Location: /profile');
                exit;
            }

            if (!$userModel->updateProfile($userId, $name, $email)) {
                $_SESSION['error'] = 'Your profile could not be updated. Please try again.';
                header('Location: /profile');
                exit;
            }
        } catch (PDOException $e) {
            if ($e->getCode() === '23505') {
                $_SESSION['error'] = 'That email address is already in use.';
            } else {
                error_log('Profile update failed: ' . $e->getMessage());
                $_SESSION['error'] = 'Your profile could not be updated. Please try again.';
            }

            header('Location: /profile');
            exit;
        }

        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $_SESSION['success'] = 'Your profile has been updated.';

        header('Location: /profile');
        exit;
    }

    public function changePassword()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        $userId = $this->requireUserId();
        $this->validateCsrfToken();

        $currentPassword = $_POST['current_password'] ?? null;
        $newPassword = $_POST['new_password'] ?? null;
        $confirmPassword = $_POST['confirm_password'] ?? null;

        if (
            !is_string($currentPassword) ||
            !is_string($newPassword) ||
            !is_string($confirmPassword) ||
            $currentPassword === '' ||
            strlen($newPassword) < 8 ||
            strlen($newPassword) > 1024 ||
            $newPassword !== $confirmPassword
        ) {
            $_SESSION['error'] = 'Enter your current password, a new password of at least 8 characters, and matching confirmation.';
            header('Location: /profile');
            exit;
        }

        $userModel = new User();

        try {
            if (!$userModel->changePassword($userId, $currentPassword, $newPassword)) {
                $_SESSION['error'] = 'The current password is incorrect or your password has changed. Please try again.';
                header('Location: /profile');
                exit;
            }
        } catch (PDOException $e) {
            error_log('Password change failed: ' . $e->getMessage());
            $_SESSION['error'] = 'Your password could not be changed. Please try again.';
            header('Location: /profile');
            exit;
        }

        session_regenerate_id(true);
        $_SESSION['success'] = 'Your password has been changed.';

        header('Location: /profile');
        exit;
    }

    private function requireUserId()
    {
        $userId = filter_var(
            $_SESSION['user_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$userId || $userId < 1) {
            header('Location: /login');
            exit;
        }

        return (int) $userId;
    }

    private function getCsrfToken()
    {
        if (
            !isset($_SESSION['account_csrf_token']) ||
            !is_string($_SESSION['account_csrf_token']) ||
            strlen($_SESSION['account_csrf_token']) !== 64
        ) {
            $_SESSION['account_csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['account_csrf_token'];
    }

    private function validateCsrfToken()
    {
        $expected = $_SESSION['account_csrf_token'] ?? null;
        $submitted = $_POST['csrf_token'] ?? null;

        if (
            !is_string($expected) ||
            !is_string($submitted) ||
            !hash_equals($expected, $submitted)
        ) {
            http_response_code(403);
            exit('Invalid form token. Reload the page and try again.');
        }
    }
}
