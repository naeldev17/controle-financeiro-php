<?php

namespace App;

class Transacao
{
    public $id;
    public $usuarioId;
    public $tipo;
    public $valor;
    public $descricao;
    public $data;
    public $categoriaId;

    private $connection;

    public function __construct($db) {
        $this->connection = $db;
    }
}