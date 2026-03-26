<?php

echo "--- GERADOR DE TABUADA ---\n";

$numero = readline("Qual tabuada você quer ver?: ");
    echo "Calculando...\n";

for ($i = 1; $i <= 10; $i++) {
    $resultado = $numero * $i;
    echo "$numero * $i = $resultado\n"; 

}
?>