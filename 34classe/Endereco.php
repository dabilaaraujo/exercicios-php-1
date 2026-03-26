<?php

class Endereco {
    public $rua;
    public $cidade;

    public function __construct($rua, $cidade) {
        $this->rua = $rua;
        $this->cidade = $cidade;
    }
}