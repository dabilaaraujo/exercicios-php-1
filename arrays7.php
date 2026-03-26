<?php

$cores = ["azul", "vermelho", "amarelo", "verde"];

$cor = readline("Qual cor você procura?: ");
$cor = strtolower($cor);

if (in_array($cor, $cores)) {
    echo "Sim! Temos " . $cor . " em estoque.";
} else {
    echo "Não temos essa cor.";
}

?>