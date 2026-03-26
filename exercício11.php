<?php

// Lê a frase digitada pelo usuário no terminal
echo "Digite uma frase: ";
$frase = trim(fgets(STDIN));

// Remove os espaços da frase
$fraseSemEspacos = str_replace(' ', '', $frase);

// Conta os caracteres sem espaços
$quantidade = strlen($fraseSemEspacos);

// Mostra o resultado
echo "Quantidade de caracteres (sem espaços): $quantidade\n";

?>