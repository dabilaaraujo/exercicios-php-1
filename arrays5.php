<?php

$numero = [10, -5, 20, -3, 0, 8];
echo "Números positivos:\n";

foreach ($numero as $f) {
    if ($f <= 0) {
        continue;
    }
    echo "$f \n"; 
}

?>