<?php

echo "--- CALCULADORA PHP ---\n";

$numero1 = (float) readline("Digite o primeiro número: ");
$operacao = readline("Digite a operação (+, -, *, /): ");
$numero2 = (float) readline("Digite o segundo número: ");

if (($operacao != "+") || ($operacao != "-") || ($operacao !="*") || ($operacao !="/")){
    echo "Operação inválida";

}
if (($operacao == "/") && ($numero2 == 0)){
    echo "Não é possível dividir por zero";

}
if ($operacao == "+") {
    $resultado = $numero1 + $numero2;
    echo "Resultado: ";

} elseif ($operacao == "-"){
    $resultado = $numero1 - $numero2;
    echo "Resultado: ";

}elseif ($operacao == "*"){
    $resultado = $numero1 * $numero2;
    echo "Resultado: ";

}
else{
    $resultado = $numero1 / $numrero2;
    echo "Resultado: ";
}

?>

    

    