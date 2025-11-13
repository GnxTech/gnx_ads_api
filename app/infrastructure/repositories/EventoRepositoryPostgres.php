<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../domain/interfaces/IEventoRepository.php";

class EventoRepositoryPostgres implements IEventoRepository {

    public function registrar($campanhaId, $tipo, $descricao) {
        $db = Database::getConnection();

        $stmt = $db->prepare("
            INSERT INTO eventos (campanha_id, tipo, descricao)
            VALUES (:id, :tipo, :desc)
        ");

        $stmt->execute([
            'id'   => $campanhaId,
            'tipo' => $tipo,
            'desc' => $descricao
        ]);
    }

    public function listarPorCampanha($campanhaId) {
        $db = Database::getConnection();

        $stmt = $db->prepare("
            SELECT * FROM eventos 
            WHERE campanha_id = :id
            ORDER BY data_evento ASC
        ");

        $stmt->execute(['id' => $campanhaId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
