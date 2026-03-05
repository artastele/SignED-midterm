<?php

require __DIR__ . '/vendor/autoload.php';

spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/core/' . $class . '.php',
        __DIR__ . '/app/controllers/' . $class . '.php',
        __DIR__ . '/app/models/' . $class . '.php',
    ];

    foreach ($paths as $file) {
        if (file_exists($file)) {
            require $file;
            return;
        }
    }
});

Session::start();

$router = new Router();

$router->get('/', [AuthController::class, 'showLogin']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->get('/verify-email', [AuthController::class, 'verifyEmail']);
$router->get('/otp', [AuthController::class, 'showOtp']);
$router->get('/home', [HomeController::class, 'index']);
$router->get('/google/redirect', [GoogleAuthController::class, 'redirectToGoogle']);
$router->get('/google/callback', [GoogleAuthController::class, 'handleCallback']);

$router->post('/register', [AuthController::class, 'register']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/otp', [AuthController::class, 'verifyOtp']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->dispatch();