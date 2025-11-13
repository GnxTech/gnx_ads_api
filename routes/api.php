<?php

$router->add("POST", "/api/login", [new AuthController, 'login']);

$router->add("POST", "/api/campanhas", [new CampanhaController, 'criar']);
$router->add("GET",  "/api/campanhas", [new CampanhaController, 'listar']);

$router->add("PUT",  "/api/campanhas/ativar", function() {
    $id = $_GET['id'];
    (new CampanhaController)->ativar($id);
});

$router->add("PUT",  "/api/campanhas/encerrar", function() {
    $id = $_GET['id'];
    (new CampanhaController)->encerrar($id);
});

$router->add("GET", "/api/campanhas/timeline", function() {
    $id = $_GET['id'];
    (new CampanhaController)->timeline($id);
});
