<?php

// Criamos um array vazio para guardar os números
$numeros = [];

// Pedimos 6 números ao usuário
for ($i = 1; $i <= 6; $i++) {
    echo "Digite o número $i: ";
    $entrada = trim(fgets(STDIN)); 
    $numeros[] = $entrada; 
}

// Ordenamos o array em ordem crescente
sort($numeros);

// Exibimos o resultado
echo "\nNúmeros em ordem crescente:\n";
foreach ($numeros as $num) {
    echo $num . "\n";
}

?>