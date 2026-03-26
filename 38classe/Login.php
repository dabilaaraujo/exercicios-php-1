<?php

Class Login {
   public function entrar(string $senha): string {

    if ($senha !== "123456") {
        throw new Exception ("Senha incorreta!"); //“Lance uma exceção dizendo: Senha incorreta!” Nada abaixo executa
    } else {
        return "Logado com sucesso"; 
    }
   }
}


//Exercício 38: O Login Seguro (Exceptions)
//Contexto (História):
//Em um sistema de login, se a senha estiver errada, não queremos apenas mostrar uma
//mensagem "Senha errada" e continuar o script. Queremos parar tudo e sinalizar um erro grave(Exceção).
//Lista de Requisitos:
//1. Crie a classe Login em Login.php.
//2. Crie o método entrar(string $senha): string.
//3. Se a senha for diferente de "123456", lance um erro usando throw new Exception("Senha incorreta!").
//4. Se a senha for correta, retorne "Logado com sucesso".
//5. No index.php, use o bloco try...catch para capturar esse erro e exibir a mensagem de forma controlada.
