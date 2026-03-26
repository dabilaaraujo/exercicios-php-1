<?php

require_once 'Endereco.php';

class Cliente {
    public string $nome;
    public  Endereco $endereco;

    public function __construct(string $nome, Endereco $endereco) {
        $this->nome = $nome;
        $this->endereco = $endereco;
    }

    public function exibirInformacoes() {
        return "{$this->nome} mora em {$this->endereco->cidade}";
    }
}