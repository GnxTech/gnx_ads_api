<?php

class CampanhaController {

    public function criar() {
        $user = AuthMiddleware::check();

        $data = $_POST;

        $upload = new UploadService();
        $imagePath = $upload->salvar($_FILES['imagem']);

        $camp = new Campanha();
        $camp->titulo         = $data['titulo'];
        $camp->descricao      = $data['descricao'];
        $camp->regiao         = $data['regiao'];
        $camp->verba          = $data['verba'];
        $camp->imagem_url     = $imagePath;
        $camp->solicitante_id = $user['id'];

        $repo = new CampanhaRepositoryPostgres();
        $use  = new CriarCampanhaUseCase($repo);
        $use->execute($camp);

        echo json_encode(['ok' => true]);
    }

    public function listar() {
        AuthMiddleware::check();

        $repo = new CampanhaRepositoryPostgres();
        echo json_encode($repo->listar());
    }

    public function ativar($id) {
        $user = AuthMiddleware::check("admin");

        $data = json_decode(file_get_contents("php://input"), true);

        $repoC = new CampanhaRepositoryPostgres();
        $repoE = new EventoRepositoryPostgres();

        $use = new AtivarCampanhaUseCase($repoC, $repoE);
        $use->execute($id, $data['data_fim']);

        echo json_encode(['ok' => true]);
    }

    public function encerrar($id) {
        $user = AuthMiddleware::check();

        $data = json_decode(file_get_contents("php://input"), true);

        $repoC = new CampanhaRepositoryPostgres();
        $repoE = new EventoRepositoryPostgres();

        $use = new EncerrarCampanhaUseCase($repoC, $repoE);
        $use->execute($id, $data['motivo'] ?? null);

        echo json_encode(['ok' => true]);
    }

    public function timeline($id) {
        AuthMiddleware::check();

        $repo = new EventoRepositoryPostgres();
        $use  = new ListarTimelineUseCase($repo);

        echo json_encode(
            $use->execute($id)
        );
    }
}
