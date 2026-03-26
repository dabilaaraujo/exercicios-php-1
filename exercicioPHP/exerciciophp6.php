<?php

$total = 0;

for ($i = 1; $i <= 5; $i++) {
    echo "Preço do produto" . $i . ": R$ . \n"; 

$produto = (float)(trim(readline( "Preço do produto: ")));
    $total = $total + $produto;
}

    echo "\n===========================\n";
    echo "Total a pagar: R$ " . number_format($total, 2) . "\n";

?>