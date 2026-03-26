<?php
// Criar um array vazio para guardar os números
$numeros = [];

// Gerar 10 números aleatórios entre 1 e 100
for ($i = 0; $i < 10; $i++) {
    $numeros[] = rand(1, 100);
}

// Calcular a soma dos números
$soma = array_sum($numeros);

// Calcular a média com 2 casas decimais
$media = number_format($soma / count($numeros), 2);

// Exibir resultados
echo "Números gerados: " . implode(", ", $numeros) . "<br>";
echo "Soma: $soma<br>";
echo "Média: $media<br>";
?>