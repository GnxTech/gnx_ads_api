<?php

class CriarCampanhaUseCase {

    private $repo;

    public function __construct(ICampanhaRepository $r) {
        $this->repo = $r;
    }

    public function execute(Campanha $c) {
        return $this->repo->criar($c);
    }
}
