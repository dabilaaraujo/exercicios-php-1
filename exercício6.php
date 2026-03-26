<?php
// Criamos um array vazio para guardar os nomes
$nomes = [];

// Repetimos 5 vezes para pedir os 5 nomes
for ($i = 1; $i <= 5; $i++) {

    // Loop para garantir que o usuário não digite vazio
    do {
        echo "Digite o nome $i: ";
        $nome = trim(fgets(STDIN)); // Lê o que o usuário digitou
    } while ($nome === ""); // Repete se estiver vazio

    // Adiciona o nome no array
    $nomes[] = $nome;
}

// Ordena em ordem alfabética
sort($nomes);

// Exibe a lista ordenada
echo "\n--- Lista de nomes ordenada ---\n";
foreach ($nomes as $n) {
    echo $n . "\n";
}
?>