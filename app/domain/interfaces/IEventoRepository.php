<?php

interface IEventoRepository {
    public function registrar($campanhaId, $tipo, $descricao);
    public function listarPorCampanha($campanhaId);
}
