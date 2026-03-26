<?php

$senhaCorreta = "segredo123";

$senhaUsuario = trim(readline( "Digite a senha de acesso: "));

    if ($senhaUsuario == $senhaCorreta) {
        echo "Acesso Permitido! Bem-vindo. \n";
    }
    else {
        echo "Acesso Negado! Senha incorreta. \n";
    }

?>