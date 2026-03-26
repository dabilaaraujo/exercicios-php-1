<?php

$maximo = (int)readline("Digite um número: ");

function contarPares($maximo) {
    $quantidade = 0;
    for ($i = 1; $i <= $maximo; $i++) {
        if ($i % 2 == 0) {
            $quantidade++;
        }
    }
    return $quantidade;
}

$quantidade = contarPares($maximo);
echo "Existem $quantidade números pares até chegar no $maximo";

?>