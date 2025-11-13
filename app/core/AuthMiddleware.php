<?php

require_once __DIR__ . "/JWT.php";

class AuthMiddleware {

    public static function check($roleRequired = null) {
        $config = require __DIR__ . "/../config/config.php";

        $headers = getallheaders();
        if (!isset($headers['Authorization'])) {
            self::deny('Token não enviado');
        }

        $token = str_replace("Bearer ", "", $headers['Authorization']);
        $payload = JWT::decode($token, $config['jwt_secret']);

        if (!$payload) {
            self::deny('Token inválido');
        }

        if ($roleRequired && $payload['role'] !== $roleRequired) {
            self::deny('Sem permissão');
        }

        // payload vira "usuário logado"
        return $payload;
    }

    private static function deny($msg) {
        http_response_code(401);
        echo json_encode(['erro' => $msg]);
        exit;
    }
}
