<?php

$tarefas = []; // Cria um array vazio para guardar as tarefas

for ($i = 1; $i <= 3; $i++) { // Repete 3 vezes
    $entradaValida = false; // variável para controlar se o usuário digitou algo válido

    while (!$entradaValida) { // Enquanto a entrada NÃO for válida, continua pedindo
        echo "Digite a tarefa $i: "; // Mostra a mensagem ao usuário
        $tarefa = trim(fgets(STDIN)); // Lê o que o usuário digitou

        if ($tarefa !== "") { // Verifica se não está vazio
            $tarefas[] = $tarefa; // Adiciona a tarefa no array
            $entradaValida = true; // Agora a entrada foi válida, então sai do while
        } else {
            echo "A tarefa não pode ser vazia! Tente novamente.\n";
        }
    }
}

echo "\nLista de tarefas:\n"; // Mostra o título da lista
foreach ($tarefas as $numero => $tarefa) { // Loop para mostrar cada tarefa
    $posicao = $numero + 1; // Ajusta para começar em 1
    echo "$posicao. $tarefa\n"; // Exibe a tarefa numerada
}

?>