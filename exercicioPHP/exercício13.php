<?php
// Saldo inicial
$saldo = 1000.00;

// Pede ao usuário o valor do saque
echo "Digite o valor do saque: ";
$valor = floatval(trim(fgets(STDIN)));

// Verifica se o saldo é suficiente
if ($valor <= $saldo) {

    // Subtrai o valor do saque
    $saldo = $saldo - $valor;

    // Exibe o novo saldo formatado
    echo "Saque realizado com sucesso! Novo saldo: R$ " . number_format($saldo, 2, ',', '.');

} else {

    // Caso o saldo seja insuficiente
    echo "Saldo insuficiente.";

}
?>