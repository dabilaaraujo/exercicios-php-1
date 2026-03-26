<?php

$investimento = 1000.00;
$juros = 0.02;
$meses = 5;

echo "\n--- EVOLUÇÃO DO DINHEIRO ---\n\n";
echo "Inicial: R$ " . number_format($investimento, 2) . "\n";

for ($mes = 1; $mes <= $meses; $mes ++) {
    $investimento = $investimento + ($investimento * $juros);
    echo "Mês $mes: ". "R$ " . number_format($investimento, 2) . "\n";
}
echo "\n";

?>