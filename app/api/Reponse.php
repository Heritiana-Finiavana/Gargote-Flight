<?php

namespace app\api;

use Flight;

class Reponse
{
    public static function ok($data, int $code = 200): void
    {
        Flight::json($data, $code);
    }

    public static function erreur(string $message, int $code): void
    {
        Flight::json(['erreur' => $message], $code);
    }

    public static function paginated(
        array $data,
        int $page,
        int $limite,
        int $total,
        int $code = 200
    ): void {
        Flight::json([
            'data' => $data,
            'meta' => [
                'page' => $page,
                'limite' => $limite,
                'total' => $total
            ]
        ], $code);
    }
}
