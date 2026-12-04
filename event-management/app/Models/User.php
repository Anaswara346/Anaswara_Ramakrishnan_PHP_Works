<?php

require_once __DIR__ . '/../Core/Database.php';

class User
{
    private $db;

    public function __construct()
    {
        $database = new Database();

        $this->db = $database->connect();
    }

    // Register a new user
    public function register($data)
    {
        $sql = "INSERT INTO users (
                    name,
                    email,
                    password,
                    role
                )
                VALUES (
                    :name,
                    :email,
                    :password,
                    'participant'
                )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':name' => $data['name'],
            ':email' => $data['email'],
            ':password' => password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            )
        ]);
    }

    // Find user by email
    public function getUserByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = :email";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':email' => $email
        ]);

        return $stmt->fetch();
    }

    public function getUserById($userId)
    {
        $sql = "SELECT user_id, name, email, role, created_at
                FROM users
                WHERE user_id = :user_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':user_id' => $userId
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function emailInUseByAnotherUser($email, $userId)
    {
        $sql = "SELECT 1
                FROM users
                WHERE LOWER(email) = LOWER(:email)
                AND user_id <> :user_id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':email' => $email,
            ':user_id' => $userId
        ]);

        return (bool) $stmt->fetchColumn();
    }

    public function updateProfile($userId, $name, $email)
    {
        $sql = "UPDATE users
                SET name = :name,
                    email = :email
                WHERE user_id = :user_id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':user_id' => $userId
        ]);

        return $stmt->rowCount() === 1;
    }

    public function changePassword($userId, $currentPassword, $newPassword)
    {
        $sql = "SELECT password
                FROM users
                WHERE user_id = :user_id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':user_id' => $userId
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($currentPassword, $user['password'])) {
            return false;
        }

        $sql = "UPDATE users
                SET password = :new_password
                WHERE user_id = :user_id
                AND password = :current_password";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':new_password' => password_hash($newPassword, PASSWORD_DEFAULT),
            ':user_id' => $userId,
            ':current_password' => $user['password']
        ]);

        return $stmt->rowCount() === 1;
    }
}