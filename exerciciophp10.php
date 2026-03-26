<?php

$numeroA = (int)readline("Digite o primeiro número: ");
    
$numeroB = (int)readline("Digite o segundo número: ");

if ($numeroA > $numeroB) {
    echo "O Número $numeroA é maior que $numeroB";
}
elseif ($numeroB > $numeroA) {
    echo "O Número $numeroB é maior que $numeroA";
}
else {
    echo "O Número $numeroA é exatamente igual ao $numeroB";
}

?>