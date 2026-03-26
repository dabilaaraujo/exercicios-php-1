<?php
// Abre o código PHP. Todo arquivo PHP começa assim.

interface Notificador {
    // interface define um CONTRATO.
    // Quem implementar essa interface É OBRIGADO a seguir esse contrato.

    public function enviar(string $msg): void;
    // public → método pode ser chamado fora da classe
    // function → define um método
    // enviar → nome do método (ação de enviar mensagem)
    // (string $msg) → parâmetro do tipo string (mensagem)
    // : void → não retorna nada
}



/* Exercício 43: Sistema de Notificação (Injeção de Dependência)
Contexto (História):
Este é um dos conceitos mais importantes. Você tem uma classe Alerta que manda
mensagens. Hoje ela manda por Email. Amanhã o chefe quer por WhatsApp. Se você colocar o
código do Email dentro do Alerta, terá que reescrever a classe.
A solução é: A classe Alerta aceita QUALQUER "Notificador".
Lista de Requisitos:
1. Crie a interface Notificador.php com método enviar(string $msg).
2. Crie a classe Email.php que implementa Notificador.
3. Crie a classe Alerta.php. No construtor, ela deve receber um objeto do tipo Notificador
(Interface).
4. No index.php, crie o Email, passe para o Alerta e mande a mensagem.*/

