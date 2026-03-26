<?php

$produto = [
    "nome" => "Notebook",
    "preco" => 2500,
    "disponivel" => "true"
];

$converter = json_encode($produto);
echo "Dados para o front:  " . $converter;

?>