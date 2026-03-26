<?php

$produtos = [
    [
        "nome" => "Teclado",
        "preço" => 100
    ],
    [
        "nome" => "Mouse", 
        "preço" => 50
    ],
    [
        "nome" => "Monitor", 
        "preço" => 800
    ],
];

echo "--- LISTA DE PREÇOS ---\n";
echo "\n";
foreach ($produtos as $produto) {
    echo "Produto: " . $produto["nome"] . " | Valor: R$ " . $produto["preço"] . ",00\n";
}

?>