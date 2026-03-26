<?php

$limite = (int)readline("Digite um número limite: ");

function somarAte($limite) {
    $soma = 0;
    for ($i = 1; $i <= $limite; $i++) {
        $soma = $soma + $i;
    }
    return $soma;
}

$resultado = somarAte($limite);
echo "A soma de 1 até $limite é: $resultado \n";

?>