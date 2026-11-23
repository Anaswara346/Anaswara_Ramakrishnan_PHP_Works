<?php

require_once __DIR__ . '/../app/Core/Database.php';

$database = new Database();

$connection = $database->connect();

if($connection) {
    echo "Database connected successfully";
}