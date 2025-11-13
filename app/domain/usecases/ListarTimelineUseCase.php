<?php

class ListarTimelineUseCase {

    private $repo;

    public function __construct(IEventoRepository $repo) {
        $this->repo = $repo;
    }

    public function execute($campanhaId) {
        return $this->repo->listarPorCampanha($campanhaId);
    }
}
