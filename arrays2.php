<?php

$listaConvidados = ["João", "Maria", "Pedro"];

$listaConvidados[2] = "Luis";
array_push($listaConvidados, "Ana"); //Ou usar $listaConvidados[] = "Ana";

echo "Total de convidados: " . count($listaConvidados);

?>