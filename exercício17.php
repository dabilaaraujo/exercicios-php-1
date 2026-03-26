<?php

function factorial($n) {
    $resultado = 1;

    for ($i = 1; $i <= $n; $i++) {
        $resultado = $resultado * $i;
    }

    return $resultado;
}

echo "Digite um número inteiro não-negativo: ";
$n = intval(trim(fgets(STDIN)));

echo "O fatorial de $n é: " . factorial($n) . "\n";

?>