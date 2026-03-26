<?php

$grupoA = [12, 25, 17];
$grupoB = [30, 15, 18];

$listaUnica = [...$grupoA, ...$grupoB];

$maiorIdade = array_filter($listaUnica, function($idade) {
    return $idade >= 18;
});

$maiorIdade = array_values($maiorIdade);

print_r($maiorIdade);

?>