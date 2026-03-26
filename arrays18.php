<?php
$nomes = ["joão", "maria", "pedro"];

$nomesMaiusculos = array_map("strtoupper", $nomes);

print_r($nomesMaiusculos);

?>