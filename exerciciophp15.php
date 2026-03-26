<?php

class Carro {
    public string $marca;
    public string $modelo;
    public string $cor;
}

$carro1 = new Carro();
$carro1->marca = "Toyota";
$carro1->modelo = "Corolla";
$carro1->cor = "Prata";

$carro2 = new Carro();
$carro2->marca = "Ford";
$carro2->modelo = "Mustang";
$carro2->cor = "Vermelho";

echo "Carro 1: $carro1->marca $carro1->modelo $carro1->cor \n";
echo "Carro 2: $carro2->marca $carro2->modelo $carro2->cor \n";

?>