<?php

use app\controllers\AuthController;
use app\controllers\UserController;
use app\middlewares\AuthMiddleware;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 */

$router->group('', function (Router $router) {
	$router->get('/', function () {
		Flight::render('welcome');
	});

	$router->get('/home', function () {
		Flight::render('welcome');
	});

	$router->group('/auth', function (Router $router) {
		$router->get('/login', [AuthController::class, 'showLoginForm']);
		$router->post('/login', [AuthController::class, 'login']);
		$router->get('/logout', [AuthController::class, 'logout']);
	});

	$router->group('/users', function (Router $router) {
		$router->get('/register', [UserController::class, 'showRegisterForm']);
		$router->post('/register', [UserController::class, 'register']);
	});

	
	$router->group('/app', function (Router $router) {
		$router->get('/dashboard', function () {
			Flight::render('welcome');
		});
	}, [
		function () {
			return AuthMiddleware::requireAuth();
		},
	]);

	// Routes réservées aux rôles MANAGER et ADMIN
	$router->group('/admin', function (Router $router) {
		$router->get('/users', function () {
			echo 'Espace admin / manager autorisé';
		});
	}, [
		function () {
			return AuthMiddleware::requireRole(['MANAGER', 'ADMIN']);
		},
	]);
}, [SecurityHeadersMiddleware::class]);