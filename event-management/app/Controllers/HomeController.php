<?php

// The Controller handles the application logic. 
// It should not contain the HTML design.


class HomeController 
{
    public function index()
    {
        $pageTitle = "Event Management System";

        require_once __DIR__.'/../Views/home/index.php';
    }
}