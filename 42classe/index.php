<?php

require_once 'Estoque.php';
/*
require_once → importa o arquivo Estoque.php
once → evita que o arquivo seja carregado mais de uma vez
Sem isso, a classe Estoque não existiria aqui
*/

$estoque = new Estoque();
// new → cria um novo objeto
// Estoque → classe usada como molde

$resultado = $estoque->buscarProduto(2);
// $estoque → objeto criado
// ->buscarProduto → chama o método buscarProduto
// (2) → ID do produto que estamos procurando
// O retorno será "Notebook" OU null

if ($resultado === null) {
    // if → estrutura condicional
    // ($resultado === null) → verifica se o valor retornado é null
    // === → comparação estrita (valor e tipo)

    echo "Produto não encontrado";
    // echo → imprime texto na tela
    // Executa quando o retorno for null
} else {
    // else → executa quando o if for falso (produto encontrado)

    echo $resultado;
    // echo → imprime o nome do produto encontrado
}