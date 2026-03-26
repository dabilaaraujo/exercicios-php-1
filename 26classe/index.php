<?php

require_once 'Cofre.php'; 

$cofre = new cofre();

$cofre->setSenha('123');
$cofre->setSenha("Segredo123");
$cofre->setSenha("Segr");

echo "Senha atual: " . $cofre->getSenha();