<?php

class UploadService {

    private $diretorio;

    public function __construct() {
        // pasta /public/uploads
        $this->diretorio = __DIR__ . '/../../public/uploads/';

        if (!is_dir($this->diretorio)) {
            mkdir($this->diretorio, 0775, true);
        }
    }

    public function salvar(array $arquivo) {
        if (!isset($arquivo['error']) || $arquivo['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Erro ao enviar arquivo.");
        }

        $ext = pathinfo($arquivo['name'], PATHINFO_EXTENSION);
        $nome = uniqid('camp_', true) . '.' . $ext;

        $destino = $this->diretorio . $nome;

        if (!move_uploaded_file($arquivo['tmp_name'], $destino)) {
            throw new Exception("Falha ao salvar arquivo.");
        }

        // salvamos apenas o nome do arquivo no banco
        return $nome;
    }
}
