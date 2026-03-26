<?php

// Função que verifica se um número é primo
function isPrime($x) {
    if ($x < 2) {
        return false;
    }

    for ($i = 2; $i <= sqrt($x); $i++) {
        if ($x % $i == 0) {
            return false;
        }
    }

    return true;
}

// Pede um número N ao usuário
echo "Digite um número N: ";
$N = intval(trim(fgets(STDIN)));

echo "Números primos de 1 até $N:\n";

// Percorre todos os números de 1 até N
for ($num = 1; $num <= $N; $num++) {
    if (isPrime($num)) {
        echo $num . " ";
    }
}

echo "\n";