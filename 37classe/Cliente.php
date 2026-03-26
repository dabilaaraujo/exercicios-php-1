<?php

Class Cliente { 
    public string $nome;
    public string $email;

    public function __construct(string $nome, string $email) {
        $this->nome = $nome;
        $this->email = $email;
    }

    public function __toString(): string {
        return "Cliente: $this->nome - $this->email";
    }
}

//Exercício 37: O Cliente em Texto (Magic Method __toString). Contexto (História):
//Você tem um objeto Cliente com nome e email. Ao tentar fazer echo $cliente para debug, o
//PHP dá um erro fatal dizendo que não pode converter Objeto em String. Você precisa ensinar o objeto a se descrever.
//Lista de Requisitos:
//1. Crie a classe Cliente no arquivo Cliente.php.
//2. Defina propriedades nome e email e um construtor para preenchê-las.
//3. Implemente o método mágico public function __toString(): string. Ele deve retornar uma
//frase como: "Cliente: [Nome] - [Email]".
//4. No index.php, crie um cliente e dê um echo direto na variável dele.