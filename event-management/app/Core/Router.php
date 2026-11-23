<?php 
// A Router determines which code should execute when a user visits a particular URL.

class Router
{
    private $routes = [];

    // Register GET routes

    public function get($uri, $callback)
    {
        $this->routes['GET'][$uri] = $callback;
    }

    // Register POST routes 

    public function post($uri, $callback)
    {
        $this->routes['POST'][$uri] = $callback;
    }
    // Match and execute the requested route

    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];

        $uri = parse_url($_SERVER["REQUEST_URI"],PHP_URL_PATH);

        $uri = rtrim($uri, '/') ?: '/';

        if (isset($this->routes[$method][$uri])) {
            $callback = $this->routes[$method][$uri];
            call_user_func($callback);;
        } else {
            http_response_code(404);

            echo "404 - Page Not Found";
        }
    }
}