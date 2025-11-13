<?php

class AtivarCampanhaUseCase {

    private $repoCampanhas;
    private $repoEventos;

    public function __construct(ICampanhaRepository $cRepo, IEventoRepository $eRepo) {
        $this->repoCampanhas = $cRepo;
        $this->repoEventos   = $eRepo;
    }

    public function execute($campanhaId, $dataFimPlanejado) {
        $this->repoCampanhas->ativar($campanhaId, $dataFimPlanejado);
        $this->repoEventos->registrar($campanhaId, 'ativado', 'Campanha ativada');
    }
}
