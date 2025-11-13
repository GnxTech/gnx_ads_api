<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../domain/interfaces/ICampanhaRepository.php";

class CampanhaRepositoryPostgres implements ICampanhaRepository {

    public function criar(Campanha $c) {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            INSERT INTO campanhas (titulo, descricao, regiao, verba, imagem_url, status, solicitante_id)
            VALUES (:t, :d, :r, :v, :img, 'pendente', :s)
        ");
        $stmt->execute([
            't' => $c->titulo,
            'd' => $c->descricao,
            'r' => $c->regiao,
            'v' => $c->verba,
            'img' => $c->imagem_url,
            's' => $c->solicitante_id
        ]);
    }

    public function listar() {
        $db = Database::getConnection();
        return $db->query("SELECT * FROM campanhas ORDER BY id DESC")
                  ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ativar($campanhaId, $dataFimPlanejado) {
        $db = Database::getConnection();

        $stmt = $db->prepare("
            UPDATE campanhas 
            SET status = 'ativa', 
                data_ativacao = NOW(),
                data_fim_planejado = :fim
            WHERE id = :id
        ");

        $stmt->execute([
            'id'  => $campanhaId,
            'fim' => $dataFimPlanejado
        ]);
    }

    public function encerrar($campanhaId, $motivo = null) {
        $db = Database::getConnection();

        $stmt = $db->prepare("
            UPDATE campanhas 
            SET status = 'encerrada', 
                data_encerramento = NOW()
            WHERE id = :id
        ");

        $stmt->execute(['id' => $campanhaId]);
    }
}
