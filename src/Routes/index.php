<?php

use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Router;

$router = new Router();

$router->get('/', HomeController::class, 'index');
$router->get('/auth/login', AuthController::class, 'login');
$router->get('/auth/register', AuthController::class, 'register');
$router->get('/auth/logout', AuthController::class, 'logout');
$router->post('/auth/_login', AuthController::class, '_login');
$router->post('/auth/_register', AuthController::class, '_register');

$router->dispatch();