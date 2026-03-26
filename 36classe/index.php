<?php

require_once 'ConfigBanco.php';

echo "Tipo do banco: " . ConfigBanco::TIPO_BANCO . "\n";
echo "Máximo de conexões: " . ConfigBanco::MAX_CONEXOES;

?>