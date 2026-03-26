<?php

enum StatusVenda: string { //Enum é uma lista fechada de opções permitidas, só pode usar o que está na lista
//fala pro PHP estou criando um Enum e não uma classe/ 
// : string significa que cada caso do Enum terá um valor string.
    case PENDENTE = "Pendente";
    case APROVADO = "Aprovado";
}

//Exercício 40: Status de Venda (Enums - PHP 8.1)
//Contexto (História):
//Você tem uma classe Venda. O status dela não pode ser qualquer texto (ex: "pago", "PAGO",
//"pagou"). Precisa ser padronizado. O PHP 8.1 introduziu Enums para criar uma lista fixa de opções válidas.
//Lista de Requisitos:
//1. Crie o arquivo StatusVenda.php definindo um enum (não class) com casos: PENDENTE
//(valor "Pendente") e APROVADO (valor "Aprovado").
//2. Crie a classe Venda.php. Crie um método atualizarStatus que aceite APENAS o tipo
//StatusVenda como argumento.
//3. No index.php, tente passar uma string (vai dar erro) e depois passe o Enum correto