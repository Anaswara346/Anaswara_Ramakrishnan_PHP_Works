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
}