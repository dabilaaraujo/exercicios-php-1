<?php

// Lê o primeiro número
echo "Digite o primeiro número: ";
$numero1 = floatval(trim(fgets(STDIN)));

// Lê o segundo número
echo "Digite o segundo número: ";
$numero2 = floatval(trim(fgets(STDIN)));

// Lê a operação
echo "Digite a operação (+, -, *, /): ";
$operacao = trim(fgets(STDIN));

// Variável que guardará o resultado
$resultado = 0;

// Verifica qual operação foi digitada
if ($operacao == "+") {
    $resultado = $numero1 + $numero2;

} elseif ($operacao == "-") {
    $resultado = $numero1 - $numero2;

} elseif ($operacao == "*") {
    $resultado = $numero1 * $numero2;

} elseif ($operacao == "/") {

    // Validação de divisão por zero
    if ($numero2 == 0) {
        echo "Erro: divisão por zero não é permitida.\n";
        exit; // Encerra o programa
    }

    $resultado = $numero1 / $numero2;

} else {
    // Caso a operação digitada não seja válida
    echo "Operação inválida!\n";
    exit; // Encerra o programa
}

// Exibe o resultado com 2 casas decimais
echo "Resultado: " . number_format($resultado, 2) . "\n";

?>