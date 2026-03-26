<?php

$numeroDaSorte = rand(1, 60);

$sorteio = [
    rand(1, 60),
    rand(1, 60),
    rand(1, 60)
];

sort($sorteio);

echo "Número da sorte: " . $numeroDaSorte . "\n";
echo "Sorteio ordenado: " . implode(" - ", $sorteio);

?>