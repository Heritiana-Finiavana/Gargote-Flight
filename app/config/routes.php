<?php

use app\controllers\ApiExampleController;
use app\controllers\AuditLogController;
use app\controllers\CategoryController;
use app\controllers\OrderController;
use app\controllers\PasswordResetController;
use app\controllers\PlatController;
use app\controllers\ProfileController;
use app\controllers\StockController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function (Router $router) use ($app) {

	Flight::route('GET /', function () {
		Flight::render('home', [], 'content');
		Flight::render('layouts/main', [
			'title' => 'Accueil — Gargote'
		]);
	});

	Flight::map('notFound', function () use ($app) {
		$app->response()->status(404);
		http_response_code(404);

		$app->render('errors/404', [], 'content');

		$app->render('layouts/main', [
			'title' => 'Page introuvable (404) — Gargote Manager'
		]);
	});

	Flight::map('unauthorized', function () use ($app) {
		$app->response()->status(401);
		http_response_code(401);

		$app->render('errors/401', [], 'content');

		$app->render('layouts/main', [
			'title' => 'Authentification requise (401) — Gargote Manager'
		]);
	});

	$router->get('/401', function () {
		Flight::unauthorized();
	});

	Flight::map('forbidden', function () use ($app) {
		$app->response()->status(403);
		http_response_code(403);

		$app->render('errors/403', [], 'content');

		$app->render('layouts/main', [
			'title' => 'Accès refusé (403) — Gargote Manager'
		]);
	});

	$router->get('/403', function () {
		Flight::forbidden();
	});

	$router->get('/hello-world/@name', function ($name) {
		echo '<h1>Hello world! Oh hey ' . $name . '!</h1>';
	});

	$router->group('/categories', function () use ($router) {
		$router->get('', [CategoryController::class, 'index']);
		$router->get('/create', [CategoryController::class, 'createForm']);
		$router->post('/create', [CategoryController::class, 'store']);
		$router->get('/@id:[0-9]+/edit', [CategoryController::class, 'editForm']);
		$router->post('/@id:[0-9]+/edit', [CategoryController::class, 'update']);
		$router->post('/@id:[0-9]+/delete', [CategoryController::class, 'delete']);
	});

	$router->group('/plats', function () use ($router) {
		$router->get('', [PlatController::class, 'index']);
		$router->get('/create', [PlatController::class, 'createForm']);
		$router->post('/create', [PlatController::class, 'store']);
		$router->get('/@id:[0-9]+/edit', [PlatController::class, 'editForm']);
		$router->post('/@id:[0-9]+/edit', [PlatController::class, 'update']);
		$router->post('/@id:[0-9]+/toggle', [PlatController::class, 'toggleAvailability']);
		$router->post('/@id:[0-9]+/delete', [PlatController::class, 'delete']);
	});

	$router->group('/orders', function () use ($router) {
		$router->get('', [OrderController::class, 'index']);
		$router->get('/create', [OrderController::class, 'createForm']);
		$router->post('/create', [OrderController::class, 'store']);
		$router->get('/@id:[0-9]+', [OrderController::class, 'show']);
		$router->post('/@id:[0-9]+/status', [OrderController::class, 'updateStatus']);
		$router->post('/@id:[0-9]+/cancel', [OrderController::class, 'cancel']);
	});

	$router->get('/profile', [ProfileController::class, 'index']);
	$router->post('/profile', [ProfileController::class, 'updateProfile']);
	$router->post('/profile/password', [ProfileController::class, 'updatePassword']);
	$router->get('/settings', [ProfileController::class, 'settings']);
	$router->post('/settings', [ProfileController::class, 'updateSettings']);

	$router->get('/forgot-password', [PasswordResetController::class, 'forgotForm']);
	$router->post('/forgot-password', [PasswordResetController::class, 'sendResetLink']);
	$router->get('/reset-password/@token:[a-f0-9]+', [PasswordResetController::class, 'resetForm']);
	$router->post('/reset-password/@token:[a-f0-9]+', [PasswordResetController::class, 'resetPassword']);

	$router->get('/audit-logs', [AuditLogController::class, 'index']);

	$router->group('/stocks', function () use ($router) {
		$router->get('', [StockController::class, 'index']);
		$router->get('/entry', [StockController::class, 'entryForm']);
		$router->post('/entry', [StockController::class, 'storeEntry']);
	});

	$router->group('/api', function () use ($router) {
		$router->get('/users', [ApiExampleController::class, 'getUsers']);
		$router->get('/users/@id:[0-9]', [ApiExampleController::class, 'getUser']);
		$router->post('/users/@id:[0-9]', [ApiExampleController::class, 'updateUser']);
	});
}, [SecurityHeadersMiddleware::class]);
