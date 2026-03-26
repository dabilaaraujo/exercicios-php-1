<?php

require_once 'Cliente.php';

$enderecoAna = new Endereco("Rua das Flores, 123", "São Paulo");

$cliente = new Cliente("Ana", $enderecoAna);

echo $cliente->exibirInformacoes();