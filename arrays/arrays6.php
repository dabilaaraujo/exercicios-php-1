<?php

$notas = [8.5, 7.0, 9.0, 6.5];
$soma = 0;
foreach ($notas as $f) {
    $soma = array_sum($notas);
}

$media = $soma / count($notas);
echo "A média final é: " . $media;

?>