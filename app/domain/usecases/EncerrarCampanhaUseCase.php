<?php

class EncerrarCampanhaUseCase {

    private $repoCampanhas;
    private $repoEventos;

    public function __construct(ICampanhaRepository $cRepo, IEventoRepository $eRepo) {
        $this->repoCampanhas = $cRepo;
        $this->repoEventos   = $eRepo;
    }

    public function execute($campanhaId, $motivo = null) {

        $this->repoCampanhas->encerrar($campanhaId, $motivo);
        
        $msg = $motivo ? "Encerrada: $motivo" : "Campanha encerrada";
        $this->repoEventos->registrar($campanhaId, 'encerrado', $msg);
    }
}
