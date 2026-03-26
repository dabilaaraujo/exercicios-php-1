<?php

// Lê quatro notas do usuário
$nota1 = readline("Digite a primeira nota (0 a 10): ");
$nota2 = readline("Digite a segunda nota (0 a 10): ");
$nota3 = readline("Digite a terceira nota (0 a 10): ");
$nota4 = readline("Digite a quarta nota (0 a 10): ");

// Validação das notas
if ($nota1 < 0 || $nota1 > 10 ||
    $nota2 < 0 || $nota2 > 10 ||
    $nota3 < 0 || $nota3 > 10 ||
    $nota4 < 0 || $nota4 > 10) {

    echo "Erro: todas as notas devem estar entre 0 e 10.\n";
    exit; // Encerra o programa se houver erro
}

// Calcula a média
$media = ($nota1 + $nota2 + $nota3 + $nota4) / 4;

// Mostra a média com 2 casas decimais
echo "Média: " . number_format($media, 2, '.', '') . "\n";

// Verifica a situação do aluno
if ($media >= 7) {
    echo "Situação: Aprovado\n";
} elseif ($media >= 5) {
    echo "Situação: Recuperação\n";
} else {
    echo "Situação: Reprovado\n";
}
?>