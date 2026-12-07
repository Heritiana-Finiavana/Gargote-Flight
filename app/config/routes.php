<?php

use app\controllers\ApiExampleController;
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

	$router->get('/hello-world/@name', function ($name) {
		echo '<h1>Hello world! Oh hey ' . $name . '!</h1>';
	});

	$router->group('/api', function () use ($router) {
		$router->get('/users', [ApiExampleController::class, 'getUsers']);
		$router->get('/users/@id:[0-9]', [ApiExampleController::class, 'getUser']);
		$router->post('/users/@id:[0-9]', [ApiExampleController::class, 'updateUser']);
	});
}, [SecurityHeadersMiddleware::class]);
