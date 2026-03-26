<?php

// Criamos um array (lista) com 5 números.
// Você pode alterar os valores para testar.
$numeros = [5.5, 2.3, 9.8, 1.1, 7.4];

// Calcula o maior número da lista
$maior = max($numeros);

// Calcula o menor número da lista
$menor = min($numeros);

// Calcula a média dos números
$media = array_sum($numeros) / count($numeros);

// Exibe os resultados
echo "Maior número: $maior\n";
echo "Menor número: $menor\n";
echo "Média: " . number_format($media, 2, ',', '.') . "\n";

?>