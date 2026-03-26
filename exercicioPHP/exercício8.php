<?php

// Pede um número inteiro positivo ao usuário
echo "Digite um número inteiro positivo: ";
$numero = intval(readline());

// Verifica se o número é negativo
if ($numero < 0) {
    echo "Erro: o número não pode ser negativo.";
} else {
    // Contagem regressiva até 0
    for ($i = $numero; $i >= 0; $i--) {
        echo $i . "\n";
    }
}

?>