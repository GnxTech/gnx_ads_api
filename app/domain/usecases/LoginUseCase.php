<?php

class LoginUseCase {

    private $repo;

    public function __construct(IUsuarioRepository $repo) {
        $this->repo = $repo;
    }

    public function execute($email, $senha) {

        $usuario = $this->repo->buscarPorEmail($email);
        if (!$usuario) return false;

        if (!password_verify($senha, $usuario['senha_hash'])) {
            return false;
        }

        return $usuario;
    }
}
