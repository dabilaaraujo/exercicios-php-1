<?php

echo "--- CONVERSOR DE TEMPERATURA ---\n\n";

$celsius = floatval(                                     //CONVERTE UM VALOR PARA NUMERO DECIMAL(FLOAT)
    trim(                                                //EXCLUI OS ESPAÇOS QUE O USUÁRIO DIGITOU
        readline ("Digite a temperatura em Celsius : ")   //LÊ O QUE O USUÁRIO DIGITOU
    )
);

function celsiusParaFahrenheit($celsius) {
    return ($celsius * 1.8) + 32;
    }

    $fahrenheit = celsiusParaFahrenheit($celsius);       //CHAMA A FUNÇÃO

    echo "Resultado: {$celsius}°C equivalem a {$fahrenheit} ºF\n";

?>