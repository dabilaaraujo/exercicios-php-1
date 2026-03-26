<?php

 $senhaDigitada = " senha123 ";
 $tamanhoSuja = strlen($senhaDigitada);

 $senhaLimpa = trim($senhaDigitada);
 $tamanhoLimpa = strlen($senhaLimpa);

echo "Senha suja: \"" . $senhaDigitada . "\" ($tamanhoSuja caracteres)\n";
echo "Senha limpa: \"" . $senhaLimpa . "\" ($tamanhoLimpa caracteres)";

?>