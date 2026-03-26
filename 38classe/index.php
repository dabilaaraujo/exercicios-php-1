<?php

require_once 'Login.php';

$login = new login();

try { //try = “Tente executar esse código, MAS ele pode dar erro”
    echo $login->entrar("123456"); //Aqui chama o método entrar
} catch (Exception $e) { //catch = “Se der erro, capture aqui” / $e = guarda o erro
    echo $e->getMessage(); // Aqui vai mostrar a mensagem do erro
}