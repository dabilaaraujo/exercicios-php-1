<?php

// Pede o nome ao usuário
echo "Digite seu nome: ";
$nome = trim(fgets(STDIN));

// Pede o email ao usuário
echo "Digite seu email: ";
$email = trim(fgets(STDIN));

// Validação do nome (não pode estar vazio)
if ($nome === "") {
    echo "Erro: o nome não pode estar vazio.\n";
    exit; 
}

// Validação do email (precisa conter @)
if (strpos($email, "@") === false) {
    echo "Erro: email inválido. Deve conter '@'.\n";
    exit;
}

// Cria array associativo com os dados
$cadastro = [
    "nome" => $nome,
    "email" => $email
];

// Imprime o array
print_r($cadastro);

?>