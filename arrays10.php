<?php

$textoString = "php, laravel, codigo, web";

$textoArray = explode(", ", $textoString);

$urlAmigavel = implode("-", $textoArray);

print_r($textoArray);
echo "URL Amigável: " . $urlAmigavel;

?>