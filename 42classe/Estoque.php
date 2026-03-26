<?php

class Estoque {
    // class cria uma classe.
    // Estoque é o nome da classe, representa um estoque de produtos.

    public function buscarProduto(int $id): ?string {
    // public → método pode ser usado fora da classe
    // function → cria um método
    // buscarProduto → nome do método (ação de buscar um produto)
    // (int $id) → parâmetro obrigatório do tipo inteiro
    // : ?string → indica que o retorno pode ser:
    //              uma string OU null

        if ($id === 1) {
        // if → estrutura de decisão
        // ($id === 1) → compara se o ID recebido é exatamente 1
        // === → comparação estrita (valor e tipo)

            return "Notebook";
            // return → devolve um valor para quem chamou o método
            // "Notebook" → string com o nome do produto
        }

        return null;
        // return null → indica que nenhum produto foi encontrado
        // null representa ausência de valor
    } // Fecha o método
} // Fecha a classe


/*Exercício 42: Busca de Produto (Nullable Types)
Contexto (História):
Quando buscamos um produto no estoque pelo ID, ele pode existir (retorna o nome do produto)
ou não existir (retorna nulo). O PHP permite dizer que uma função retorna "String ou Null"
usando ?string.
Lista de Requisitos:
1. Crie a classe Estoque em Estoque.php.
2. Crie o método buscarProduto(int $id): ?string.
3. Se o ID for 1, retorne "Notebook". Se for qualquer outro, retorne null.
4. No index.php, faça uma busca. Use if ($resultado === null) para exibir "Produto não
encontrado" ou exiba o nome se achou.*/
