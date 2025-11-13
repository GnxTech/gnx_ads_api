<?php

class ListarCampanhasUseCase
{
    private $campanhaRepository;

    public function __construct($campanhaRepository)
    {
        $this->campanhaRepository = $campanhaRepository;
    }

    public function execute($filtros = [])
    {
        return $this->campanhaRepository->listar($filtros);
    }
}