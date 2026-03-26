<?php

// Lê o valor em Celsius do usuário
echo "Digite a temperatura em Celsius: ";
$celsius = floatval(readline());

// Converte para Fahrenheit
$fahrenheit = ($celsius * 9/5) + 32;

// Exibe o resultado com 1 casa decimal
echo "Celsius: " . $celsius . "°C\n";
echo "Fahrenheit: " . number_format($fahrenheit, 1) . "°F\n";

?>