<?php

class UsuarioDTO {
    // class cria uma classe, que é um molde para criar objetos
    // UsuarioDTO é o nome da classe (DTO = Data Transfer Object, só carrega dados)

    public readonly int $id;
    // public → pode ser acessada fora da classe (ex: index.php)
    // readonly → só pode receber valor UMA vez e nunca mais mudar
    // int → só aceita números inteiros
    // $id → nome da propriedade (variável da classe)

    public function __construct(int $id) {
    // public → permite criar o objeto fora da classe
    // function → cria um método
    // __construct → método especial que roda automaticamente ao usar new
    // (int $id) → parâmetro obrigatório, do tipo inteiro

        $this->id = $id;
        // $this → representa o objeto que está sendo criado
        // -> → acessa uma propriedade ou método da classe
        // id → propriedade da classe
        // = → atribuição
        // $id → valor recebido pelo construtor
        // Aqui o readonly recebe seu ÚNICO valor permitido
    } // Fecha o construtor
} // Fecha a classe


//Exercício 41: O ID Imutável (Readonly - PHP 8.1)
//Existem dados que, uma vez criados, nunca devem mudar (como o ID de um usuário ou a Data
//de Criação). O PHP 8.1 trouxe a palavra readonly para proteger essas propriedades.
//Lista de Requisitos:
//1. Crie a classe UsuarioDTO em UsuarioDTO.php.
//2. Defina uma propriedade pública readonly int $id.
//3. Use o construtor para definir o valor do ID.
//4. No index.php, mostre o ID. Tente alterar o ID depois de criado (comente a linha para
//não quebrar o script, mas mostre que daria erro).