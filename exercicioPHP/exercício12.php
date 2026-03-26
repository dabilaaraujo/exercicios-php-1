<?php
// Lê uma palavra digitada pelo usuário
echo "Digite uma palavra: ";
$palavra = trim(fgets(STDIN));

// Inverte a string usando a função strrev
$invertida = strrev($palavra);

// Exibe o resultado
echo "Palavra invertida: " . $invertida . PHP_EOL;
?>