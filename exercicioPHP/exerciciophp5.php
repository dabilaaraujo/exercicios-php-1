<?php

function ehPar($numero) {

    if ($numero % 2 == 0) {
        return true;
    }
    else {
        return false;
    }
}

$numero = (int)(trim(readline( "Digite um número: " . "\n")));
    ehPar($numero);

    if (ehPar($numero)) {
        echo "Resultado: O número" . $numero . "é PAR.";
    } 

    else {
        echo "Resultado: O número" . $numero . "é ÍMPAR.";
}

?>