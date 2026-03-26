<?php

$inicio = (int)readline("Iniciar contagem em: ");
echo "\n===========================\n";

for ($i = $inicio; $i >= 0; $i--) {
    echo $i . "...\n";

    sleep(1);
}

echo "FOGUETE LANÇADO! 🚀 \n";

?>