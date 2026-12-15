<?php

use app\api\DeprecationMiddleware;
use app\api\Reponse;
use app\api\v1\CommandeControllerV1;
use app\api\v2\CommandeControllerV2;

Flight::group('/api/v1', function () {
    Flight::route('GET /commandes',        [CommandeControllerV1::class, 'index']);
    Flight::route('GET /commandes/@id',    [CommandeControllerV1::class, 'show']);
    Flight::route('POST /commandes',       [CommandeControllerV1::class, 'create']);
    Flight::route('PUT /commandes/@id',    [CommandeControllerV1::class, 'update']);
    Flight::route('DELETE /commandes/@id', [CommandeControllerV1::class, 'delete']);

    Flight::map('notFound', function () {
        Reponse::erreur('Route introuvable', 404);
    });
}, [new DeprecationMiddleware()]);

Flight::group('/api/v2', function () {
    Flight::route('GET /commandes', [CommandeControllerV2::class, 'index']);
});
