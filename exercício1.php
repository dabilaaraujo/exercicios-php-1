<?php

// Solicita o nome ao usuário
echo "Digite seu nome: ";
$nome = trim(fgets(STDIN));

// Solicita a idade ao usuário
echo "Digite sua idade: ";
$idade = trim(fgets(STDIN));

// Validação da idade (verifica se é um número inteiro e >= 0)
if (!ctype_digit($idade) || (int)$idade < 0) {
    echo "Erro: idade inválida.\n";
    exit;
}

// Converte idade para inteiro
$idade = (int)$idade;

// Exibe nome e idade
echo "Nome: $nome, Idade: $idade anos.\n";

// Classificação por faixa etária
if ($idade <= 17) {
    echo "Faixa: Menor.\n";
} elseif ($idade <= 59) {
    echo "Faixa: Adulto.\n";
} else {
    echo "Faixa: Idoso.\n";
}

?>





