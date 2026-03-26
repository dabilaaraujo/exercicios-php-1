<?php

$nota1 = (float)(trim(readline( "Digite a nota 1: ")));
echo "Nota 1: " . $nota1 . "\n";

$nota2 = (float)(trim(readline( "Digite a nota 2: ")));
echo "Nota 2: " . $nota2 . "\n";

$nota3 = (float)(trim(readline( "Digite a nota 3: ")));
echo "Nota 3: " . $nota3 . "\n";

$media = ($nota1 + $nota2 + $nota3) / 3;
echo "Sua média foi: " . number_format($media, 2) . "\n";

if ($media >= 7) {
   
  echo "Status: Aprovado! \n";
}  
else {
    echo "Status: Reprovado! \n";
}

?>