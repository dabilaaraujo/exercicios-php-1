<?php
// Abre o código PHP

require_once 'Notificador.php';
// Importa a interface Notificador para poder implementar ela aqui

class Email implements Notificador {
    // class cria uma classe
    // Email é o nome da classe
    // implements → diz que essa classe SEGUE o contrato da interface Notificador

    public function enviar(string $msg): void {
        // public → precisa ser public (interface exige)
        // function → cria o método
        // enviar → método definido pela interface
        // (string $msg) → mensagem recebida
        // : void → não retorna nada

        echo "Enviando EMAIL: " . $msg;
        // echo → imprime algo na tela
        // "Enviando EMAIL: " → texto fixo
        // . → concatena strings
        // $msg → mensagem recebida
    }
}
