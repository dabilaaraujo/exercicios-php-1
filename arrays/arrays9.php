<?php

$frase = "Você é muito bobo e feio.";
$proibidas = ["bobo", "feio"];

$fraseCensurada = str_replace($proibidas, "***", $frase);

echo "Plaintext\n";
echo "Original: " . $frase . "\n";
echo "Censurado: " . $fraseCensurada . "\n";

?>