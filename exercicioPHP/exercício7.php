<?php

// Pede ao usuário que digite um número
echo "Digite um número inteiro: ";
$numero = intval(trim(fgets(STDIN))); 

// Imprime a tabuada de 1 a 10
for ($i = 1; $i <= 10; $i++) {
    $resultado = $numero * $i;
    echo $numero . " x " . $i . " = " . $resultado . PHP_EOL;
}

?>