<?php

/*
 * Copyright 2026 VoroDeveloper
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *     http://apache.org
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

declare(strict_types=1);


use App\Controllers\HelloWorldController;
use App\Http\JsonResponse;
use App\Http\Router;


$autoloadPaths = [
    __DIR__ . '/../vendor/autoload.php',                          // En local (holamundo-api/public/index.php)
    __DIR__ . '/../../../apis/holamundo-api/vendor/autoload.php', // En hosting (public_html/api/holamundo/index.php)
];

$autoloadLoaded = false;

foreach ($autoloadPaths as $file) {
    if (is_file($file) && is_readable($file)) {
        require_once $file;
        $autoloadLoaded = true;
        break;
    }
}

if (!$autoloadLoaded) {
    error_log('Error crítico: No se encontró el autoloader de Composer (ejecuta "composer install"). Rutas comprobadas: ' . implode(', ', $autoloadPaths));
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'error' => [
            'tipo' => 'ERROR_INTERNO_SERVIDOR',
            'mensaje' => 'El servicio no está disponible temporalmente debido a un error interno.',
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}


// Cabeceras CORS estándar para APIs públicas
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    JsonResponse::send(null, 204);
}

// Captura global de errores no controlados
set_exception_handler(function (Throwable $e): void {
    error_log($e->getMessage());
    JsonResponse::error('Error interno del servidor', 500, 'ERROR_INTERNO_DEL_SERVIDOR');
});

// Definición de rutas
$router = new Router();

// 1. Rutas fijas SIEMPRE primero
$router->get('/', [HelloWorldController::class, 'indexGet']);
$router->get('/idiomas', [HelloWorldController::class, 'languagesGet']);

// 2. Dynamic routes AFTER static routes
$router->get('/{codigoIdioma}', [HelloWorldController::class, 'helloWorldGet']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
