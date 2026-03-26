<?php
// Abre o código PHP

require_once 'Notificador.php';
// Importa a interface para poder usá-la como tipo

class Alerta {
    // class cria uma classe
    // Alerta é o nome da classe, responsável por disparar alertas

    private Notificador $notificador;
    // private → só essa classe pode acessar
    // Notificador → tipo INTERFACE (aceita qualquer implementação)
    // $notificador → propriedade que guarda o objeto notificador

    public function __construct(Notificador $notificador) {
        // public → permite criar o objeto fora da classe
        // function → cria o construtor
        // __construct → executa automaticamente ao usar new
        // (Notificador $notificador) → recebe QUALQUER objeto que implemente Notificador

        $this->notificador = $notificador;
        // $this → representa o objeto atual
        // -> → acessa propriedades da classe
        // notificador → propriedade da classe
        // = → atribuição
        // $notificador → objeto recebido no construtor
    }

    public function enviarAlerta(string $mensagem): void {
        // public → pode ser usado fora da classe
        // function → cria um método
        // enviarAlerta → nome do método
        // (string $mensagem) → mensagem a ser enviada
        // : void → não retorna nada

        $this->notificador->enviar($mensagem);
        // $this->notificador → objeto que implementa Notificador
        // ->enviar → chama o método definido na interface
        // ($mensagem) → passa a mensagem
    }
}
