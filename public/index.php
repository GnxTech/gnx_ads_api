<?php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Pré-flight CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

/*
|--------------------------------------------------------------------------
| IMPORTA OS ARQUIVOS DO CORE
|--------------------------------------------------------------------------
*/
require_once __DIR__ . "/../app/core/Router.php";
require_once __DIR__ . "/../app/core/JWT.php";
require_once __DIR__ . "/../app/core/AuthMiddleware.php";

/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/
require_once __DIR__ . "/../app/controllers/AuthController.php";
require_once __DIR__ . "/../app/controllers/CampanhaController.php";

/*
|--------------------------------------------------------------------------
| REPOSITORIES
|--------------------------------------------------------------------------
*/
require_once __DIR__ . "/../app/infrastructure/repositories/UsuarioRepositoryPostgres.php";
require_once __DIR__ . "/../app/infrastructure/repositories/CampanhaRepositoryPostgres.php";
require_once __DIR__ . "/../app/infrastructure/repositories/EventoRepositoryPostgres.php";

/*
|--------------------------------------------------------------------------
| SERVICES
|--------------------------------------------------------------------------
*/
require_once __DIR__ . "/../app/infrastructure/services/UploadService.php";

/*
|--------------------------------------------------------------------------
| USECASES
|--------------------------------------------------------------------------
*/
require_once __DIR__ . "/../app/domain/usecases/LoginUseCase.php";
require_once __DIR__ . "/../app/domain/usecases/CriarCampanhaUseCase.php";
require_once __DIR__ . "/../app/domain/usecases/AtivarCampanhaUseCase.php";
require_once __DIR__ . "/../app/domain/usecases/EncerrarCampanhaUseCase.php";
require_once __DIR__ . "/../app/domain/usecases/ListarTimelineUseCase.php";

/*
|--------------------------------------------------------------------------
| ROTAS
|--------------------------------------------------------------------------
*/
$router = new Router();
require_once __DIR__ . "/../routes/api.php";

/*
|--------------------------------------------------------------------------
| DISPATCH
|--------------------------------------------------------------------------
*/
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$router->run($uri, $method);
