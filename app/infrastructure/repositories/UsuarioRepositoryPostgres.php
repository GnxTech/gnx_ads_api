<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../domain/interfaces/IUsuarioRepository.php";

class UsuarioRepositoryPostgres implements IUsuarioRepository {

    public function buscarPorEmail($email) {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

}
