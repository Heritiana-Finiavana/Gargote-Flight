<?php

use app\controllers\AuthController;
use app\controllers\UserController;
use app\middlewares\AuthMiddleware;
use app\controllers\AdminUserController;
use app\controllers\api\v1\CommandeControllerV1;
use app\controllers\ApiExampleController;
use app\controllers\AuditLogController;
use app\controllers\CategoryController;
use app\controllers\CustomerController;
use app\controllers\HomeController;
use app\controllers\OrderController;
use app\controllers\PasswordResetController;
use app\controllers\PlatController;
use app\controllers\ProfileController;
use app\controllers\StockController;
use app\middlewares\SecurityHeadersMiddleware;
use app\controllers\DashboardController;
use app\controllers\EmailVerificationController;
use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 */

$router->group('', function (Router $router) {
	$router->get('/login', [AuthController::class, 'showLoginForm']);
	$router->post('/login', [AuthController::class, 'login']);
	$router->get('/logout', [AuthController::class, 'logout']);
	$router->get('/register', [UserController::class, 'showRegisterForm']);
	$router->post('/register', [UserController::class, 'register']);
	$router->get(
		'/verify-email/@token:[a-f0-9]+',
		[EmailVerificationController::class, 'verify']
	);

	$router->group('/auth', function (Router $router) {
		$router->get('/login', [AuthController::class, 'showLoginForm']);
		$router->post('/login', [AuthController::class, 'login']);
		$router->get('/logout', [AuthController::class, 'logout']);
	});

	$router->group('/users', function (Router $router) {
		$router->get('/register', [UserController::class, 'showRegisterForm']);
		$router->post('/register', [UserController::class, 'register']);
	});
}, [SecurityHeadersMiddleware::class]);
// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function (Router $router) use ($app) {

	Flight::route('GET /', [HomeController::class, 'index']);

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
		$router->group('', function () use ($router) {
			$router->get('/trash', [CategoryController::class, 'trash']);
			$router->post('/@id:[0-9]+/restore', [CategoryController::class, 'restore']);
			$router->get('/create', [CategoryController::class, 'createForm']);
			$router->post('/create', [CategoryController::class, 'store']);
			$router->get('/@id:[0-9]+/edit', [CategoryController::class, 'editForm']);
			$router->post('/@id:[0-9]+/edit', [CategoryController::class, 'update']);
			$router->post('/@id:[0-9]+/delete', [CategoryController::class, 'delete']);
		}, [function () {
			return AuthMiddleware::requireRole(['MANAGER', 'ADMIN']);
		}]);
		$router->group('', function () use ($router) {
			$router->post('/@id:[0-9]+/force-delete', [CategoryController::class, 'forceDelete']);
		}, [function () {
			return AuthMiddleware::requireRole(['ADMIN']);
		}]);
	}, [function () {
		return AuthMiddleware::requireAuth();
	}]);

	$router->group('/plats', function () use ($router) {
		$router->get('', [PlatController::class, 'index']);
		$router->group('', function () use ($router) {
			$router->get('/trash', [PlatController::class, 'trash']);
			$router->post('/@id:[0-9]+/restore', [PlatController::class, 'restore']);
			$router->get('/create', [PlatController::class, 'createForm']);
			$router->post('/create', [PlatController::class, 'store']);
			$router->get('/@id:[0-9]+/edit', [PlatController::class, 'editForm']);
			$router->post('/@id:[0-9]+/edit', [PlatController::class, 'update']);
			$router->post('/@id:[0-9]+/toggle', [PlatController::class, 'toggleAvailability']);
			$router->post('/@id:[0-9]+/delete', [PlatController::class, 'delete']);
		}, [function () {
			return AuthMiddleware::requireRole(['MANAGER', 'ADMIN']);
		}]);
		$router->group('', function () use ($router) {
			$router->post('/@id:[0-9]+/force-delete', [PlatController::class, 'forceDelete']);
		}, [function () {
			return AuthMiddleware::requireRole(['ADMIN']);
		}]);
	}, [function () {
		return AuthMiddleware::requireAuth();
	}]);

	$router->group('/orders', function () use ($router) {
		$router->get('', [OrderController::class, 'index']);
		$router->get('/create', [OrderController::class, 'createForm']);
		$router->post('/create', [OrderController::class, 'store']);
		$router->get('/@id:[0-9]+', [OrderController::class, 'show']);
		$router->group('', function () use ($router) {
			$router->post('/@id:[0-9]+/status', [OrderController::class, 'updateStatus']);
			$router->post('/@id:[0-9]+/cancel', [OrderController::class, 'cancel']);
		}, [function () {
			return AuthMiddleware::requireRole(['MANAGER', 'ADMIN']);
		}]);
	}, [function () {
		return AuthMiddleware::requireAuth();
	}]);

	$router->group('/profile', function () use ($router) {
		$router->get('', [ProfileController::class, 'index']);
		$router->post('', [ProfileController::class, 'updateProfile']);
		$router->post('/password', [ProfileController::class, 'updatePassword']);
	}, [function () {
		return AuthMiddleware::requireAuth();
	}]);

	$router->group('/settings', function () use ($router) {
		$router->get('', [ProfileController::class, 'settings']);
		$router->post('', [ProfileController::class, 'updateSettings']);
	}, [function () {
		return AuthMiddleware::requireAuth();
	}]);

	$router->get('/forgot-password', [PasswordResetController::class, 'forgotForm']);
	$router->post('/forgot-password', [PasswordResetController::class, 'sendResetLink']);
	$router->get('/reset-password/@token:[a-f0-9]+', [PasswordResetController::class, 'resetForm']);
	$router->post('/reset-password/@token:[a-f0-9]+', [PasswordResetController::class, 'resetPassword']);

	$router->group('/admin/journal', function () use ($router) {
		$router->get('', [AuditLogController::class, 'index']);
	}, [function () {
		return AuthMiddleware::requireRole(['ADMIN']);
	}]);

	$router->group('/admin/users', function () use ($router) {
		$router->get('', [AdminUserController::class, 'index']);
		$router->get('/trash', [AdminUserController::class, 'trash']);
		$router->get('/create', [AdminUserController::class, 'createForm']);
		$router->post('/create', [AdminUserController::class, 'store']);
		$router->get('/@id:[0-9]+/edit', [AdminUserController::class, 'editForm']);
		$router->post('/@id:[0-9]+/edit', [AdminUserController::class, 'update']);
		$router->post('/@id:[0-9]+/role', [AdminUserController::class, 'changeRole']);
		$router->post('/@id:[0-9]+/delete', [AdminUserController::class, 'delete']);
		$router->post('/@id:[0-9]+/restore', [AdminUserController::class, 'restore']);
		$router->post('/@id:[0-9]+/force-delete', [AdminUserController::class, 'forceDelete']);
	}, [function () {
		return AuthMiddleware::requireRole(['ADMIN']);
	}]);

	$router->group('/customers', function () use ($router) {
		$router->get('', [CustomerController::class, 'index']);
		$router->get('/trash', [CustomerController::class, 'trash']);
		$router->post('/@id:[0-9]+/restore', [CustomerController::class, 'restore']);
		$router->post('/@id:[0-9]+/force-delete', [CustomerController::class, 'forceDelete']);
		$router->get('/@id:[0-9]+', [CustomerController::class, 'show']);
		$router->get('/create', [CustomerController::class, 'createForm']);
		$router->post('/create', [CustomerController::class, 'store']);
		$router->get('/@id:[0-9]+/edit', [CustomerController::class, 'editForm']);
		$router->post('/@id:[0-9]+/edit', [CustomerController::class, 'update']);
		$router->post('/@id:[0-9]+/delete', [CustomerController::class, 'delete']);
	}, [function () {
		return AuthMiddleware::requireRole(['ADMIN']);
	}]);

	$router->group('/stocks', function () use ($router) {
		$router->get('', [StockController::class, 'index']);
		$router->get('/entry', [StockController::class, 'entryForm']);
		$router->post('/entry', [StockController::class, 'storeEntry']);
	}, [function () {
		return AuthMiddleware::requireRole(['MANAGER', 'ADMIN']);
	}]);

	$router->group('/api', function () use ($router) {
		$router->get('/users', [ApiExampleController::class, 'getUsers']);
		$router->get('/users/@id:[0-9]', [ApiExampleController::class, 'getUser']);
		$router->post('/users/@id:[0-9]', [ApiExampleController::class, 'updateUser']);
		$router->group('/dashboard', function () use ($router) {
			$router->get('/evolution', [
				DashboardController::class,
				'evolution',
			]);
		}, [
			function () {
				return AuthMiddleware::requireAuth();
			}
		]);
	});

	
	// Flight::group('/api/v1', function () {
	// 	Flight::route('GET /commandes', [CommandeControllerV1::class, 'index']);
	// 	Flight::route('GET /commandes/@id', [CommandeControllerV1::class, 'show']);
	// });
	
}, [SecurityHeadersMiddleware::class]);