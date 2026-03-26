<?php

require_once 'StatusVenda.php'; //Importa o Enum para poder usar ele aqui/ once evita carregar o arquivo 2 vezes

class Venda {
     private StatusVenda $status; //private é porque só essa classe pode mexer nisso
     //StatusVenda é o tipo da variável que só aceita o Enum StatusVenda
     //$status é o nome do atributo
     
     public function atualizarStatus (StatusVenda $status): void { //void significa que o método não retorna nada.
     //public porque pode ser usado fora da função, e a function cria um método
        $this->status = $status; //this representa a classe e a seta acessa aos atributos e métodos
        //= $status Atribui o valor recebido ao atributo.
    }

    public function getStatus(): string { //Método para retornar o status, Retorna uma string, não o Enum inteiro
    //getStatus() é um método criado para pegar (ler) o status da venda
        return $this->status->value; //->value pega o valor do Enum/ return Devolve um valor.
    }
}
