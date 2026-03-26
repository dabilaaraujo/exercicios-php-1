<?php

$precos = [10, 20, 30];

$precosComDesconto = array_map(function ($preco) {
    return $preco * 0.9;
}, $precos);

print_r($precosComDesconto);

?>