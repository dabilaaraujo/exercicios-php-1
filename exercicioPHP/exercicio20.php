<?php

$vendas = [1200.00, 45.90, 150.50, 300.00, 80.00];

$totalVendido = array_sum($vendas);
$quantidadeVendas = count($vendas);
$maiorVenda = max($vendas);
$menorVenda = min($vendas);
$mediaVendas = $totalVendido / $quantidadeVendas;

echo "--- RELATÓRIO DO DIA ---\n\n";
echo "Total Vendido: R$ " . number_format($totalVendido, 2) . "\n";
echo "Média: R$ " . number_format($mediaVendas, 2) . "\n";
echo "Maior Venda: R$ " . number_format($maiorVenda, 2) . "\n";
echo "Menor Venda: R$ " . number_format($menorVenda, 2);

?>