<?php

// Pede a senha ao usuário
echo "Digite sua senha: ";
$senha = trim(fgets(STDIN));

// Cria uma lista (array) para guardar mensagens de erro
$erros = [];

// Regra 1: mínimo de 8 caracteres
if (strlen($senha) < 8) {
    $erros[] = "A senha deve ter pelo menos 8 caracteres.";
}

// Regra 2: pelo menos um dígito (0 a 9)
if (!preg_match("/[0-9]/", $senha)) {
    $erros[] = "A senha deve conter pelo menos um número.";
}

// Regra 3: pelo menos uma letra (a-z ou A-Z)
if (!preg_match("/[a-zA-Z]/", $senha)) {
    $erros[] = "A senha deve conter pelo menos uma letra.";
}

// Verifica se houve erros
if (count($erros) > 0) {
    echo "\nERROS ENCONTRADOS:\n";
    foreach ($erros as $erro) {
        echo "- $erro\n";
    }
} else {
    echo "Senha válida!\n";
}

?>