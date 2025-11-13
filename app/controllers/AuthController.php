<?php

require_once __DIR__ . "/../infrastructure/repositories/UsuarioRepositoryPostgres.php";
require_once __DIR__ . "/../domain/usecases/LoginUseCase.php";
require_once __DIR__ . "/../core/JWT.php";

class AuthController {

    private $config;

    public function __construct() {
        $this->config = require __DIR__ . "/../config/config.php";
    }

    public function login() {
        $data = json_decode(file_get_contents("php://input"), true);

        $email = $data['email'] ?? '';
        $senha = $data['senha'] ?? '';

        if (!$email || !$senha) {
            http_response_code(400);
            echo json_encode(['erro' => 'Informe e-mail e senha']);
            return;
        }

        $repo = new UsuarioRepositoryPostgres();
        $usecase = new LoginUseCase($repo);

        $usuario = $usecase->execute($email, $senha);

        if (!$usuario) {
            http_response_code(401);
            echo json_encode(['erro' => 'Credenciais inválidas']);
            return;
        }

        $payload = [
            'id'   => $usuario['id'],
            'nome' => $usuario['nome'],
            'role' => $usuario['role'],
            'exp'  => time() + (60 * 60 * 6) // 6h
        ];

        $token = JWT::encode($payload, $this->config['jwt_secret']);

        echo json_encode(['token' => $token, 'nome' => $usuario['nome'], 'role' => $usuario['role']]);
    }
}
