<?php

function validarSenha(string $senha): bool {
    echo "Testando senha: $senha\n"; 

    if (strlen($senha) < 8) {
        echo "Erro: Senha precisa ter pelo menos 8 caracteres.\n";
        echo "Senha Inválida.";
        return false;
    }

    if (!str_contains($senha, "@")) {
        echo "Erro: Falta o caractere '@'.\n";
        echo "Senha Inválida.";
        return false;
    }

    echo "Senha válida.";
    return true;
}

validarSenha("teste@123");

?>