<?php

echo "--- SISTEMA DO CLUBE ---\n\n";

for ($i = 1; $i <= 3; $i++) {
    $idade = (int)(trim(readline( "Digite a sua idade: ")));
    classificarIdade($idade);
}

function classificarIdade($idade) {


   if ($idade >= 0 && $idade <= 12) {
            $idade = "criança";
             echo "categoria: " . $idade . "\n";    
   }

   elseif ($idade >= 13 && $idade <= 17) {
             $idade = "adolescente";
             echo "categoria: " . $idade . "\n";  
   }

    elseif ($idade >= 18 && $idade <= 59) {
             $idade = "adulto";
             echo "categoria: " . $idade . "\n"; 
    }
        
    else {
        $idade = "idoso";
         echo "categoria: " . $idade . "\n";      
    }

}
?>
   