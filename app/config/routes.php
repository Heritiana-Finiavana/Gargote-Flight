<?php

use app\controllers\ApiExampleController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

use flight\net\Response;
use app\controllers\AuthController;
use app\controllers\UserController;

use Flight;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function (Router $router) use ($app) {



	$router->group('/', function () use ($router) {

		$router->get('home', function () {
			Flight::render('welcome');
		});

		$router->group('auth', function () use ($router) {
			$router->get('/login', [AuthController::class, 'showLoginForm']);
			$router->post('/login', [AuthController::class, 'login']);
			$router->get('/logout', [AuthController::class, 'logout']);
		});

		$router->group('users', function () use ($router) {
			$router->get('/register', [UserController::class, 'showRegisterForm']);
			$router->post('/register', [UserController::class, 'register']);
		});
	});
}, [SecurityHeadersMiddleware::class]);
