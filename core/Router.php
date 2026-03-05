<?php

class Router {
    private array $routes = [
        'GET'  => [],
        'POST' => [],
    ];

    public function get(string $path, array $handler): void {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, array $handler): void {
        $this->routes['POST'][$path] = $handler;
    }

 public function dispatch(): void {
    $method = $_SERVER['REQUEST_METHOD'];

    // ✅ Query routing: /midterm/?r=login
    $r = $_GET['r'] ?? '';
    $uri = '/' . trim($r, '/');
    if ($uri === '/') $uri = '/';

    $handler = $this->routes[$method][$uri] ?? null;

    if (!$handler) {
        http_response_code(404);
        echo "404 Not Found: " . htmlspecialchars($uri);
        return;
    }

    [$class, $methodName] = $handler;

    if (!class_exists($class)) {
        http_response_code(500);
        echo "Controller not found: " . htmlspecialchars($class);
        return;
    }

    $controller = new $class();

    if (!method_exists($controller, $methodName)) {
        http_response_code(500);
        echo "Method not found: " . htmlspecialchars($methodName);
        return;
    }


    $controller->$methodName();
}
}