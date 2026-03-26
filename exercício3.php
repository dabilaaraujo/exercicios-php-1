<?php
if ($numero % 2 === 0) {
        echo "Par\n";
    } else {
        echo "Ímpar\n";
    }
// Lê um valor do usuário
$valor = readline("Digite um número: ");

// Verifica se o valor é realmente um número inteiro
if (filter_var($valor, FILTER_VALIDATE_INT) !== false) {

    // Converte para inteiro
    $numero = (int)$valor;

    // Testa se é par ou ímpar
    

} else {
    echo "Valor inválido\n";
}

?>